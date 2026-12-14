<div class="space-y-8">
    <!-- Page Header & Action -->
    <div class="flex flex-col gap-4 border-b border-line pb-6 sm:flex-row sm:items-end sm:justify-between">
        <div class="min-w-0">
            <span class="eyebrow-pill">Workspace overview</span>
            <h1 class="mt-3 text-2xl sm:text-3xl font-bold tracking-tight text-ink">Operations Dashboard</h1>
            <p class="mt-1.5 text-sm text-ink-muted">
                Overview of daily reports for <span class="font-semibold text-ink">{{ auth()->user()->hotel?->name ?? 'Hotel' }}</span>
            </p>
        </div>
        <button wire:click="createTodayReport"
                type="button"
                class="btn btn--primary self-start sm:self-auto">
            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                <path stroke-linecap="round" d="M12 5v14M5 12h14" />
            </svg>
            <span>Create Today's Report</span>
        </button>
    </div>

    @if (session()->has('info'))
        <div class="card-surface flex items-start gap-3 bg-badge-bg px-4 py-3.5 text-sm text-ink" role="status">
            <svg class="mt-0.5 h-4 w-4 shrink-0 text-accent" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 8.25v4.5m0 3h.008M12 3.75a8.25 8.25 0 1 1 0 16.5 8.25 8.25 0 0 1 0-16.5Z" />
            </svg>
            <span>{{ session('info') }}</span>
        </div>
    @endif

    @if (session()->has('error'))
        <div class="card-surface flex items-start gap-3 px-4 py-3.5 text-sm text-ink" role="alert">
            <svg class="mt-0.5 h-4 w-4 shrink-0 text-purple" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 8.25v4.5m0 3h.008M12 3.75a8.25 8.25 0 1 1 0 16.5 8.25 8.25 0 0 1 0-16.5Z" />
            </svg>
            <span>{{ session('error') }}</span>
        </div>
    @endif

    <!-- KPI Summary -->
    <section aria-label="Report summary" class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-3">
        <!-- Reports This Month -->
        <div class="card-surface p-5">
            <div class="flex items-start justify-between gap-3">
                <p class="text-sm font-medium text-ink-muted">Reports this month</p>
                <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-badge-bg text-accent">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M7.5 3.75h6L19 9.25v10A1.25 1.25 0 0 1 17.75 20.5H7.5A1.25 1.25 0 0 1 6.25 19.25V5A1.25 1.25 0 0 1 7.5 3.75Zm5.5 0v5.5h5M9 13.5h6M9 17h4" />
                    </svg>
                </span>
            </div>
            <p class="stat-value mt-4">{{ $totalThisMonth }}</p>
            <p class="mt-1.5 text-xs text-ink-light">Current calendar month</p>
        </div>

        <!-- Drafts In Progress -->
        <div class="card-surface p-5">
            <div class="flex items-start justify-between gap-3">
                <p class="text-sm font-medium text-ink-muted">Drafts in progress</p>
                <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-surface-muted border border-line text-ink-muted">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 4.5a2.12 2.12 0 0 1 3 3L9.75 17.25l-4 1 1-4L16.5 4.5Z" />
                    </svg>
                </span>
            </div>
            <p class="stat-value mt-4">{{ $draftsCount }}</p>
            <p class="mt-1.5 text-xs text-ink-light">Awaiting completion</p>
        </div>

        <!-- Completed Reports -->
        <div class="card-surface p-5 sm:col-span-2 lg:col-span-1">
            <div class="flex items-start justify-between gap-3">
                <p class="text-sm font-medium text-ink-muted">Completed reports</p>
                <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-surface-muted border border-line text-green">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="m5 12.5 4.5 4.5L19 7.5" />
                    </svg>
                </span>
            </div>
            <p class="stat-value mt-4">{{ $completedCount }}</p>
            <p class="mt-1.5 text-xs text-ink-light">All finalized reports</p>
        </div>
    </section>

    <!-- Today's Room Issues -->
    <section class="card-surface overflow-hidden" aria-labelledby="today-issues-heading">
        <div class="flex flex-col gap-3 border-b border-line p-5 sm:flex-row sm:items-center sm:justify-between">
            <div class="flex items-center gap-3">
                <div>
                    <div class="flex items-center gap-2.5">
                        <h2 id="today-issues-heading" class="text-lg font-bold text-ink">Issue</h2>
                        <span class="badge text-xs font-semibold px-2.5 py-0.5 rounded-full"
                              style="{{ $todayIssues->isNotEmpty() ? 'background:#fee2e2;color:#b91c1c;border:1px solid #fca5a5;' : 'background:#f1f5f9;color:#64748b;' }}">
                            {{ $todayIssues->count() }} {{ $todayIssues->count() === 1 ? 'Issue' : 'Issue' }}
                        </span>
                    </div>
                    <p class="mt-0.5 text-xs text-ink-muted">Guest Follow Up issues for today ({{ now()->format('d M Y') }})</p>
                </div>
            </div>
            @if(auth()->user()->canAccessMenu('guest_follow_up'))
                <a href="{{ route('guest-follow-up.index') }}"
                   class="inline-flex items-center gap-1.5 self-start text-sm font-semibold text-accent transition-opacity hover:opacity-80 sm:self-auto">
                    <span>View Guest Follow Up</span>
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="m9 5 7 7-7 7" />
                    </svg>
                </a>
            @endif
        </div>

        @if($todayIssues->isNotEmpty())
            <div class="divide-y divide-line">
                @foreach($todayIssues as $issue)
                    @php
                        $isUrgent = (bool) $issue->flag_danger;
                    @endphp
                    <div class="flex items-center gap-3 px-5 py-3 hover:bg-surface-muted/40 transition-colors">
                        <span class="inline-flex items-center justify-center h-7 min-w-[3.25rem] px-2 rounded-lg text-xs font-bold shrink-0"
                              style="{{ $isUrgent
                                  ? 'background:#fee2e2;color:#b91c1c;border:1px solid #fca5a5;'
                                  : 'background:#fef3c7;color:#b45309;border:1px solid #fcd34d;' }}">
                            {{ $issue->room_number }}
                        </span>

                        <p class="flex-1 min-w-0 truncate text-sm text-ink">
                            @if(trim((string) $issue->note) !== '')
                                {{ $issue->note }}
                            @else
                                <span class="italic text-ink-light">No note recorded</span>
                            @endif
                        </p>

                        <span class="shrink-0 inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-bold uppercase tracking-wide"
                              style="{{ $isUrgent
                                  ? 'background:#fee2e2;color:#b91c1c;border:1px solid #fca5a5;'
                                  : 'background:#fef3c7;color:#b45309;border:1px solid #fcd34d;' }}">
                            {{ $isUrgent ? 'Urgent' : 'Attention' }}
                        </span>
                    </div>
                @endforeach
            </div>
        @else
            <div class="px-5 py-8 text-center text-sm text-ink-muted">
                No issues flagged for today.
            </div>
        @endif
    </section>

    <!-- Recent Reports -->
    <section class="card-surface overflow-hidden" aria-labelledby="recent-reports-heading">
        <div class="flex flex-col gap-3 border-b border-line p-5 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h2 id="recent-reports-heading" class="text-lg font-bold text-ink">Recent reports</h2>
                <p class="mt-0.5 text-xs text-ink-muted">Latest activity across your property</p>
            </div>
            <a href="{{ route('reports.index') }}"
               class="inline-flex items-center gap-1.5 self-start text-sm font-semibold text-accent transition-opacity hover:opacity-80 sm:self-auto">
                <span>View all reports</span>
                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="m9 5 7 7-7 7" />
                </svg>
            </a>
        </div>

        @if(isset($recentReports) && $recentReports->isNotEmpty())
            <div tabindex="0" role="region" aria-labelledby="recent-reports-heading" class="table-region">
                <table class="ds-table ds-table--responsive">
                    <thead>
                        <tr>
                            <th scope="col">Report date</th>
                            <th scope="col">Hotel</th>
                            <th scope="col">Status</th>
                            <th scope="col">Created by</th>
                            <th scope="col" class="text-right">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($recentReports as $rep)
                            <tr>
                                <td data-label="Report date" class="font-semibold text-ink whitespace-nowrap">
                                    <div>
                                        <span>{{ $rep->formatted_date }}</span>
                                        <span class="mt-0.5 block text-xs font-normal text-ink-muted">{{ $rep->day_name }}</span>
                                    </div>
                                </td>
                                <td data-label="Hotel" class="text-ink-muted whitespace-nowrap">
                                    {{ $rep->hotel->name }}
                                </td>
                                <td data-label="Status" class="whitespace-nowrap">
                                    <span class="badge {{ $rep->isCompleted() ? 'badge--positive' : 'badge--neutral' }}">
                                        <span class="h-1.5 w-1.5 rounded-full {{ $rep->isCompleted() ? 'bg-green' : 'bg-ink-light' }}" aria-hidden="true"></span>
                                        {{ ucfirst($rep->status) }}
                                    </span>
                                </td>
                                <td data-label="Created by" class="text-xs text-ink-muted whitespace-nowrap">
                                    {{ $rep->creator?->name ?? 'System' }}
                                </td>
                                <td data-label="" class="text-right whitespace-nowrap">
                                    <div class="inline-flex flex-wrap items-center justify-end gap-1.5">
                                        @if(!$rep->isCompleted())
                                            <a href="{{ route('reports.wizard', $rep) }}"
                                               class="btn btn--secondary btn--sm">
                                                Resume
                                            </a>
                                        @endif

                                        <a href="{{ route('reports.preview', $rep) }}"
                                           class="btn btn--secondary btn--sm"
                                           title="Consolidated Document Preview">
                                            Preview
                                        </a>

                                        <button type="button"
                                                wire:click="openWhatsAppModal({{ $rep->id }})"
                                                class="inline-flex h-8 w-8 items-center justify-center rounded-full border border-line bg-surface text-green-dark transition-colors hover:bg-surface-muted cursor-pointer"
                                                title="WhatsApp Markdown Preview & Copy"
                                                aria-label="WhatsApp Markdown Preview">
                                            <svg class="h-4 w-4" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                                <path d="M12.031 2C6.492 2 2 6.492 2 12.031c0 1.97.57 3.82 1.56 5.39l-1.04 3.81 3.91-1.02c1.51.92 3.28 1.45 5.17 1.45 5.54 0 10.031-4.492 10.031-10.031S17.57 2 12.031 2zm0 18.32c-1.67 0-3.23-.46-4.58-1.27l-.33-.2-2.31.61.62-2.25-.22-.35c-.9-1.42-1.42-3.1-1.42-4.86 0-4.6 3.75-8.35 8.35-8.35s8.35 3.75 8.35 8.35-3.75 8.35-8.35 8.35zm4.58-6.24c-.25-.13-1.48-.73-1.71-.81-.23-.08-.4-.13-.57.13-.17.25-.66.81-.81.98-.15.17-.3.19-.55.06-.25-.13-1.06-.39-2.02-1.24-.75-.67-1.25-1.49-1.4-1.74-.15-.25-.02-.39.11-.51.11-.11.25-.3.38-.45.13-.15.17-.25.25-.42.08-.17.04-.32-.02-.45-.06-.13-.57-1.37-.78-1.87-.21-.5-.41-.43-.57-.44h-.49c-.17 0-.45.06-.68.32-.23.25-.89.87-.89 2.12s.91 2.46 1.04 2.63c.13.17 1.8 2.75 4.36 3.85.61.26 1.09.42 1.46.54.61.2 1.17.17 1.61.1.49-.07 1.48-.61 1.69-1.2.21-.59.21-1.1.15-1.2-.06-.1-.23-.17-.48-.3z"/>
                                            </svg>
                                        </button>

                                        @if($rep->isCompleted())
                                            <div class="inline-flex items-center rounded-full border border-line bg-surface overflow-hidden divide-x divide-line"
                                                 role="group"
                                                 aria-label="Download report">
                                                <a href="{{ route('reports.export.pdf', $rep) }}"
                                                   class="inline-flex items-center gap-1 px-3 h-8 text-xs font-medium text-ink-muted hover:bg-surface-muted hover:text-ink transition-colors"
                                                   title="Download PDF (.pdf)">
                                                    <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75" aria-hidden="true">
                                                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 16V4m0 12-4-4m4 4 4-4M4 17.5v1.25A1.25 1.25 0 0 0 5.25 20h13.5A1.25 1.25 0 0 0 20 18.75V17.5" />
                                                    </svg>
                                                    <span>PDF</span>
                                                </a>
                                                <a href="{{ route('reports.export.docx', $rep) }}"
                                                   class="inline-flex items-center gap-1 px-3 h-8 text-xs font-medium text-accent hover:bg-badge-bg transition-colors"
                                                   title="Download Word (.docx)">
                                                    <svg class="h-3.5 w-3.5" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                                        <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8l-6-6zm1 7V3.5L18.5 9H15z" />
                                                    </svg>
                                                    <span>Word</span>
                                                </a>
                                            </div>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <div class="px-4 py-12 text-center">
                <div class="mx-auto flex h-12 w-12 items-center justify-center rounded-xl bg-surface-muted border border-line text-ink-muted">
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M7.5 3.75h6L19 9.25v10A1.25 1.25 0 0 1 17.75 20.5H7.5A1.25 1.25 0 0 1 6.25 19.25V5A1.25 1.25 0 0 1 7.5 3.75Zm5.5 0v5.5h5M9 13.5h6M9 17h4" />
                    </svg>
                </div>
                <p class="mt-3 text-sm font-semibold text-ink">No reports generated yet</p>
                <p class="mx-auto mt-1 max-w-sm text-xs text-ink-muted">
                    Begin by creating today's report. The multi-tab wizard will guide you through all operational sections.
                </p>
                <button wire:click="createTodayReport"
                        type="button"
                        class="btn btn--secondary btn--sm mt-5">
                    Start Today's Report
                </button>
            </div>
        @endif
    </section>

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
        }" class="fixed inset-0 z-[var(--z-dropdown)] overflow-y-auto" aria-labelledby="dashboard-wa-modal-title" role="dialog" aria-modal="true">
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
                                    <h3 class="text-base font-bold text-ink" id="dashboard-wa-modal-title">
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
</div>
