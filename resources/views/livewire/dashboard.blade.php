<div class="space-y-6">
    <!-- Page Header & Action -->
    <div class="flex flex-col gap-4 border-b border-line pb-5 sm:flex-row sm:items-end sm:justify-between">
        <div class="min-w-0">
            <p class="text-micro font-medium uppercase tracking-wider text-ink-muted">Workspace overview</p>
            <h1 class="mt-1 text-2xl font-semibold tracking-tight text-ink sm:text-kpi">Operations Dashboard</h1>
            <p class="mt-1 text-sm text-ink-soft">
                Overview of daily reports for <span class="font-medium text-ink">{{ auth()->user()->hotel?->name ?? 'Hotel' }}</span>
            </p>
        </div>
        <button wire:click="createTodayReport"
                type="button"
                class="inline-flex items-center justify-center gap-2 self-start rounded-lg bg-accent px-4 py-2.5 text-sm font-semibold text-ink transition-colors hover:bg-accent-hover focus:outline-none focus:ring-2 focus:ring-accent focus:ring-offset-2 sm:self-auto">
            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75" aria-hidden="true">
                <path stroke-linecap="round" d="M12 5v14M5 12h14" />
            </svg>
            Create Today's Report
        </button>
    </div>

    @if (session()->has('info'))
        <div class="flex items-start gap-3 rounded-xl border border-line bg-accent-soft px-4 py-3 text-sm text-ink" role="status">
            <svg class="mt-0.5 h-4 w-4 shrink-0 text-accent-hover" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 8.25v4.5m0 3h.008M12 3.75a8.25 8.25 0 1 1 0 16.5 8.25 8.25 0 0 1 0-16.5Z" />
            </svg>
            <span>{{ session('info') }}</span>
        </div>
    @endif

    @if (session()->has('error'))
        <div class="flex items-start gap-3 rounded-xl border border-line bg-negative-soft px-4 py-3 text-sm text-ink" role="alert">
            <svg class="mt-0.5 h-4 w-4 shrink-0 text-negative" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 8.25v4.5m0 3h.008M12 3.75a8.25 8.25 0 1 1 0 16.5 8.25 8.25 0 0 1 0-16.5Z" />
            </svg>
            <span>{{ session('error') }}</span>
        </div>
    @endif

    <!-- KPI Summary -->
    <section aria-label="Report summary" class="grid grid-cols-1 gap-3 sm:grid-cols-2 sm:gap-4 lg:grid-cols-3">
        <!-- Reports This Month -->
        <div class="rounded-xl border border-line bg-surface p-4 sm:p-5">
            <div class="flex items-start justify-between gap-3">
                <p class="text-xs font-medium uppercase tracking-wider text-ink-soft">Reports This Month</p>
                <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-lg bg-accent-soft text-accent-hover">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M7.5 3.75h6L19 9.25v10A1.25 1.25 0 0 1 17.75 20.5H7.5A1.25 1.25 0 0 1 6.25 19.25V5A1.25 1.25 0 0 1 7.5 3.75Zm5.5 0v5.5h5M9 13.5h6M9 17h4" />
                    </svg>
                </span>
            </div>
            <p class="mt-3 font-semibold tabular-nums text-kpi text-ink">{{ $totalThisMonth }}</p>
            <p class="mt-1 text-micro text-ink-muted">Current calendar month</p>
        </div>

        <!-- Drafts In Progress -->
        <div class="rounded-xl border border-line bg-surface p-4 sm:p-5">
            <div class="flex items-start justify-between gap-3">
                <p class="text-xs font-medium uppercase tracking-wider text-ink-soft">Drafts In Progress</p>
                <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-lg bg-warning-soft text-warning">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 4.5a2.12 2.12 0 0 1 3 3L9.75 17.25l-4 1 1-4L16.5 4.5Z" />
                    </svg>
                </span>
            </div>
            <p class="mt-3 font-semibold tabular-nums text-kpi text-ink">{{ $draftsCount }}</p>
            <p class="mt-1 text-micro text-ink-muted">Awaiting completion</p>
        </div>

        <!-- Completed Reports -->
        <div class="rounded-xl border border-line bg-surface p-4 sm:p-5 sm:col-span-2 lg:col-span-1">
            <div class="flex items-start justify-between gap-3">
                <p class="text-xs font-medium uppercase tracking-wider text-ink-soft">Completed Reports</p>
                <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-lg bg-positive-soft text-positive">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="m5 12.5 4.5 4.5L19 7.5" />
                    </svg>
                </span>
            </div>
            <p class="mt-3 font-semibold tabular-nums text-kpi text-ink">{{ $completedCount }}</p>
            <p class="mt-1 text-micro text-ink-muted">All completed reports</p>
        </div>
    </section>

    <!-- Recent Reports -->
    <section class="rounded-xl border border-line bg-surface" aria-labelledby="recent-reports-heading">
        <div class="flex flex-col gap-3 border-b border-line p-4 sm:flex-row sm:items-center sm:justify-between sm:p-5">
            <div>
                <h2 id="recent-reports-heading" class="text-base font-semibold text-ink">Recent Reports</h2>
                <p class="mt-0.5 text-xs text-ink-muted">Latest activity across your property</p>
            </div>
            <a href="{{ route('reports.index') }}"
               class="inline-flex items-center gap-1.5 self-start text-xs font-semibold text-accent-hover transition-colors hover:text-ink focus:outline-none focus:ring-2 focus:ring-accent focus:ring-offset-2 sm:self-auto">
                View All Reports & History
                <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="m9 5 7 7-7 7" />
                </svg>
            </a>
        </div>

        @if(isset($recentReports) && $recentReports->isNotEmpty())
            <div class="overflow-x-auto">
                <table class="dash-table w-full divide-y divide-line text-left">
                    <thead class="bg-surface-soft">
                        <tr class="text-micro font-medium uppercase tracking-wider text-ink-muted">
                            <th scope="col" class="px-4 py-3 font-medium">Report Date</th>
                            <th scope="col" class="px-4 py-3 font-medium">Hotel</th>
                            <th scope="col" class="px-4 py-3 font-medium">Status</th>
                            <th scope="col" class="px-4 py-3 font-medium">Created By</th>
                            <th scope="col" class="px-4 py-3 text-right font-medium">Action</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-line">
                        @foreach($recentReports as $rep)
                            <tr class="transition-colors hover:bg-surface-soft">
                                <td class="whitespace-nowrap px-4 py-3 text-sm font-medium text-ink">
                                    {{ $rep->formatted_date }}
                                    <span class="mt-0.5 block text-micro font-normal text-ink-muted">{{ $rep->day_name }}</span>
                                </td>
                                <td class="whitespace-nowrap px-4 py-3 text-sm text-ink-soft">
                                    {{ $rep->hotel->name }}
                                </td>
                                <td class="whitespace-nowrap px-4 py-3">
                                    <span class="inline-flex items-center rounded-full border px-2 py-0.5 text-xs font-medium {{ $rep->isCompleted() ? 'border-line bg-positive-soft text-positive' : 'border-line bg-warning-soft text-warning' }}">
                                        {{ ucfirst($rep->status) }}
                                    </span>
                                </td>
                                <td class="whitespace-nowrap px-4 py-3 text-xs text-ink-soft">
                                    {{ $rep->creator?->name ?? 'System' }}
                                </td>
                                <td class="whitespace-nowrap px-4 py-3 text-right">
                                    <div class="inline-flex items-center gap-1.5">
                                        <a href="{{ route('reports.wizard', $rep) }}"
                                           class="rounded-lg border border-line bg-surface px-2.5 py-1.5 text-xs font-medium text-ink transition-colors hover:bg-surface-warm focus:outline-none focus:ring-2 focus:ring-accent focus:ring-offset-2">
                                            {{ $rep->isCompleted() ? 'View' : 'Resume' }}
                                        </a>
                                        <a href="{{ route('reports.preview', $rep) }}"
                                           class="rounded-lg border border-line bg-surface px-2.5 py-1.5 text-xs font-medium text-ink-soft transition-colors hover:bg-surface-warm hover:text-ink focus:outline-none focus:ring-2 focus:ring-accent focus:ring-offset-2"
                                           title="Consolidated Document Preview">
                                            Preview
                                        </a>
                                        @if($rep->isCompleted())
                                            <a href="{{ route('reports.export.docx', $rep) }}"
                                               class="rounded-lg p-1.5 text-ink-soft transition-colors hover:bg-surface-warm hover:text-ink focus:outline-none focus:ring-2 focus:ring-accent"
                                               title="Download Word (.docx)"
                                               aria-label="Download Word document">
                                                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75" aria-hidden="true">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M7.5 3.75h6L19 9.25v10A1.25 1.25 0 0 1 17.75 20.5H7.5A1.25 1.25 0 0 1 6.25 19.25V5A1.25 1.25 0 0 1 7.5 3.75Zm5.5 0v5.5h5M9 13.5h6M9 17h4" />
                                                </svg>
                                            </a>
                                            <a href="{{ route('reports.export.pdf', $rep) }}"
                                               class="rounded-lg p-1.5 text-ink-soft transition-colors hover:bg-surface-warm hover:text-ink focus:outline-none focus:ring-2 focus:ring-accent"
                                               title="Download PDF (.pdf)"
                                               aria-label="Download PDF document">
                                                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75" aria-hidden="true">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M7.5 3.75h6L19 9.25v10A1.25 1.25 0 0 1 17.75 20.5H7.5A1.25 1.25 0 0 1 6.25 19.25V5A1.25 1.25 0 0 1 7.5 3.75Zm5.5 0v5.5h5M9 13.5h6M9 17h4" />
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
            <div class="px-4 py-10 text-center sm:py-12">
                <div class="mx-auto flex h-11 w-11 items-center justify-center rounded-xl bg-surface-soft text-ink-muted">
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M7.5 3.75h6L19 9.25v10A1.25 1.25 0 0 1 17.75 20.5H7.5A1.25 1.25 0 0 1 6.25 19.25V5A1.25 1.25 0 0 1 7.5 3.75Zm5.5 0v5.5h5M9 13.5h6M9 17h4" />
                    </svg>
                </div>
                <p class="mt-3 text-sm font-medium text-ink">No reports generated yet</p>
                <p class="mx-auto mt-1 max-w-sm text-xs text-ink-soft">
                    Begin by creating today's report. The multi-tab wizard will guide you through all operational sections.
                </p>
                <button wire:click="createTodayReport"
                        type="button"
                        class="mt-5 inline-flex items-center justify-center rounded-lg border border-line bg-surface-soft px-3.5 py-2 text-xs font-semibold text-ink transition-colors hover:bg-surface-warm focus:outline-none focus:ring-2 focus:ring-accent focus:ring-offset-2">
                    Start Today's Report
                </button>
            </div>
        @endif
    </section>
</div>
