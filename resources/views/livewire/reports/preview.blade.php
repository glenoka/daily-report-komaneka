<div class="max-w-5xl mx-auto pb-16">
    <!-- Notifications & Flash Messages -->
    <div class="print:hidden space-y-3 mb-6">
        @if (session()->has('success'))
            <div class="card-surface p-4 text-sm text-ink flex items-center gap-2.5" role="status">
                <svg class="w-4 h-4 text-green shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                <span>{{ session('success') }}</span>
            </div>
        @endif

        @if (session()->has('info'))
            <div class="card-surface bg-badge-bg p-4 text-sm text-ink flex items-center gap-2.5" role="status">
                <svg class="w-4 h-4 text-accent shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                <span>{{ session('info') }}</span>
            </div>
        @endif

        @if ($exportError)
            <div class="card-surface p-4 text-sm text-ink flex flex-wrap items-center justify-between gap-3" role="alert">
                <div class="flex items-center gap-2.5">
                    <svg class="w-4 h-4 text-purple shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    <span>{{ $exportError }}</span>
                </div>
                @if ($failedFormat)
                    <button wire:click="retryExport('{{ $failedFormat }}')"
                            type="button"
                            class="btn btn--primary btn--sm">
                        Retry {{ strtoupper($failedFormat) }} export
                    </button>
                @endif
            </div>
        @endif
    </div>

    <!-- Top Bar: Status, primary action, and download/print menu -->
    <div class="print:hidden mb-8 flex flex-col lg:flex-row lg:items-end lg:justify-between gap-4 pb-6 border-b border-line">
        <div>
            <div class="flex flex-wrap items-center gap-2">
                <span class="eyebrow-pill">Document preview</span>
                <span class="badge {{ $report->isCompleted() ? 'badge--positive' : 'badge--neutral' }}">
                    <span class="h-1.5 w-1.5 rounded-full {{ $report->isCompleted() ? 'bg-green' : 'bg-ink-light' }}" aria-hidden="true"></span>
                    {{ ucfirst($previewData['status']) }}
                </span>
            </div>
            <h1 class="mt-3 text-2xl sm:text-3xl font-bold tracking-tight text-ink">
                Consolidated Document Preview
            </h1>
            <p class="mt-1.5 text-sm text-ink-muted">
                Official document format for <span class="font-semibold text-ink">{{ $previewData['hotel_name'] }}</span>
                <span class="mx-2" aria-hidden="true">·</span>
                <span>{{ $previewData['day_name'] }}, {{ $previewData['report_date'] }}</span>
            </p>
        </div>

        <div class="flex flex-wrap items-center gap-2.5">
            <span class="badge {{ $previewData['is_complete'] ? 'badge--positive' : 'badge--neutral' }} tabular-nums">
                <span class="h-1.5 w-1.5 rounded-full {{ $previewData['is_complete'] ? 'bg-green' : 'bg-ink-light' }}" aria-hidden="true"></span>
                {{ $previewData['filled_sections'] }} / {{ $previewData['total_sections'] }} sections filled
            </span>

            @if ($report->isDraft())
                @can('finalize', $report)
                    <button wire:click="finalizeReport"
                            wire:loading.attr="disabled"
                            type="button"
                            class="btn btn--primary btn--sm">
                        <span wire:loading.remove wire:target="finalizeReport" class="inline-flex items-center gap-1.5">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                            </svg>
                            <span>Publish report</span>
                        </span>
                        <span wire:loading wire:target="finalizeReport" class="inline-flex items-center gap-1.5">
                            <span>Publishing…</span>
                        </span>
                    </button>
                @endcan
            @else
                @can('reopen', $report)
                    <button wire:click="reopenReport"
                            wire:confirm="Reopening will set the report back to Draft so it can be edited. Continue?"
                            type="button"
                            class="btn btn--primary btn--sm">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                        </svg>
                        <span>Revise report</span>
                    </button>
                @endcan
            @endif

            <!-- Download / print menu -->
            <button id="report-actions-trigger"
                    data-report-actions-trigger
                    type="button"
                    class="report-actions-trigger inline-flex items-center justify-center w-9 h-9 transition-colors"
                    aria-label="Download or print report"
                    aria-haspopup="menu"
                    aria-expanded="false"
                    commandfor="report-actions-menu"
                    command="toggle-popover">
                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20" aria-hidden="true">
                    <path d="M10 6a1.5 1.5 0 110-3 1.5 1.5 0 010 3zm0 5.5a1.5 1.5 0 110-3 1.5 1.5 0 010 3zm0 5.5a1.5 1.5 0 110-3 1.5 1.5 0 010 3z" />
                </svg>
            </button>
            <div id="report-actions-menu"
                 data-report-actions-menu
                 popover="auto"
                 class="report-actions-menu">
                <div focusgroup="menu nomemory"
                     aria-labelledby="report-actions-trigger"
                     data-report-actions-items
                     class="report-actions-menu__items">
                    <a href="{{ route('reports.export.docx', $report) }}"
                       class="report-actions-menu__item"
                       title="Export and download as Word (.docx)">
                        <svg fill="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8l-6-6zm1 7V3.5L18.5 9H15z" />
                        </svg>
                        <span>Download Word</span>
                    </a>
                    <a href="{{ route('reports.export.pdf', $report) }}"
                       class="report-actions-menu__item"
                       title="Export and download as PDF (.pdf)">
                        <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 16V4m0 12-4-4m4 4 4-4M4 17.5v1.25A1.25 1.25 0 0 0 5.25 20h13.5A1.25 1.25 0 0 0 20 18.75V17.5" />
                        </svg>
                        <span>Download PDF</span>
                    </a>
                    <button type="button" onclick="window.print()" class="report-actions-menu__item">
                        <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z" />
                        </svg>
                        <span>Print</span>
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Document-like Paper Sheet (Centered) -->
    <div class="card-surface p-6 sm:p-10 md:p-14 max-w-4xl mx-auto shadow-md print:shadow-none print:border-none print:p-0 print:max-w-none text-ink">
        <!-- Greeting & Introduction Lines -->
        <div class="space-y-2 mb-8 text-sm md:text-base leading-relaxed text-ink">
            <p class="font-bold text-ink">
                {{ $previewData['greeting'] }}
            </p>
            <p class="italic text-ink-muted">
                {{ $previewData['intro'] }}
            </p>
        </div>

        <!-- Sections in Official Template Order -->
        <div class="space-y-8">
            @foreach($previewData['tabs'] as $tIndex => $tab)
                <section class="group relative pt-5 pb-2 border-t border-line first:border-t-0 first:pt-0">
                    <!-- Tab / Main Section Heading with Edit Link -->
                    <div class="flex items-center justify-between gap-3 mb-4">
                        <h2 class="text-sm md:text-base font-bold text-ink flex items-center">
                            <span class="mr-2">{{ $tIndex + 1 }}.</span>
                            <span>{{ $tab['title'] }}</span>
                        </h2>

                        <a href="{{ $tab['edit_url'] }}"
                           class="print:hidden btn btn--accent btn--sm opacity-90 group-hover:opacity-100"
                           title="Edit this section in wizard">
                            <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z" />
                            </svg>
                            <span>Edit section</span>
                        </a>
                    </div>

                    <!-- Individual Fields / Subsections -->
                    <div class="space-y-5 pl-3 md:pl-5">
                        @foreach($tab['sections'] as $sec)
                            <div class="space-y-1.5">
                                @if(count($tab['sections']) > 1 || $tab['key'] === 'departmental_activities')
                                    <h3 class="text-xs md:text-sm font-bold text-ink">
                                        {{ $sec['title'] }}
                                    </h3>
                                @endif

                                @if($sec['field_type'] === 'text')
                                    @if(!$sec['is_empty'])
                                        <div class="text-xs md:text-sm text-ink leading-relaxed whitespace-pre-line pl-1">
                                            {{ $sec['content'] }}
                                        </div>
                                    @else
                                        <p class="text-xs italic text-ink-light pl-1">
                                            (No guest experience or concern reported)
                                        </p>
                                    @endif
                                @else
                                    @if(!$sec['is_empty'])
                                        <ul class="space-y-1 text-xs md:text-sm text-ink leading-relaxed list-none pl-1">
                                            @foreach($sec['items'] as $item)
                                                <li class="flex items-start">
                                                    <span class="inline-block w-4 text-ink-muted shrink-0 font-bold">•</span>
                                                    <span class="flex-1 whitespace-pre-wrap">{{ $item }}</span>
                                                </li>
                                            @endforeach
                                        </ul>
                                    @else
                                        <p class="text-xs italic text-ink-light pl-1">
                                            (No items reported)
                                        </p>
                                    @endif
                                @endif
                            </div>
                        @endforeach
                    </div>
                </section>
            @endforeach
        </div>
    </div>

    <!-- WhatsApp Report / Markdown Preview Section -->
    <div x-data="{
        copied: false,
        copySuccessMessage: '',
        expanded: true,
        copyWhatsApp() {
            const text = $refs.whatsappContent.value;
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
                alert('Copying failed. Please manually select the text below and copy.');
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
    }" class="mt-8 card-surface p-6 md:p-8 max-w-4xl mx-auto shadow-md print:hidden">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between pb-4 border-b border-line gap-3">
            <div class="flex items-center gap-3">
                <div class="h-10 w-10 rounded-xl bg-surface-muted border border-line flex items-center justify-center text-green-dark shrink-0">
                    <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path d="M12.031 2C6.492 2 2 6.492 2 12.031c0 1.97.57 3.82 1.56 5.39l-1.04 3.81 3.91-1.02c1.51.92 3.28 1.45 5.17 1.45 5.54 0 10.031-4.492 10.031-10.031S17.57 2 12.031 2zm0 18.32c-1.67 0-3.23-.46-4.58-1.27l-.33-.2-2.31.61.62-2.25-.22-.35c-.9-1.42-1.42-3.1-1.42-4.86 0-4.6 3.75-8.35 8.35-8.35s8.35 3.75 8.35 8.35-3.75 8.35-8.35 8.35zm4.58-6.24c-.25-.13-1.48-.73-1.71-.81-.23-.08-.4-.13-.57.13-.17.25-.66.81-.81.98-.15.17-.3.19-.55.06-.25-.13-1.06-.39-2.02-1.24-.75-.67-1.25-1.49-1.4-1.74-.15-.25-.02-.39.11-.51.11-.11.25-.3.38-.45.13-.15.17-.25.25-.42.08-.17.04-.32-.02-.45-.06-.13-.57-1.37-.78-1.87-.21-.5-.41-.43-.57-.44h-.49c-.17 0-.45.06-.68.32-.23.25-.89.87-.89 2.12s.91 2.46 1.04 2.63c.13.17 1.8 2.75 4.36 3.85.61.26 1.09.42 1.46.54.61.2 1.17.17 1.61.1.49-.07 1.48-.61 1.69-1.2.21-.59.21-1.1.15-1.2-.06-.1-.23-.17-.48-.3z"/>
                    </svg>
                </div>
                <div>
                    <h3 class="text-base font-bold text-ink">
                        WhatsApp Report / Markdown Preview
                    </h3>
                    <p class="text-xs text-ink-muted">
                        Formatted with single-asterisk bold and clean list markers for direct WhatsApp pasting.
                    </p>
                </div>
            </div>

            <div class="flex items-center gap-2">
                <button type="button"
                        @click="copyWhatsApp"
                        class="btn btn--primary btn--sm">
                    <template x-if="!copied">
                        <span class="inline-flex items-center gap-1.5">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z" />
                            </svg>
                            <span>Copy WhatsApp report</span>
                        </span>
                    </template>
                    <template x-if="copied">
                        <span class="inline-flex items-center gap-1.5">
                            <svg class="w-4 h-4 text-green" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                            </svg>
                            <span>Report copied</span>
                        </span>
                    </template>
                </button>

                <button type="button"
                        @click="expanded = !expanded"
                        class="inline-flex h-9 w-9 items-center justify-center rounded-full border border-line bg-surface text-ink-muted hover:bg-surface-muted hover:text-ink"
                        :title="expanded ? 'Collapse preview' : 'Expand preview'"
                        :aria-expanded="expanded"
                        aria-label="Toggle WhatsApp preview">
                    <svg class="w-4 h-4 transition-transform" :class="expanded ? 'rotate-180' : ''" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7" />
                    </svg>
                </button>
            </div>
        </div>

        <div x-show="copySuccessMessage" x-cloak class="mt-3 p-2.5 bg-surface-muted border border-line text-ink text-xs rounded-lg flex items-center gap-2">
            <svg class="w-4 h-4 text-green shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
            </svg>
            <span x-text="copySuccessMessage"></span>
        </div>

        <div x-show="expanded" class="mt-4">
            <textarea x-ref="whatsappContent" readonly class="ds-input h-80 font-mono text-xs bg-surface-muted whitespace-pre leading-relaxed select-all">{{ $whatsAppMarkdown }}</textarea>
        </div>
    </div>
</div>
