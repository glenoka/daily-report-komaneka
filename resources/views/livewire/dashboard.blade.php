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
                            {{ $isUrgent ? 'Urgent' : 'Warning' }}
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
                                        <a href="{{ route('reports.wizard', $rep) }}"
                                           class="btn btn--secondary btn--sm">
                                            {{ $rep->isCompleted() ? 'View' : 'Resume' }}
                                        </a>
                                        <a href="{{ route('reports.preview', $rep) }}"
                                           class="btn btn--secondary btn--sm"
                                           title="Consolidated Document Preview">
                                            Preview
                                        </a>
                                        @if($rep->isCompleted())
                                            <a href="{{ route('reports.export.docx', $rep) }}"
                                               class="inline-flex h-9 w-9 items-center justify-center rounded-full border border-line bg-surface text-ink-muted transition-colors hover:bg-surface-muted hover:text-accent"
                                               title="Download Word (.docx)"
                                               aria-label="Download Word document">
                                                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75" aria-hidden="true">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M7.5 3.75h6L19 9.25v10A1.25 1.25 0 0 1 17.75 20.5H7.5A1.25 1.25 0 0 1 6.25 19.25V5A1.25 1.25 0 0 1 7.5 3.75Zm5.5 0v5.5h5M9 13.5h6M9 17h4" />
                                                </svg>
                                            </a>
                                            <a href="{{ route('reports.export.pdf', $rep) }}"
                                               class="inline-flex h-9 w-9 items-center justify-center rounded-full border border-line bg-surface text-ink-muted transition-colors hover:bg-surface-muted hover:text-accent"
                                               title="Download PDF (.pdf)"
                                               aria-label="Download PDF document">
                                                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75" aria-hidden="true">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 16V4m0 12-4-4m4 4 4-4M4 17.5v1.25A1.25 1.25 0 0 0 5.25 20h13.5A1.25 1.25 0 0 0 20 18.75V17.5" />
                                                </svg>
                                            </a>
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
</div>
