<div
    data-hotel="{{ $hotelName }}"
    data-date="{{ $displayDate }}"
    data-occ="{{ $occ }}"
    data-ea="{{ $ea }}"
    data-ed="{{ $ed }}"
    @konsumsi-rows-updated.window="clearTimeout(saveTimer); rows = $event.detail.rows; savedText = '';"
    x-data="{
        screenshotModal: false,
        clearModal: false,
        screenshotDataUrl: '',
        copyStatus: '',
        savedText: '',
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
            const date = $wire.selectedDate;
            this.saveTimer = setTimeout(async () => {
                await $wire.saveRows(JSON.parse(JSON.stringify(this.rows)), date);
                const d = new Date();
                this.savedText = 'Saved ' + d.toTimeString().slice(0, 8);
            }, 600);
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
        },
        buildCanvas() {
            const root = this.$root;
            const hotel = root.dataset.hotel || 'Komaneka at Bisma';
            const dateStr = root.dataset.date || '';
            const occ = root.dataset.occ || '-';
            const ea = root.dataset.ea || '-';
            const ed = root.dataset.ed || '-';

            const scale = 2;
            const pad = 24;
            const tableW = 720;
            const width = tableW + pad * 2;
            const rowH = 26;
            const headerH = 54;
            const statsH = 28;
            const theadH = 44;
            const tfootH = 58;
            const height = pad * 2 + headerH + statsH + theadH + (this.rows.length * rowH) + tfootH;

            const canvas = document.createElement('canvas');
            canvas.width = width * scale;
            canvas.height = height * scale;
            const ctx = canvas.getContext('2d');
            ctx.scale(scale, scale);

            // Background
            ctx.fillStyle = '#ffffff';
            ctx.fillRect(0, 0, width, height);

            // Title & Date
            let y = pad;
            ctx.fillStyle = '#172b2a';
            ctx.font = 'bold 19px Inter, system-ui, -apple-system, sans-serif';
            ctx.textAlign = 'left';
            ctx.textBaseline = 'top';
            ctx.fillText('Consumption List', pad, y);

            ctx.fillStyle = '#64748b';
            ctx.font = '12px Inter, system-ui, -apple-system, sans-serif';
            ctx.fillText(hotel + ' — ' + dateStr, pad, y + 24);

            y += headerH - 6;
            ctx.strokeStyle = '#dbe4e8';
            ctx.lineWidth = 1;
            ctx.beginPath();
            ctx.moveTo(pad, y);
            ctx.lineTo(pad + tableW, y);
            ctx.stroke();
            y += 10;

            // OCC / EA / ED strip
            const stats = [
                ['OCC (Occupancy): ', occ],
                ['EA (Check-ins): ', ea],
                ['ED (Check-outs): ', ed]
            ];
            let sx = pad;
            ctx.textBaseline = 'middle';
            stats.forEach(([label, val]) => {
                ctx.fillStyle = '#64748b';
                ctx.font = '600 11px Inter, system-ui, sans-serif';
                ctx.fillText(label, sx, y + 8);
                sx += ctx.measureText(label).width;

                ctx.fillStyle = '#172b2a';
                ctx.font = 'bold 12px Inter, system-ui, sans-serif';
                ctx.fillText(val, sx, y + 8);
                sx += ctx.measureText(val).width + 24;
            });
            y += statsH - 4;

            // Column widths: No(42), Dept(218), 5 cols * 92 = 460 -> total 720
            const cols = [42, 218, 92, 92, 92, 92, 92];
            const colX = [pad];
            for (let i = 0; i < cols.length; i++) {
                colX.push(colX[i] + cols[i]);
            }

            const drawCell = (x, cy, w, h, text, opts = {}) => {
                if (opts.bg) {
                    ctx.fillStyle = opts.bg;
                    ctx.fillRect(x, cy, w, h);
                }
                ctx.strokeStyle = '#cbd5e1';
                ctx.lineWidth = 1;
                ctx.strokeRect(x, cy, w, h);

                if (text !== '' && text !== null && text !== undefined) {
                    ctx.fillStyle = opts.color || '#172b2a';
                    ctx.font = opts.font || '12px Inter, system-ui, sans-serif';
                    ctx.textAlign = opts.align || 'center';
                    ctx.textBaseline = 'middle';
                    const tx = opts.align === 'left' ? x + 10 : x + w / 2;
                    ctx.fillText(String(text), tx, cy + h / 2);
                }
            };

            // Table Header (2 rows, 22px each)
            const h1 = 22;
            const h2 = 22;
            const thBg = '#edf5f4';
            const thColor = '#0f766e';
            const thFont = 'bold 10px Inter, system-ui, sans-serif';

            drawCell(colX[0], y, cols[0], h1 + h2, 'NO', { bg: thBg, color: thColor, font: thFont });
            drawCell(colX[1], y, cols[1], h1 + h2, 'DEPARTMENT', { bg: thBg, color: thColor, font: thFont, align: 'left' });
            drawCell(colX[2], y, cols[2] + cols[3], h1, 'MORNING', { bg: thBg, color: thColor, font: thFont });
            drawCell(colX[4], y, cols[4] + cols[5], h1, 'AFTERNOON', { bg: thBg, color: thColor, font: thFont });
            drawCell(colX[6], y, cols[6], h1 + h2, 'NIGHT', { bg: thBg, color: thColor, font: thFont });

            drawCell(colX[2], y + h1, cols[2], h2, 'HALAL', { bg: thBg, color: thColor, font: thFont });
            drawCell(colX[3], y + h1, cols[3], h2, 'HARAM', { bg: thBg, color: thColor, font: thFont });
            drawCell(colX[4], y + h1, cols[4], h2, 'HALAL', { bg: thBg, color: thColor, font: thFont });
            drawCell(colX[5], y + h1, cols[5], h2, 'HARAM', { bg: thBg, color: thColor, font: thFont });
            y += h1 + h2;

            // Body rows
            this.rows.forEach((row, idx) => {
                const bg = idx % 2 === 0 ? '#ffffff' : '#f1f5f9';
                drawCell(colX[0], y, cols[0], rowH, idx + 1, { bg, color: '#64748b', font: '12px Inter, system-ui, sans-serif' });
                drawCell(colX[1], y, cols[1], rowH, row.name || '', { bg, color: '#172b2a', font: '600 12px Inter, system-ui, sans-serif', align: 'left' });
                for (let c = 0; c < 5; c++) {
                    const val = row.values[c] !== '' && row.values[c] !== null ? row.values[c] : '';
                    drawCell(colX[2 + c], y, cols[2 + c], rowH, val, { bg, color: '#172b2a', font: '12px Inter, system-ui, sans-serif' });
                }
                y += rowH;
            });

            // Total row
            const totH = 26;
            drawCell(colX[0], y, cols[0] + cols[1], totH, 'TOTAL', { bg: '#edf5f4', color: '#172b2a', font: 'bold 11px Inter, system-ui, sans-serif', align: 'left' });
            for (let c = 0; c < 5; c++) {
                drawCell(colX[2 + c], y, cols[2 + c], totH, this.colTotal(c), { bg: '#edf5f4', color: '#172b2a', font: 'bold 12px Inter, system-ui, sans-serif' });
            }
            y += totH;

            // Grand Total row
            const gtH = 32;
            drawCell(colX[0], y, tableW, gtH, 'GRAND TOTAL   ' + this.grandTotal, { bg: '#d9ecea', color: '#0f766e', font: 'bold 13px Inter, system-ui, sans-serif' });

            return canvas;
        },
        async copyScreenshot() {
            this.copyStatus = 'copying';
            const canvas = this.buildCanvas();
            try {
                if (navigator.clipboard && window.ClipboardItem) {
                    const blob = await new Promise((resolve) => canvas.toBlob(resolve, 'image/png'));
                    await navigator.clipboard.write([new ClipboardItem({ 'image/png': blob })]);
                    this.copyStatus = 'copied';
                    setTimeout(() => { this.copyStatus = ''; }, 2500);
                    return;
                }
            } catch (e) {
                // Clipboard blocked (e.g. non-HTTPS context) - fall through to image modal
            }
            this.screenshotDataUrl = canvas.toDataURL('image/png');
            this.screenshotModal = true;
            this.copyStatus = '';
        },
        async clearTable() {
            clearTimeout(this.saveTimer);
            const date = $wire.selectedDate;
            this.rows = this.rows.map((row) => ({
                name: row.name,
                values: ['', '', '', '', '']
            }));
            this.clearModal = false;
            await $wire.saveRows(JSON.parse(JSON.stringify(this.rows)), date);
            const d = new Date();
            this.savedText = 'Cleared ' + d.toTimeString().slice(0, 8);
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
            <span x-show="savedText !== ''"
                  x-cloak
                  class="inline-flex items-center gap-1.5 text-xs text-green font-medium tabular-nums">
                <span class="h-1.5 w-1.5 rounded-full bg-green" aria-hidden="true"></span>
                <span x-text="savedText"></span>
            </span>

            <label class="inline-flex items-center gap-1.5 text-xs text-ink-muted">
                <span class="sr-only">Date</span>
                <input type="date"
                       wire:model.live="selectedDate"
                       aria-label="Consumption date"
                       class="rounded-lg border border-line bg-surface px-2.5 py-1 text-xs font-medium text-ink focus:border-accent focus:outline-none">
            </label>

            <button type="button"
                    @click="copyScreenshot()"
                    class="btn btn--primary btn--sm cursor-pointer">
                <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z" />
                </svg>
                <span x-text="copyStatus === 'copied' ? 'Copied!' : (copyStatus === 'copying' ? 'Copying…' : 'Copy Image')"></span>
            </button>

            <button type="button"
                    @click="printSheet()"
                    class="btn btn--secondary btn--sm cursor-pointer">
                <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6.72 13.829c-.24.03-.48.062-.72.096m.72-.096a42.415 42.415 0 0 1 10.56 0m-10.56 0L6.34 18m10.94-4.171c.24.03.48.062.72.096m-.72-.096L17.66 18m0 0 .229 2.523a1.125 1.125 0 0 1-1.12 1.227H7.231c-.662 0-1.18-.568-1.12-1.227L6.34 18m11.318 0h1.091A2.25 2.25 0 0 0 21 15.75V9.456c0-1.081-.768-2.015-1.837-2.175a48.055 48.055 0 0 0-1.913-.247M6.34 18H5.25A2.25 2.25 0 0 1 3 15.75V9.456c0-1.081.768-2.015 1.837-2.175a48.041 48.041 0 0 1 1.913-.247m10.5 0a48.536 48.536 0 0 0-10.5 0m10.5 0V3.375c0-.621-.504-1.125-1.125-1.125h-8.25c-.621 0-1.125.504-1.125 1.125v3.659M18 10.5h.008v.008H18V10.5Zm-3 0h.008v.008H15V10.5Z" />
                </svg>
                <span>Print</span>
            </button>

            <button type="button"
                    @click="clearModal = true"
                    class="btn btn--secondary btn--sm text-red-600 hover:bg-red-50 cursor-pointer"
                    title="Clear all numbers in table">
                <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="m14.74 9-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 0 1-2.244 2.077H8.084a2.25 2.25 0 0 1-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 0 0-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 0 1 3.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 0 0-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 0 0-7.5 0" />
                </svg>
                <span>Clean</span>
            </button>
        </div>
    </div>

    <!-- OCC / EA / ED snapshot (Forecast for Tomorrow captured from the previous day's report) -->
    <div class="flex flex-wrap items-center gap-x-6 gap-y-1 text-xs">
        <div class="flex items-baseline gap-1.5">
            <span class="font-semibold uppercase tracking-wider text-ink-muted">OCC <span class="font-normal normal-case">(Occupancy)</span>:</span>
            <span class="font-bold text-ink tabular-nums">{{ $occ }}</span>
        </div>
        <div class="flex items-baseline gap-1.5">
            <span class="font-semibold uppercase tracking-wider text-ink-muted">EA <span class="font-normal normal-case">(Check-ins)</span>:</span>
            <span class="font-bold text-ink tabular-nums">{{ $ea }}</span>
        </div>
        <div class="flex items-baseline gap-1.5">
            <span class="font-semibold uppercase tracking-wider text-ink-muted">ED <span class="font-normal normal-case">(Check-outs)</span>:</span>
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

    <!-- Fallback Screenshot Modal (when browser blocks Clipboard API on HTTP) -->
    <div x-show="screenshotModal"
         x-cloak
         @keydown.escape.window="screenshotModal = false"
         @click="screenshotModal = false"
         class="fixed inset-0 z-[350] flex items-center justify-center p-4 print:hidden"
         style="background: rgba(0, 0, 0, 0.55);"
         role="dialog"
         aria-modal="true">
        <div @click.stop class="bg-surface rounded-2xl border border-line shadow-2xl w-full max-w-2xl max-h-[90vh] flex flex-col overflow-hidden">
            <div class="px-5 py-3 border-b border-line flex items-center justify-between gap-3">
                <div>
                    <h3 class="text-sm font-bold text-ink">Copy Image</h3>
                    <p class="text-[11px] text-ink-muted">Browser blocked direct clipboard on HTTP — right-click the image below and select <strong>Copy image</strong>.</p>
                </div>
                <button type="button"
                        @click="screenshotModal = false"
                        class="h-8 w-8 inline-flex items-center justify-center rounded-full text-ink-muted hover:bg-surface-muted hover:text-ink cursor-pointer"
                        aria-label="Close">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
            <div class="p-4 overflow-y-auto bg-surface-muted/40 flex justify-center">
                <img :src="screenshotDataUrl" alt="Consumption List Screenshot" class="max-w-full rounded-lg border border-slate-300 shadow-sm">
            </div>
        </div>
    </div>

    <!-- Clear Table Confirmation Modal -->
    <div x-show="clearModal"
         x-cloak
         @keydown.escape.window="clearModal = false"
         @click="clearModal = false"
         class="fixed inset-0 z-[350] flex items-center justify-center p-4 print:hidden"
         style="background: rgba(0, 0, 0, 0.45);"
         role="dialog"
         aria-modal="true"
         aria-labelledby="clear-table-title">
        <div @click.stop class="bg-surface rounded-2xl border border-line shadow-2xl w-full max-w-xs p-5 text-center space-y-4">
            <div class="mx-auto h-10 w-10 rounded-full bg-red-50 text-red-600 flex items-center justify-center">
                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="m14.74 9-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 0 1-2.244 2.077H8.084a2.25 2.25 0 0 1-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 0 0-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 0 1 3.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 0 0-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 0 0-7.5 0" />
                </svg>
            </div>
            <div>
                <h3 id="clear-table-title" class="text-sm font-bold text-ink">Clean Table Data?</h3>
                <p class="mt-1 text-xs text-ink-muted">All numbers in the table will be cleared. Department names will remain.</p>
            </div>
            <div class="flex items-center justify-center gap-2">
                <button type="button"
                        @click="clearModal = false"
                        class="btn btn--secondary btn--sm cursor-pointer">
                    Cancel
                </button>
                <button type="button"
                        @click="clearTable()"
                        class="btn btn--sm bg-red-600 text-white hover:bg-red-700 cursor-pointer">
                    Clean All
                </button>
            </div>
        </div>
    </div>
</div>
