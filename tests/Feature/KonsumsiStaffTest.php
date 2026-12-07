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

    public function test_konsumsi_staff_records_per_day_and_starts_empty_on_new_date(): void
    {
        [$hotel, $user] = $this->createHotelAndAdmin();

        $today    = Carbon::today()->toDateString();
        $tomorrow = Carbon::tomorrow()->toDateString();

        $customRows = KonsumsiStaff::defaultRows();
        $customRows[0]['values'] = ['5', '1', '4', '0', '2'];

        $component = Livewire::actingAs($user)
            ->test(Index::class)
            ->assertSet('selectedDate', $today);

        // Initially empty for today
        $this->assertSame(['', '', '', '', ''], $component->get('rows')[0]['values']);

        // Save rows for today
        $component->call('saveRows', $customRows);

        $this->assertDatabaseHas('konsumsi_staff', [
            'hotel_id'    => $hotel->id,
            'report_date' => $today . ' 00:00:00',
        ]);

        // Switching to tomorrow starts empty
        $component->set('selectedDate', $tomorrow)
            ->assertDispatched('konsumsi-rows-updated');
        $this->assertSame(['', '', '', '', ''], $component->get('rows')[0]['values']);

        // Switching back to today restores today's saved rows
        $component->set('selectedDate', $today);
        $this->assertSame(['5', '1', '4', '0', '2'], $component->get('rows')[0]['values']);
    }

    public function test_occ_ea_and_ed_are_read_from_todays_overview_for_selected_date(): void
    {
        [$hotel, $user] = $this->createHotelAndAdmin();
        $today = Carbon::today()->toDateString();

        $report = DailyReport::create([
            'hotel_id'    => $hotel->id,
            'created_by'  => $user->id,
            'report_date' => $today,
            'status'      => 'finalized',
        ]);

        ReportSection::create([
            'daily_report_id' => $report->id,
            'tab_key'         => 'general_information',
            'section_key'     => 'todays_overview',
            'title'           => "Today's Overview",
            'sort_order'      => 1,
            'data'            => [
                'occupancy'  => 75.5,
                'check_ins'  => 12,
                'check_outs' => 8,
            ],
        ]);

        // Also create forecast_tomorrow with different values to ensure todays_overview is used
        ReportSection::create([
            'daily_report_id' => $report->id,
            'tab_key'         => 'general_information',
            'section_key'     => 'forecast_tomorrow',
            'title'           => 'Forecast for Tomorrow',
            'sort_order'      => 2,
            'data'            => [
                'projected_occupancy' => 99.0,
                'expected_check_ins'  => 99,
                'expected_check_outs' => 99,
            ],
        ]);

        Livewire::actingAs($user)
            ->test(Index::class)
            ->assertViewHas('occ', '75.50%')
            ->assertViewHas('ea', '12')
            ->assertViewHas('ed', '8');
    }
}
