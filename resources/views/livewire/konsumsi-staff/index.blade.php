<div
    x-data="{
        previewModal: false,
        saveTimer: null,
        rows: @js($rows),
        colTotal(colIndex) {
            return this.rows.reduce((sum, row) => {
                const v = Number(row.values[colIndex]);
                return sum + (Number.isFinite(v) && v > 0 ? v : 0);
            }, 0);
        },
        get grandTotal() {
            let total = 0;
            for (let i = 0; i < 5; i++) {
                total += this.colTotal(i);
            }
            return total;
        },
        scheduleSave() {
            clearTimeout(this.saveTimer);
            this.saveTimer = setTimeout(() => {
                $wire.saveRows(this.rows);
            }, 500);
        },
        sanitizeNumber(rowIndex, colIndex) {
            const raw = this.rows[rowIndex].values[colIndex];
            if (raw !== '' && Number(raw) < 0) {
                this.rows[rowIndex].values[colIndex] = '';
            }
            this.scheduleSave();
        },
        printSheet() {
            window.print();
        }
    }"
    class="max-w-5xl mx-auto pb-6 space-y-3 print:max-w-none print:pb-0 print:space-y-3"
>
    <!-- Page Header -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 pb-3 border-b border-line print:pb-2">
        <div>
            <h1 class="text-xl sm:text-2xl font-bold tracking-tight text-ink print:text-xl">Consumption List</h1>
            <p class="mt-0.5 text-xs text-ink-muted">
                {{ $hotelName }} — {{ $displayDate }}
            </p>
        </div>

        <div class="flex flex-wrap items-center gap-2.5 shrink-0 print:hidden">
            @if($lastSavedMessage !== '')
                <span class="inline-flex items-center gap-1.5 text-xs text-green font-medium tabular-nums">
                    <span class="h-1.5 w-1.5 rounded-full bg-green" aria-hidden="true"></span>
                    <span>{{ $lastSavedMessage }}</span>
                </span>
            @endif

            <button type="button"
                    @click="previewModal = true"
                    class="btn btn--primary btn--sm">
                <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 0 1 0-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178Z" />
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                </svg>
                <span>Preview</span>
            </button>

            <button type="button"
                    @click="printSheet()"
                    class="btn btn--secondary btn--sm">
                <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6.72 13.829c-.24.03-.48.062-.72.096m.72-.096a42.415 42.415 0 0 1 10.56 0m-10.56 0L6.34 18m10.94-4.171c.24.03.48.062.72.096m-.72-.096L17.66 18m0 0 .229 2.523a1.125 1.125 0 0 1-1.12 1.227H7.231c-.662 0-1.18-.568-1.12-1.227L6.34 18m11.318 0h1.091A2.25 2.25 0 0 0 21 15.75V9.456c0-1.081-.768-2.015-1.837-2.175a48.055 48.055 0 0 0-1.913-.247M6.34 18H5.25A2.25 2.25 0 0 1 3 15.75V9.456c0-1.081.768-2.015 1.837-2.175a48.041 48.041 0 0 1 1.913-.247m10.5 0a48.536 48.536 0 0 0-10.5 0m10.5 0V3.375c0-.621-.504-1.125-1.125-1.125h-8.25c-.621 0-1.125.504-1.125 1.125v3.659M18 10.5h.008v.008H18V10.5Zm-3 0h.008v.008H15V10.5Z" />
                </svg>
                <span>Print</span>
            </button>
        </div>
    </div>

    <!-- Simple Forecast Summary (no card, read-only from Forecast for Tomorrow) -->
    <div class="flex flex-wrap items-center gap-x-6 gap-y-1 text-xs">
        <div class="flex items-baseline gap-1.5">
            <span class="font-semibold uppercase tracking-wider text-ink-muted">OCC <span class="font-normal normal-case">(Occupancy)</span>:</span>
            <span class="font-bold text-ink tabular-nums">{{ $occ }}</span>
        </div>
        <div class="flex items-baseline gap-1.5">
            <span class="font-semibold uppercase tracking-wider text-ink-muted">EA <span class="font-normal normal-case">(Expected Arrival)</span>:</span>
            <span class="font-bold text-ink tabular-nums">{{ $ea }}</span>
        </div>
        <div class="flex items-baseline gap-1.5">
            <span class="font-semibold uppercase tracking-wider text-ink-muted">ED <span class="font-normal normal-case">(Expected Departure)</span>:</span>
            <span class="font-bold text-ink tabular-nums">{{ $ed }}</span>
        </div>
    </div>

    <!-- Consumption Table -->
    <div
        wire:ignore
        class="card-surface overflow-hidden print:shadow-none print:border-line"
    >
        <div class="overflow-x-auto">
            <table class="w-full min-w-[680px] border-collapse text-xs print:min-w-0" aria-label="Consumption list">
                <thead>
                    <tr class="bg-badge-bg/60 text-accent text-[10px] font-bold uppercase tracking-wider">
                        <th rowspan="2" class="border border-slate-300 px-2 py-1 text-center w-10">No</th>
                        <th rowspan="2" class="border border-slate-300 px-2.5 py-1 text-left w-44">Department</th>
                        <th colspan="2" class="border border-slate-300 px-2 py-1 text-center">Morning</th>
                        <th colspan="2" class="border border-slate-300 px-2 py-1 text-center">Afternoon</th>
                        <th rowspan="2" class="border border-slate-300 px-2 py-1 text-center">Night</th>
                    </tr>
                    <tr class="bg-badge-bg/60 text-accent text-[10px] font-bold uppercase tracking-wider">
                        <th class="border border-slate-300 px-2 py-1 text-center">Halal</th>
                        <th class="border border-slate-300 px-2 py-1 text-center">Haram</th>
                        <th class="border border-slate-300 px-2 py-1 text-center">Halal</th>
                        <th class="border border-slate-300 px-2 py-1 text-center">Haram</th>
                    </tr>
                </thead>
                <tbody>
                    <template x-for="(row, rowIndex) in rows" :key="rowIndex">
                        <tr class="odd:bg-surface even:bg-slate-100/85 hover:bg-slate-200/60 transition-colors">
                            <td class="border border-slate-300 px-2 py-0.5 text-center text-ink-muted tabular-nums" x-text="rowIndex + 1"></td>
                            <td class="border border-slate-300 px-2 py-0.5 text-left font-semibold text-ink">
                                <input type="text"
                                       x-model="row.name"
                                       @input="scheduleSave()"
                                       :aria-label="'Department name ' + (rowIndex + 1)"
                                       class="w-full bg-transparent border border-transparent rounded px-1.5 py-0.5 text-xs font-semibold text-ink focus:bg-surface focus:border-accent focus:outline-none print:hidden">
                                <span class="hidden print:inline" x-text="row.name"></span>
                            </td>
                            <template x-for="colIndex in [0, 1, 2, 3, 4]" :key="colIndex">
                                <td class="border border-slate-300 px-1.5 py-0.5 text-center">
                                    <input type="number"
                                           min="0"
                                           step="1"
                                           inputmode="numeric"
                                           x-model="row.values[colIndex]"
                                           @input="sanitizeNumber(rowIndex, colIndex)"
                                           :aria-label="row.name + ', column ' + (colIndex + 1)"
                                           class="w-full bg-transparent border border-transparent rounded px-1 py-0.5 text-center text-xs text-ink tabular-nums focus:bg-surface focus:border-accent focus:outline-none [appearance:textfield] [&::-webkit-outer-spin-button]:appearance-none [&::-webkit-inner-spin-button]:appearance-none print:hidden">
                                    <span class="hidden tabular-nums print:inline" x-text="row.values[colIndex]"></span>
                                </td>
                            </template>
                        </tr>
                    </template>
                </tbody>
                <tfoot>
                    <tr class="bg-badge-bg/40 font-bold text-ink">
                        <td colspan="2" class="border border-slate-300 px-2.5 py-1 text-left uppercase text-[10px] tracking-wider">Total</td>
                        <td class="border border-slate-300 px-2 py-1 text-center tabular-nums" x-text="colTotal(0)"></td>
                        <td class="border border-slate-300 px-2 py-1 text-center tabular-nums" x-text="colTotal(1)"></td>
                        <td class="border border-slate-300 px-2 py-1 text-center tabular-nums" x-text="colTotal(2)"></td>
                        <td class="border border-slate-300 px-2 py-1 text-center tabular-nums" x-text="colTotal(3)"></td>
                        <td class="border border-slate-300 px-2 py-1 text-center tabular-nums" x-text="colTotal(4)"></td>
                    </tr>
                    <tr class="bg-badge-bg/70 font-bold text-accent">
                        <td colspan="7" class="border border-slate-300 px-2.5 py-1.5 text-center tracking-wider uppercase text-[11px]">
                            Grand Total <span class="ml-2 text-sm font-extrabold tabular-nums" x-text="grandTotal"></span>
                        </td>
                    </tr>
                </tfoot>
            </table>
        </div>

        <div class="px-3 py-1.5 border-t border-line text-[11px] text-ink-muted">
            Note: Empty cells do not display 0, but are counted as 0 in the totals.
        </div>
    </div>

    <!-- Compact Preview Modal (fits all data on one screen) -->
    <div x-show="previewModal"
         x-cloak
         @keydown.escape.window="previewModal = false"
         @click="previewModal = false"
         x-transition:enter="transition ease-out duration-150"
         x-transition:enter-start="opacity-0"
         x-transition:enter-end="opacity-100"
         x-transition:leave="transition ease-in duration-100"
         x-transition:leave-start="opacity-100"
         x-transition:leave-end="opacity-0"
         class="fixed inset-0 z-[300] flex items-center justify-center p-3 sm:p-5 print:hidden"
         style="background: rgba(0, 0, 0, 0.5);"
         role="dialog"
         aria-modal="true"
         aria-labelledby="konsumsi-preview-title">
        <div @click.stop
             class="bg-surface rounded-2xl border border-line shadow-2xl w-full max-w-3xl max-h-[92vh] flex flex-col overflow-hidden">
            <!-- Modal Header -->
            <div class="px-5 py-3 border-b border-line flex items-center justify-between gap-3 shrink-0">
                <div>
                    <h2 id="konsumsi-preview-title" class="text-sm font-bold text-ink">Consumption List — Preview</h2>
                    <p class="text-[11px] text-ink-muted">
                        {{ $hotelName }} — {{ $displayDate }}
                    </p>
                </div>
                <div class="flex items-center gap-2">
                    <button type="button"
                            @click="printSheet()"
                            class="btn btn--secondary btn--sm">
                        Print
                    </button>
                    <button type="button"
                            @click="previewModal = false"
                            class="h-8 w-8 inline-flex items-center justify-center rounded-full text-ink-muted hover:bg-surface-muted hover:text-ink cursor-pointer"
                            aria-label="Close preview">
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>
            </div>

            <!-- Modal Body (compact scale so all rows fit on screen) -->
            <div class="p-4 sm:p-5 overflow-y-auto space-y-3">
                <!-- Simple Forecast Strip -->
                <div class="flex flex-wrap items-center gap-x-6 gap-y-1 text-xs">
                    <div>
                        <span class="font-semibold text-ink-muted uppercase">OCC:</span>
                        <span class="font-bold text-ink tabular-nums ml-1">{{ $occ }}</span>
                    </div>
                    <div>
                        <span class="font-semibold text-ink-muted uppercase">EA:</span>
                        <span class="font-bold text-ink tabular-nums ml-1">{{ $ea }}</span>
                    </div>
                    <div>
                        <span class="font-semibold text-ink-muted uppercase">ED:</span>
                        <span class="font-bold text-ink tabular-nums ml-1">{{ $ed }}</span>
                    </div>
                </div>

                <!-- Compact Table -->
                <div class="overflow-x-auto">
                    <table class="w-full border-collapse text-xs">
                        <thead>
                            <tr class="bg-badge-bg/60 text-accent text-[10px] font-bold uppercase tracking-wider">
                                <th rowspan="2" class="border border-slate-300 px-2 py-1 text-center w-9">No</th>
                                <th rowspan="2" class="border border-slate-300 px-2.5 py-1 text-left">Department</th>
                                <th colspan="2" class="border border-slate-300 px-2 py-1 text-center">Morning</th>
                                <th colspan="2" class="border border-slate-300 px-2 py-1 text-center">Afternoon</th>
                                <th rowspan="2" class="border border-slate-300 px-2 py-1 text-center w-16">Night</th>
                            </tr>
                            <tr class="bg-badge-bg/60 text-accent text-[10px] font-bold uppercase tracking-wider">
                                <th class="border border-slate-300 px-2 py-1 text-center w-16">Halal</th>
                                <th class="border border-slate-300 px-2 py-1 text-center w-16">Haram</th>
                                <th class="border border-slate-300 px-2 py-1 text-center w-16">Halal</th>
                                <th class="border border-slate-300 px-2 py-1 text-center w-16">Haram</th>
                            </tr>
                        </thead>
                        <tbody wire:ignore>
                            <template x-for="(row, rowIndex) in rows" :key="'pv-' + rowIndex">
                                <tr class="odd:bg-surface even:bg-slate-100/85">
                                    <td class="border border-slate-300 px-2 py-1 text-center text-ink-muted tabular-nums" x-text="rowIndex + 1"></td>
                                    <td class="border border-slate-300 px-2.5 py-1 text-left font-semibold text-ink" x-text="row.name"></td>
                                    <template x-for="colIndex in [0, 1, 2, 3, 4]" :key="'pv-col-' + colIndex">
                                        <td class="border border-slate-300 px-2 py-1 text-center tabular-nums text-ink" x-text="row.values[colIndex] !== '' ? row.values[colIndex] : ''"></td>
                                    </template>
                                </tr>
                            </template>
                        </tbody>
                        <tfoot wire:ignore>
                            <tr class="bg-badge-bg/40 font-bold text-ink">
                                <td colspan="2" class="border border-slate-300 px-2.5 py-1 text-left uppercase text-[10px] tracking-wider">Total</td>
                                <td class="border border-slate-300 px-2 py-1 text-center tabular-nums" x-text="colTotal(0)"></td>
                                <td class="border border-slate-300 px-2 py-1 text-center tabular-nums" x-text="colTotal(1)"></td>
                                <td class="border border-slate-300 px-2 py-1 text-center tabular-nums" x-text="colTotal(2)"></td>
                                <td class="border border-slate-300 px-2 py-1 text-center tabular-nums" x-text="colTotal(3)"></td>
                                <td class="border border-slate-300 px-2 py-1 text-center tabular-nums" x-text="colTotal(4)"></td>
                            </tr>
                            <tr class="bg-badge-bg/70 font-bold text-accent">
                                <td colspan="7" class="border border-slate-300 px-2.5 py-1.5 text-center tracking-wider uppercase text-[11px]">
                                    Grand Total <span class="ml-2 text-sm font-extrabold tabular-nums" x-text="grandTotal"></span>
                                </td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
