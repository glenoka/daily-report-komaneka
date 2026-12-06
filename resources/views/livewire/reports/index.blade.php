<div class="space-y-6">
    <!-- Page Header & Action -->
    <div class="flex flex-col gap-4 border-b border-line pb-6 sm:flex-row sm:items-end sm:justify-between">
        <div>
            <div class="flex flex-wrap items-center gap-2">
                <span class="eyebrow-pill">Reports archive</span>
                <span class="badge badge--neutral">
                    {{ $totalReports }} {{ $totalReports === 1 ? 'report' : 'reports' }} total
                </span>
            </div>
            <h1 class="mt-3 text-2xl sm:text-3xl font-bold tracking-tight text-ink">Daily Reports History</h1>
            <p class="mt-1.5 text-sm text-ink-muted">
                Search, filter, preview, and export operational daily reports across properties.
            </p>
        </div>
        <div class="flex items-center">
            <a href="{{ route('reports.create') }}" class="btn btn--primary">
                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" />
                </svg>
                <span>Create Today's Report</span>
            </a>
        </div>
    </div>

    @if (session()->has('success'))
        <div x-data="{ show: true }"
             x-show="show"
             x-init="setTimeout(() => show = false, 5000)"
             x-transition:enter="transition ease-out duration-200"
             x-transition:enter-start="opacity-0 -translate-y-2"
             x-transition:enter-end="opacity-100 translate-y-0"
             x-transition:leave="transition ease-in duration-150"
             x-transition:leave-start="opacity-100 translate-y-0"
             x-transition:leave-end="opacity-0 -translate-y-2"
             class="card-surface flex items-center justify-between gap-3 bg-surface border-l-4 border-l-green px-4 py-3.5 text-sm text-ink shadow-sm"
             role="status">
            <div class="flex items-center gap-2.5">
                <div class="h-6 w-6 rounded-full bg-green/10 text-green flex items-center justify-center shrink-0">
                    <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                    </svg>
                </div>
                <span class="font-medium text-ink">{{ session('success') }}</span>
            </div>
            <button type="button"
                    @click="show = false"
                    class="text-ink-muted hover:text-ink p-1 rounded-md transition-colors"
                    aria-label="Close notification">
                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>
        </div>
    @endif

    <!-- Metric Badges Bar -->
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
        <div class="card-surface p-5 flex items-center justify-between gap-3">
            <div>
                <p class="text-sm font-medium text-ink-muted">Total filtered</p>
                <p class="stat-value mt-2">{{ $reports->total() }}</p>
            </div>
            <div class="h-10 w-10 rounded-xl bg-badge-bg text-accent flex items-center justify-center shrink-0">
                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                </svg>
            </div>
        </div>

        <div class="card-surface p-5 flex items-center justify-between gap-3">
            <div>
                <p class="text-sm font-medium text-ink-muted">Drafts in progress</p>
                <p class="stat-value mt-2">{{ $draftsCount }}</p>
            </div>
            <div class="h-10 w-10 rounded-xl bg-surface-muted border border-line text-ink-muted flex items-center justify-center shrink-0">
                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                </svg>
            </div>
        </div>

        <div class="card-surface p-5 flex items-center justify-between gap-3">
            <div>
                <p class="text-sm font-medium text-ink-muted">Completed reports</p>
                <p class="stat-value mt-2">{{ $completedCount }}</p>
            </div>
            <div class="h-10 w-10 rounded-xl bg-surface-muted border border-line text-green flex items-center justify-center shrink-0">
                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
            </div>
        </div>
    </div>

    <!-- Filter & Search Toolbar -->
    <div class="card-surface p-4 sm:p-5">
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-12 gap-3.5">
            <!-- Search Keyword -->
            <div class="lg:col-span-4 relative">
                <label for="search" class="block text-xs font-medium text-ink-muted mb-1.5">Search keywords</label>
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-ink-light">
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                        </svg>
                    </div>
                    <input type="text"
                           id="search"
                           wire:model.live.debounce.300ms="search"
                           placeholder="Search date, staff, tasks, notes…"
                           class="ds-input pl-9" />
                </div>
            </div>

            <!-- Date From -->
            <div class="lg:col-span-2">
                <label for="dateFrom" class="block text-xs font-medium text-ink-muted mb-1.5">Date from</label>
                <input type="date"
                       id="dateFrom"
                       wire:model.live="dateFrom"
                       class="ds-input" />
            </div>

            <!-- Date To -->
            <div class="lg:col-span-2">
                <label for="dateTo" class="block text-xs font-medium text-ink-muted mb-1.5">Date to</label>
                <input type="date"
                       id="dateTo"
                       wire:model.live="dateTo"
                       class="ds-input" />
            </div>

            <!-- Status Filter -->
            <div class="lg:col-span-2">
                <label for="statusFilter" class="block text-xs font-medium text-ink-muted mb-1.5">Status</label>
                <select id="statusFilter"
                        wire:model.live="statusFilter"
                        class="ds-input">
                    <option value="all">All statuses</option>
                    <option value="draft">Draft only</option>
                    <option value="completed">Completed only</option>
                </select>
            </div>

            <!-- Hotel Filter (For Admin or Multi-Property) -->
            @if(auth()->user()->isAdmin())
                <div class="lg:col-span-2">
                    <label for="hotelFilter" class="block text-xs font-medium text-ink-muted mb-1.5">Hotel property</label>
                    <select id="hotelFilter"
                            wire:model.live="hotelFilter"
                            class="ds-input">
                        <option value="">All properties</option>
                        @foreach($hotels as $h)
                            <option value="{{ $h->id }}">{{ $h->name }}</option>
                        @endforeach
                    </select>
                </div>
            @endif

            <!-- Reset Filters Button -->
            @if(!empty($search) || !empty($dateFrom) || !empty($dateTo) || $statusFilter !== 'all' || !empty($hotelFilter))
                <div class="sm:col-span-2 lg:col-span-12 flex items-center justify-end pt-1">
                    <button type="button"
                            wire:click="resetFilters"
                            class="btn btn--secondary btn--sm text-purple">
                        <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                        <span>Reset all filters</span>
                    </button>
                </div>
            @endif
        </div>
    </div>

    <!-- Reports Table Card -->
    <div class="card-surface overflow-hidden">
        @if($reports->isNotEmpty())
            <div tabindex="0" role="region" aria-label="Daily reports list" class="table-region">
                <table class="ds-table ds-table--responsive">
                    <thead>
                        <tr>
                            <th scope="col">Report date</th>
                            <th scope="col">Hotel property</th>
                            <th scope="col">Status</th>
                            <th scope="col">Prepared by</th>
                            <th scope="col">Completed date</th>
                            <th scope="col" class="text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($reports as $report)
                            <tr>
                                <td data-label="Report date" class="font-semibold text-ink whitespace-nowrap">
                                    <div>
                                        <span>{{ $report->formatted_date }}</span>
                                        <span class="block text-xs font-normal text-ink-muted">{{ $report->day_name }}</span>
                                    </div>
                                </td>

                                <td data-label="Hotel property" class="text-ink-muted font-medium whitespace-nowrap">
                                    {{ $report->hotel->name }}
                                </td>

                                <td data-label="Status" class="whitespace-nowrap">
                                    <span class="badge {{ $report->isCompleted() ? 'badge--positive' : 'badge--neutral' }}">
                                        <span class="h-1.5 w-1.5 rounded-full {{ $report->isCompleted() ? 'bg-green' : 'bg-ink-light' }}" aria-hidden="true"></span>
                                        {{ ucfirst($report->status) }}
                                    </span>
                                </td>

                                <td data-label="Prepared by" class="text-ink-muted text-xs whitespace-nowrap">
                                    {{ $report->creator?->name ?? 'System' }}
                                </td>

                                <td data-label="Completed date" class="text-ink-muted text-xs whitespace-nowrap tabular-nums">
                                    {{ $report->completed_at ? $report->completed_at->format('d M Y, H:i') : '—' }}
                                </td>

                                <td data-label="" class="text-right whitespace-nowrap">
                                    <div class="inline-flex flex-wrap items-center justify-end gap-1.5">
                                        @if(!$report->isCompleted())
                                            <a href="{{ route('reports.wizard', $report) }}"
                                               class="btn btn--accent btn--sm"
                                               title="Resume editing draft">
                                                Resume
                                            </a>
                                        @endif

                                        <a href="{{ route('reports.preview', $report) }}"
                                           class="btn btn--secondary btn--sm"
                                           title="Consolidated Document Preview">
                                            Preview
                                        </a>

                                        <button type="button"
                                                wire:click="openWhatsAppModal({{ $report->id }})"
                                                class="inline-flex h-8 w-8 items-center justify-center rounded-full border border-line bg-surface text-green-dark transition-colors hover:bg-surface-muted cursor-pointer"
                                                title="WhatsApp Markdown Preview & Copy"
                                                aria-label="WhatsApp Markdown Preview">
                                            <svg class="h-4 w-4" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                                <path d="M12.031 2C6.492 2 2 6.492 2 12.031c0 1.97.57 3.82 1.56 5.39l-1.04 3.81 3.91-1.02c1.51.92 3.28 1.45 5.17 1.45 5.54 0 10.031-4.492 10.031-10.031S17.57 2 12.031 2zm0 18.32c-1.67 0-3.23-.46-4.58-1.27l-.33-.2-2.31.61.62-2.25-.22-.35c-.9-1.42-1.42-3.1-1.42-4.86 0-4.6 3.75-8.35 8.35-8.35s8.35 3.75 8.35 8.35-3.75 8.35-8.35 8.35zm4.58-6.24c-.25-.13-1.48-.73-1.71-.81-.23-.08-.4-.13-.57.13-.17.25-.66.81-.81.98-.15.17-.3.19-.55.06-.25-.13-1.06-.39-2.02-1.24-.75-.67-1.25-1.49-1.4-1.74-.15-.25-.02-.39.11-.51.11-.11.25-.3.38-.45.13-.15.17-.25.25-.42.08-.17.04-.32-.02-.45-.06-.13-.57-1.37-.78-1.87-.21-.5-.41-.43-.57-.44h-.49c-.17 0-.45.06-.68.32-.23.25-.89.87-.89 2.12s.91 2.46 1.04 2.63c.13.17 1.8 2.75 4.36 3.85.61.26 1.09.42 1.46.54.61.2 1.17.17 1.61.1.49-.07 1.48-.61 1.69-1.2.21-.59.21-1.1.15-1.2-.06-.1-.23-.17-.48-.3z"/>
                                            </svg>
                                        </button>

                                        @if($report->isCompleted())
                                            <div class="inline-flex items-center rounded-full border border-line bg-surface overflow-hidden divide-x divide-line"
                                                 role="group"
                                                 aria-label="Download report">
                                                <a href="{{ route('reports.export.pdf', $report) }}"
                                                   class="inline-flex items-center gap-1 px-3 h-8 text-xs font-medium text-ink-muted hover:bg-surface-muted hover:text-ink transition-colors"
                                                   title="Download PDF Document (.pdf)">
                                                    <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75" aria-hidden="true">
                                                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 16V4m0 12-4-4m4 4 4-4M4 17.5v1.25A1.25 1.25 0 0 0 5.25 20h13.5A1.25 1.25 0 0 0 20 18.75V17.5" />
                                                    </svg>
                                                    <span>PDF</span>
                                                </a>
                                                <a href="{{ route('reports.export.docx', $report) }}"
                                                   class="inline-flex items-center gap-1 px-3 h-8 text-xs font-medium text-accent hover:bg-badge-bg transition-colors"
                                                   title="Download Word Document (.docx)">
                                                    <svg class="h-3.5 w-3.5" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                                        <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8l-6-6zm1 7V3.5L18.5 9H15z" />
                                                    </svg>
                                                    <span>Word</span>
                                                </a>
                                            </div>
                                        @endif

                                        @if($report->isDraft() && auth()->user()->can('delete', $report))
                                            <button type="button"
                                                    wire:click="confirmDelete({{ $report->id }})"
                                                    class="inline-flex h-8 w-8 items-center justify-center rounded-full border border-line bg-surface text-ink-muted transition-colors hover:bg-surface-muted hover:text-purple cursor-pointer"
                                                    title="Delete draft"
                                                    aria-label="Delete draft">
                                                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75" aria-hidden="true">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                                </svg>
                                            </button>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <!-- Pagination Bar -->
            <div class="px-4 py-3.5 border-t border-line bg-surface-muted">
                {{ $reports->links() }}
            </div>
        @else
            <!-- Empty State -->
            <div class="text-center py-16 px-4">
                <div class="mx-auto w-12 h-12 rounded-full bg-surface-muted border border-line flex items-center justify-center text-ink-muted mb-3">
                    <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                    </svg>
                </div>
                <h3 class="text-sm font-semibold text-ink">No reports found</h3>
                <p class="text-xs text-ink-muted mt-1 max-w-sm mx-auto">
                    @if(!empty($search) || !empty($dateFrom) || !empty($dateTo) || $statusFilter !== 'all' || !empty($hotelFilter))
                        No daily reports match the current filter criteria. Try clearing or relaxing your filters.
                    @else
                        No operational reports have been created yet. Start by generating today's report.
                    @endif
                </p>
                <div class="mt-5 flex items-center justify-center gap-3">
                    @if(!empty($search) || !empty($dateFrom) || !empty($dateTo) || $statusFilter !== 'all' || !empty($hotelFilter))
                        <button type="button"
                                wire:click="resetFilters"
                                class="btn btn--secondary btn--sm">
                            Clear filters
                        </button>
                    @endif
                    <a href="{{ route('reports.create') }}" class="btn btn--primary btn--sm">
                        Start Today's Report
                    </a>
                </div>
            </div>
        @endif
    </div>

    <!-- WhatsApp Markdown Preview Modal -->
    @if($showWhatsAppModal)
        <div x-data="{
            copied: false,
            copySuccessMessage: '',
            copyWhatsApp() {
                const text = $refs.modalWhatsappText.value;
                if (navigator.clipboard && navigator.clipboard.writeText) {
                    navigator.clipboard.writeText(text).then(() => {
                        this.showCopied();
                    }).catch(() => {
                        this.fallbackCopy(text);
                    });
                } else {
                    this.fallbackCopy(text);
                }
            },
            fallbackCopy(text) {
                const ta = document.createElement('textarea');
                ta.value = text;
                ta.style.position = 'fixed';
                ta.style.opacity = '0';
                document.body.appendChild(ta);
                ta.select();
                try {
                    document.execCommand('copy');
                    this.showCopied();
                } catch (e) {
                    alert('Copying failed. Please manually select the text and copy.');
                }
                document.body.removeChild(ta);
            },
            showCopied() {
                this.copied = true;
                this.copySuccessMessage = 'Report copied to clipboard!';
                setTimeout(() => {
                    this.copied = false;
                    this.copySuccessMessage = '';
                }, 3000);
            }
        }" class="fixed inset-0 z-[var(--z-dropdown)] overflow-y-auto" aria-labelledby="modal-title" role="dialog" aria-modal="true">
            <div class="flex items-center justify-center min-h-screen px-4 py-8">
                <div class="fixed inset-0 bg-dark/50 transition-opacity" wire:click="closeWhatsAppModal"></div>

                <div class="relative z-10 w-full max-w-2xl bg-surface rounded-[var(--radius-lg)] border border-line shadow-md overflow-hidden">
                    <div class="px-6 pt-5 pb-4">
                        <div class="flex items-center justify-between pb-4 border-b border-line gap-3">
                            <div class="flex items-center gap-3">
                                <div class="h-10 w-10 rounded-xl bg-surface-muted border border-line flex items-center justify-center text-green-dark shrink-0">
                                    <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                        <path d="M12.031 2C6.492 2 2 6.492 2 12.031c0 1.97.57 3.82 1.56 5.39l-1.04 3.81 3.91-1.02c1.51.92 3.28 1.45 5.17 1.45 5.54 0 10.031-4.492 10.031-10.031S17.57 2 12.031 2zm0 18.32c-1.67 0-3.23-.46-4.58-1.27l-.33-.2-2.31.61.62-2.25-.22-.35c-.9-1.42-1.42-3.1-1.42-4.86 0-4.6 3.75-8.35 8.35-8.35s8.35 3.75 8.35 8.35-3.75 8.35-8.35 8.35zm4.58-6.24c-.25-.13-1.48-.73-1.71-.81-.23-.08-.4-.13-.57.13-.17.25-.66.81-.81.98-.15.17-.3.19-.55.06-.25-.13-1.06-.39-2.02-1.24-.75-.67-1.25-1.49-1.4-1.74-.15-.25-.02-.39.11-.51.11-.11.25-.3.38-.45.13-.15.17-.25.25-.42.08-.17.04-.32-.02-.45-.06-.13-.57-1.37-.78-1.87-.21-.5-.41-.43-.57-.44h-.49c-.17 0-.45.06-.68.32-.23.25-.89.87-.89 2.12s.91 2.46 1.04 2.63c.13.17 1.8 2.75 4.36 3.85.61.26 1.09.42 1.46.54.61.2 1.17.17 1.61.1.49-.07 1.48-.61 1.69-1.2.21-.59.21-1.1.15-1.2-.06-.1-.23-.17-.48-.3z"/>
                                    </svg>
                                </div>
                                <div>
                                    <h3 class="text-base font-bold text-ink" id="modal-title">
                                        WhatsApp Report / Markdown Preview
                                    </h3>
                                    <p class="text-xs text-ink-muted">
                                        Formatted for direct WhatsApp pasting without header or footer.
                                    </p>
                                </div>
                            </div>
                            <button type="button" wire:click="closeWhatsAppModal" class="inline-flex h-9 w-9 items-center justify-center rounded-full text-ink-muted hover:bg-surface-muted hover:text-ink" aria-label="Close modal">
                                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                                </svg>
                            </button>
                        </div>

                        <div x-show="copySuccessMessage" x-cloak class="mt-3 p-2.5 bg-surface-muted border border-line text-ink text-xs rounded-lg flex items-center gap-2">
                            <svg class="w-4 h-4 text-green shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                            </svg>
                            <span x-text="copySuccessMessage"></span>
                        </div>

                        @include('livewire.partials.whatsapp-direct-send')

                        <div class="mt-4">
                            <textarea x-ref="modalWhatsappText" readonly class="ds-input h-72 font-mono text-xs bg-surface-muted whitespace-pre leading-relaxed select-all">{{ $whatsAppMarkdown }}</textarea>
                        </div>
                    </div>

                    <div class="bg-surface-muted px-6 py-4 flex flex-row-reverse gap-2 border-t border-line">
                        <button type="button"
                                @click="copyWhatsApp"
                                class="btn btn--primary btn--sm">
                            <template x-if="!copied">
                                <span class="inline-flex items-center gap-1.5">
                                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z" />
                                    </svg>
                                    <span>Copy report</span>
                                </span>
                            </template>
                            <template x-if="copied">
                                <span class="inline-flex items-center gap-1.5">
                                    <svg class="w-4 h-4 text-green" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                                    </svg>
                                    <span>Copied</span>
                                </span>
                            </template>
                        </button>
                        <button type="button"
                                wire:click="closeWhatsAppModal"
                                class="btn btn--secondary btn--sm">
                            Close
                        </button>
                    </div>
                </div>
            </div>
        </div>
    @endif

    <!-- Delete Confirmation Modal -->
    @if($showDeleteModal)
        <div style="position:fixed;inset:0;z-index:50;display:flex;align-items:center;justify-content:center;padding:20px;"
             role="dialog" aria-modal="true" aria-labelledby="delete-modal-title">

            {{-- Backdrop --}}
            <div wire:click="cancelDelete"
                 style="position:fixed;inset:0;background:rgba(0,0,0,0.45);"></div>

            {{-- Modal --}}
            <div x-data="{ loading: false }"
                 style="position:relative;z-index:10;width:100%;max-width:300px;background:#fff;border-radius:24px;padding:24px;text-align:center;box-shadow:0 8px 40px rgba(0,0,0,.18);animation:drModalIn .18s ease;">

                {{-- Icon --}}
                <div style="width:36px;height:36px;margin:0 auto 12px;border-radius:50%;background:#fee2e2;display:flex;align-items:center;justify-content:center;color:#ef4444;">
                    <svg style="width:18px;height:18px;" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="12" cy="12" r="9"/>
                        <path d="M12 8v5"/>
                        <path d="M12 16h.01"/>
                    </svg>
                </div>

                {{-- Title --}}
                <h3 id="delete-modal-title" style="font-size:16px;font-weight:600;color:#222;margin:0 0 6px;">
                    Delete report
                </h3>

                {{-- Description --}}
                <p style="font-size:11px;line-height:1.6;color:#6b7280;margin:0 0 20px;">
                    Are you sure you want to delete this report?<br>
                    This action cannot be undone.
                </p>

                {{-- Actions --}}
                <div style="display:flex;gap:8px;">
                    <button type="button"
                            wire:click="cancelDelete"
                            :disabled="loading"
                            style="flex:1;height:34px;border:none;border-radius:5px;font-size:11px;font-weight:500;cursor:pointer;background:#f0f1f2;color:#374151;transition:opacity .2s;"
                            onmouseenter="this.style.opacity='.8'"
                            onmouseleave="this.style.opacity='1'">
                        Cancel
                    </button>

                    <button type="button"
                            :disabled="loading"
                            @click="loading = true; $wire.deleteConfirmed().finally(() => loading = false)"
                            style="flex:1;height:34px;border:none;border-radius:5px;font-size:11px;font-weight:500;cursor:pointer;background:#ef4444;color:#fff;transition:opacity .2s;display:inline-flex;align-items:center;justify-content:center;gap:5px;"
                            onmouseenter="this.style.opacity='.85'"
                            onmouseleave="this.style.opacity='1'">
                        <span x-show="!loading">Delete</span>
                        <span x-show="loading" style="display:inline-flex;align-items:center;gap:4px;">
                            <svg style="width:13px;height:13px;animation:spin 1s linear infinite;" viewBox="0 0 24 24" fill="none">
                                <circle style="opacity:.25" cx="12" cy="12" r="10" stroke="#fff" stroke-width="4"/>
                                <path style="opacity:.75" fill="#fff" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"/>
                            </svg>
                            <span>Deleting…</span>
                        </span>
                    </button>
                </div>
            </div>
        </div>

        <style>
            @keyframes drModalIn {
                from { opacity: 0; transform: translateY(6px) scale(.97); }
                to   { opacity: 1; transform: translateY(0)   scale(1); }
            }
            @keyframes spin { to { transform: rotate(360deg); } }
        </style>
    @endif
</div>
