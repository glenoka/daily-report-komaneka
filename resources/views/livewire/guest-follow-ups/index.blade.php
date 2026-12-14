<div
    x-data="{
        get modal() { return Alpine.store('historyModal'); }
    }"
    class="w-full pb-16 space-y-6"
>

    {{-- ── History Modal Overlay (Git-like, 10 perubahan terakhir) ── --}}
    <div
        x-data
        x-show="Alpine.store('historyModal').open"
        x-transition:enter="transition ease-out duration-200"
        x-transition:enter-start="opacity-0"
        x-transition:enter-end="opacity-100"
        x-transition:leave="transition ease-in duration-150"
        x-transition:leave-start="opacity-100"
        x-transition:leave-end="opacity-0"
        @keydown.escape.window="Alpine.store('historyModal').close()"
        class="fixed inset-0 z-50 flex items-center justify-center p-4"
        style="display:none; background: rgba(0,0,0,0.45);"
    >
        <div
            x-show="Alpine.store('historyModal').open"
            x-transition:enter="transition ease-out duration-200"
            x-transition:enter-start="opacity-0 scale-95 translate-y-2"
            x-transition:enter-end="opacity-100 scale-100 translate-y-0"
            x-transition:leave="transition ease-in duration-150"
            x-transition:leave-start="opacity-100 scale-100"
            x-transition:leave-end="opacity-0 scale-95"
            @click.stop
            class="bg-white rounded-2xl shadow-2xl w-full max-w-lg flex flex-col overflow-hidden"
            style="max-height: 80vh;"
        >
            {{-- Modal Header --}}
            <div class="px-5 py-4 border-b border-slate-100 flex items-center justify-between shrink-0">
                <div class="flex items-center gap-2">
                    <svg class="h-4 w-4 text-ink-muted" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6l4 2m6-2a10 10 0 11-20 0 10 10 0 0120 0z"/>
                    </svg>
                    <span class="text-sm font-bold text-ink" x-text="'History – Room ' + Alpine.store('historyModal').roomNumber"></span>
                    <span class="text-xs text-ink-muted ml-1">(10 perubahan terakhir)</span>
                </div>
                <button type="button"
                    @click="Alpine.store('historyModal').close()"
                    class="h-7 w-7 inline-flex items-center justify-center rounded-full text-ink-light hover:text-ink hover:bg-surface-muted transition-colors">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>

            {{-- Modal Body --}}
            <div class="overflow-y-auto flex-1">
                <template x-if="Alpine.store('historyModal').loading">
                    <div class="flex items-center justify-center py-12 gap-2 text-ink-muted text-sm">
                        <svg class="animate-spin h-4 w-4" fill="none" viewBox="0 0 24 24">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8z"></path>
                        </svg>
                        Memuat riwayat…
                    </div>
                </template>

                <template x-if="!Alpine.store('historyModal').loading && Alpine.store('historyModal').histories.length === 0">
                    <div class="py-12 text-center">
                        <div class="mx-auto w-10 h-10 rounded-full bg-surface-muted flex items-center justify-center text-ink-muted mb-3">
                            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6l4 2m6-2a10 10 0 11-20 0 10 10 0 0120 0z"/>
                            </svg>
                        </div>
                        <p class="text-sm text-ink-muted">Belum ada riwayat untuk room ini.</p>
                    </div>
                </template>

                <template x-if="!Alpine.store('historyModal').loading && Alpine.store('historyModal').histories.length > 0">
                    <div class="divide-y divide-slate-100">
                        <template x-for="h in Alpine.store('historyModal').histories" :key="h.id">
                            <div class="px-5 py-3.5 hover:bg-surface-muted/40 transition-colors">
                                {{-- Commit Header (Git-like) --}}
                                <div class="flex items-start justify-between gap-2">
                                    <div class="min-w-0 flex-1">
                                        <div class="flex items-center gap-1.5 flex-wrap">
                                            <code class="text-[11px] font-mono bg-badge-bg text-accent px-1.5 py-0.5 rounded-md" x-text="h.commit_hash"></code>
                                            <span class="text-[11px] font-semibold text-ink whitespace-nowrap" x-text="h.target_label"></span>
                                            <span
                                                class="badge text-[10px] px-1.5 py-0.5"
                                                :class="{
                                                    'badge--positive': h.action === 'added',
                                                    'text-red-500 bg-red-50 border border-red-100': h.action === 'deleted',
                                                    'badge--attention': h.action === 'reverted',
                                                    'badge--neutral': !['added','deleted','reverted'].includes(h.action)
                                                }"
                                                x-text="h.action"
                                            ></span>
                                        </div>
                                        <p class="text-[11px] text-ink-muted mt-0.5">
                                            <span class="font-medium text-ink" x-text="h.user_name"></span>
                                            · <span x-text="h.created_at"></span>
                                        </p>
                                    </div>

                                    {{-- Revert Button --}}
                                    <template x-if="h.can_revert">
                                        <button
                                            type="button"
                                            @click="await $wire.revertHistory(h.id); Alpine.store('historyModal').close();"
                                            class="shrink-0 text-[11px] font-semibold text-accent hover:underline whitespace-nowrap cursor-pointer"
                                            title="Revert to this version"
                                        >↩ Revert</button>
                                    </template>
                                </div>

                                {{-- Diff (Git-like) --}}
                                <template x-if="h.old_value !== null || h.new_value !== null">
                                    <div class="mt-2 rounded-lg overflow-hidden text-[11px] font-mono leading-snug border border-slate-100">
                                        <template x-if="h.old_value !== null && h.old_value !== ''">
                                            <div class="bg-red-50 px-2.5 py-1.5 text-red-700 line-through opacity-75 whitespace-pre-wrap break-words" x-text="h.old_value"></div>
                                        </template>
                                        <template x-if="h.new_value !== null && h.new_value !== ''">
                                            <div class="bg-green-50 px-2.5 py-1.5 text-green-800 whitespace-pre-wrap break-words" x-text="'+ ' + h.new_value"></div>
                                        </template>
                                        <template x-if="h.new_value === '' && h.old_value !== null">
                                            <div class="bg-surface-muted px-2.5 py-1.5 text-ink-light italic">(cleared)</div>
                                        </template>
                                    </div>
                                </template>
                            </div>
                        </template>
                    </div>
                </template>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('alpine:init', () => {
            Alpine.store('historyModal', {
                open: false,
                loading: false,
                roomNumber: '',
                histories: [],
                close() {
                    this.open = false;
                    this.histories = [];
                    this.roomNumber = '';
                }
            });

            Alpine.store('copyModal', {
                open: false,
                loading: false,
            });
        });
    </script>

    {{-- ── Copy from Yesterday Modal ── --}}
    <div
        x-data
        x-show="Alpine.store('copyModal').open"
        x-transition:enter="transition ease-out duration-200"
        x-transition:enter-start="opacity-0"
        x-transition:enter-end="opacity-100"
        x-transition:leave="transition ease-in duration-150"
        x-transition:leave-start="opacity-100"
        x-transition:leave-end="opacity-0"
        @keydown.escape.window="Alpine.store('copyModal').open = false"
        class="fixed inset-0 z-50 flex items-center justify-center p-4"
        style="display:none; background: rgba(0,0,0,0.45);"
    >
        <div
            x-show="Alpine.store('copyModal').open"
            x-transition:enter="transition ease-out duration-200"
            x-transition:enter-start="opacity-0 scale-95 translate-y-2"
            x-transition:enter-end="opacity-100 scale-100 translate-y-0"
            x-transition:leave="transition ease-in duration-150"
            x-transition:leave-start="opacity-100 scale-100"
            x-transition:leave-end="opacity-0 scale-95"
            @click.stop
            class="bg-white rounded-2xl shadow-2xl w-full max-w-sm overflow-hidden"
        >
            {{-- Modal Header --}}
            <div class="px-5 py-4 border-b border-slate-100">
                <div class="flex items-center gap-2">
                    <svg class="h-5 w-5 text-ink-muted" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z" />
                    </svg>
                    <span class="text-sm font-bold text-ink">Copy from Yesterday</span>
                </div>
                <p class="mt-1.5 text-xs text-ink-muted">Pilih cara menyalin data dari hari sebelumnya:</p>
            </div>

            {{-- Modal Body --}}
            <div class="px-5 py-4 space-y-2.5">
                {{-- Fill Empty (default / highlighted) --}}
                <button
                    type="button"
                    @click="Alpine.store('copyModal').loading = true; $wire.copyFromPreviousDay('fill_empty').then(() => { Alpine.store('copyModal').open = false; Alpine.store('copyModal').loading = false; })"
                    :disabled="Alpine.store('copyModal').loading"
                    class="w-full flex items-center gap-3 px-4 py-3 rounded-xl border-2 border-accent bg-accent/5 hover:bg-accent/15 hover:shadow-md hover:scale-[1.01] focus:outline-none focus:ring-2 focus:ring-accent/40 cursor-pointer transition-all duration-150 text-left"
                >
                    <div class="shrink-0 h-8 w-8 rounded-lg bg-accent/10 flex items-center justify-center">
                        <svg class="h-4 w-4 text-accent" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                        </svg>
                    </div>
                    <div>
                        <div class="text-sm font-semibold text-ink">Fill Empty</div>
                        <div class="text-xs text-ink-muted">Hanya isi yang masih kosong, data yang sudah ada tetap aman.</div>
                    </div>
                    <span class="ml-auto shrink-0 text-[10px] font-bold text-accent bg-accent/10 px-2 py-0.5 rounded-full uppercase">Default</span>
                </button>

                {{-- Overwrite --}}
                <button
                    type="button"
                    @click="Alpine.store('copyModal').loading = true; $wire.copyFromPreviousDay('overwrite').then(() => { Alpine.store('copyModal').open = false; Alpine.store('copyModal').loading = false; })"
                    :disabled="Alpine.store('copyModal').loading"
                    class="w-full flex items-center gap-3 px-4 py-3 rounded-xl border border-slate-200 hover:border-red-400 hover:bg-red-50 hover:shadow-md hover:scale-[1.01] focus:outline-none focus:ring-2 focus:ring-red-300 cursor-pointer transition-all duration-150 text-left"
                >
                    <div class="shrink-0 h-8 w-8 rounded-lg bg-red-50 flex items-center justify-center">
                        <svg class="h-4 w-4 text-red-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M16.023 9.348h4.992v-.001M2.985 19.644v-4.992m0 0h4.992m-4.993 0 3.181 3.183a8.25 8.25 0 0 0 13.803-3.7M4.031 9.865a8.25 8.25 0 0 1 13.803-3.7l3.181 3.182" />
                        </svg>
                    </div>
                    <div>
                        <div class="text-sm font-semibold text-ink">Overwrite</div>
                        <div class="text-xs text-ink-muted">Timpa semua data hari ini dengan data kemarin.</div>
                    </div>
                </button>
            </div>

            {{-- Modal Footer --}}
            <div class="px-5 py-3 border-t border-slate-100 bg-surface-muted/40 flex justify-end">
                <button
                    type="button"
                    @click="Alpine.store('copyModal').open = false"
                    :disabled="Alpine.store('copyModal').loading"
                    class="btn btn--secondary btn--sm"
                >Cancel</button>
            </div>
        </div>
    </div>

    <!-- Flash Messages -->
    @if (session()->has('error'))
        <div class="card-surface p-4 border-l-4 border-l-red-500 flex items-center gap-3">
            <span class="text-sm font-medium text-red-600">{{ session('error') }}</span>
        </div>
    @endif

    <!-- Page Header -->
    <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 pb-6 border-b border-line">
        <div>
            <span class="eyebrow-pill">Guest Relations</span>
            <h1 class="mt-3 text-2xl sm:text-3xl font-bold tracking-tight text-ink">Guest Follow Up</h1>
            <p class="mt-1.5 text-sm text-ink-muted">
                Catatan tamu per kamar. Setiap perubahan tersimpan otomatis.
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
                    @click="Alpine.store('copyModal').open = true"
                    class="btn btn--secondary btn--sm">
                <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z" />
                </svg>
                <span>Copy from Yesterday</span>
            </button>

            <!-- Export PDF -->
            <a href="{{ route('guest-follow-ups.export.pdf', ['guestFollowUp' => $sheet->id]) }}"
               target="_blank"
               class="btn btn--secondary btn--sm">
                <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                </svg>
                <span>Export PDF</span>
            </a>
        </div>
    </div>

    <!-- Date Header & Search -->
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

    <!-- Stats Bar -->
    <div class="flex items-center gap-2 text-xs flex-wrap">
        <span class="badge badge--accent">{{ $filledCount }} filled</span>
        <span class="badge badge--neutral">{{ $entries->count() }} rooms</span>
        @if(($warningCount ?? 0) > 0)
            <span class="badge" style="background:#fef3c7;color:#b45309;border:1px solid #fcd34d;">⚠ {{ $warningCount }} Attention</span>
        @endif
        @if(($dangerCount ?? 0) > 0)
            <span class="badge" style="background:#fee2e2;color:#b91c1c;border:1px solid #fca5a5;">● {{ $dangerCount }} Urgent</span>
        @endif
    </div>

    <!-- Room Table -->
    <div class="card-surface overflow-hidden">
        <div class="px-4 py-3 border-b border-slate-100 flex flex-wrap items-center justify-between gap-2">
            <h2 class="text-sm font-bold text-ink">Room Notes</h2>
            <div
                x-data="{
                    seconds: Number(localStorage.getItem('gfu_autosave_seconds') || 5),
                    update(val) {
                        const sec = Math.min(60, Math.max(1, Number(val) || 5));
                        this.seconds = sec;
                        localStorage.setItem('gfu_autosave_seconds', String(sec));
                        window.__gfuAutoSaveMs = sec * 1000;
                    }
                }"
                x-init="update(seconds)"
                class="flex items-center gap-2 text-xs text-ink-muted"
            >
                <label for="gfuAutosaveSelect" class="font-medium">Autosave:</label>
                <select
                    id="gfuAutosaveSelect"
                    x-model="seconds"
                    @change="update($event.target.value)"
                    class="ds-input h-7 py-0 px-2 text-xs w-auto"
                    aria-label="Autosave delay"
                >
                    <option value="2">2 detik</option>
                    <option value="5">5 detik</option>
                    <option value="10">10 detik</option>
                    <option value="15">15 detik</option>
                    <option value="30">30 detik</option>
                </select>
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-surface-muted/60 text-[11px] font-semibold uppercase tracking-wider text-ink-muted border-b border-slate-100">
                        <th class="px-4 py-3" style="width:110px;">No. Kamar</th>
                        <th class="px-4 py-3">Note / Catatan</th>
                        <th class="px-3 py-3 text-center" style="width:64px;">Flag</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($entries as $entry)
                        @php
                            $hasNote   = trim((string)($roomNotes[$entry->id] ?? $entry->note)) !== '';
                            $isWarning = (bool)($roomWarnings[$entry->id] ?? false);
                            $isDanger  = (bool)($roomDangers[$entry->id]  ?? false);
                            $isShowing = (bool)($roomShowings[$entry->id] ?? false);
                        @endphp
                        <tr class="hover:bg-surface-muted/40 transition-colors"
                            wire:key="entry-{{ $entry->id }}"
                            x-data="{
                                warn: {{ $isWarning ? 'true' : 'false' }},
                                danger: {{ $isDanger ? 'true' : 'false' }},
                                showing: {{ $isShowing ? 'true' : 'false' }},
                                flagMenuOpen: false,
                                async toggleWarn() {
                                    this.warn = !this.warn;
                                    if (this.warn) { this.danger = false; this.showing = false; }
                                    await $wire.toggleFlag({{ $entry->id }}, 'warning');
                                },
                                async toggleDanger() {
                                    this.danger = !this.danger;
                                    if (this.danger) { this.warn = false; this.showing = false; }
                                    await $wire.toggleFlag({{ $entry->id }}, 'danger');
                                },
                                async toggleShowing() {
                                    this.showing = !this.showing;
                                    if (this.showing) { this.warn = false; this.danger = false; }
                                    await $wire.toggleShowingRoom({{ $entry->id }});
                                },
                                async openHistory() {
                                    const store = Alpine.store('historyModal');
                                    store.roomNumber = '{{ $entry->room_number }}';
                                    store.loading    = true;
                                    store.open       = true;
                                    store.histories  = [];
                                    await $wire.loadRoomHistory({{ $entry->id }});
                                    store.histories  = $wire.activeRoomHistory;
                                    store.loading    = false;
                                }
                            }"
                        >
                            {{-- Room Number (colored by flag) + History Icon --}}
                            <td class="px-4 py-2.5 whitespace-nowrap">
                                <div class="flex items-center gap-1.5 flex-nowrap">
                                    <span
                                        class="inline-flex items-center justify-center h-7 w-14 rounded-lg text-xs font-bold transition-colors shrink-0 {{ $hasNote ? 'bg-badge-bg text-accent' : 'bg-surface-muted text-ink-light' }}"
                                        :style="danger
                                            ? 'background:#fee2e2;color:#b91c1c;box-shadow:inset 0 0 0 1px #fca5a5;'
                                            : (warn
                                                ? 'background:#fef3c7;color:#b45309;box-shadow:inset 0 0 0 1px #fcd34d;'
                                                : (showing
                                                    ? 'background:#e0e7ff;color:#3730a3;box-shadow:inset 0 0 0 1px #a5b4fc;'
                                                    : ''))"
                                    >
                                        {{ $entry->room_number }}
                                    </span>

                                    {{-- History icon button --}}
                                    <button
                                        type="button"
                                        @click="openHistory()"
                                        class="h-5 w-5 inline-flex items-center justify-center rounded text-ink-light hover:text-accent hover:bg-badge-bg transition-colors shrink-0"
                                        title="Lihat riwayat room {{ $entry->room_number }}"
                                    >
                                        <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6l4 2m6-2a10 10 0 11-20 0 10 10 0 0120 0z"/>
                                        </svg>
                                    </button>
                                </div>
                            </td>

                            {{-- Note Column – single line, expandable --}}
                            <td class="px-4 py-2">
                                <div
                                    x-data="{
                                        val: @js($roomNotes[$entry->id] ?? $entry->note ?? ''),
                                        expanded: false,
                                        get isLong() { return this.val && this.val.length > 60; },
                                        timer: null,
                                        init() {
                                            this.$watch('$wire.roomNotes[{{ $entry->id }}]', (v) => {
                                                if (v !== undefined && v !== this.val) {
                                                    this.val = v;
                                                }
                                            });
                                        },
                                        onInput() {
                                            clearTimeout(this.timer);
                                            this.timer = setTimeout(() => $wire.saveRoomNote({{ $entry->id }}, this.val), window.__gfuAutoSaveMs || 5000);
                                        }
                                    }"
                                    class="flex items-start gap-1"
                                >
                                    <span x-show="showing" x-cloak
                                          class="shrink-0 mt-1 text-[9px] font-bold uppercase tracking-wide px-1.5 py-0.5 rounded-full"
                                          style="background:#e0e7ff;color:#3730a3;border:1px solid #a5b4fc;">Showing</span>

                                    <textarea
                                        wire:key="ta-{{ $entry->id }}"
                                        x-model="val"
                                        @input="onInput()"
                                        @blur="clearTimeout(timer); $wire.saveRoomNote({{ $entry->id }}, val)"
                                        :rows="expanded ? 3 : 1"
                                        :style="expanded
                                            ? 'overflow:auto; resize:vertical;'
                                            : 'overflow:hidden; resize:none; white-space:nowrap;'"
                                        class="flex-1 bg-transparent border-0 outline-none text-sm text-ink placeholder-ink-light leading-snug py-1 focus:ring-0 focus:outline-none"
                                        placeholder="Tambahkan catatan…"
                                        style="min-height:28px; max-height:120px;"
                                    ></textarea>

                                    <button
                                        x-show="isLong"
                                        type="button"
                                        @click="expanded = !expanded"
                                        :title="expanded ? 'Collapse' : 'Expand'"
                                        class="mt-1 shrink-0 h-5 w-5 inline-flex items-center justify-center rounded text-ink-light hover:text-ink hover:bg-surface-muted transition-colors"
                                        style="display:none;"
                                    >
                                        <svg x-show="!expanded" class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/></svg>
                                        <svg x-show="expanded" class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M5 15l7-7 7 7"/></svg>
                                    </button>
                                </div>
                            </td>

                            {{-- Flag Column – single ⋮ button opening a dropdown (Showing / Attention / Urgent) --}}
                            <td class="px-3 py-2.5 whitespace-nowrap relative">
                                <div class="flex items-center justify-center">
                                    <button
                                        type="button"
                                        @click="flagMenuOpen = !flagMenuOpen"
                                        :aria-expanded="flagMenuOpen"
                                        aria-haspopup="true"
                                        :title="danger ? 'Urgent aktif' : (warn ? 'Attention aktif' : (showing ? 'Showing room aktif' : 'Flag kamar'))"
                                        :style="danger ? 'color:#dc2626;' : (warn ? 'color:#d97706;' : (showing ? 'color:#4f46e5;' : 'color:#9ca3af;'))"
                                        class="h-7 w-7 inline-flex items-center justify-center rounded-lg transition-colors hover:bg-surface-muted cursor-pointer"
                                    >
                                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                                            <circle cx="12" cy="5" r="1.8"/>
                                            <circle cx="12" cy="12" r="1.8"/>
                                            <circle cx="12" cy="19" r="1.8"/>
                                        </svg>
                                    </button>

                                    <div x-show="flagMenuOpen" x-cloak
                                         x-transition:enter="transition ease-out duration-100"
                                         x-transition:enter-start="opacity-0 scale-95"
                                         x-transition:enter-end="opacity-100 scale-100"
                                         x-transition:leave="transition ease-in duration-75"
                                         x-transition:leave-start="opacity-100 scale-100"
                                         x-transition:leave-end="opacity-0 scale-95"
                                         @click.outside="flagMenuOpen = false"
                                         class="absolute right-0 top-full mt-1 z-50 w-44 rounded-xl border border-line bg-surface shadow-lg p-1.5 space-y-0.5">
                                        <button
                                            type="button"
                                            @click="toggleShowing(); flagMenuOpen = false"
                                            class="flex w-full items-center gap-2 px-2.5 py-2 rounded-lg text-xs font-medium transition-colors cursor-pointer"
                                            :class="showing ? 'bg-[#e0e7ff] text-[#3730a3] font-semibold' : 'text-ink-muted hover:bg-surface-muted'"
                                        >
                                            <svg class="h-4 w-4 shrink-0" viewBox="0 0 24 24" stroke="currentColor" fill="none" stroke-width="2" aria-hidden="true">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7-10-7-10-7Z"/>
                                                <circle cx="12" cy="12" r="3"/>
                                            </svg>
                                            <span>Showing</span>
                                            <svg x-show="showing" class="h-3.5 w-3.5 ml-auto shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                                        </button>

                                        <button
                                            type="button"
                                            @click="toggleWarn(); flagMenuOpen = false"
                                            class="flex w-full items-center gap-2 px-2.5 py-2 rounded-lg text-xs font-medium transition-colors cursor-pointer"
                                            :class="warn ? 'bg-[#fef3c7] text-[#b45309] font-semibold' : 'text-ink-muted hover:bg-surface-muted'"
                                        >
                                            <svg class="h-4 w-4 shrink-0" viewBox="0 0 24 24" stroke="currentColor" fill="none" stroke-width="2" aria-hidden="true">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126zM12 15.75h.007v.008H12v-.008z"/>
                                            </svg>
                                            <span>Attention</span>
                                            <svg x-show="warn" class="h-3.5 w-3.5 ml-auto shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                                        </button>

                                        <button
                                            type="button"
                                            @click="toggleDanger(); flagMenuOpen = false"
                                            class="flex w-full items-center gap-2 px-2.5 py-2 rounded-lg text-xs font-medium transition-colors cursor-pointer"
                                            :class="danger ? 'bg-[#fee2e2] text-[#b91c1c] font-semibold' : 'text-ink-muted hover:bg-surface-muted'"
                                        >
                                            <svg class="h-4 w-4 shrink-0" viewBox="0 0 24 24" stroke="currentColor" fill="none" stroke-width="2" aria-hidden="true">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-.75a9 9 0 11-18 0 9 9 0 0118 0zm-9 3.75h.008v.008H12v-.008z"/>
                                            </svg>
                                            <span>Urgent</span>
                                            <svg x-show="danger" class="h-3.5 w-3.5 ml-auto shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                                        </button>
                                    </div>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="3" class="px-4 py-10 text-center text-sm text-ink-muted">
                                No rooms found for this filter.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Special Notes Section (Table Layout, 5 default rows) -->
    <div class="card-surface overflow-hidden">
        <div class="px-4 py-3 border-b border-slate-100 flex items-center gap-2">
            <svg class="h-4 w-4 text-purple shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M11.48 3.499a.562.562 0 0 1 1.04 0l2.125 5.111a.563.563 0 0 0 .475.345l5.518.442c.499.04.701.663.321.988l-4.204 3.602a.563.563 0 0 0-.182.557l1.285 5.385a.562.562 0 0 1-.84.61l-4.725-2.885a.562.562 0 0 0-.586 0L6.982 20.54a.562.562 0 0 1-.84-.61l1.285-5.386a.562.562 0 0 0-.182-.557l-4.204-3.602a.562.562 0 0 1 .321-.988l5.518-.442a.563.563 0 0 0 .475-.345L11.48 3.5Z" />
            </svg>
            <h2 class="text-sm font-bold text-ink">Special Noted</h2>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-surface-muted/60 text-[11px] font-semibold uppercase tracking-wider text-ink-muted border-b border-slate-100">
                        <th class="px-4 py-3" style="width:76px;">No.</th>
                        <th class="px-4 py-3">Special Note / Catatan Khusus</th>
                        <th class="px-3 py-3 text-center" style="width:48px;"></th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @foreach ($specialNotes as $idx => $sn)
                        @php
                            $hasSnContent = trim((string)($specialNoteContents[$sn->id] ?? $sn->content ?? '')) !== '';
                        @endphp
                        <tr class="group hover:bg-surface-muted/40 transition-colors" wire:key="sn-{{ $sn->id }}">
                            <td class="px-4 py-2.5 whitespace-nowrap">
                                <span class="inline-flex items-center justify-center h-7 w-10 rounded-lg text-xs font-bold
                                    {{ $hasSnContent ? 'bg-purple/10 text-purple' : 'bg-surface-muted text-ink-light' }}">
                                    {{ $idx + 1 }}
                                </span>
                            </td>
                            <td class="px-4 py-2">
                                <div
                                    x-data="{
                                        val: @js($specialNoteContents[$sn->id] ?? $sn->content ?? ''),
                                        expanded: false,
                                        get isLong() { return this.val && this.val.length > 60; },
                                        timer: null,
                                        init() {
                                            this.$watch('$wire.specialNoteContents[{{ $sn->id }}]', (v) => {
                                                if (v !== undefined && v !== this.val) {
                                                    this.val = v;
                                                }
                                            });
                                        },
                                        onInput() {
                                            clearTimeout(this.timer);
                                            this.timer = setTimeout(() => $wire.saveSpecialNote({{ $sn->id }}, this.val), window.__gfuAutoSaveMs || 5000);
                                        }
                                    }"
                                    class="flex items-start gap-1"
                                >
                                    <textarea
                                        wire:key="sn-ta-{{ $sn->id }}"
                                        x-model="val"
                                        @input="onInput()"
                                        @blur="clearTimeout(timer); $wire.saveSpecialNote({{ $sn->id }}, val)"
                                        :rows="expanded ? 3 : 1"
                                        :style="expanded
                                            ? 'overflow:auto; resize:vertical;'
                                            : 'overflow:hidden; resize:none; white-space:nowrap;'"
                                        class="flex-1 bg-transparent border-0 outline-none text-sm text-ink placeholder-ink-light leading-snug py-1 focus:ring-0 focus:outline-none"
                                        placeholder="Tambahkan special note…"
                                        style="min-height:28px; max-height:120px;"
                                    ></textarea>

                                    <button
                                        x-show="isLong"
                                        type="button"
                                        @click="expanded = !expanded"
                                        :title="expanded ? 'Collapse' : 'Expand'"
                                        class="mt-1 shrink-0 h-5 w-5 inline-flex items-center justify-center rounded text-ink-light hover:text-ink hover:bg-surface-muted transition-colors"
                                        style="display:none;"
                                    >
                                        <svg x-show="!expanded" class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/></svg>
                                        <svg x-show="expanded" class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M5 15l7-7 7 7"/></svg>
                                    </button>
                                </div>
                            </td>
                            <td class="px-3 py-2.5 text-center">
                                <button type="button"
                                        wire:click="deleteSpecialNote({{ $sn->id }})"
                                        class="opacity-0 group-hover:opacity-100 h-6 w-6 inline-flex items-center justify-center rounded-full text-ink-light hover:text-red-500 hover:bg-red-50 transition-all"
                                        title="Hapus special note">
                                    <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                                    </svg>
                                </button>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <!-- Add Special Note -->
        <div class="px-4 py-3 border-t border-slate-100 bg-surface-muted/40">
            <button type="button"
                    wire:click="addSpecialNote"
                    class="btn btn--secondary btn--sm">
                + Tambah Special Note
            </button>
        </div>
    </div>
</div>
