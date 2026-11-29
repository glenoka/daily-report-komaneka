<?php

namespace App\Livewire\GuestFollowUps;

use App\Models\GuestFollowUp;
use App\Models\GuestFollowUpEntry;
use App\Models\GuestFollowUpHistory;
use App\Models\GuestFollowUpSpecialNote;
use App\Models\Hotel;
use Carbon\Carbon;
use Illuminate\Support\Str;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('layouts.app')]
#[Title('Guest Follow Up')]
class Index extends Component
{
    public string $selectedDate = '';
    public string $searchRoom = '';
    public string $historyFilter = 'all'; // 'all' | 'room' | 'special_note'
    public string $newRoomNumber = '';
    public string $newSpecialNote = '';
    public string $lastSavedMessage = '';

    /** @var array<int, string> */
    public array $roomNotes = [];

    /** @var array<int, string> */
    public array $specialNoteContents = [];

    public function mount(): void
    {
        abort_unless(auth()->user()?->canAccessMenu('guest_follow_up'), 403);

        $this->selectedDate = now()->toDateString();
        $this->loadSheet();
    }

    public function updatedSelectedDate(): void
    {
        if (empty($this->selectedDate)) {
            $this->selectedDate = now()->toDateString();
        }
        $this->lastSavedMessage = '';
        $this->loadSheet();
    }

    protected function resolveHotel(): Hotel
    {
        $user = auth()->user();
        $hotel = $user?->hotel ?? Hotel::first();
        abort_if(!$hotel, 404, 'No active hotel found.');

        return $hotel;
    }

    protected function getOrCreateSheet(): GuestFollowUp
    {
        $hotel = $this->resolveHotel();

        $sheet = GuestFollowUp::firstOrCreate(
            [
                'hotel_id' => $hotel->id,
                'follow_up_date' => $this->selectedDate,
            ],
            [
                'created_by' => auth()->id(),
            ]
        );

        if ($sheet->entries()->count() === 0) {
            foreach (GuestFollowUp::defaultRoomNumbers() as $idx => $roomNo) {
                $sheet->entries()->create([
                    'room_number' => $roomNo,
                    'note' => '',
                    'sort_order' => $idx + 1,
                    'updated_by' => auth()->id(),
                ]);
            }
        }

        if ($sheet->specialNotes()->count() === 0) {
            $sheet->specialNotes()->create([
                'content' => '',
                'sort_order' => 1,
                'updated_by' => auth()->id(),
            ]);
        }

        return $sheet;
    }

    public function loadSheet(): void
    {
        $sheet = $this->getOrCreateSheet();
        $sheet->load(['entries', 'specialNotes']);

        $this->roomNotes = [];
        foreach ($sheet->entries as $entry) {
            $this->roomNotes[$entry->id] = (string) ($entry->note ?? '');
        }

        $this->specialNoteContents = [];
        foreach ($sheet->specialNotes as $sn) {
            $this->specialNoteContents[$sn->id] = (string) ($sn->content ?? '');
        }
    }

    public function saveRoomNote(int $entryId, string $value): void
    {
        $sheet = $this->getOrCreateSheet();
        $entry = $sheet->entries()->whereKey($entryId)->firstOrFail();

        $oldValue = trim((string) ($entry->note ?? ''));
        $newValue = trim($value);

        $this->roomNotes[$entry->id] = $value;

        if ($oldValue === $newValue) {
            return;
        }

        $entry->update([
            'note' => $value,
            'updated_by' => auth()->id(),
        ]);

        $hash = $this->recordHistory(
            $sheet,
            'room',
            "Room {$entry->room_number}",
            $entry->id,
            $oldValue,
            $newValue,
            'updated'
        );

        $this->lastSavedMessage = "Saved Room {$entry->room_number} ({$hash}) at " . now()->format('H:i:s');
    }

    public function addRoom(): void
    {
        $this->validate([
            'newRoomNumber' => ['required', 'string', 'max:20'],
        ]);

        $sheet = $this->getOrCreateSheet();
        $roomNo = trim($this->newRoomNumber);

        if ($sheet->entries()->where('room_number', $roomNo)->exists()) {
            $this->addError('newRoomNumber', "Room {$roomNo} already exists.");
            return;
        }

        $maxOrder = (int) $sheet->entries()->max('sort_order');
        $entry = $sheet->entries()->create([
            'room_number' => $roomNo,
            'note' => '',
            'sort_order' => $maxOrder + 1,
            'updated_by' => auth()->id(),
        ]);

        $this->roomNotes[$entry->id] = '';
        $this->newRoomNumber = '';

        $hash = $this->recordHistory(
            $sheet,
            'room',
            "Room {$roomNo}",
            $entry->id,
            null,
            '',
            'added'
        );

        $this->lastSavedMessage = "Added Room {$roomNo} ({$hash})";
    }

