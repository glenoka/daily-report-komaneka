<?php

namespace Tests\Feature;

use App\Livewire\KonsumsiStaff\Index;
use App\Models\DailyReport;
use App\Models\Hotel;
use App\Models\KonsumsiStaff;
use App\Models\ReportSection;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class KonsumsiStaffTest extends TestCase
{
    use RefreshDatabase;

    protected function tearDown(): void
    {
        Carbon::setTestNow();

        parent::tearDown();
    }

    private function createHotelAndAdmin(): array
    {
        $hotel = Hotel::create([
            'name'      => 'Komaneka at Bisma',
            'code'      => 'KB',
            'is_active' => true,
        ]);

        $user = User::create([
            'name'     => 'Admin User',
            'email'    => 'admin@hotel.com',
            'password' => bcrypt('password'),
            'role'     => 'admin',
            'hotel_id' => $hotel->id,
        ]);

        return [$hotel, $user];
    }

    public function test_konsumsi_staff_defaults_to_tomorrow_and_keeps_rows_per_day(): void
    {
        Carbon::setTestNow(Carbon::parse('2026-12-09 10:00:00'));

        [$hotel, $user] = $this->createHotelAndAdmin();

        $tomorrow  = '2026-12-10';
        $otherDate = '2026-12-12';

        $customRows = KonsumsiStaff::defaultRows();
        $customRows[0]['values'] = ['5', '1', '4', '0', '2'];

        $component = Livewire::actingAs($user)
            ->test(Index::class)
            ->assertSet('selectedDate', $tomorrow);

        // A new day starts with an empty sheet.
        $this->assertSame(['', '', '', '', ''], $component->get('rows')[0]['values']);

        $component->call('saveRows', $customRows);

        $this->assertDatabaseHas('konsumsi_staff', [
            'hotel_id'    => $hotel->id,
            'report_date' => $tomorrow . ' 00:00:00',
        ]);

        // Another date starts empty...
        $component->set('selectedDate', $otherDate)
            ->assertDispatched('konsumsi-rows-updated');
        $this->assertSame(['', '', '', '', ''], $component->get('rows')[0]['values']);

        // ...and switching back restores the saved rows.
        $component->set('selectedDate', $tomorrow);
        $this->assertSame(['5', '1', '4', '0', '2'], $component->get('rows')[0]['values']);
    }

    public function test_occ_ea_ed_snapshot_is_taken_from_previous_day_forecast_and_persisted(): void
    {
        Carbon::setTestNow(Carbon::parse('2026-12-09 20:00:00'));

        [$hotel, $user] = $this->createHotelAndAdmin();

        $report = DailyReport::create([
            'hotel_id'    => $hotel->id,
            'created_by'  => $user->id,
            'report_date' => '2026-12-09',
            'status'      => 'finalized',
        ]);

        // Today's actual figures must be ignored: the kitchen list uses the forecast.
        ReportSection::create([
            'daily_report_id' => $report->id,
            'tab_key'         => 'general_information',
            'section_key'     => 'todays_overview',
            'title'           => "Today's Overview",
            'sort_order'      => 1,
            'data'            => [
                'occupancy'  => 55.5,
                'check_ins'  => 3,
                'check_outs' => 4,
            ],
        ]);

        ReportSection::create([
            'daily_report_id' => $report->id,
            'tab_key'         => 'general_information',
            'section_key'     => 'forecast_tomorrow',
            'title'           => 'Forecast for Tomorrow',
            'sort_order'      => 2,
            'data'            => [
                'projected_occupancy' => 82.25,
                'rooms_projected'     => 25,
                'expected_check_ins'  => 14,
                'expected_check_outs' => 9,
            ],
        ]);

        Livewire::actingAs($user)
            ->test(Index::class)
            ->assertSet('selectedDate', '2026-12-10')
            ->assertViewHas('occ', '82.25% (25 Rooms)')
            ->assertViewHas('occRooms', '25 Rooms')
            ->assertViewHas('roomsProjected', '25 Rooms')
            ->assertViewHas('ea', '14')
            ->assertViewHas('ed', '9')
            ->assertSee('82.25% (25 Rooms)', false);

        // The forecast is snapshotted onto the consumption row itself.
        $this->assertDatabaseHas('konsumsi_staff', [
            'hotel_id'    => $hotel->id,
            'report_date' => '2026-12-10 00:00:00',
            'occ'         => 82.25,
            'rooms_projected' => 25,
            'ea'          => 14,
            'ed'          => 9,
        ]);
    }

    public function test_backdated_list_reads_stored_snapshot_without_any_report(): void
    {
        Carbon::setTestNow(Carbon::parse('2026-12-09 10:00:00'));

        [$hotel, $user] = $this->createHotelAndAdmin();

        KonsumsiStaff::create([
            'hotel_id'    => $hotel->id,
            'report_date' => '2026-12-01',
            'occ'         => 40.5,
            'rooms_projected' => 7,
            'ea'          => 3,
            'ed'          => 2,
            'rows'        => KonsumsiStaff::defaultRows(),
        ]);

        // No DailyReport exists for 2026-11-30, yet the backdate still shows figures.
        Livewire::actingAs($user)
            ->test(Index::class)
            ->set('selectedDate', '2026-12-01')
            ->assertViewHas('occ', '40.50% (7 Rooms)')
            ->assertViewHas('occRooms', '7 Rooms')
            ->assertViewHas('ea', '3')
            ->assertViewHas('ed', '2');
    }

    public function test_stored_snapshot_wins_over_later_report_changes_for_past_dates(): void
    {
        // Consumption date 2026-12-10 is already past at 2026-12-11: frozen snapshot wins.
        Carbon::setTestNow(Carbon::parse('2026-12-11 10:00:00'));

        [$hotel, $user] = $this->createHotelAndAdmin();

        KonsumsiStaff::create([
            'hotel_id'    => $hotel->id,
            'report_date' => '2026-12-10',
            'occ'         => 40.5,
            'rooms_projected' => 3,
            'ea'          => 3,
            'ed'          => 2,
            'rows'        => KonsumsiStaff::defaultRows(),
        ]);

        $report = DailyReport::create([
            'hotel_id'    => $hotel->id,
            'created_by'  => $user->id,
            'report_date' => '2026-12-09',
            'status'      => 'finalized',
        ]);

        ReportSection::create([
            'daily_report_id' => $report->id,
            'tab_key'         => 'general_information',
            'section_key'     => 'forecast_tomorrow',
            'title'           => 'Forecast for Tomorrow',
            'sort_order'      => 1,
            'data'            => [
                'projected_occupancy' => 99.0,
                'rooms_projected'     => 99,
                'expected_check_ins'  => 99,
                'expected_check_outs' => 99,
            ],
        ]);

        Livewire::actingAs($user)
            ->test(Index::class)
            ->set('selectedDate', '2026-12-10')
            ->assertViewHas('occ', '40.50% (3 Rooms)')
            ->assertViewHas('occRooms', '3 Rooms')
            ->assertViewHas('ea', '3')
            ->assertViewHas('ed', '2');

        $this->assertDatabaseHas('konsumsi_staff', [
            'report_date' => '2026-12-10 00:00:00',
            'occ'         => 40.5,
            'rooms_projected' => 3,
            'ea'          => 3,
            'ed'          => 2,
        ]);
    }

    public function test_rooms_projected_is_read_from_formatted_forecast_content_when_data_missing(): void
    {
        Carbon::setTestNow(Carbon::parse('2026-12-09 20:00:00'));

        [$hotel, $user] = $this->createHotelAndAdmin();

        $report = DailyReport::create([
            'hotel_id'    => $hotel->id,
            'created_by'  => $user->id,
            'report_date' => '2026-12-09',
            'status'      => 'finalized',
        ]);

        ReportSection::create([
            'daily_report_id' => $report->id,
            'tab_key'         => 'general_information',
            'section_key'     => 'forecast_tomorrow',
            'title'           => 'Forecast for Tomorrow',
            'sort_order'      => 1,
            'content'         => "Projected Occupancy: 34.00%\nRooms Projected: 18 Rooms",
            'data'            => [
                'projected_occupancy' => 34.0,
                'expected_check_ins'  => 5,
                'expected_check_outs' => 2,
            ],
        ]);

        Livewire::actingAs($user)
            ->test(Index::class)
            ->assertViewHas('occ', '34.00% (18 Rooms)')
            ->assertViewHas('occRooms', '18 Rooms');

        $this->assertDatabaseHas('konsumsi_staff', [
            'report_date'     => '2026-12-10 00:00:00',
            'occ'             => 34.0,
            'rooms_projected' => 18,
        ]);
    }

    public function test_future_consumption_date_refreshes_stale_snapshot_but_keeps_rooms_count(): void
    {
        Carbon::setTestNow(Carbon::parse('2026-12-13 17:05:00'));

        [$hotel, $user] = $this->createHotelAndAdmin();

        // Snapshot taken earlier, before the forecast was corrected.
        KonsumsiStaff::create([
            'hotel_id'    => $hotel->id,
            'report_date' => '2026-12-14',
            'occ'         => 54.76,
            'rooms_projected' => 23,
            'ea'          => 8,
            'ed'          => 11,
            'rows'        => KonsumsiStaff::defaultRows(),
        ]);

        $report = DailyReport::create([
            'hotel_id'    => $hotel->id,
            'created_by'  => $user->id,
            'report_date' => '2026-12-13',
            'status'      => 'finalized',
        ]);

        ReportSection::create([
            'daily_report_id' => $report->id,
            'tab_key'         => 'general_information',
            'section_key'     => 'forecast_tomorrow',
            'title'           => 'Forecast for Tomorrow',
            'sort_order'      => 1,
            'data'            => [
                'projected_occupancy' => 54.76,
                'rooms_projected'     => '',
                'expected_check_ins'  => 11,
                'expected_check_outs' => 8,
            ],
        ]);

        // EA must be Expected check-ins (11), ED Expected check-outs (8) — not the stale 8/11.
        // The "(N Rooms)" count is never removed: Rooms Projected is empty in
        // the corrected forecast, so the stored room count (23) is kept.
        Livewire::actingAs($user)
            ->test(Index::class)
            ->assertSet('selectedDate', '2026-12-14')
            ->assertViewHas('occ', '54.76% (23 Rooms)')
            ->assertViewHas('occRooms', '23 Rooms')
            ->assertViewHas('ea', '11')
            ->assertViewHas('ed', '8');

        $sheet = KonsumsiStaff::where('hotel_id', $hotel->id)
            ->whereDate('report_date', '2026-12-14')
            ->firstOrFail();
        $this->assertSame(11, $sheet->ea);
        $this->assertSame(8, $sheet->ed);
        $this->assertSame(23, $sheet->rooms_projected);
    }
}
