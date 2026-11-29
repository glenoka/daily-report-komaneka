<div class="max-w-5xl mx-auto pb-16 space-y-6">
    <!-- Toast Notifications -->
    @if (session()->has('success'))
        <div x-data="{ show: true }"
             x-show="show"
             x-init="setTimeout(() => show = false, 5000)"
             x-transition:enter="transition ease-out duration-300"
             x-transition:enter-start="opacity-0 -translate-y-2"
             x-transition:enter-end="opacity-100 translate-y-0"
             x-transition:leave="transition ease-in duration-200"
             x-transition:leave-start="opacity-100 translate-y-0"
             x-transition:leave-end="opacity-0 -translate-y-2"
             class="card-surface p-4 border-l-4 border-l-green flex items-center justify-between gap-3">
            <div class="flex items-center gap-3">
                <div class="h-8 w-8 rounded-full bg-green/10 text-green flex items-center justify-center shrink-0">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                    </svg>
                </div>
                <p class="text-sm font-medium text-ink">{{ session('success') }}</p>
            </div>
            <button type="button" @click="show = false" class="text-ink-light hover:text-ink" aria-label="Dismiss notification">
                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>
        </div>
    @endif

    @if (session()->has('error'))
        <div class="card-surface p-4 border-l-4 border-l-red-500 flex items-center gap-3">
            <span class="text-sm font-medium text-red-600">{{ session('error') }}</span>
        </div>
    @endif

    <!-- Page Header -->
    <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 pb-6 border-b border-line">
        <div>
            <span class="eyebrow-pill">Administration</span>
            <h1 class="mt-3 text-2xl sm:text-3xl font-bold tracking-tight text-ink">Hotels &amp; Settings</h1>
            <p class="mt-1.5 text-sm text-ink-muted">
                Configure hotel name, WhatsApp &amp; DOCX report header/footer templates, and automatic database backups.
            </p>
        </div>

        <div class="flex flex-wrap items-center gap-2.5 shrink-0">
            <button type="button" wire:click="openCreateModal" class="btn btn--primary">
                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                </svg>
                <span>Add Hotel</span>
            </button>
        </div>
    </div>

    <!-- 3-Column Hotels & Settings Table -->
    <div class="card-surface overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-surface-muted/60 text-[11px] font-semibold uppercase tracking-wider text-ink-muted border-b border-slate-100">
                        <th class="px-5 py-3.5 w-1/4">Nama Hotel</th>
                        <th class="px-5 py-3.5 w-5/12">Template Header &amp; Footer (WhatsApp &amp; DOCX)</th>
                        <th class="px-5 py-3.5 w-1/3">Auto Backup Database</th>
                    </tr>
                </thead>
                <tbody class="text-sm divide-y divide-slate-100">
                    @forelse ($hotels as $hotel)
                        @php
                            $rawHeader = $hotel->whatsapp_header_template ?: \App\Models\Hotel::defaultHeaderTemplate();
                            $renderedHeader = $formatter->render($rawHeader, now(), $hotel->name);
                            $renderedFooter = $formatter->render($hotel->whatsapp_footer_template, now(), $hotel->name);
                        @endphp
                        <tr class="hover:bg-surface-muted/40 transition-colors align-top" wire:key="hotel-row-{{ $hotel->id }}">
                            <!-- Column 1: Nama Hotel -->
                            <td class="px-5 py-4">
                                <div class="flex items-start gap-3">
                                    <div class="h-9 w-9 rounded-full bg-badge-bg text-accent flex items-center justify-center text-xs font-bold shrink-0">
                                        {{ strtoupper(substr($hotel->name, 0, 2)) }}
                                    </div>
                                    <div class="min-w-0">
                                        <p class="font-semibold text-ink">{{ $hotel->name }}</p>
                                        <div class="mt-2">
                                            <button type="button"
                                                    wire:click="openEditModal({{ $hotel->id }})"
                                                    class="btn btn--accent btn--sm">
                                                Edit Settings
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </td>

                            <!-- Column 2: Template Header & Footer -->
                            <td class="px-5 py-4 space-y-2.5">
                                <div>
                                    <span class="text-[11px] font-semibold uppercase tracking-wider text-ink-muted">Header Preview</span>
                                    <div class="mt-1 rounded-xl border border-slate-100 bg-surface-muted/70 px-3 py-2 text-xs text-ink whitespace-pre-line leading-relaxed">{{ $renderedHeader }}</div>
                                </div>

                                @if ($renderedFooter !== '')
                                    <div>
                                        <span class="text-[11px] font-semibold uppercase tracking-wider text-ink-muted">Footer Preview</span>
                                        <div class="mt-1 rounded-xl border border-slate-100 bg-surface-muted/70 px-3 py-2 text-xs text-ink-muted whitespace-pre-line leading-relaxed">{{ $renderedFooter }}</div>
                                    </div>
                                @else
                                    <p class="text-[11px] text-ink-light italic">Footer: (Not set — optional)</p>
                                @endif
                            </td>

                            <!-- Column 3: Auto Backup Database -->
                            <td class="px-5 py-4 space-y-2.5">
                                <div class="flex flex-wrap items-center gap-2">
                                    @if ($hotel->auto_backup_enabled)
                                        <span class="badge badge--positive">
                                            <span class="h-1.5 w-1.5 rounded-full bg-green" aria-hidden="true"></span>
                                            Enabled
                                        </span>
                                        <span class="text-xs text-ink-muted">
                                            {{ ucfirst($hotel->auto_backup_frequency) }}
                                            @if ($hotel->auto_backup_frequency !== 'hourly')
                                                at {{ $hotel->auto_backup_time }}
                                            @endif
                                        </span>
                                    @else
                                        <span class="badge badge--neutral">
                                            <span class="h-1.5 w-1.5 rounded-full bg-ink-light" aria-hidden="true"></span>
                                            Disabled
                                        </span>
                                    @endif
                                </div>

                                <div class="text-xs text-ink-muted space-y-0.5">
                                    <p>Retention: <span class="font-medium text-ink">{{ $hotel->auto_backup_retention }} backups</span></p>
                                    <p>
                                        Last backup:
                                        @if ($hotel->last_backup_at)
                                            <span class="font-medium text-ink">{{ $hotel->last_backup_at->format('d M Y, H:i') }}</span>
                                        @else
                                            <span class="text-ink-light">Never</span>
                                        @endif
                                    </p>
                                </div>

                                <div class="pt-1 flex flex-wrap items-center gap-2">
                                    <button type="button"
                                            wire:click="runBackupNow({{ $hotel->id }})"
                                            wire:loading.attr="disabled"
                                            wire:target="runBackupNow({{ $hotel->id }})"
                                            class="btn btn--secondary btn--sm">
                                        <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M20.25 6.375c0 2.278-3.694 4.125-8.25 4.125S3.75 8.653 3.75 6.375m16.5 0c0-2.278-3.694-4.125-8.25-4.125S3.75 4.097 3.75 6.375m16.5 0v11.25c0 2.278-3.694 4.125-8.25 4.125s-8.25-1.847-8.25-4.125V6.375m16.5 5.625c0 2.278-3.694 4.125-8.25 4.125s-8.25-1.847-8.25-4.125" />
                                        </svg>
                                        <span wire:loading.remove wire:target="runBackupNow({{ $hotel->id }})">Backup Now</span>
                                        <span wire:loading wire:target="runBackupNow({{ $hotel->id }})">Backing up…</span>
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="3" class="px-5 py-10 text-center text-sm text-ink-muted">
                                No hotels configured yet. Click <span class="font-semibold text-ink">Add Hotel</span> to create one.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Recent Database Backups -->
    <div class="card-surface overflow-hidden">
        <div class="px-5 py-4 border-b border-slate-100 flex items-center justify-between gap-3">
            <div>
                <h2 class="text-sm font-bold text-ink">Database Backup Files</h2>
                <p class="text-xs text-ink-muted mt-0.5">Stored in <code class="font-mono text-[11px]">storage/app/backups</code>. Run <code class="font-mono text-[11px]">php artisan schedule:work</code> for automatic schedule.</p>
            </div>
            <span class="badge badge--neutral tabular-nums">{{ count($backups) }} {{ count($backups) === 1 ? 'file' : 'files' }}</span>
        </div>

        @if (!empty($backups))
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-surface-muted/60 text-[11px] font-semibold uppercase tracking-wider text-ink-muted border-b border-slate-100">
                            <th class="px-5 py-3">Filename</th>
                            <th class="px-5 py-3">Size</th>
                            <th class="px-5 py-3">Created</th>
                            <th class="px-5 py-3 text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="text-xs divide-y divide-slate-100">
                        @foreach ($backups as $file)
                            <tr class="hover:bg-surface-muted/40 transition-colors" wire:key="backup-file-{{ $file['name'] }}">
                                <td class="px-5 py-3 font-mono text-ink">{{ $file['name'] }}</td>
                                <td class="px-5 py-3 text-ink-muted tabular-nums">{{ number_format($file['size'] / 1024, 1) }} KB</td>
                                <td class="px-5 py-3 text-ink-muted tabular-nums">{{ date('d M Y, H:i:s', $file['modified_at']) }}</td>
                                <td class="px-5 py-3">
                                    <div class="flex items-center justify-end gap-2">
                                        <button type="button"
                                                wire:click="downloadBackup('{{ $file['name'] }}')"
                                                class="btn btn--accent btn--sm">
                                            Download
                                        </button>
                                        <button type="button"
                                                wire:click="deleteBackup('{{ $file['name'] }}')"
                                                class="btn btn--sm border border-red-200 bg-red-50 text-red-600 hover:bg-red-100">
                                            Delete
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <div class="px-5 py-8 text-center text-xs text-ink-muted">
                No backup files yet. Click <span class="font-semibold text-ink">Backup Now</span> to create your first snapshot.
            </div>
        @endif
    </div>

    <!-- Edit Hotel & Settings Modal -->
    @if ($showEditModal)
        <div class="fixed inset-0 z-50 flex items-center justify-center p-4" style="background: rgba(0, 0, 0, 0.45);" role="dialog" aria-modal="true" aria-labelledby="hotel-modal-title">
            <div class="fixed inset-0" wire:click="closeEditModal"></div>
            <div class="relative z-10 w-full max-w-2xl bg-surface rounded-2xl border border-line shadow-lg overflow-hidden">
                <div class="px-6 py-4 border-b border-line flex items-center justify-between">
                    <div>
                        <h3 id="hotel-modal-title" class="text-base font-bold text-ink">
                            {{ $editingHotelId ? 'Edit Hotel & Settings' : 'Add Hotel' }}
                        </h3>
                        <p class="text-xs text-ink-muted mt-0.5">Changes to header &amp; footer apply to both WhatsApp Markdown and downloaded DOCX files.</p>
                    </div>
                    <button type="button" wire:click="closeEditModal" class="inline-flex h-8 w-8 items-center justify-center rounded-full text-ink-muted hover:bg-surface-muted hover:text-ink" aria-label="Close modal">
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>

                <form wire:submit="save" class="p-6 space-y-5 max-h-[80vh] overflow-y-auto">
                    <!-- 1. Nama Hotel -->
                    <div>
                        <label for="hotel_name" class="block text-sm font-semibold text-ink mb-1.5">Nama Hotel</label>
                        <input id="hotel_name"
                               type="text"
                               wire:model.live.debounce.200ms="name"
                               class="ds-input"
                               placeholder="e.g. Komaneka at Bisma">
                        @error('name')
                            <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- 2. Template Header (WhatsApp & DOCX) -->
                    <div class="space-y-2">
                        <div class="flex items-center justify-between gap-2">
                            <label for="header_template" class="block text-sm font-semibold text-ink">
                                Template Header (WhatsApp &amp; DOCX)
                            </label>
                            <button type="button" wire:click="resetHeaderDefault" class="text-xs font-medium text-accent hover:underline">
                                Reset to default
                            </button>
                        </div>

                        <textarea id="header_template"
                                  wire:model.live.debounce.200ms="whatsappHeaderTemplate"
                                  rows="4"
                                  class="ds-input font-mono text-xs leading-relaxed"
                                  placeholder="Dear Bapak and Ibu,&#10;&#10;We are pleased to share daily report from @{{hotel_name}} on @{{dd, MMMM Do YYYY}} as below:"></textarea>
                        @error('whatsappHeaderTemplate')
                            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                        @enderror

                        <!-- Format Token Helpers -->
                        <div class="flex flex-wrap items-center gap-1.5 text-[11px] text-ink-muted">
                            <span class="font-medium">Placeholders:</span>
                            <button type="button"
                                    x-data
                                    @click="$wire.set('whatsappHeaderTemplate', ($wire.whatsappHeaderTemplate || '') + ' @{{dd, DD MM YYYY}}')"
                                    class="px-2 py-0.5 rounded-full bg-surface-muted border border-line hover:border-accent text-ink font-mono">
                                @{{dd, DD MM YYYY}}
                            </button>
                            <button type="button"
                                    x-data
                                    @click="$wire.set('whatsappHeaderTemplate', ($wire.whatsappHeaderTemplate || '') + ' @{{dd, MMMM Do YYYY}}')"
                                    class="px-2 py-0.5 rounded-full bg-surface-muted border border-line hover:border-accent text-ink font-mono">
                                @{{dd, MMMM Do YYYY}}
                            </button>
                            <button type="button"
                                    x-data
                                    @click="$wire.set('whatsappHeaderTemplate', ($wire.whatsappHeaderTemplate || '') + ' @{{dd, DD MMMM YYYY}}')"
                                    class="px-2 py-0.5 rounded-full bg-surface-muted border border-line hover:border-accent text-ink font-mono">
                                @{{dd, DD MMMM YYYY}}
                            </button>
                            <button type="button"
                                    x-data
                                    @click="$wire.set('whatsappHeaderTemplate', ($wire.whatsappHeaderTemplate || '') + ' @{{hotel_name}}')"
                                    class="px-2 py-0.5 rounded-full bg-surface-muted border border-line hover:border-accent text-ink font-mono">
                                @{{hotel_name}}
                            </button>
                        </div>

                        <!-- Live Header Preview -->
                        <div class="rounded-xl border border-line bg-surface-muted/70 p-3">
                            <div class="flex items-center justify-between mb-1">
                                <span class="text-[11px] font-semibold uppercase tracking-wider text-ink-muted">Live Header Preview</span>
                                <span class="text-[11px] text-ink-light">Sample date: {{ now()->format('d M Y') }}</span>
                            </div>
                            <p class="text-xs text-ink whitespace-pre-line leading-relaxed">{{ $this->headerPreview ?: '(Empty header)' }}</p>
                        </div>
                    </div>

                    <!-- 2b. Template Footer (Optional, WhatsApp & DOCX) -->
                    <div class="space-y-2">
                        <label for="footer_template" class="block text-sm font-semibold text-ink">
                            Template Footer <span class="font-normal text-xs text-ink-muted">(Optional — applies to WhatsApp &amp; DOCX)</span>
                        </label>
                        <textarea id="footer_template"
                                  wire:model.live.debounce.200ms="whatsappFooterTemplate"
                                  rows="3"
                                  class="ds-input font-mono text-xs leading-relaxed"
                                  placeholder="Best regards,&#10;Duty Manager — @{{hotel_name}}"></textarea>
                        @error('whatsappFooterTemplate')
                            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                        @enderror

                        @if ($this->footerPreview !== '')
                            <div class="rounded-xl border border-line bg-surface-muted/70 p-3">
                                <span class="text-[11px] font-semibold uppercase tracking-wider text-ink-muted block mb-1">Live Footer Preview</span>
                                <p class="text-xs text-ink whitespace-pre-line leading-relaxed">{{ $this->footerPreview }}</p>
                            </div>
                        @endif
                    </div>

                    <!-- 3. Auto Backup Database -->
                    <div class="rounded-xl border border-line bg-surface-muted/40 p-4 space-y-4">
                        <div class="flex items-center justify-between gap-3">
                            <div>
                                <h4 class="text-sm font-bold text-ink">Auto Backup Database</h4>
                                <p class="text-xs text-ink-muted">Automatically snapshot the SQLite database on schedule.</p>
                            </div>
                            <label class="inline-flex items-center gap-2 cursor-pointer select-none">
                                <input type="checkbox"
                                       wire:model.live="autoBackupEnabled"
                                       class="h-4 w-4 rounded border-line text-accent focus:ring-accent">
                                <span class="text-xs font-semibold text-ink">Enable</span>
                            </label>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                            <div>
                                <label for="backup_frequency" class="block text-xs font-medium text-ink-muted mb-1">Frequency</label>
                                <select id="backup_frequency" wire:model.live="autoBackupFrequency" class="ds-input">
                                    <option value="hourly">Hourly</option>
                                    <option value="daily">Daily</option>
                                    <option value="weekly">Weekly (Sunday)</option>
                                </select>
                            </div>

                            <div>
                                <label for="backup_time" class="block text-xs font-medium text-ink-muted mb-1">Backup Time</label>
                                <input id="backup_time"
                                       type="time"
                                       wire:model="autoBackupTime"
                                       @if($autoBackupFrequency === 'hourly') disabled @endif
                                       class="ds-input">
                            </div>

                            <div>
                                <label for="backup_retention" class="block text-xs font-medium text-ink-muted mb-1">Keep Last (Files)</label>
                                <input id="backup_retention"
                                       type="number"
                                       min="1"
                                       max="90"
                                       wire:model="autoBackupRetention"
                                       class="ds-input">
                            </div>
                        </div>
                    </div>

                    <div class="pt-4 border-t border-line flex items-center justify-end gap-2">
                        <button type="button" wire:click="closeEditModal" class="btn btn--secondary btn--sm">
                            Cancel
                        </button>
                        <button type="submit" class="btn btn--primary btn--sm" wire:loading.attr="disabled" wire:target="save">
                            <span wire:loading.remove wire:target="save">Save Settings</span>
                            <span wire:loading wire:target="save">Saving…</span>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    @endif
</div>
