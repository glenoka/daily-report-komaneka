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

        // The kitchen list is always prepared for the next day.
        $this->selectedDate = Carbon::tomorrow()->toDateString();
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
        $sheet = $hotel ? $this->findSheet($hotel, $this->selectedDate) : null;

        $this->rows = !empty($sheet?->rows) ? $sheet->rows : KonsumsiStaff::defaultRows();

        if ($hotel) {
            $this->snapshotForecastStats($hotel, $this->selectedDate, $sheet);
        }
    }

    protected function findSheet(Hotel $hotel, string $date): ?KonsumsiStaff
    {
        return KonsumsiStaff::where('hotel_id', $hotel->id)
            ->whereDate('report_date', $date)
            ->first();
    }

    protected function normalizeDate(?string $value): string
    {
        try {
            if ($value !== null && trim($value) !== '') {
                return Carbon::parse($value)->toDateString();
            }
        } catch (\Throwable) {
            // Fall back to tomorrow on invalid date input.
        }

        return Carbon::tomorrow()->toDateString();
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

        $sheet = KonsumsiStaff::updateOrCreate(
            [
                'hotel_id'    => $hotel->id,
                'report_date' => $targetDate,
            ],
            [
                'rows'       => $sanitized,
                'updated_by' => auth()->id(),
            ]
        );

        $this->snapshotForecastStats($hotel, $targetDate, $sheet);
    }

    protected function resolveHotel(): ?Hotel
    {
        $user = auth()->user();

        return $user?->hotel ?? Hotel::first();
    }

    public function render()
    {
        $hotel = $this->resolveHotel();
        $date  = Carbon::parse($this->normalizeDate($this->selectedDate));
        $stats = $this->statsForDate($hotel, $date);

        $occPercent = $stats['occ'] !== null ? number_format($stats['occ'], 2, '.', '') . '%' : '-';
        $occRooms = ($stats['rooms_projected'] ?? null) !== null ? (int) $stats['rooms_projected'] . ' Rooms' : '-';

        return view('livewire.konsumsi-staff.index', [
            'hotelName'   => $hotel?->name ?? 'Komaneka at Bisma',
            'displayDate' => $date->format('l, d F Y'),
            // e.g. "34.00% (25 Rooms)" — rooms taken from Forecast for Tomorrow > Rooms Projected.
            'occ'         => $occRooms !== '-' ? "{$occPercent} ({$occRooms})" : $occPercent,
            'occRooms'    => $occRooms,
            'roomsProjected' => $occRooms,
            'ea'          => $stats['ea'] !== null ? (string) $stats['ea'] : '-',
            'ed'          => $stats['ed'] !== null ? (string) $stats['ed'] : '-',
        ]);
    }

    /**
     * OCC / Rooms Projected / EA / ED for the selected consumption date.
     *
     * Stored snapshot wins, so backdated lists keep working even after the
     * source report is gone. Otherwise fall back to the "Forecast for
     * Tomorrow" section of the previous day's report. Legacy snapshots
     * without rooms_projected fall back to the forecast for that one field.
     *
     * @return array{occ: float|null, rooms_projected: int|null, ea: int|null, ed: int|null}
     */
    protected function statsForDate(?Hotel $hotel, Carbon $date): array
    {
        $empty = ['occ' => null, 'rooms_projected' => null, 'ea' => null, 'ed' => null];

        if (!$hotel) {
            return $empty;
        }

        $sheet = $this->findSheet($hotel, $date->toDateString());

        if ($sheet && $this->hasStoredStats($sheet)) {
            return [
                'occ' => (float) $sheet->occ,
                'rooms_projected' => $sheet->rooms_projected !== null
                    ? (int) $sheet->rooms_projected
                    : $this->forecastStats($hotel, $date->copy()->subDay())['rooms_projected'],
                'ea'  => (int) $sheet->ea,
                'ed'  => (int) $sheet->ed,
            ];
        }

        return $this->forecastStats($hotel, $date->copy()->subDay());
    }

    /**
     * Persist the forecast snapshot for a consumption date once it exists.
     *
     * Only missing columns are filled so a snapshot is never rewritten by a
     * later change to the source report.
     */
    protected function snapshotForecastStats(Hotel $hotel, string $date, ?KonsumsiStaff $sheet = null): void
    {
        $sheet ??= $this->findSheet($hotel, $date);

        if ($sheet && $this->hasStoredStats($sheet) && $sheet->rooms_projected !== null) {
            return;
        }

        $stats = $this->forecastStats($hotel, Carbon::parse($date)->subDay());

        $updates = [];
        foreach (['occ', 'rooms_projected', 'ea', 'ed'] as $key) {
            if ($stats[$key] !== null && $sheet?->{$key} === null) {
                $updates[$key] = $stats[$key];
            }
        }

        if (empty($updates)) {
            return;
        }

        if ($sheet === null) {
            $updates['rows']       = $this->rows ?: KonsumsiStaff::defaultRows();
            $updates['updated_by'] = auth()->id();
        }

        KonsumsiStaff::updateOrCreate(
            [
                'hotel_id'    => $hotel->id,
                'report_date' => $date,
            ],
            $updates
        );
    }

    protected function hasStoredStats(KonsumsiStaff $sheet): bool
    {
        return $sheet->occ !== null && $sheet->ea !== null && $sheet->ed !== null;
    }

    /**
     * Read "Forecast for Tomorrow" from the report prepared on $reportDate.
     *
     * @return array{occ: float|null, rooms_projected: int|null, ea: int|null, ed: int|null}
     */
    protected function forecastStats(Hotel $hotel, Carbon $reportDate): array
    {
        $stats = ['occ' => null, 'rooms_projected' => null, 'ea' => null, 'ed' => null];

        $report = DailyReport::where('hotel_id', $hotel->id)
            ->whereDate('report_date', $reportDate->toDateString())
            ->with('sections')
            ->first();

        $section = $report?->sections->firstWhere('section_key', 'forecast_tomorrow');
        $data    = is_array($section?->data) ? $section->data : [];

        if (isset($data['projected_occupancy']) && $data['projected_occupancy'] !== '' && $data['projected_occupancy'] !== null) {
            $stats['occ'] = round((float) $data['projected_occupancy'], 2);
        }

        if (isset($data['rooms_projected']) && $data['rooms_projected'] !== '' && $data['rooms_projected'] !== null) {
            $stats['rooms_projected'] = (int) $data['rooms_projected'];
        }

        // Legacy reports may only carry the formatted "Rooms Projected: 12 Rooms" line.
        if ($stats['rooms_projected'] === null && !empty($section?->content)
            && preg_match('/Rooms Projected:\s*(\d+)/i', (string) $section->content, $matches)) {
            $stats['rooms_projected'] = (int) $matches[1];
        }

        if (isset($data['expected_check_ins']) && $data['expected_check_ins'] !== '' && $data['expected_check_ins'] !== null) {
            $stats['ea'] = (int) $data['expected_check_ins'];
        }

        if (isset($data['expected_check_outs']) && $data['expected_check_outs'] !== '' && $data['expected_check_outs'] !== null) {
            $stats['ed'] = (int) $data['expected_check_outs'];
        }

        return $stats;
    }
}
