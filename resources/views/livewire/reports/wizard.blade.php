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
class="max-w-4xl mx-auto pb-12 space-y-6">
    <!-- Top Header -->
    <div class="flex flex-col sm:flex-row sm:items-end sm:justify-between gap-4 pb-5 border-b border-line">
        <div class="min-w-0">
            <div class="flex flex-wrap items-center gap-2">
                <a href="{{ route('dashboard') }}"
                   class="inline-flex h-8 w-8 items-center justify-center rounded-full border border-line bg-surface text-ink-muted hover:text-ink hover:bg-surface-muted transition-colors"
                   title="Back to Dashboard"
                   aria-label="Back to Dashboard">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                    </svg>
                </a>
                <span class="eyebrow-pill">Daily report</span>
                <span class="badge {{ $report->isCompleted() ? 'badge--positive' : 'badge--neutral' }}">
                    <span class="h-1.5 w-1.5 rounded-full {{ $report->isCompleted() ? 'bg-green' : 'bg-ink-light' }}" aria-hidden="true"></span>
                    {{ ucfirst($report->status) }}
                </span>
            </div>

            <h1 class="mt-3 text-2xl sm:text-3xl font-bold tracking-tight text-ink">
                Daily Report Wizard
            </h1>
            <p class="mt-1 text-sm text-ink-muted">
                <span class="font-medium text-ink">{{ $report->hotel->name }}</span>
                <span class="mx-1.5" aria-hidden="true">·</span>
                <span>{{ $report->day_name }}, {{ $report->formatted_date }}</span>
            </p>
        </div>

        <div class="flex flex-wrap items-center gap-3">
            @if($saveStatus === 'saving')
                <span class="inline-flex items-center gap-1.5 text-xs text-ink-muted">
                    <svg class="h-3.5 w-3.5 text-accent animate-spin" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" aria-hidden="true">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                    </svg>
                    <span>Saving…</span>
                </span>
            @elseif($saveStatus === 'error')
                <span class="inline-flex items-center gap-1.5 text-xs text-purple font-medium">
                    <span>Save failed</span>
                    <button type="button" wire:click="retrySave" class="underline font-semibold hover:opacity-80">
                        Retry
                    </button>
                </span>
            @elseif($lastSavedAt)
                <span class="inline-flex items-center gap-1.5 text-xs text-ink-muted tabular-nums">
                    <span class="h-1.5 w-1.5 rounded-full bg-green" aria-hidden="true"></span>
                    <span>Saved {{ $lastSavedAt }}</span>
                </span>
            @endif

            <a href="{{ route('reports.preview', $report) }}" class="btn btn--secondary btn--sm">
                <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                    <path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                </svg>
                <span>Preview</span>
            </a>
        </div>
    </div>

    <!-- Alert / Feedback Messages -->
    @if (session()->has('success'))
        <div class="card-surface px-4 py-3 text-sm text-ink flex items-center gap-2.5" role="status">
            <svg class="w-4 h-4 text-green shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
            </svg>
            <span>{{ session('success') }}</span>
        </div>
    @endif

    @if (session()->has('error'))
        <div class="card-surface px-4 py-3 text-sm text-ink flex items-center gap-2.5" role="alert">
            <svg class="w-4 h-4 text-purple shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
            </svg>
            <span>{{ session('error') }}</span>
        </div>
    @endif

    @if($report->isCompleted() && !auth()->user()->isAdmin())
        <div class="card-surface bg-surface-muted px-4 py-3 text-sm text-ink-muted flex items-center gap-2.5">
            <svg class="w-4 h-4 text-ink-muted shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
            </svg>
            <span>This report is finalized and completed. You are viewing it in read-only mode.</span>
        </div>
    @endif

    <!-- Compact 5-Tab Stepper -->
    <nav class="card-surface p-1.5" aria-label="Report sections">
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-1">
            @foreach($tabs as $index => $tab)
                @php
                    $tabKey = $tab['key'];
                    $isActive = ($currentTab === $tabKey);
                    $status = $this->getTabStatus($tabKey);
                    $dotClass = match ($status) {
                        'saved' => 'bg-green',
                        'in_progress' => 'bg-accent',
                        default => 'bg-line',
                    };
                    $statusText = match ($status) {
                        'saved' => 'Saved',
                        'in_progress' => 'In progress',
                        default => 'Not started',
                    };
                @endphp
                <button type="button"
                        wire:click="setTab('{{ $tabKey }}')"
                        @if($isActive) aria-current="step" @endif
                        class="flex items-center gap-2 px-3 py-2.5 rounded-[var(--radius-sm)] text-left text-xs transition-colors {{ $isActive ? 'bg-badge-bg text-accent font-semibold' : 'text-ink-muted hover:bg-surface-muted hover:text-ink font-medium' }}">
                    <span class="h-2 w-2 rounded-full shrink-0 {{ $dotClass }}" title="{{ $statusText }}" aria-hidden="true"></span>
                    <span class="truncate">{{ $index + 1 }}. {{ $tab['title'] }}</span>
                    <span class="sr-only">({{ $statusText }})</span>
                </button>
            @endforeach
        </div>
    </nav>

    <!-- Active Tab Content Area -->
    <div class="card-surface p-6 sm:p-8">

        <!-- Tab 1: General Information -->
        @if($currentTab === 'general_information')
            <div class="space-y-8">
                <div class="pb-4 border-b border-line">
                    <h2 class="text-lg font-bold text-ink">1. General Information</h2>
                    <p class="text-xs text-ink-muted mt-1">
                        Enter daily metrics and tomorrow's forecast. Bullet points are formatted automatically.
                    </p>
                </div>

                <!-- 1.1 Today's Overview -->
                <section class="space-y-4">
                    <div class="flex items-center gap-2">
                        <span class="inline-flex items-center justify-center px-2 h-5 rounded-full bg-badge-bg text-accent font-bold text-[11px]">1.1</span>
                        <h3 class="text-sm font-bold text-ink">Today's Overview</h3>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
                        <div>
                            <label for="overview_occupancy" class="block text-xs font-medium text-ink-muted mb-1.5">
                                Occupancy
                            </label>
                            <div class="relative">
                                <input type="number"
                                       step="0.01"
                                       min="0"
                                       max="100"
                                       id="overview_occupancy"
                                       wire:model.live.debounce.300ms="overviewData.occupancy"
                                       placeholder="20.00"
                                       class="ds-input pr-9 tabular-nums" />
                                <span class="pointer-events-none absolute inset-y-0 right-0 flex items-center pr-3 text-xs text-ink-light">%</span>
                            </div>
                        </div>

                        <div>
                            <label for="overview_rooms_occupied" class="block text-xs font-medium text-ink-muted mb-1.5">
                                Rooms occupied
                            </label>
                            <div class="relative">
                                <input type="number"
                                       min="0"
                                       id="overview_rooms_occupied"
                                       wire:model.live.debounce.300ms="overviewData.rooms_occupied"
                                       placeholder="15"
                                       class="ds-input pr-14 tabular-nums" />
                                <span class="pointer-events-none absolute inset-y-0 right-0 flex items-center pr-3 text-xs text-ink-light">Rooms</span>
                            </div>
                        </div>

                        <div>
                            <label for="overview_check_ins" class="block text-xs font-medium text-ink-muted mb-1.5">
                                Check-ins
                            </label>
                            <div class="relative">
                                <input type="number"
                                       min="0"
                                       id="overview_check_ins"
                                       wire:model.live.debounce.300ms="overviewData.check_ins"
                                       placeholder="7"
                                       class="ds-input pr-14 tabular-nums" />
                                <span class="pointer-events-none absolute inset-y-0 right-0 flex items-center pr-3 text-xs text-ink-light">Rooms</span>
                            </div>
                        </div>

                        <div>
                            <label for="overview_check_outs" class="block text-xs font-medium text-ink-muted mb-1.5">
                                Check-outs
                            </label>
                            <div class="relative">
                                <input type="number"
                                       min="0"
                                       id="overview_check_outs"
                                       wire:model.live.debounce.300ms="overviewData.check_outs"
                                       placeholder="7"
                                       class="ds-input pr-14 tabular-nums" />
                                <span class="pointer-events-none absolute inset-y-0 right-0 flex items-center pr-3 text-xs text-ink-light">Rooms</span>
                            </div>
                        </div>

                        <div class="sm:col-span-2">
                            <div class="flex items-center justify-between mb-1.5 gap-2">
                                <label class="block text-xs font-medium text-ink-muted">
                                    Number of guests
                                </label>
                                <span class="text-xs font-semibold text-accent tabular-nums">
                                    {{ $this->guestsTotal }} Pax
                                </span>
                            </div>
                            <div class="grid grid-cols-2 gap-3">
                                <div class="relative">
                                    <input type="number"
                                           min="0"
                                           id="overview_adults"
                                           wire:model.live.debounce.300ms="overviewData.guests_adults"
                                           placeholder="31"
                                           class="ds-input pr-14 tabular-nums" />
                                    <span class="pointer-events-none absolute inset-y-0 right-0 flex items-center pr-3 text-xs text-ink-light">Adults</span>
                                </div>
                                <div class="relative">
                                    <input type="number"
                                           min="0"
                                           id="overview_children"
                                           wire:model.live.debounce.300ms="overviewData.guests_children"
                                           placeholder="2"
                                           class="ds-input pr-16 tabular-nums" />
                                    <span class="pointer-events-none absolute inset-y-0 right-0 flex items-center pr-3 text-xs text-ink-light">Children</span>
                                </div>
                            </div>
                        </div>

                        <div class="sm:col-span-2 lg:col-span-3 pt-2">
                            <div class="flex items-center justify-between mb-1.5 gap-2">
                                <label class="block text-xs font-medium text-ink-muted">
                                    Out of Order (OOO) <span class="text-ink-light font-normal">· Optional</span>
                                </label>
                                @if($this->oooCount > 0)
                                    <span class="text-xs font-semibold text-purple tabular-nums">
                                        {{ $this->oooCount }} {{ $this->oooCount === 1 ? 'Room' : 'Rooms' }}
                                    </span>
                                @endif
                            </div>
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 items-start">
                                <input type="text"
                                       wire:model.live.debounce.300ms="overviewData.ooo_rooms"
                                       placeholder="Rooms, e.g. 2310, 2321, 3311"
                                       class="ds-input" />
                                <textarea
                                       wire:model.live.debounce.300ms="overviewData.ooo_reason"
                                       rows="2"
                                       placeholder="Reason, e.g. Preventive Maintenance Program"
                                       class="ds-input leading-relaxed resize-y"></textarea>
                            </div>
                        </div>

                        <div class="sm:col-span-2 lg:col-span-3 grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label for="overview_property_tours" class="block text-xs font-medium text-ink-muted mb-1.5">
                                    Property tours <span class="text-ink-light font-normal">· Optional</span>
                                </label>
                                <input type="text"
                                       id="overview_property_tours"
                                       wire:model.live.debounce.300ms="overviewData.property_tours"
                                       placeholder="Room #, e.g. 2311, 4103"
                                       class="ds-input" />
                            </div>

                            <div>
                                <label for="overview_mod" class="block text-xs font-medium text-ink-muted mb-1.5">
                                    Manager on Duty (MOD)
                                </label>
                                <input type="text"
                                       id="overview_mod"
                                       wire:model.live.debounce.300ms="overviewData.manager_on_duty"
                                       placeholder="e.g. Ariawan, Agung Janardana, Laksmi"
                                       class="ds-input" />
                            </div>
                        </div>
                    </div>
                </section>

                <!-- 1.2 Forecast for Tomorrow -->
                <section class="pt-6 border-t border-line space-y-4">
                    <div class="flex items-center gap-2">
                        <span class="inline-flex items-center justify-center px-2 h-5 rounded-full bg-badge-bg text-accent font-bold text-[11px]">1.2</span>
                        <h3 class="text-sm font-bold text-ink">Forecast for Tomorrow</h3>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label for="forecast_occupancy" class="block text-xs font-medium text-ink-muted mb-1.5">
                                Projected occupancy
                            </label>
                            <div class="relative">
                                <input type="number"
                                       step="0.01"
                                       min="0"
                                       max="100"
                                       id="forecast_occupancy"
                                       wire:model.live.debounce.300ms="forecastData.projected_occupancy"
                                       placeholder="16.00"
                                       class="ds-input pr-9 tabular-nums" />
                                <span class="pointer-events-none absolute inset-y-0 right-0 flex items-center pr-3 text-xs text-ink-light">%</span>
                            </div>
                        </div>

                        <div>
                            <label for="forecast_rooms_projected" class="block text-xs font-medium text-ink-muted mb-1.5">
                                Rooms projected
                            </label>
                            <div class="relative">
                                <input type="number"
                                       min="0"
                                       id="forecast_rooms_projected"
                                       wire:model.live.debounce.300ms="forecastData.rooms_projected"
                                       placeholder="12"
                                       class="ds-input pr-14 tabular-nums" />
                                <span class="pointer-events-none absolute inset-y-0 right-0 flex items-center pr-3 text-xs text-ink-light">Rooms</span>
                            </div>
                        </div>

                        <div>
                            <label for="forecast_check_ins" class="block text-xs font-medium text-ink-muted mb-1.5">
                                Expected check-ins <span class="text-ink-light font-normal">· Optional</span>
                            </label>
                            <div class="relative">
                                <input type="number"
                                       min="0"
                                       id="forecast_check_ins"
                                       wire:model.live.debounce.300ms="forecastData.expected_check_ins"
                                       placeholder="5"
                                       class="ds-input pr-14 tabular-nums" />
                                <span class="pointer-events-none absolute inset-y-0 right-0 flex items-center pr-3 text-xs text-ink-light">Rooms</span>
                            </div>
                        </div>

                        <div>
                            <label for="forecast_check_outs" class="block text-xs font-medium text-ink-muted mb-1.5">
                                Expected check-outs <span class="text-ink-light font-normal">· Optional</span>
                            </label>
                            <div class="relative">
                                <input type="number"
                                       min="0"
                                       id="forecast_check_outs"
                                       wire:model.live.debounce.300ms="forecastData.expected_check_outs"
                                       placeholder="7"
                                       class="ds-input pr-14 tabular-nums" />
                                <span class="pointer-events-none absolute inset-y-0 right-0 flex items-center pr-3 text-xs text-ink-light">Rooms</span>
                            </div>
                        </div>

                        <div class="sm:col-span-2 pt-2">
                            <div class="flex items-center justify-between mb-1.5 gap-2">
                                <label class="block text-xs font-medium text-ink-muted">
                                    Out of Order (OOO) for tomorrow <span class="text-ink-light font-normal">· Optional</span>
                                </label>
                                @if($this->forecastOooCount > 0)
                                    <span class="text-xs font-semibold text-purple tabular-nums">
                                        {{ $this->forecastOooCount }} {{ $this->forecastOooCount === 1 ? 'Room' : 'Rooms' }}
                                    </span>
                                @endif
                            </div>
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 items-start">
                                <input type="text"
                                       wire:model.live.debounce.300ms="forecastData.ooo_rooms"
                                       placeholder="Rooms, e.g. 2310, 2321, 3311"
                                       class="ds-input" />
                                <textarea
                                       wire:model.live.debounce.300ms="forecastData.ooo_reason"
                                       rows="2"
                                       placeholder="Reason, e.g. Preventive Maintenance Program"
                                       class="ds-input leading-relaxed resize-y"></textarea>
                            </div>
                        </div>
                    </div>
                </section>

                <!-- Collapsible Live Output Preview -->
                <details class="pt-5 border-t border-line group">
                    <summary class="flex items-center justify-between cursor-pointer list-none text-xs font-semibold text-accent select-none">
                        <span class="inline-flex items-center gap-1.5">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                <path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                            </svg>
                            <span>Live report output preview</span>
                        </span>
                        <span class="text-ink-light font-normal group-open:hidden">Show</span>
                        <span class="text-ink-light font-normal hidden group-open:inline">Hide</span>
                    </summary>

                    <div class="mt-4 grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div class="bg-surface-muted rounded-[var(--radius-sm)] p-4 border border-line">
                            <h4 class="text-xs font-bold text-ink mb-2">Today's Overview</h4>
                            @if(!empty($this->liveOverviewLines))
                                <ul class="space-y-1 text-xs text-ink">
                                    @foreach($this->liveOverviewLines as $line)
                                        <li class="flex items-start">
                                            <span class="text-accent font-bold mr-2">•</span>
                                            <span>{{ $line }}</span>
                                        </li>
                                    @endforeach
                                </ul>
                            @else
                                <p class="text-xs italic text-ink-light">Enter metrics above to preview…</p>
                            @endif
                        </div>

                        <div class="bg-surface-muted rounded-[var(--radius-sm)] p-4 border border-line">
                            <h4 class="text-xs font-bold text-ink mb-2">Forecast for Tomorrow</h4>
                            @if(!empty($this->liveForecastLines))
                                <ul class="space-y-1 text-xs text-ink">
                                    @foreach($this->liveForecastLines as $line)
                                        <li class="flex items-start">
                                            <span class="text-accent font-bold mr-2">•</span>
                                            <span>{{ $line }}</span>
                                        </li>
                                    @endforeach
                                </ul>
                            @else
                                <p class="text-xs italic text-ink-light">Enter forecast metrics above to preview…</p>
                            @endif
                        </div>
                    </div>
                </details>
            </div>

        <!-- Tab 2: Guest Experience & Concern -->
        @elseif($currentTab === 'guest_experience')
            <div class="space-y-5">
                <div class="pb-4 border-b border-line">
                    <h2 class="text-lg font-bold text-ink">2. Guest Experience &amp; Concern</h2>
                    <p class="text-xs text-ink-muted mt-1">
                        Narrative paragraph for guest feedback, compliments, complaints, and resolutions. Line breaks are preserved.
                    </p>
                </div>

                <div>
                    <label for="guest_experience" class="sr-only">Guest Experience &amp; Concern</label>
                    <textarea
                        id="guest_experience"
                        wire:model.live.debounce.1500ms="formData.guest_experience"
                        rows="9"
                        class="ds-input leading-relaxed"
                        placeholder="Enter guest feedback, compliments, complaints, and resolution details…"
                    >{{ $formData['guest_experience'] ?? '' }}</textarea>
                </div>
            </div>

        <!-- Tab 3: Departmental Activities -->
        @elseif($currentTab === 'departmental_activities')
            <div wire:key="tab-departmental-activities" class="space-y-6" data-departmental-activities="true">
                <div class="pb-4 border-b border-line">
                    <h2 class="text-lg font-bold text-ink">3. Departmental Activities</h2>
                    <p class="text-xs text-ink-muted mt-1">
                        Operational tasks and updates per department. Bullet markers are cleaned automatically on paste.
                    </p>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <x-list-input
                        prefix="1"
                        name="engineering"
                        label="Engineering"
                        wire:model.live.debounce.1500ms="formData.engineering"
                        :value="$formData['engineering'] ?? ''"
                        placeholder="Tasks, repairs, HVAC, generator logs…"
                        rows="4"
                        data-department-input="true"
                    />

                    <x-list-input
                        prefix="2"
                        name="fb_production"
                        label="F&B — Production"
                        wire:model.live.debounce.1500ms="formData.fb_production"
                        :value="$formData['fb_production'] ?? ''"
                        placeholder="Kitchen prep, bakery, banquet production…"
                        rows="4"
                        data-department-input="true"
                    />

                    <x-list-input
                        prefix="3"
                        name="fb_service"
                        label="F&B — Service"
                        wire:model.live.debounce.1500ms="formData.fb_service"
                        :value="$formData['fb_service'] ?? ''"
                        placeholder="Restaurant seating, bar, room service…"
                        rows="4"
                        data-department-input="true"
                    />

                    <x-list-input
                        prefix="4"
                        name="housekeeping"
                        label="Housekeeping"
                        wire:model.live.debounce.1500ms="formData.housekeeping"
                        :value="$formData['housekeeping'] ?? ''"
                        placeholder="Room turnover, linen inventory, public areas…"
                        rows="4"
                        data-department-input="true"
                    />

                    <x-list-input
                        prefix="5"
                        name="spa"
                        label="SPA"
                        wire:model.live.debounce.1500ms="formData.spa"
                        :value="$formData['spa'] ?? ''"
                        placeholder="Spa appointments, inventory, wellness…"
                        rows="4"
                        data-department-input="true"
                    />

                    <x-list-input
                        prefix="6"
                        name="security"
                        label="Security"
                        wire:model.live.debounce.1500ms="formData.security"
                        :value="$formData['security'] ?? ''"
                        placeholder="Patrol rounds, access checks, perimeter…"
                        rows="4"
                        data-department-input="true"
                    />

                    <div class="md:col-span-2">
                        <x-list-input
                            prefix="7"
                            name="it"
                            label="IT"
                            wire:model.live.debounce.1500ms="formData.it"
                            :value="$formData['it'] ?? ''"
                            placeholder="Network status, PMS / POS systems, hardware maintenance…"
                            rows="4"
                            data-department-input="true"
                        />
                    </div>
                </div>
            </div>

        <!-- Tab 4: Operational Updates -->
        @elseif($currentTab === 'operational_updates')
            <div class="space-y-5">
                <div class="pb-4 border-b border-line">
                    <h2 class="text-lg font-bold text-ink">4. Operational Updates</h2>
                    <p class="text-xs text-ink-muted mt-1">
                        Inter-department notices, deep-cleaning schedules, or facility announcements.
                    </p>
                </div>

                <x-list-input
                    name="operational_updates"
                    label="Updates"
                    wire:model.live.debounce.1500ms="formData.operational_updates"
                    :value="$formData['operational_updates'] ?? ''"
                    placeholder="Paste or type general operational updates…"
                    rows="8"
                />
            </div>

        <!-- Tab 5: Activities and Works Plan -->
        @elseif($currentTab === 'activities_works_plan')
            <div class="space-y-5">
                <div class="pb-4 border-b border-line">
                    <h2 class="text-lg font-bold text-ink">5. Activities and Works Plan</h2>
                    <p class="text-xs text-ink-muted mt-1">
                        Upcoming projects, preventive maintenance, vendor visits, or scheduled inspections.
                    </p>
                </div>

                <x-list-input
                    name="activities_works_plan"
                    label="Planned activities"
                    wire:model.live.debounce.1500ms="formData.activities_works_plan"
                    :value="$formData['activities_works_plan'] ?? ''"
                    placeholder="Paste or type planned activities and works…"
                    rows="8"
                />
            </div>
        @endif

        <!-- Action / Navigation Footer -->
        <div class="mt-8 pt-6 border-t border-line flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
            <div>
                @if($this->hasPreviousTab)
                    <button type="button"
                            wire:click="previous"
                            class="btn btn--secondary btn--sm">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7" />
                        </svg>
                        <span>Previous</span>
                    </button>
                @endif
            </div>

            <div class="flex flex-wrap items-center gap-2.5">
                @if($report->isDraft() || auth()->user()->isAdmin())
                    <button type="button"
                            wire:click="save"
                            wire:loading.attr="disabled"
                            class="btn btn--secondary btn--sm">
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
                            class="btn btn--primary btn--sm">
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
                        <a href="{{ route('reports.preview', $report) }}" class="btn btn--accent btn--sm">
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