    public function saveSpecialNote(int $specialNoteId, string $value): void
    {
        $sheet = $this->getOrCreateSheet();
        $sn = $sheet->specialNotes()->whereKey($specialNoteId)->firstOrFail();

        $oldValue = trim((string) ($sn->content ?? ''));
        $newValue = trim($value);

        $this->specialNoteContents[$sn->id] = $value;

        if ($oldValue === $newValue) {
            return;
        }

        $sn->update([
            'content' => $value,
            'updated_by' => auth()->id(),
        ]);

        $hash = $this->recordHistory(
            $sheet,
            'special_note',
            'Special Note',
            $sn->id,
            $oldValue,
            $newValue,
            'updated'
        );

        $this->lastSavedMessage = "Saved Special Note ({$hash}) at " . now()->format('H:i:s');
    }

    public function addSpecialNote(): void
    {
        $sheet = $this->getOrCreateSheet();
        $maxOrder = (int) $sheet->specialNotes()->max('sort_order');
        $content = trim($this->newSpecialNote);

        $sn = $sheet->specialNotes()->create([
            'content' => $content,
            'sort_order' => $maxOrder + 1,
            'updated_by' => auth()->id(),
        ]);

        $this->specialNoteContents[$sn->id] = $content;
        $this->newSpecialNote = '';

        $hash = $this->recordHistory(
            $sheet,
            'special_note',
            'Special Note',
            $sn->id,
            null,
            $content,
            'added'
        );

        $this->lastSavedMessage = "Added Special Note ({$hash})";
    }

    public function deleteSpecialNote(int $specialNoteId): void
    {
        $sheet = $this->getOrCreateSheet();
        $sn = $sheet->specialNotes()->whereKey($specialNoteId)->firstOrFail();
        $oldValue = trim((string) ($sn->content ?? ''));

        $sn->delete();
        unset($this->specialNoteContents[$specialNoteId]);

        $hash = $this->recordHistory(
            $sheet,
            'special_note',
            'Special Note',
            $specialNoteId,
            $oldValue,
            null,
            'deleted'
        );

        $this->lastSavedMessage = "Removed Special Note ({$hash})";
    }

    public function revertHistory(int $historyId): void
    {
        $sheet = $this->getOrCreateSheet();
        $history = $sheet->histories()->whereKey($historyId)->firstOrFail();

        $restoreValue = (string) ($history->old_value ?? '');

        if ($history->target_type === 'room' && $history->target_id) {
            $entry = $sheet->entries()->whereKey($history->target_id)->first();
            if ($entry) {
                $currentValue = (string) ($entry->note ?? '');
                $entry->update([
                    'note' => $restoreValue,
                    'updated_by' => auth()->id(),
                ]);
                $this->roomNotes[$entry->id] = $restoreValue;

                $hash = $this->recordHistory(
                    $sheet,
                    'room',
                    "Room {$entry->room_number}",
                    $entry->id,
                    $currentValue,
                    $restoreValue,
                    'reverted'
                );

                $this->lastSavedMessage = "Reverted {$history->target_label} to {$history->commit_hash} ({$hash})";
            }
        } elseif ($history->target_type === 'special_note') {
            $sn = $history->target_id ? $sheet->specialNotes()->whereKey($history->target_id)->first() : null;
            if ($sn) {
                $currentValue = (string) ($sn->content ?? '');
                $sn->update([
                    'content' => $restoreValue,
                    'updated_by' => auth()->id(),
                ]);
                $this->specialNoteContents[$sn->id] = $restoreValue;
            } else {
                $currentValue = '';
                $maxOrder = (int) $sheet->specialNotes()->max('sort_order');
                $sn = $sheet->specialNotes()->create([
                    'content' => $restoreValue,
                    'sort_order' => $maxOrder + 1,
                    'updated_by' => auth()->id(),
                ]);
                $this->specialNoteContents[$sn->id] = $restoreValue;
            }

            $hash = $this->recordHistory(
                $sheet,
                'special_note',
                'Special Note',
                $sn->id,
                $currentValue,
                $restoreValue,
                'reverted'
            );

            $this->lastSavedMessage = "Reverted Special Note to {$history->commit_hash} ({$hash})";
        }
    }

