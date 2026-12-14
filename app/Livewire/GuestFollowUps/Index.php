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
    public string $newRoomNumber = '';
    public string $newSpecialNote = '';
    public string $lastSavedMessage = '';

    /** @var array<int, string> */
    public array $roomNotes = [];

    /** @var array<int, bool> */
    public array $roomWarnings = [];

    /** @var array<int, bool> */
    public array $roomDangers = [];

    /** @var array<int, bool> */
    public array $roomShowings = [];

    /** @var array<int, string> */
    public array $specialNoteContents = [];

    /** History for active modal */
    public array $activeRoomHistory = [];
    public int $activeHistoryEntryId = 0;

    public function mount(): void
    {
        abort_unless(auth()->user()?->canAccessMenu('guest_follow_up'), 403);

        $this->selectedDate = $this->resolveValidDate(request()->query('date'));
        if (session()->has('copied_message')) {
            $this->lastSavedMessage = (string) session('copied_message');
        }
        $this->loadSheet();
    }

    public function updatedSelectedDate(): void
    {
        $this->selectedDate = $this->resolveValidDate($this->selectedDate);
        $this->redirect(route('guest-follow-up.index', ['date' => $this->selectedDate]));
    }

    protected function resolveValidDate(?string $date): string
    {
        if (empty($date)) {
            return now()->toDateString();
        }

        try {
            $parsed = Carbon::createFromFormat('Y-m-d', $date);
            if ($parsed && $parsed->format('Y-m-d') === $date) {
                return $date;
            }
        } catch (\Throwable) {
            // Fallback to today when query/input date is invalid.
        }

        return now()->toDateString();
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

        $sheet = GuestFollowUp::where('hotel_id', $hotel->id)
            ->whereDate('follow_up_date', $this->selectedDate)
            ->first();

        if (!$sheet) {
            $sheet = GuestFollowUp::create([
                'hotel_id'       => $hotel->id,
                'follow_up_date' => $this->selectedDate,
                'created_by'     => auth()->id(),
            ]);
        }

        if ($sheet->entries()->count() === 0) {
            foreach (GuestFollowUp::defaultRoomNumbers() as $idx => $roomNo) {
                $sheet->entries()->create([
                    'room_number' => $roomNo,
                    'note'        => '',
                    'sort_order'  => $idx + 1,
                    'updated_by'  => auth()->id(),
                ]);
            }
        }

        if ($sheet->specialNotes()->count() === 0) {
            for ($i = 1; $i <= 5; $i++) {
                $sheet->specialNotes()->create([
                    'content'    => '',
                    'sort_order' => $i,
                    'updated_by' => auth()->id(),
                ]);
            }
        }

        return $sheet;
    }

    public function loadSheet(): void
    {
        $sheet = $this->getOrCreateSheet();
        $sheet->load(['entries', 'specialNotes']);

        $this->roomNotes    = [];
        $this->roomWarnings = [];
        $this->roomDangers  = [];
        $this->roomShowings = [];

        foreach ($sheet->entries as $entry) {
            $this->roomNotes[$entry->id]    = (string) ($entry->note ?? '');
            $this->roomWarnings[$entry->id] = (bool) ($entry->flag_warning ?? false);
            $this->roomDangers[$entry->id]  = (bool) ($entry->flag_danger ?? false);
            $this->roomShowings[$entry->id] = (bool) ($entry->is_showing_room ?? false);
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
            'note'       => $value,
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

    public function toggleFlag(int $entryId, string $flag): void
    {
        if (!in_array($flag, ['warning', 'danger'], true)) {
            return;
        }

        $sheet = $this->getOrCreateSheet();
        $entry = $sheet->entries()->whereKey($entryId)->firstOrFail();

        $column      = "flag_{$flag}";
        $otherColumn = $flag === 'warning' ? 'flag_danger' : 'flag_warning';
        $newState    = !((bool) $entry->$column);

        $updates = [
            $column      => $newState,
            'updated_by' => auth()->id(),
        ];
        if ($newState) {
            // Flags are mutually exclusive: only one of Showing/Warning/Danger.
            $updates[$otherColumn]     = false;
            $updates['is_showing_room'] = false;
        }

        $entry->update($updates);

        if ($flag === 'warning') {
            $this->roomWarnings[$entryId] = $newState;
            if ($newState) {
                $this->roomDangers[$entryId]  = false;
                $this->roomShowings[$entryId] = false;
            }
        } else {
            $this->roomDangers[$entryId] = $newState;
            if ($newState) {
                $this->roomWarnings[$entryId] = false;
                $this->roomShowings[$entryId] = false;
            }
        }

        $label = $flag === 'warning' ? 'Attention' : 'Urgent';
        $state = $newState ? 'ON' : 'OFF';
        $this->lastSavedMessage = "{$label} flag {$state} — Room {$entry->room_number}";
    }

    /**
     * Toggle the Showing Room mark for a room. Flags are mutually
     * exclusive: only one of Showing/Warning/Danger can be active, so
     * turning Showing on clears Warning and Danger (and vice versa).
     */
    public function toggleShowingRoom(int $entryId): void
    {
        $sheet = $this->getOrCreateSheet();
        $entry = $sheet->entries()->whereKey($entryId)->firstOrFail();

        $newState = !((bool) $entry->is_showing_room);

        $updates = [
            'is_showing_room' => $newState,
            'updated_by'      => auth()->id(),
        ];
        if ($newState) {
            $updates['flag_warning'] = false;
            $updates['flag_danger']  = false;
        }

        $entry->update($updates);

        $this->roomShowings[$entryId] = $newState;
        if ($newState) {
            $this->roomWarnings[$entryId] = false;
            $this->roomDangers[$entryId]  = false;
        }

        $state = $newState ? 'ON' : 'OFF';
        $this->lastSavedMessage = "Showing room {$state} — Room {$entry->room_number}";
    }

    public function loadRoomHistory(int $entryId): void
    {
        $sheet = $this->getOrCreateSheet();

        $histories = $sheet->histories()
            ->where('target_type', 'room')
            ->where('target_id', $entryId)
            ->orderByDesc('created_at')
            ->limit(10)
            ->get()
            ->map(fn ($h) => [
                'id'           => $h->id,
                'commit_hash'  => $h->commit_hash,
                'target_label' => $h->target_label,
                'action'       => $h->action,
                'old_value'    => $h->old_value,
                'new_value'    => $h->new_value,
                'user_name'    => $h->user_name,
                'created_at'   => $h->created_at?->diffForHumans() ?? '',
                'can_revert'   => ($h->old_value !== null || ($h->new_value !== null && $h->new_value !== '')) && $h->action !== 'deleted',
            ])
            ->toArray();

        $this->activeRoomHistory    = $histories;
        $this->activeHistoryEntryId = $entryId;
    }

    public function closeRoomHistory(): void
    {
        $this->activeRoomHistory    = [];
        $this->activeHistoryEntryId = 0;
    }

    public function addRoom(): void
    {
        $this->validate([
            'newRoomNumber' => ['required', 'string', 'max:20'],
        ]);

        $sheet  = $this->getOrCreateSheet();
        $roomNo = trim($this->newRoomNumber);

        if ($sheet->entries()->where('room_number', $roomNo)->exists()) {
            $this->addError('newRoomNumber', "Room {$roomNo} already exists.");
            return;
        }

        $maxOrder = (int) $sheet->entries()->max('sort_order');
        $entry    = $sheet->entries()->create([
            'room_number' => $roomNo,
            'note'        => '',
            'sort_order'  => $maxOrder + 1,
            'updated_by'  => auth()->id(),
        ]);

        $this->roomNotes[$entry->id]    = '';
        $this->roomWarnings[$entry->id] = false;
        $this->roomDangers[$entry->id]  = false;
        $this->roomShowings[$entry->id] = false;
        $this->newRoomNumber            = '';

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
        $sn    = $sheet->specialNotes()->whereKey($specialNoteId)->firstOrFail();

        $oldValue = trim((string) ($sn->content ?? ''));
        $newValue = trim($value);

        $this->specialNoteContents[$sn->id] = $value;

        if ($oldValue === $newValue) {
            return;
        }

        $sn->update([
            'content'    => $value,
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
        $sheet   = $this->getOrCreateSheet();
        $maxOrder = (int) $sheet->specialNotes()->max('sort_order');
        $content = trim($this->newSpecialNote);

        $sn = $sheet->specialNotes()->create([
            'content'    => $content,
            'sort_order' => $maxOrder + 1,
            'updated_by' => auth()->id(),
        ]);

        $this->specialNoteContents[$sn->id] = $content;
        $this->newSpecialNote               = '';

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
        $sheet    = $this->getOrCreateSheet();
        $sn       = $sheet->specialNotes()->whereKey($specialNoteId)->firstOrFail();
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
        $sheet   = $this->getOrCreateSheet();
        $history = $sheet->histories()->whereKey($historyId)->firstOrFail();

        $oldVal = (string) ($history->old_value ?? '');
        $newVal = (string) ($history->new_value ?? '');

        if ($history->target_type === 'room' && $history->target_id) {
            $entry = $sheet->entries()->whereKey($history->target_id)->first();
            if ($entry) {
                $currentValue = (string) ($entry->note ?? '');
                $restoreValue = (trim($newVal) !== '' && trim($currentValue) !== trim($newVal))
                    ? $newVal
                    : $oldVal;

                $entry->update([
                    'note'       => $restoreValue,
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
                $restoreValue = (trim($newVal) !== '' && trim($currentValue) !== trim($newVal))
                    ? $newVal
                    : $oldVal;

                $sn->update([
                    'content'    => $restoreValue,
                    'updated_by' => auth()->id(),
                ]);
                $this->specialNoteContents[$sn->id] = $restoreValue;
            } else {
                $currentValue = '';
                $restoreValue = trim($newVal) !== '' ? $newVal : $oldVal;
                $maxOrder     = (int) $sheet->specialNotes()->max('sort_order');
                $sn           = $sheet->specialNotes()->create([
                    'content'    => $restoreValue,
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

    public function copyFromPreviousDay(string $mode = 'fill_empty'): void
    {
        $hotel        = $this->resolveHotel();
        $currentSheet = $this->getOrCreateSheet();
        $prevDate     = Carbon::parse($this->selectedDate)->subDay()->toDateString();

        $prevSheet = GuestFollowUp::where('hotel_id', $hotel->id)
            ->whereDate('follow_up_date', $prevDate)
            ->with(['entries', 'specialNotes'])
            ->first();

        if (!$prevSheet) {
            session()->flash('error', "No Guest Follow Up found for {$prevDate}.");
            return;
        }

        $copied      = 0;
        $prevEntries = $prevSheet->entries->keyBy('room_number');

        foreach ($currentSheet->entries as $entry) {
            $prevEntry = $prevEntries->get($entry->room_number);
            $prevNote  = trim((string) ($prevEntry?->note ?? ''));
            $currNote  = trim((string) ($entry->note ?? ''));

            if ($mode === 'overwrite') {
                // Overwrite: timpa semua, termasuk flags
                $oldNote = $currNote;
                $newNote = $prevNote;

                // Flags are mutually exclusive; legacy rows with several flags
                // on keep only the highest-priority one (Danger > Warning > Showing).
                $prevWarning = (bool) ($prevEntry?->flag_warning ?? false);
                $prevDanger  = (bool) ($prevEntry?->flag_danger ?? false);
                $prevShowing = (bool) ($prevEntry?->is_showing_room ?? false) && !$prevWarning && !$prevDanger;

                $updates = [
                    'note'            => $prevNote,
                    'flag_warning'    => $prevWarning,
                    'flag_danger'     => $prevDanger,
                    'is_showing_room' => $prevShowing,
                    'updated_by'      => auth()->id(),
                ];
                $entry->update($updates);

                $this->roomNotes[$entry->id]    = $prevNote;
                $this->roomWarnings[$entry->id] = $prevWarning;
                $this->roomDangers[$entry->id]  = $prevDanger;
                $this->roomShowings[$entry->id] = $prevShowing;

                if ($oldNote !== $newNote) {
                    $this->recordHistory(
                        $currentSheet,
                        'room',
                        "Room {$entry->room_number}",
                        $entry->id,
                        $oldNote,
                        $newNote,
                        'updated'
                    );
                    $copied++;
                }
            } else {
                // Fill Empty: hanya isi yang kosong
                if ($prevNote !== '' && $currNote === '') {
                    $entry->update([
                        'note'       => $prevNote,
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
        }

        // Special notes
        if ($mode === 'overwrite') {
            // Hapus semua special notes hari ini, lalu copy dari kemarin
            foreach ($currentSheet->specialNotes as $existingSn) {
                $existingSn->delete();
            }
            $this->specialNoteContents = [];

            $order = 0;
            foreach ($prevSheet->specialNotes as $prevSn) {
                $text = (string) ($prevSn->content ?? '');
                $order++;
                $sn = $currentSheet->specialNotes()->create([
                    'content'    => $text,
                    'sort_order' => $order,
                    'updated_by' => auth()->id(),
                ]);
                $this->specialNoteContents[$sn->id] = $text;
                if (trim($text) !== '') {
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

            // Jika kemarin kurang dari 5, tambahkan slot kosong
            if ($order < 5) {
                for ($i = $order + 1; $i <= 5; $i++) {
                    $sn = $currentSheet->specialNotes()->create([
                        'content'    => '',
                        'sort_order' => $i,
                        'updated_by' => auth()->id(),
                    ]);
                    $this->specialNoteContents[$sn->id] = '';
                }
            }
        } else {
            // Fill Empty: isi slot special note yang masih kosong saja (tanpa membuat baris baru)
            $existingNotes = $currentSheet->specialNotes()->orderBy('sort_order')->get();
            $existingTexts = $existingNotes
                ->map(fn ($sn) => trim((string) ($sn->content ?? '')))
                ->filter(fn ($t) => $t !== '')
                ->all();
            $emptySlots = $existingNotes
                ->filter(fn ($sn) => trim((string) ($sn->content ?? '')) === '')
                ->values();

            foreach ($prevSheet->specialNotes as $prevSn) {
                if ($emptySlots->isEmpty()) {
                    break;
                }

                $text = trim((string) ($prevSn->content ?? ''));
                if ($text === '' || in_array($text, $existingTexts, true)) {
                    continue;
                }

                $slot = $emptySlots->shift();
                $slot->update([
                    'content'    => $text,
                    'updated_by' => auth()->id(),
                ]);
                $this->specialNoteContents[$slot->id] = $text;
                $existingTexts[] = $text;

                $this->recordHistory(
                    $currentSheet,
                    'special_note',
                    'Special Note',
                    $slot->id,
                    '',
                    $text,
                    'updated'
                );
                $copied++;
            }
        }

        $modeLabel = $mode === 'overwrite' ? 'Overwrite' : 'Fill Empty';
        $message = $copied > 0
            ? "Copied {$copied} items from {$prevDate} ({$modeLabel})."
            : "Nothing new to copy from {$prevDate} ({$modeLabel}).";

        session()->flash('copied_message', $message);
        $this->redirect(route('guest-follow-up.index', ['date' => $this->selectedDate]));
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
            'commit_hash'        => $hash,
            'target_type'        => $targetType,
            'target_label'       => $targetLabel,
            'target_id'          => $targetId,
            'old_value'          => $oldValue,
            'new_value'          => $newValue,
            'action'             => $action,
            'user_id'            => auth()->id(),
            'user_name'          => auth()->user()?->name ?? 'System',
            'created_at'         => now(),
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

        $entries      = $entriesQuery->orderBy('sort_order')->get();
        $specialNotes = $sheet->specialNotes()->orderBy('sort_order')->get();

        return view('livewire.guest-follow-ups.index', [
            'sheet'        => $sheet,
            'entries'      => $entries,
            'specialNotes' => $specialNotes,
            'filledCount'  => $entries->filter(fn ($e) => trim((string) $e->note) !== '')->count(),
            'warningCount' => $entries->filter(fn ($e) => (bool) $e->flag_warning)->count(),
            'dangerCount'  => $entries->filter(fn ($e) => (bool) $e->flag_danger)->count(),
        ]);
    }
}
