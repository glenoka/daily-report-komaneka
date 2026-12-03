<?php

namespace App\Livewire\KonsumsiStaff;

use App\Models\DailyReport;
use App\Models\Hotel;
use App\Models\KonsumsiStaff;
use Carbon\Carbon;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('layouts.app')]
#[Title('Consumption List')]
class Index extends Component
{
    /** @var array<int, array{name: string, values: array<int, string>}> */
    public array $rows = [];

    public string $lastSavedMessage = '';

    public function mount(): void
    {
        abort_unless(auth()->user()?->canAccessMenu('konsumsi_staff'), 403);

        $hotel = $this->resolveHotel();
        if ($hotel) {
            $sheet = KonsumsiStaff::firstOrCreate(
                ['hotel_id' => $hotel->id],
                [
                    'rows'       => KonsumsiStaff::defaultRows(),
                    'updated_by' => auth()->id(),
                ]
            );

            $this->rows = !empty($sheet->rows) ? $sheet->rows : KonsumsiStaff::defaultRows();
        } else {
            $this->rows = KonsumsiStaff::defaultRows();
        }
    }

    public function saveRows(array $rows): void
    {
        $hotel = $this->resolveHotel();
        if (!$hotel) {
            return;
        }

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
            ['hotel_id' => $hotel->id],
            [
                'rows'       => $sanitized,
                'updated_by' => auth()->id(),
            ]
        );

        $this->lastSavedMessage = 'Saved ' . now()->format('H:i:s');
    }

    protected function resolveHotel(): ?Hotel
    {
        $user = auth()->user();

        return $user?->hotel ?? Hotel::first();
    }

    public function render()
    {
        $hotel = $this->resolveHotel();

        $isAfterFivePm      = now()->hour >= 17;
        $displayDate        = $isAfterFivePm ? Carbon::tomorrow() : Carbon::today();
        $forecastReportDate = $isAfterFivePm ? Carbon::today() : Carbon::yesterday();

        $occ = '-';
        $ea  = '-';
        $ed  = '-';

        if ($hotel) {
            $report = DailyReport::where('hotel_id', $hotel->id)
                ->whereDate('report_date', $forecastReportDate)
                ->with('sections')
                ->first();

            if ($report) {
                $forecastSection = $report->sections
                    ->firstWhere('section_key', 'forecast_tomorrow');

                $data = is_array($forecastSection?->data) ? $forecastSection->data : [];

                if (isset($data['projected_occupancy']) && $data['projected_occupancy'] !== '' && $data['projected_occupancy'] !== null) {
                    $occ = number_format((float) $data['projected_occupancy'], 2, '.', '') . '%';
                }

                if (isset($data['expected_check_ins']) && $data['expected_check_ins'] !== '' && $data['expected_check_ins'] !== null) {
                    $ea = (string) ((int) $data['expected_check_ins']);
                }

                if (isset($data['expected_check_outs']) && $data['expected_check_outs'] !== '' && $data['expected_check_outs'] !== null) {
                    $ed = (string) ((int) $data['expected_check_outs']);
                }
            }
        }

        return view('livewire.konsumsi-staff.index', [
            'hotelName'   => $hotel?->name ?? 'Komaneka at Bisma',
            'displayDate' => $displayDate->format('l, d F Y'),
            'occ'         => $occ,
            'ea'          => $ea,
            'ed'          => $ed,
        ]);
    }
}