    public function copyFromPreviousDay(): void
    {
        $hotel = $this->resolveHotel();
        $currentSheet = $this->getOrCreateSheet();
        $prevDate = Carbon::parse($this->selectedDate)->subDay()->toDateString();

        $prevSheet = GuestFollowUp::where('hotel_id', $hotel->id)
            ->where('follow_up_date', $prevDate)
            ->with(['entries', 'specialNotes'])
            ->first();

        if (!$prevSheet) {
            session()->flash('error', "No Guest Follow Up found for {$prevDate}.");
            return;
        }

        $copied = 0;
        $prevEntries = $prevSheet->entries->keyBy('room_number');

        foreach ($currentSheet->entries as $entry) {
            $prevNote = trim((string) ($prevEntries->get($entry->room_number)?->note ?? ''));
            $currNote = trim((string) ($entry->note ?? ''));

            if ($prevNote !== '' && $currNote === '') {
                $entry->update([
                    'note' => $prevNote,
                    'updated_by' => auth()->id(),
                ]);
                $this->roomNotes[$entry->id] = $prevNote;
                $this->recordHistory(
                    $currentSheet,
                    'room',
                    "Room {$entry->room_number}",
                    $entry->id,
                    '',
                    $prevNote,
                    'updated'
                );
                $copied++;
            }
        }

        foreach ($prevSheet->specialNotes as $prevSn) {
            $text = trim((string) ($prevSn->content ?? ''));
            if ($text !== '') {
                $exists = $currentSheet->specialNotes()->where('content', $text)->exists();
                if (!$exists) {
                    $maxOrder = (int) $currentSheet->specialNotes()->max('sort_order');
                    $sn = $currentSheet->specialNotes()->create([
                        'content' => $text,
                        'sort_order' => $maxOrder + 1,
                        'updated_by' => auth()->id(),
                    ]);
                    $this->specialNoteContents[$sn->id] = $text;
                    $this->recordHistory(
                        $currentSheet,
                        'special_note',
                        'Special Note',
                        $sn->id,
                        null,
                        $text,
                        'added'
                    );
                    $copied++;
                }
            }
        }

        $this->lastSavedMessage = $copied > 0
            ? "Copied {$copied} items from {$prevDate}."
            : "Nothing new to copy from {$prevDate}.";
    }

    protected function recordHistory(
        GuestFollowUp $sheet,
        string $targetType,
        string $targetLabel,
        ?int $targetId,
        ?string $oldValue,
        ?string $newValue,
        string $action
    ): string {
        $hash = substr(sha1(Str::uuid()->toString() . microtime(true)), 0, 7);

        GuestFollowUpHistory::create([
            'guest_follow_up_id' => $sheet->id,
            'commit_hash' => $hash,
            'target_type' => $targetType,
            'target_label' => $targetLabel,
            'target_id' => $targetId,
            'old_value' => $oldValue,
            'new_value' => $newValue,
            'action' => $action,
            'user_id' => auth()->id(),
            'user_name' => auth()->user()?->name ?? 'System',
            'created_at' => now(),
        ]);

        return $hash;
    }

    public function render()
    {
        $sheet = $this->getOrCreateSheet();

        $entriesQuery = $sheet->entries();
        if (trim($this->searchRoom) !== '') {
            $term = trim($this->searchRoom);
            $entriesQuery->where(function ($q) use ($term) {
                $q->where('room_number', 'like', "%{$term}%")
                  ->orWhere('note', 'like', "%{$term}%");
            });
        }

        $entries = $entriesQuery->get();
        $specialNotes = $sheet->specialNotes()->get();

        $historiesQuery = $sheet->histories()->limit(50);
        if ($this->historyFilter !== 'all') {
            $historiesQuery->where('target_type', $this->historyFilter);
        }
        $histories = $historiesQuery->get();

        return view('livewire.guest-follow-ups.index', [
            'sheet' => $sheet,
            'entries' => $entries,
            'specialNotes' => $specialNotes,
            'histories' => $histories,
            'filledCount' => $entries->filter(fn ($e) => trim((string) $e->note) !== '')->count(),
        ]);
    }
}
