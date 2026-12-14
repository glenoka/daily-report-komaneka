<?php

namespace Tests\Feature;

use App\Livewire\GuestFollowUps\Index;
use App\Models\GuestFollowUp;
use App\Models\GuestFollowUpEntry;
use App\Models\Hotel;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class GuestFollowUpShowingRoomTest extends TestCase
{
    use RefreshDatabase;

    protected Hotel $hotel;
    protected User $admin;

    protected function tearDown(): void
    {
        Carbon::setTestNow();
        parent::tearDown();
    }

    protected function setUp(): void
    {
        parent::setUp();

        Carbon::setTestNow(Carbon::parse('2026-12-14 09:00:00'));

        $this->hotel = Hotel::create(['name' => 'Komaneka at Bisma', 'code' => 'KB', 'is_active' => true]);
        $this->admin = User::create([
            'name'     => 'Admin User',
            'email'    => 'admin@hotel.com',
            'password' => bcrypt('password'),
            'role'     => 'admin',
            'hotel_id' => $this->hotel->id,
        ]);
    }

    private function entryForRoom(string $roomNumber): GuestFollowUpEntry
    {
        return GuestFollowUpEntry::whereHas('guestFollowUp', function ($q) {
            $q->where('hotel_id', $this->hotel->id)
                ->whereDate('follow_up_date', '2026-12-14');
        })->where('room_number', $roomNumber)->firstOrFail();
    }

    public function test_frontdesk_can_toggle_showing_room_on_and_off(): void
    {
        $component = Livewire::actingAs($this->admin)->test(Index::class);
        $entry = $this->entryForRoom('101');

        $this->assertFalse((bool) $entry->is_showing_room);

        $component->call('toggleShowingRoom', $entry->id)
            ->assertSet("roomShowings.{$entry->id}", true);
        $this->assertTrue((bool) $entry->fresh()->is_showing_room);

        $component->call('toggleShowingRoom', $entry->id)
            ->assertSet("roomShowings.{$entry->id}", false);
        $this->assertFalse((bool) $entry->fresh()->is_showing_room);
    }

    public function test_flags_are_mutually_exclusive_including_showing_room(): void
    {
        $component = Livewire::actingAs($this->admin)->test(Index::class);
        $entry = $this->entryForRoom('102');

        $component->call('toggleFlag', $entry->id, 'warning');
        $this->assertTrue((bool) $entry->fresh()->flag_warning);

        // Turning Showing on clears Warning.
        $component->call('toggleShowingRoom', $entry->id);
        $fresh = $entry->fresh();
        $this->assertTrue((bool) $fresh->is_showing_room);
        $this->assertFalse((bool) $fresh->flag_warning);
        $this->assertFalse((bool) $fresh->flag_danger);
        $this->assertFalse($component->get("roomWarnings.{$entry->id}"));

        // Turning Danger on clears Showing.
        $component->call('toggleFlag', $entry->id, 'danger');
        $fresh = $entry->fresh();
        $this->assertTrue((bool) $fresh->flag_danger);
        $this->assertFalse((bool) $fresh->is_showing_room);
        $this->assertFalse($component->get("roomShowings.{$entry->id}"));

        // Turning Showing on again clears Danger.
        $component->call('toggleShowingRoom', $entry->id);
        $fresh = $entry->fresh();
        $this->assertTrue((bool) $fresh->is_showing_room);
        $this->assertFalse((bool) $fresh->flag_danger);
    }

    public function test_copy_from_yesterday_overwrite_carries_showing_room_mark(): void
    {
        // Yesterday's sheet with room 103 marked as showing room.
        $prevSheet = GuestFollowUp::create([
            'hotel_id'       => $this->hotel->id,
            'follow_up_date' => '2026-12-13',
            'created_by'     => $this->admin->id,
        ]);
        $prevSheet->entries()->create([
            'room_number'     => '103',
            'note'            => 'Ready for showing',
            'is_showing_room' => true,
            'sort_order'      => 1,
            'updated_by'      => $this->admin->id,
        ]);

        $component = Livewire::actingAs($this->admin)->test(Index::class);
        $entry = $this->entryForRoom('103');
        $this->assertFalse((bool) $entry->is_showing_room);

        $component->call('copyFromPreviousDay', 'overwrite');

        $this->assertTrue((bool) $this->entryForRoom('103')->is_showing_room);
    }

    public function test_showing_room_is_rendered_in_pdf_export(): void
    {
        Livewire::actingAs($this->admin)->test(Index::class);
        $entry = $this->entryForRoom('104');
        $entry->update(['is_showing_room' => true]);

        $sheet = $entry->guestFollowUp;

        $response = $this->actingAs($this->admin)
            ->get(route('guest-follow-ups.export.pdf', ['guestFollowUp' => $sheet->id]));

        $response->assertOk();
        $response->assertHeader('content-type', 'application/pdf');
    }
}
