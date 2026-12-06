<div class="w-full pb-16 space-y-6">
    <!-- Page Header -->
    <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 pb-6 border-b border-line">
        <div>
            <span class="eyebrow-pill">Settings</span>
            <h1 class="mt-3 text-2xl sm:text-3xl font-bold tracking-tight text-ink">WhatsApp Settings</h1>
            <p class="mt-1.5 text-sm text-ink-muted">
                Atur daftar nomor WhatsApp penerima dan aktifkan/matikan fitur kirim langsung tanpa copy.
            </p>
        </div>
    </div>

    @if ($statusMessage !== '')
        <div class="card-surface p-3.5 border-l-4 border-l-green flex items-center justify-between gap-3">
            <span class="text-xs font-medium text-ink">{{ $statusMessage }}</span>
            <button type="button" wire:click="$set('statusMessage', '')" class="text-xs text-ink-muted hover:text-ink">Tutup</button>
        </div>
    @endif

    <!-- Master Toggle Card -->
    <div class="card-surface p-5 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h2 class="text-sm font-bold text-ink">Direct Send WhatsApp (Tanpa Copy)</h2>
            <p class="text-xs text-ink-muted mt-1">
                Jika aktif, pengguna bisa memilih nomor tujuan dari daftar dan langsung membuka link <code>wa.me</code> dengan isi laporan.
            </p>
        </div>

        <button
            type="button"
            wire:click="toggleDirectSend"
            class="inline-flex items-center gap-2.5 px-4 py-2 rounded-full text-xs font-semibold transition-colors cursor-pointer shrink-0 {{ $directSendEnabled ? 'bg-green text-white' : 'bg-surface-muted text-ink-muted border border-line' }}"
            aria-pressed="{{ $directSendEnabled ? 'true' : 'false' }}"
        >
            <span class="h-2 w-2 rounded-full {{ $directSendEnabled ? 'bg-white' : 'bg-ink-light' }}"></span>
            <span>{{ $directSendEnabled ? 'Aktif (ON)' : 'Nonaktif (OFF)' }}</span>
        </button>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Add / Edit Form -->
        <div class="card-surface p-5 h-fit">
            <h3 class="text-sm font-bold text-ink mb-4">
                {{ $editingId ? 'Edit Penerima WhatsApp' : 'Tambah Penerima WhatsApp' }}
            </h3>

            <form wire:submit="saveRecipient" class="space-y-4">
                <div>
                    <label for="waName" class="block text-xs font-medium text-ink-muted mb-1.5">Nama / Jabatan *</label>
                    <input id="waName" type="text" wire:model="name" class="ds-input" placeholder="Contoh: General Manager" required>
                    @error('name') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="waPhone" class="block text-xs font-medium text-ink-muted mb-1.5">Nomor WhatsApp *</label>
                    <input id="waPhone" type="text" wire:model="phone" class="ds-input" placeholder="081234567890 atau 6281234567890" required>
                    <p class="text-[11px] text-ink-light mt-1">Awalan 0 otomatis dikonversi ke 62.</p>
                    @error('phone') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="waHotel" class="block text-xs font-medium text-ink-muted mb-1.5">Hotel (Opsional)</label>
                    <select id="waHotel" wire:model="hotelId" class="ds-input">
                        <option value="">Semua Hotel</option>
                        @foreach ($hotels as $hotel)
                            <option value="{{ $hotel->id }}">{{ $hotel->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="flex items-center gap-2 pt-1">
                    <button type="submit" class="btn btn--primary btn--sm">
                        {{ $editingId ? 'Simpan Perubahan' : 'Tambah Nomor' }}
                    </button>
                    @if ($editingId)
                        <button type="button" wire:click="resetForm" class="btn btn--secondary btn--sm">Batal</button>
                    @endif
                </div>
            </form>
        </div>

        <!-- Recipients List -->
        <div class="lg:col-span-2 card-surface overflow-hidden">
            <div class="px-5 py-4 border-b border-line flex items-center justify-between">
                <h3 class="text-sm font-bold text-ink">Daftar Nomor WhatsApp</h3>
                <span class="badge badge--neutral">{{ $recipients->count() }} nomor</span>
            </div>

            @if ($recipients->isNotEmpty())
                <div class="table-region">
                    <table class="ds-table ds-table--responsive">
                        <thead>
                            <tr>
                                <th>Nama</th>
                                <th>No. WhatsApp</th>
                                <th>Hotel</th>
                                <th>Status</th>
                                <th class="text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($recipients as $item)
                                <tr>
                                    <td data-label="Nama" class="font-semibold text-ink">{{ $item->name }}</td>
                                    <td data-label="No. WhatsApp" class="text-xs font-mono text-ink-muted">+{{ $item->phone }}</td>
                                    <td data-label="Hotel" class="text-xs text-ink-muted">{{ $item->hotel?->name ?? 'Semua Hotel' }}</td>
                                    <td data-label="Status">
                                        <span class="badge {{ $item->is_active ? 'badge--positive' : 'badge--neutral' }}">
                                            {{ $item->is_active ? 'Aktif' : 'Nonaktif' }}
                                        </span>
                                    </td>
                                    <td data-label="Aksi" class="text-right whitespace-nowrap">
                                        <div class="inline-flex items-center gap-1.5">
                                            <button type="button" wire:click="editRecipient({{ $item->id }})" class="btn btn--secondary btn--sm">Edit</button>
                                            <button type="button" wire:click="toggleRecipientActive({{ $item->id }})" class="btn btn--secondary btn--sm">
                                                {{ $item->is_active ? 'Nonaktifkan' : 'Aktifkan' }}
                                            </button>
                                            <button type="button" wire:click="deleteRecipient({{ $item->id }})" wire:confirm="Hapus nomor {{ $item->name }}?" class="btn btn--secondary btn--sm text-red-600">Hapus</button>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <div class="px-5 py-10 text-center text-xs text-ink-muted">
                    Belum ada nomor WhatsApp penerima. Tambahkan nomor melalui form di samping.
                </div>
            @endif
        </div>
    </div>
</div>
