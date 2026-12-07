<?php

namespace App\Livewire\KonsumsiStaff;

use App\Models\DailyReport;
use App\Models\Hotel;
use App\Models\KonsumsiStaff;
use Carbon\Carbon;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Renderless;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('layouts.app')]
#[Title('Consumption List')]
class Index extends Component
{
    /** @var array<int, array{name: string, values: array<int, string>}> */
    public array $rows = [];

    public string $selectedDate = '';

    public string $lastSavedMessage = '';

    public function mount(): void
    {
        abort_unless(auth()->user()?->canAccessMenu('konsumsi_staff'), 403);

        $this->selectedDate = Carbon::today()->toDateString();
        $this->loadRowsForDate();
    }

    public function updatedSelectedDate(string $value): void
    {
        $this->selectedDate = $this->normalizeDate($value);
        $this->loadRowsForDate();
        $this->dispatch('konsumsi-rows-updated', rows: $this->rows);
    }

    protected function loadRowsForDate(): void
    {
        $hotel = $this->resolveHotel();
        if ($hotel) {
            $sheet = KonsumsiStaff::where('hotel_id', $hotel->id)
                ->whereDate('report_date', $this->selectedDate)
                ->first();

            $this->rows = !empty($sheet?->rows) ? $sheet->rows : KonsumsiStaff::defaultRows();
        } else {
            $this->rows = KonsumsiStaff::defaultRows();
        }
    }

    protected function normalizeDate(?string $value): string
    {
        try {
            if ($value !== null && trim($value) !== '') {
                return Carbon::parse($value)->toDateString();
            }
        } catch (\Throwable) {
            // Fall back to today on invalid date input.
        }

        return Carbon::today()->toDateString();
    }

    #[Renderless]
    public function saveRows(array $rows, ?string $date = null): void
    {
        $hotel = $this->resolveHotel();
        if (!$hotel) {
            return;
        }

        $targetDate = $this->normalizeDate($date ?? $this->selectedDate);

        $sanitized = [];
        foreach ($rows as $row) {
            $name = (string) ($row['name'] ?? '');
            $vals = [];
            for ($i = 0; $i < 5; $i++) {
                $raw = $row['values'][$i] ?? '';
                $vals[] = ($raw === '' || $raw === null) ? '' : (string) max(0, (int) $raw);
            }
            $sanitized[] = [
                'name'   => $name,
                'values' => $vals,
            ];
        }

        $this->rows = $sanitized;

        KonsumsiStaff::updateOrCreate(
            [
                'hotel_id'    => $hotel->id,
                'report_date' => $targetDate,
            ],
            [
                'rows'       => $sanitized,
                'updated_by' => auth()->id(),
            ]
        );
    }

    protected function resolveHotel(): ?Hotel
    {
        $user = auth()->user();

        return $user?->hotel ?? Hotel::first();
    }

    public function render()
    {
        $hotel = $this->resolveHotel();
        $date = Carbon::parse($this->normalizeDate($this->selectedDate));

        $occ = '-';
        $ea  = '-';
        $ed  = '-';

        if ($hotel) {
            $report = DailyReport::where('hotel_id', $hotel->id)
                ->whereDate('report_date', $date->toDateString())
                ->with('sections')
                ->first();

            if ($report) {
                $overviewSection = $report->sections
                    ->firstWhere('section_key', 'todays_overview');

                $data = is_array($overviewSection?->data) ? $overviewSection->data : [];

                if (isset($data['occupancy']) && $data['occupancy'] !== '' && $data['occupancy'] !== null) {
                    $occ = number_format((float) $data['occupancy'], 2, '.', '') . '%';
                }

                if (isset($data['check_ins']) && $data['check_ins'] !== '' && $data['check_ins'] !== null) {
                    $ea = (string) ((int) $data['check_ins']);
                }

                if (isset($data['check_outs']) && $data['check_outs'] !== '' && $data['check_outs'] !== null) {
                    $ed = (string) ((int) $data['check_outs']);
                }
            }
        }

        return view('livewire.konsumsi-staff.index', [
            'hotelName'   => $hotel?->name ?? 'Komaneka at Bisma',
            'displayDate' => $date->format('l, d F Y'),
            'occ'         => $occ,
            'ea'          => $ea,
            'ed'          => $ed,
        ]);
    }
}
