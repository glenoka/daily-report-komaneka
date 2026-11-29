<div class="max-w-6xl mx-auto pb-16 space-y-6">
    <!-- Flash Messages -->
    @if (session()->has('error'))
        <div class="card-surface p-4 border-l-4 border-l-red-500 flex items-center gap-3">
            <span class="text-sm font-medium text-red-600">{{ session('error') }}</span>
        </div>
    @endif

    <!-- Page Header -->
    <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 pb-6 border-b border-line">
        <div>
            <span class="eyebrow-pill">Housekeeping</span>
            <h1 class="mt-3 text-2xl sm:text-3xl font-bold tracking-tight text-ink">Guest Follow Up</h1>
            <p class="mt-1.5 text-sm text-ink-muted">
                Catatan tamu per kamar. Setiap perubahan tersimpan otomatis dengan history seperti Git.
            </p>
        </div>

        <div class="flex flex-wrap items-center gap-2.5 shrink-0">
            <!-- Date Picker -->
            <input type="date"
                   wire:model.live="selectedDate"
                   class="ds-input w-auto"
                   aria-label="Follow up date">

            <!-- Copy from Previous Day -->
            <button type="button"
                    wire:click="copyFromPreviousDay"
                    wire:loading.attr="disabled"
                    class="btn btn--secondary btn--sm">
                <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z" />
                </svg>
                <span>Copy from Yesterday</span>
            </button>
        </div>
    </div>

    <!-- Date Header -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
        <div class="flex items-center gap-3">
            <div class="text-sm font-semibold text-ink">
                {{ \Carbon\Carbon::parse($selectedDate)->format('l, d F Y') }}
            </div>
            @if ($lastSavedMessage !== '')
                <div x-data="{ show: true }"
                     x-show="show"
                     x-init="setTimeout(() => show = false, 4000)"
                     x-transition:leave="transition ease-in duration-300"
                     x-transition:leave-start="opacity-100"
                     x-transition:leave-end="opacity-0"
                     class="flex items-center gap-1.5 text-xs text-green font-medium">
                    <svg class="h-3.5 w-3.5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                    </svg>
                    {{ $lastSavedMessage }}
                </div>
            @endif
        </div>

        <!-- Search Rooms -->
        <div class="relative w-full sm:max-w-xs">
            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-ink-light">
                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                </svg>
            </div>
            <input type="text"
                   wire:model.live.debounce.200ms="searchRoom"
                   placeholder="Search room or note…"
                   class="ds-input pl-9"
                   aria-label="Search room or note">
        </div>
    </div>

    <div class="grid grid-cols-1 xl:grid-cols-5 gap-6">
        <!-- === LEFT: Room Table + Special Notes === -->
        <div class="xl:col-span-3 space-y-4">

            <!-- Stats Bar -->
            <div class="flex items-center gap-2 text-xs">
                <span class="badge badge--accent">{{ $filledCount }} filled</span>
                <span class="badge badge--neutral">{{ $entries->count() }} rooms shown</span>
            </div>

            <!-- Room Table -->
            <div class="card-surface overflow-hidden">
                <div class="px-4 py-3 border-b border-slate-100 flex items-center justify-between gap-3">
                    <h2 class="text-sm font-bold text-ink">Room Notes</h2>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="bg-surface-muted/60 text-[11px] font-semibold uppercase tracking-wider text-ink-muted border-b border-slate-100">
                                <th class="px-4 py-3 w-28">No. Kamar</th>
                                <th class="px-4 py-3">Note / Catatan</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @forelse ($entries as $entry)
                                <tr class="hover:bg-surface-muted/40 transition-colors" wire:key="entry-{{ $entry->id }}">
                                    <td class="px-4 py-2.5">
                                        <span class="inline-flex items-center justify-center h-7 w-14 rounded-lg text-xs font-bold
                                            {{ trim((string)($roomNotes[$entry->id] ?? $entry->note)) !== ''
                                                ? 'bg-badge-bg text-accent'
                                                : 'bg-surface-muted text-ink-light' }}">
                                            {{ $entry->room_number }}
                                        </span>
                                    </td>
                                    <td class="px-4 py-2">
                                        <textarea
                                            rows="1"
                                            wire:key="textarea-{{ $entry->id }}"
                                            x-data="{
                                                val: @js($roomNotes[$entry->id] ?? $entry->note ?? ''),
                                                init() {
                                                    this.$el.style.height = 'auto';
                                                    this.$el.style.height = this.$el.scrollHeight + 'px';
                                                    this.$el.addEventListener('input', () => {
                                                        this.$el.style.height = 'auto';
                                                        this.$el.style.height = this.$el.scrollHeight + 'px';
                                                    });
                                                }
                                            }"
                                            x-model="val"
                                            @blur="$wire.saveRoomNote({{ $entry->id }}, val)"
                                            class="w-full resize-none bg-transparent border-0 outline-none text-sm text-ink placeholder-ink-light leading-snug py-1 focus:ring-0 focus:outline-none"
                                            placeholder="Tambahkan catatan…"
                                            style="overflow:hidden; min-height:28px;"
                                        ></textarea>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="2" class="px-4 py-10 text-center text-sm text-ink-muted">
                                        No rooms found for this filter.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <!-- Add Room Row -->
                <div class="px-4 py-3 border-t border-slate-100 bg-surface-muted/40 flex items-center gap-2">
                    <input type="text"
                           wire:model="newRoomNumber"
                           placeholder="Tambah kamar (mis: 301)"
                           class="ds-input flex-1 max-w-[160px]"
                           maxlength="20">
                    @error('newRoomNumber')
                        <span class="text-xs text-red-600">{{ $message }}</span>
                    @enderror
                    <button type="button"
                            wire:click="addRoom"
                            class="btn btn--accent btn--sm">
                        + Tambah Kamar
                    </button>
                </div>
            </div>

            <!-- Special Notes Section -->
            <div class="card-surface overflow-hidden">
                <div class="px-4 py-3 border-b border-slate-100 flex items-center gap-2">
                    <svg class="h-4 w-4 text-purple shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M11.48 3.499a.562.562 0 0 1 1.04 0l2.125 5.111a.563.563 0 0 0 .475.345l5.518.442c.499.04.701.663.321.988l-4.204 3.602a.563.563 0 0 0-.182.557l1.285 5.385a.562.562 0 0 1-.84.61l-4.725-2.885a.562.562 0 0 0-.586 0L6.982 20.54a.562.562 0 0 1-.84-.61l1.285-5.386a.562.562 0 0 0-.182-.557l-4.204-3.602a.562.562 0 0 1 .321-.988l5.518-.442a.563.563 0 0 0 .475-.345L11.48 3.5Z" />
                    </svg>
                    <h2 class="text-sm font-bold text-ink">Special Noted</h2>
                </div>

                <div class="divide-y divide-slate-100">
                    @foreach ($specialNotes as $sn)
                        <div class="px-4 py-3 flex items-start gap-3 group hover:bg-surface-muted/40 transition-colors" wire:key="sn-{{ $sn->id }}">
                            <span class="mt-1.5 h-1.5 w-1.5 rounded-full bg-purple shrink-0"></span>
                            <textarea
                                rows="2"
                                x-data="{
                                    val: @js($specialNoteContents[$sn->id] ?? $sn->content ?? ''),
                                    init() {
                                        this.$el.style.height = 'auto';
                                        this.$el.style.height = this.$el.scrollHeight + 'px';
                                        this.$el.addEventListener('input', () => {
                                            this.$el.style.height = 'auto';
                                            this.$el.style.height = this.$el.scrollHeight + 'px';
                                        });
                                    }
                                }"
                                x-model="val"
                                @blur="$wire.saveSpecialNote({{ $sn->id }}, val)"
                                class="flex-1 resize-none bg-transparent border-0 outline-none text-sm text-ink placeholder-ink-light leading-snug py-0 focus:ring-0 focus:outline-none w-full"
                                placeholder="Tambahkan special note…"
                                style="overflow:hidden; min-height:40px;"
                            ></textarea>
                            <button type="button"
                                    wire:click="deleteSpecialNote({{ $sn->id }})"
                                    class="opacity-0 group-hover:opacity-100 mt-0.5 h-6 w-6 inline-flex items-center justify-center rounded-full text-ink-light hover:text-red-500 hover:bg-red-50 transition-all shrink-0"
                                    title="Hapus special note">
                                <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                                </svg>
                            </button>
                        </div>
                    @endforeach
                </div>

                <!-- Add Special Note -->
                <div class="px-4 py-3 border-t border-slate-100 bg-surface-muted/40 space-y-2">
                    <textarea
                        wire:model="newSpecialNote"
                        rows="2"
                        placeholder="Tambahkan special note baru…"
                        class="ds-input text-sm w-full resize-none"
                    ></textarea>
                    <button type="button"
                            wire:click="addSpecialNote"
                            class="btn btn--secondary btn--sm">
                        + Tambah Special Note
                    </button>
                </div>
            </div>
        </div>

        <!-- === RIGHT: Git-like History === -->
        <div class="xl:col-span-2 space-y-4">
            <div class="card-surface overflow-hidden">
                <div class="px-4 py-3 border-b border-slate-100 flex items-center justify-between gap-2">
                    <div class="flex items-center gap-2">
                        <svg class="h-4 w-4 text-ink-muted shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6l4 2m6-2a10 10 0 11-20 0 10 10 0 0120 0z" />
                        </svg>
                        <h2 class="text-sm font-bold text-ink">Revision History</h2>
                    </div>
                    <span class="badge badge--neutral text-xs">{{ $histories->count() }} entries</span>
                </div>

                <!-- History Filter -->
                <div class="px-4 py-2 border-b border-slate-100 flex items-center gap-1.5">
                    @foreach (['all' => 'All', 'room' => 'Rooms', 'special_note' => 'Special Notes'] as $val => $label)
                        <button type="button"
                                wire:click="$set('historyFilter', '{{ $val }}')"
                                class="px-3 py-1 rounded-full text-xs font-medium transition-colors
                                    {{ $historyFilter === $val
                                        ? 'bg-accent text-white'
                                        : 'bg-surface-muted text-ink-muted hover:text-ink hover:bg-surface-gray' }}">
                            {{ $label }}
                        </button>
                    @endforeach
                </div>

                <!-- History List -->
                <div class="overflow-y-auto max-h-[560px]">
                    @forelse ($histories as $h)
                        <div class="px-4 py-3 border-b border-slate-100 last:border-0 hover:bg-surface-muted/40 transition-colors" wire:key="history-{{ $h->id }}">
                            <!-- Commit Header -->
                            <div class="flex items-start justify-between gap-2">
                                <div class="min-w-0 flex-1">
                                    <div class="flex items-center gap-1.5 flex-wrap">
                                        <code class="text-[11px] font-mono bg-badge-bg text-accent px-1.5 py-0.5 rounded-md">{{ $h->commit_hash }}</code>
                                        <span class="text-[11px] font-semibold text-ink whitespace-nowrap">{{ $h->target_label }}</span>
                                        @php
                                            $actionColor = match($h->action) {
                                                'added' => 'badge--positive',
                                                'deleted' => 'text-red-500 bg-red-50 border border-red-100',
                                                'reverted' => 'badge--attention',
                                                default => 'badge--neutral',
                                            };
                                        @endphp
                                        <span class="badge {{ $actionColor }} text-[10px] px-1.5 py-0.5">{{ $h->action }}</span>
                                    </div>
                                    <p class="text-[11px] text-ink-muted mt-0.5">
                                        <span class="font-medium text-ink">{{ $h->user_name }}</span>
                                        · {{ $h->created_at?->diffForHumans() }}
                                    </p>
                                </div>

                                <!-- Revert Button (only if has old_value and not a delete) -->
                                @if ($h->old_value !== null && $h->action !== 'deleted')
                                    <button type="button"
                                            wire:click="revertHistory({{ $h->id }})"
                                            class="shrink-0 text-[11px] font-semibold text-accent hover:underline whitespace-nowrap"
                                            title="Revert to this version">
                                        ↩ Revert
                                    </button>
                                @endif
                            </div>

                            <!-- Diff -->
                            @if ($h->old_value !== null || $h->new_value !== null)
                                <div class="mt-2 rounded-lg overflow-hidden text-[11px] font-mono leading-snug border border-slate-100">
                                    @if ($h->old_value !== null && $h->old_value !== '')
                                        <div class="bg-red-50 px-2.5 py-1.5 text-red-700 line-through opacity-75 whitespace-pre-wrap break-words">
                                            {{ Str::limit($h->old_value, 120) }}
                                        </div>
                                    @endif
                                    @if ($h->new_value !== null && $h->new_value !== '')
                                        <div class="bg-green-50 px-2.5 py-1.5 text-green-800 whitespace-pre-wrap break-words">
                                            + {{ Str::limit($h->new_value, 120) }}
                                        </div>
                                    @elseif ($h->new_value === '' || ($h->old_value !== null && $h->new_value === ''))
                                        <div class="bg-surface-muted px-2.5 py-1.5 text-ink-light italic">(cleared)</div>
                                    @endif
                                </div>
                            @endif
                        </div>
                    @empty
                        <div class="px-4 py-10 text-center">
                            <div class="mx-auto w-10 h-10 rounded-full bg-surface-muted flex items-center justify-center text-ink-muted mb-3">
                                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6l4 2m6-2a10 10 0 11-20 0 10 10 0 0120 0z" />
                                </svg>
                            </div>
                            <p class="text-sm text-ink-muted">No revisions yet for this date.</p>
                            <p class="text-xs text-ink-light mt-1">Start typing in a room note to record the first commit.</p>
                        </div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</div>
