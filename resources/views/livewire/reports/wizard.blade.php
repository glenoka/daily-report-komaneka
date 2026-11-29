<div x-data="{
    isDirty: false,
    init() {
        window.addEventListener('beforeunload', (e) => {
            if (this.isDirty) {
                e.preventDefault();
                e.returnValue = '';
            }
        });
        document.addEventListener('livewire:initialized', () => {
            Livewire.hook('commit', ({ succeed }) => {
                succeed(() => {
                    this.isDirty = false;
                });
            });
        });
    }
}"
@input.window="isDirty = true"
class="max-w-5xl mx-auto pb-12">
    <!-- Top Header: Hotel, Date, Status, Back -->
    <div class="mb-6 flex flex-col lg:flex-row lg:items-end lg:justify-between gap-4 pb-6 border-b border-line">
        <div>
            <div class="flex flex-wrap items-center gap-2">
                <a href="{{ route('dashboard') }}" class="inline-flex h-8 w-8 items-center justify-center rounded-full border border-line bg-surface text-ink-muted hover:text-ink hover:bg-surface-muted transition-colors" title="Back to Dashboard" aria-label="Back to Dashboard">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                    </svg>
                </a>
                <span class="eyebrow-pill">Daily report wizard</span>
                <span class="badge {{ $report->isCompleted() ? 'badge--positive' : 'badge--neutral' }}">
                    <span class="h-1.5 w-1.5 rounded-full {{ $report->isCompleted() ? 'bg-green' : 'bg-ink-light' }}" aria-hidden="true"></span>
                    {{ ucfirst($report->status) }}
                </span>
            </div>
            <h1 class="mt-3 text-2xl sm:text-3xl font-bold tracking-tight text-ink">
                Daily Report Wizard
            </h1>
            <p class="mt-1.5 text-sm text-ink-muted">
                Property: <span class="font-semibold text-ink">{{ $report->hotel->name }}</span>
                <span class="mx-2" aria-hidden="true">·</span>
                Date: <span class="font-semibold text-ink">{{ $report->day_name }}, {{ $report->formatted_date }}</span>
            </p>
        </div>

        <div class="flex flex-wrap items-center gap-2.5">
            @if($saveStatus === 'saving')
                <span class="badge badge--neutral">
                    <svg class="h-3.5 w-3.5 text-accent animate-spin" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" aria-hidden="true">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                    </svg>
                    <span>Auto-saving…</span>
                </span>
            @elseif($saveStatus === 'error')
                <div class="badge badge--attention">
                    <svg class="w-3.5 h-3.5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    <span>Save failed</span>
                    <button type="button" wire:click="retrySave" class="underline font-bold ml-1 hover:opacity-80">
                        Retry
                    </button>
                </div>
            @elseif($lastSavedAt)
                <span class="badge badge--positive tabular-nums">
                    <svg class="w-3.5 h-3.5 text-green" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                    </svg>
                    <span>Auto-saved at {{ $lastSavedAt }}</span>
                </span>
            @endif

            <a href="{{ route('reports.preview', $report) }}" class="btn btn--accent btn--sm">
                <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                    <path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                </svg>
                <span>Review report</span>
            </a>

            <a href="{{ route('dashboard') }}" class="btn btn--secondary btn--sm">
                Back to dashboard
            </a>
        </div>
    </div>

    <!-- Alert / Feedback Messages -->
    @if (session()->has('success'))
        <div class="mb-6 card-surface p-4 text-sm text-ink flex items-center gap-2.5" role="status">
            <svg class="w-4 h-4 text-green shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
            </svg>
            <span>{{ session('success') }}</span>
        </div>
    @endif

    @if (session()->has('error'))
        <div class="mb-6 card-surface p-4 text-sm text-ink flex items-center gap-2.5" role="alert">
            <svg class="w-4 h-4 text-purple shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
            </svg>
            <span>{{ session('error') }}</span>
        </div>
    @endif

    @if($report->isCompleted() && !auth()->user()->isAdmin())
        <div class="mb-6 card-surface bg-surface-muted p-4 text-sm text-ink-muted flex items-center gap-2.5">
            <svg class="w-4 h-4 text-ink-muted shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
            </svg>
            <span>This report is finalized and completed. You are viewing it in read-only mode.</span>
        </div>
    @endif

    <!-- 5-Tab Stepper Navigation -->
    <div class="mb-6 card-surface p-2">
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-1.5">
            @foreach($tabs as $index => $tab)
                @php
                    $tabKey = $tab['key'];
                    $isActive = ($currentTab === $tabKey);
                    $status = $this->getTabStatus($tabKey);
                @endphp
                <button type="button"
                        wire:click="setTab('{{ $tabKey }}')"
                        class="flex flex-col items-start p-3 rounded-[var(--radius-sm)] text-left transition-colors border {{ $isActive ? 'bg-badge-bg border-accent' : 'border-transparent hover:bg-surface-muted' }}">
                    <div class="flex items-center justify-between w-full mb-1.5 gap-2">
                        <span class="text-xs font-bold {{ $isActive ? 'text-accent' : 'text-ink-light' }}">
                            Step {{ $index + 1 }}
                        </span>

                        @if($status === 'saved')
                            <span class="badge badge--positive text-[11px] py-0.5 px-2" title="Saved">
                                <span class="w-1.5 h-1.5 rounded-full bg-green" aria-hidden="true"></span>
                                Saved
                            </span>
                        @elseif($status === 'in_progress')
                            <span class="badge badge--accent text-[11px] py-0.5 px-2" title="In Progress">
                                <span class="w-1.5 h-1.5 rounded-full bg-accent" aria-hidden="true"></span>
                                In progress
                            </span>
                        @else
                            <span class="badge badge--neutral text-[11px] py-0.5 px-2" title="Not Started">
                                <span class="w-1.5 h-1.5 rounded-full bg-ink-light" aria-hidden="true"></span>
                                Not started
                            </span>
                        @endif
                    </div>

                    <span class="text-xs font-semibold {{ $isActive ? 'text-ink' : 'text-ink-muted' }} line-clamp-1">
                        {{ $tab['title'] }}
                    </span>
                </button>
            @endforeach
        </div>
    </div>

    <!-- Active Tab Content Area -->
    <div class="card-surface p-5 sm:p-6 md:p-8">

        <!-- Tab 1: General Information -->
        @if($currentTab === 'general_information')
            <div class="space-y-8">
                <div class="border-b border-line pb-4">
                    <h2 class="text-lg font-bold text-ink">1. General Information</h2>
                    <p class="text-xs text-ink-muted mt-1">
                        Structured metrics and operational forecast. The system automatically formats your data into standard hotel report bullet points.
                    </p>
                </div>

                <!-- Group 1: Today's Overview -->
                <div class="bg-surface-muted rounded-[var(--radius-md)] p-5 sm:p-6 border border-line">
                    <div class="flex items-center justify-between pb-3 border-b border-line mb-5 gap-2">
                        <div class="flex items-center gap-2.5">
                            <span class="inline-flex items-center justify-center px-2.5 h-6 rounded-full bg-badge-bg text-accent font-bold text-xs">1.1</span>
                            <h3 class="text-base font-bold text-ink">Today's Overview</h3>
                        </div>
                        <span class="text-xs text-ink-light">Structured data entry</span>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5">
                        <!-- Occupancy (%) -->
                        <div>
                            <label for="overview_occupancy" class="block text-xs font-semibold text-ink mb-1.5">
                                Occupancy (%)
                            </label>
                            <div class="relative">
                                <input type="number"
                                       step="0.01"
                                       min="0"
                                       max="100"
                                       id="overview_occupancy"
                                       wire:model.live.debounce.300ms="overviewData.occupancy"
                                       placeholder="e.g. 20.00"
                                       class="ds-input pr-10 tabular-nums" />
                                <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center pr-3">
                                    <span class="text-xs font-medium text-ink-light">%</span>
                                </div>
                            </div>
                        </div>

                        <!-- Rooms Occupied -->
                        <div>
                            <label for="overview_rooms_occupied" class="block text-xs font-semibold text-ink mb-1.5">
                                Rooms occupied
                            </label>
                            <div class="relative">
                                <input type="number"
                                       min="0"
                                       id="overview_rooms_occupied"
                                       wire:model.live.debounce.300ms="overviewData.rooms_occupied"
                                       placeholder="e.g. 15"
                                       class="ds-input pr-16 tabular-nums" />
                                <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center pr-3">
                                    <span class="text-xs font-medium text-ink-light">Rooms</span>
                                </div>
                            </div>
                        </div>

                        <!-- Check-ins -->
                        <div>
                            <label for="overview_check_ins" class="block text-xs font-semibold text-ink mb-1.5">
                                Check-ins
                            </label>
                            <div class="relative">
                                <input type="number"
                                       min="0"
                                       id="overview_check_ins"
                                       wire:model.live.debounce.300ms="overviewData.check_ins"
                                       placeholder="e.g. 7"
                                       class="ds-input pr-16 tabular-nums" />
                                <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center pr-3">
                                    <span class="text-xs font-medium text-ink-light">Rooms</span>
                                </div>
                            </div>
                        </div>

                        <!-- Check-outs -->
                        <div>
                            <label for="overview_check_outs" class="block text-xs font-semibold text-ink mb-1.5">
                                Check-outs
                            </label>
                            <div class="relative">
                                <input type="number"
                                       min="0"
                                       id="overview_check_outs"
                                       wire:model.live.debounce.300ms="overviewData.check_outs"
                                       placeholder="e.g. 7"
                                       class="ds-input pr-16 tabular-nums" />
                                <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center pr-3">
                                    <span class="text-xs font-medium text-ink-light">Rooms</span>
                                </div>
                            </div>
                        </div>

                        <!-- Number of Guests (Adults + Children) -->
                        <div class="lg:col-span-2">
                            <div class="flex items-center justify-between mb-1.5 gap-2">
                                <label class="block text-xs font-semibold text-ink">
                                    Number of guests
                                </label>
                                <span class="badge badge--accent tabular-nums">
                                    Total: {{ $this->guestsTotal }} Pax
                                </span>
                            </div>
                            <div class="grid grid-cols-2 gap-3">
                                <div class="relative">
                                    <input type="number"
                                           min="0"
                                           id="overview_adults"
                                           wire:model.live.debounce.300ms="overviewData.guests_adults"
                                           placeholder="e.g. 31"
                                           class="ds-input pr-16 tabular-nums" />
                                    <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center pr-3">
                                        <span class="text-xs font-medium text-ink-light">Adults</span>
                                    </div>
                                </div>
                                <div class="relative">
                                    <input type="number"
                                           min="0"
                                           id="overview_children"
                                           wire:model.live.debounce.300ms="overviewData.guests_children"
                                           placeholder="e.g. 2"
                                           class="ds-input pr-16 tabular-nums" />
                                    <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center pr-3">
                                        <span class="text-xs font-medium text-ink-light">Children</span>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Out of Order (OOO) Section -->
                        <div class="md:col-span-2 lg:col-span-3 pt-4 border-t border-line">
                            <div class="flex items-center justify-between mb-2 gap-2">
                                <label class="block text-xs font-semibold text-ink">
                                    Out of Order (OOO)
                                </label>
                                @if($this->oooCount > 0)
                                    <span class="badge badge--attention tabular-nums">
                                        {{ $this->oooCount }} {{ $this->oooCount === 1 ? 'Room' : 'Rooms' }} OOO
                                    </span>
                                @else
                                    <span class="text-xs text-ink-light">Optional (leave empty if none)</span>
                                @endif
                            </div>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                                <div>
                                    <input type="text"
                                           wire:model.live.debounce.300ms="overviewData.ooo_rooms"
                                           placeholder="Room numbers, e.g. 2310, 2321, 3311"
                                           class="ds-input" />
                                    <p class="text-[11px] text-ink-muted mt-1">Separate room numbers with commas. '#' will be formatted automatically.</p>
                                </div>
                                <div>
                                    <input type="text"
                                           wire:model.live.debounce.300ms="overviewData.ooo_reason"
                                           placeholder="Reason, e.g. Preventive Maintenance Program"
                                           class="ds-input" />
                                    <p class="text-[11px] text-ink-muted mt-1">Brief explanation of out-of-order status.</p>
                                </div>
                            </div>
                        </div>

                        <!-- Property Tours & Manager on Duty -->
                        <div class="md:col-span-2 lg:col-span-3 pt-4 border-t border-line grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label for="overview_property_tours" class="block text-xs font-semibold text-ink mb-1.5">
                                    Property tours (Room #)
                                </label>
                                <input type="text"
                                       id="overview_property_tours"
                                       wire:model.live.debounce.300ms="overviewData.property_tours"
                                       placeholder="e.g. 2311, 4103"
                                       class="ds-input" />
                                <p class="text-[11px] text-ink-muted mt-1">Inspected or show rooms. Omit if no tours took place.</p>
                            </div>

                            <div>
                                <label for="overview_mod" class="block text-xs font-semibold text-ink mb-1.5">
                                    Manager on Duty (MOD)
                                </label>
                                <input type="text"
                                       id="overview_mod"
                                       wire:model.live.debounce.300ms="overviewData.manager_on_duty"
                                       placeholder="e.g. Ariawan, Agung Janardana, Laksmi"
                                       class="ds-input" />
                                <p class="text-[11px] text-ink-muted mt-1">Names separated by commas.</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Group 2: Forecast for Tomorrow -->
                <div class="bg-surface-muted rounded-[var(--radius-md)] p-5 sm:p-6 border border-line">
                    <div class="flex items-center justify-between pb-3 border-b border-line mb-5 gap-2">
                        <div class="flex items-center gap-2.5">
                            <span class="inline-flex items-center justify-center px-2.5 h-6 rounded-full bg-badge-bg text-accent font-bold text-xs">1.2</span>
                            <h3 class="text-base font-bold text-ink">Forecast for Tomorrow</h3>
                        </div>
                        <span class="text-xs text-ink-light">Structured data entry</span>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5">
                        <!-- Projected Occupancy (%) -->
                        <div>
                            <label for="forecast_occupancy" class="block text-xs font-semibold text-ink mb-1.5">
                                Projected occupancy (%)
                            </label>
                            <div class="relative">
                                <input type="number"
                                       step="0.01"
                                       min="0"
                                       max="100"
                                       id="forecast_occupancy"
                                       wire:model.live.debounce.300ms="forecastData.projected_occupancy"
                                       placeholder="e.g. 16.00"
                                       class="ds-input pr-10 tabular-nums" />
                                <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center pr-3">
                                    <span class="text-xs font-medium text-ink-light">%</span>
                                </div>
                            </div>
                        </div>

                        <!-- Rooms Projected -->
                        <div>
                            <label for="forecast_rooms_projected" class="block text-xs font-semibold text-ink mb-1.5">
                                Rooms projected
                            </label>
                            <div class="relative">
                                <input type="number"
                                       min="0"
                                       id="forecast_rooms_projected"
                                       wire:model.live.debounce.300ms="forecastData.rooms_projected"
                                       placeholder="e.g. 12"
                                       class="ds-input pr-16 tabular-nums" />
                                <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center pr-3">
                                    <span class="text-xs font-medium text-ink-light">Rooms</span>
                                </div>
                            </div>
                        </div>

                        <!-- Expected Check-ins (Optional) -->
                        <div>
                            <label for="forecast_check_ins" class="block text-xs font-semibold text-ink mb-1.5">
                                Expected check-ins <span class="text-ink-light font-normal">(Optional)</span>
                            </label>
                            <div class="relative">
                                <input type="number"
                                       min="0"
                                       id="forecast_check_ins"
                                       wire:model.live.debounce.300ms="forecastData.expected_check_ins"
                                       placeholder="e.g. 5"
                                       class="ds-input pr-16 tabular-nums" />
                                <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center pr-3">
                                    <span class="text-xs font-medium text-ink-light">Rooms</span>
                                </div>
                            </div>
                        </div>

                        <!-- Out of Order (OOO) for Tomorrow -->
                        <div class="md:col-span-2 lg:col-span-3 pt-4 border-t border-line">
                            <div class="flex items-center justify-between mb-2 gap-2">
                                <label class="block text-xs font-semibold text-ink">
                                    Out of Order (OOO) for tomorrow
                                </label>
                                @if($this->forecastOooCount > 0)
                                    <span class="badge badge--attention tabular-nums">
                                        {{ $this->forecastOooCount }} {{ $this->forecastOooCount === 1 ? 'Room' : 'Rooms' }} OOO
                                    </span>
                                @else
                                    <span class="text-xs text-ink-light">Optional (leave empty if none)</span>
                                @endif
                            </div>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                                <div>
                                    <input type="text"
                                           wire:model.live.debounce.300ms="forecastData.ooo_rooms"
                                           placeholder="Room numbers, e.g. 2310, 2321, 3311"
                                           class="ds-input" />
                                    <p class="text-[11px] text-ink-muted mt-1">Separate room numbers with commas.</p>
                                </div>
                                <div>
                                    <input type="text"
                                           wire:model.live.debounce.300ms="forecastData.ooo_reason"
                                           placeholder="Reason, e.g. Preventive Maintenance Program"
                                           class="ds-input" />
                                    <p class="text-[11px] text-ink-muted mt-1">Brief reason for out-of-order status.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Live Generated Report Output Preview -->
                <div class="card-surface p-5 sm:p-6">
                    <div class="flex items-center gap-2 pb-3 border-b border-line mb-4">
                        <svg class="w-4 h-4 text-accent shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                            <path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                        </svg>
                        <h4 class="text-xs font-bold text-accent">
                            Live report output preview
                        </h4>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-sm">
                        <!-- Today's Overview Preview -->
                        <div class="bg-surface-muted rounded-[var(--radius-sm)] p-4 border border-line">
                            <h5 class="text-xs font-bold text-ink mb-2.5 pb-1.5 border-b border-line">
                                Today's Overview
                            </h5>
                            @if(!empty($this->liveOverviewLines))
                                <ul class="space-y-1.5 text-xs text-ink">
                                    @foreach($this->liveOverviewLines as $line)
                                        <li class="flex items-start">
                                            <span class="text-accent font-bold mr-2">•</span>
                                            <span>{{ $line }}</span>
                                        </li>
                                    @endforeach
                                </ul>
                            @else
                                <p class="text-xs italic text-ink-light">Enter metrics above to generate bullet points…</p>
                            @endif
                        </div>

                        <!-- Forecast for Tomorrow Preview -->
                        <div class="bg-surface-muted rounded-[var(--radius-sm)] p-4 border border-line">
                            <h5 class="text-xs font-bold text-ink mb-2.5 pb-1.5 border-b border-line">
                                Forecast for Tomorrow
                            </h5>
                            @if(!empty($this->liveForecastLines))
                                <ul class="space-y-1.5 text-xs text-ink">
                                    @foreach($this->liveForecastLines as $line)
                                        <li class="flex items-start">
                                            <span class="text-accent font-bold mr-2">•</span>
                                            <span>{{ $line }}</span>
                                        </li>
                                    @endforeach
                                </ul>
                            @else
                                <p class="text-xs italic text-ink-light">Enter forecast metrics above to generate bullet points…</p>
                            @endif
                        </div>
                    </div>
                </div>
            </div>

        <!-- Tab 2: Guest Experience & Concern -->
        @elseif($currentTab === 'guest_experience')
            <div class="space-y-6">
                <div class="border-b border-line pb-4">
                    <h2 class="text-lg font-bold text-ink">2. Guest Experience &amp; Concern</h2>
                    <p class="text-xs text-ink-muted mt-1">
                        Free-form paragraph text describing guest feedback, issues, and guest satisfaction remarks. Preserves line breaks and formatting as entered.
                    </p>
                </div>

                <div class="space-y-2">
                    <label for="guest_experience" class="block text-sm font-semibold text-ink">
                        Guest Experience &amp; Concern
                    </label>
                    <p class="text-xs text-ink-muted">
                        Note: This is a paragraph narrative field. Content is stored as paragraph text with line breaks preserved (list normalization is not applied).
                    </p>
                    <textarea
                        id="guest_experience"
                        wire:model.live.debounce.1500ms="formData.guest_experience"
                        rows="8"
                        class="ds-input leading-relaxed"
                        placeholder="Enter guest feedback, compliments, complaints, and resolution details as paragraphs…"
                    >{{ $formData['guest_experience'] ?? '' }}</textarea>
                </div>
            </div>

        <!-- Tab 3: Departmental Activities -->
        @elseif($currentTab === 'departmental_activities')
            <div class="space-y-6" data-departmental-activities="true">
                <div class="border-b border-line pb-4">
                    <h2 class="text-lg font-bold text-ink">3. Departmental Activities</h2>
                    <p class="text-xs text-ink-muted mt-1">
                        Detailed operational tasks and activities by department. Each department is stored independently.
                    </p>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                    <!-- 1. Engineering -->
                    <div class="bg-surface-muted rounded-[var(--radius-md)] p-5 border border-line">
                        <div class="flex items-center gap-2.5 mb-3">
                            <span class="inline-flex items-center justify-center w-6 h-6 rounded-full bg-badge-bg text-accent font-bold text-xs">1</span>
                            <h3 class="text-sm font-bold text-ink">Engineering</h3>
                        </div>
                        <x-list-input
                            name="engineering"
                            label="Engineering activities"
                            wire:model.live.debounce.1500ms="formData.engineering"
                            :value="$formData['engineering'] ?? ''"
                            placeholder="Engineering tasks, repairs, HVAC, generator logs…"
                            rows="5"
                            data-department-input="true"
                        />
                    </div>

                    <!-- 2. Food & Beverage — Production -->
                    <div class="bg-surface-muted rounded-[var(--radius-md)] p-5 border border-line">
                        <div class="flex items-center gap-2.5 mb-3">
                            <span class="inline-flex items-center justify-center w-6 h-6 rounded-full bg-badge-bg text-accent font-bold text-xs">2</span>
                            <h3 class="text-sm font-bold text-ink">Food &amp; Beverage — Production</h3>
                        </div>
                        <x-list-input
                            name="fb_production"
                            label="F&amp;B Production (Kitchen / Bakery)"
                            wire:model.live.debounce.1500ms="formData.fb_production"
                            :value="$formData['fb_production'] ?? ''"
                            placeholder="Kitchen prep, breakfast/dinner banquet production…"
                            rows="5"
                            data-department-input="true"
                        />
                    </div>

                    <!-- 3. Food & Beverage — Service -->
                    <div class="bg-surface-muted rounded-[var(--radius-md)] p-5 border border-line">
                        <div class="flex items-center gap-2.5 mb-3">
                            <span class="inline-flex items-center justify-center w-6 h-6 rounded-full bg-badge-bg text-accent font-bold text-xs">3</span>
                            <h3 class="text-sm font-bold text-ink">Food &amp; Beverage — Service</h3>
                        </div>
                        <x-list-input
                            name="fb_service"
                            label="F&amp;B Service (Restaurant / Bar / Room Service)"
                            wire:model.live.debounce.1500ms="formData.fb_service"
                            :value="$formData['fb_service'] ?? ''"
                            placeholder="Restaurant seating, events, bar service updates…"
                            rows="5"
                            data-department-input="true"
                        />
                    </div>

                    <!-- 4. Housekeeping -->
                    <div class="bg-surface-muted rounded-[var(--radius-md)] p-5 border border-line">
                        <div class="flex items-center gap-2.5 mb-3">
                            <span class="inline-flex items-center justify-center w-6 h-6 rounded-full bg-badge-bg text-accent font-bold text-xs">4</span>
                            <h3 class="text-sm font-bold text-ink">Housekeeping</h3>
                        </div>
                        <x-list-input
                            name="housekeeping"
                            label="Housekeeping &amp; Rooms"
                            wire:model.live.debounce.1500ms="formData.housekeeping"
                            :value="$formData['housekeeping'] ?? ''"
                            placeholder="Room turnover, linen inventory, public area cleaning…"
                            rows="5"
                            data-department-input="true"
                        />
                    </div>

                    <!-- 5. SPA -->
                    <div class="bg-surface-muted rounded-[var(--radius-md)] p-5 border border-line">
                        <div class="flex items-center gap-2.5 mb-3">
                            <span class="inline-flex items-center justify-center w-6 h-6 rounded-full bg-badge-bg text-accent font-bold text-xs">5</span>
                            <h3 class="text-sm font-bold text-ink">SPA</h3>
                        </div>
                        <x-list-input
                            name="spa"
                            label="SPA treatments &amp; operations"
                            wire:model.live.debounce.1500ms="formData.spa"
                            :value="$formData['spa'] ?? ''"
                            placeholder="Spa appointments, product inventories, guest wellness…"
                            rows="5"
                            data-department-input="true"
                        />
                    </div>

                    <!-- 6. Security -->
                    <div class="bg-surface-muted rounded-[var(--radius-md)] p-5 border border-line">
                        <div class="flex items-center gap-2.5 mb-3">
                            <span class="inline-flex items-center justify-center w-6 h-6 rounded-full bg-badge-bg text-accent font-bold text-xs">6</span>
                            <h3 class="text-sm font-bold text-ink">Security</h3>
                        </div>
                        <x-list-input
                            name="security"
                            label="Security &amp; safety reports"
                            wire:model.live.debounce.1500ms="formData.security"
                            :value="$formData['security'] ?? ''"
                            placeholder="Patrol rounds, access checks, perimeter monitoring…"
                            rows="5"
                            data-department-input="true"
                        />
                    </div>

                    <!-- 7. IT -->
                    <div class="bg-surface-muted rounded-[var(--radius-md)] p-5 border border-line">
                        <div class="flex items-center gap-2.5 mb-3">
                            <span class="inline-flex items-center justify-center w-6 h-6 rounded-full bg-badge-bg text-accent font-bold text-xs">7</span>
                            <h3 class="text-sm font-bold text-ink">IT</h3>
                        </div>
                        <x-list-input
                            name="it"
                            label="IT systems &amp; network"
                            wire:model.live.debounce.1500ms="formData.it"
                            :value="$formData['it'] ?? ''"
                            placeholder="Network status, PMS / POS systems, hardware maintenance…"
                            rows="5"
                            data-department-input="true"
                        />
                    </div>
                </div>
            </div>

        <!-- Tab 4: Operational Updates -->
        @elseif($currentTab === 'operational_updates')
            <div class="space-y-6">
                <div class="border-b border-line pb-4">
                    <h2 class="text-lg font-bold text-ink">4. Operational Updates</h2>
                    <p class="text-xs text-ink-muted mt-1">
                        General property operational updates, housekeeping status, or facilities announcements.
                    </p>
                </div>

                <div class="space-y-6">
                    <x-list-input
                        name="operational_updates"
                        label="Operational updates"
                        wire:model.live.debounce.1500ms="formData.operational_updates"
                        :value="$formData['operational_updates'] ?? ''"
                        placeholder="Paste or type general operational updates…"
                        helper="Inter-department notices, ongoing room deep-cleaning, pool chemical treatments, etc."
                        rows="7"
                    />
                </div>
            </div>

        <!-- Tab 5: Activities and Works Plan -->
        @elseif($currentTab === 'activities_works_plan')
            <div class="space-y-6">
                <div class="border-b border-line pb-4">
                    <h2 class="text-lg font-bold text-ink">5. Activities and Works Plan</h2>
                    <p class="text-xs text-ink-muted mt-1">
                        Upcoming activities, preventative maintenance works, and scheduled operational plans.
                    </p>
                </div>

                <div class="space-y-6">
                    <x-list-input
                        name="activities_works_plan"
                        label="Activities and works plan"
                        wire:model.live.debounce.1500ms="formData.activities_works_plan"
                        :value="$formData['activities_works_plan'] ?? ''"
                        placeholder="Paste or type planned activities and works…"
                        helper="Upcoming projects, vendor visits, planned inspections, or scheduled system upgrades."
                        rows="7"
                    />
                </div>
            </div>
        @endif

        <!-- Action / Navigation Footer -->
        <div class="mt-8 pt-6 border-t border-line flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <!-- Left: Previous button -->
            <div>
                @if($this->hasPreviousTab)
                    <button type="button"
                            wire:click="previous"
                            class="btn btn--secondary">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7" />
                        </svg>
                        <span>Previous</span>
                    </button>
                @endif
            </div>

            <!-- Right: Save & Save & Continue buttons -->
            <div class="flex flex-wrap items-center gap-3">
                @if($report->isDraft() || auth()->user()->isAdmin())
                    <button type="button"
                            wire:click="save"
                            wire:loading.attr="disabled"
                            class="btn btn--secondary">
                        <span wire:loading wire:target="save">
                            <svg class="animate-spin h-3.5 w-3.5 text-ink-muted inline" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" aria-hidden="true">
                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                            </svg>
                        </span>
                        <span>Save</span>
                    </button>

                    <button type="button"
                            wire:click="saveAndContinue"
                            wire:loading.attr="disabled"
                            class="btn btn--primary">
                        <span wire:loading wire:target="saveAndContinue">
                            <svg class="animate-spin h-3.5 w-3.5 text-white inline" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" aria-hidden="true">
                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                            </svg>
                        </span>
                        @if($this->hasNextTab)
                            <span>Save &amp; Continue</span>
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7" />
                            </svg>
                        @else
                            <span>Save &amp; Finish</span>
                        @endif
                    </button>

                    @if(!$this->hasNextTab)
                        <a href="{{ route('reports.preview', $report) }}" class="btn btn--accent">
                            <span>Review report</span>
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M14 5l7 7m0 0l-7 7m7-7H3" />
                            </svg>
                        </a>
                    @endif
                @endif
            </div>
        </div>
    </div>
</div>
