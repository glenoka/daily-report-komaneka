@if ($waDirectSendEnabled ?? false)
    <div
        x-data="{
            selectedPhone: @js($waRecipients->first()?->phone ?? ''),
            get waUrl() {
                if (!this.selectedPhone) return '#';
                const text = $refs.modalWhatsappText ? $refs.modalWhatsappText.value : @js($whatsAppMarkdown);
                return 'https://wa.me/' + this.selectedPhone + '?text=' + encodeURIComponent(text);
            }
        }"
        class="mt-4 mb-2 p-4 sm:p-5 rounded-xl bg-surface-muted border border-line space-y-3"
    >
        <div class="flex items-center justify-between gap-2">
            <label for="waRecipientSelect" class="text-xs font-semibold text-ink">
                Kirim Langsung ke WhatsApp (Tanpa Copy)
            </label>
            @if (auth()->user()?->isAdmin())
                <a href="{{ route('settings.whatsapp') }}" class="text-[11px] text-accent hover:underline">
                    Atur Daftar Nomor
                </a>
            @endif
        </div>

        @if ($waRecipients->isNotEmpty())
            <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-2">
                <select id="waRecipientSelect" x-model="selectedPhone" class="ds-input flex-1 text-xs">
                    @foreach ($waRecipients as $recipient)
                        <option value="{{ $recipient->phone }}">
                            {{ $recipient->name }} (+{{ $recipient->phone }})
                        </option>
                    @endforeach
                </select>

                <a
                    :href="waUrl"
                    target="_blank"
                    rel="noopener noreferrer"
                    class="btn btn--sm bg-green text-white hover:opacity-90 justify-center shrink-0"
                >
                    <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path d="M12.031 2C6.492 2 2 6.492 2 12.031c0 1.97.57 3.82 1.56 5.39l-1.04 3.81 3.91-1.02c1.51.92 3.28 1.45 5.17 1.45 5.54 0 10.031-4.492 10.031-10.031S17.57 2 12.031 2zm0 18.32c-1.67 0-3.23-.46-4.58-1.27l-.33-.2-2.31.61.62-2.25-.22-.35c-.9-1.42-1.42-3.1-1.42-4.86 0-4.6 3.75-8.35 8.35-8.35s8.35 3.75 8.35 8.35-3.75 8.35-8.35 8.35zm4.58-6.24c-.25-.13-1.48-.73-1.71-.81-.23-.08-.4-.13-.57.13-.17.25-.66.81-.81.98-.15.17-.3.19-.55.06-.25-.13-1.06-.39-2.02-1.24-.75-.67-1.25-1.49-1.4-1.74-.15-.25-.02-.39.11-.51.11-.11.25-.3.38-.45.13-.15.17-.25.25-.42.08-.17.04-.32-.02-.45-.06-.13-.57-1.37-.78-1.87-.21-.5-.41-.43-.57-.44h-.49c-.17 0-.45.06-.68.32-.23.25-.89.87-.89 2.12s.91 2.46 1.04 2.63c.13.17 1.8 2.75 4.36 3.85.61.26 1.09.42 1.46.54.61.2 1.17.17 1.61.1.49-.07 1.48-.61 1.69-1.2.21-.59.21-1.1.15-1.2-.06-.1-.23-.17-.48-.3z"/>
                    </svg>
                    <span>Kirim WA</span>
                </a>
            </div>
        @else
            <p class="text-xs text-ink-muted">
                Belum ada nomor WhatsApp aktif yang terdaftar.
                @if (auth()->user()?->isAdmin())
                    <a href="{{ route('settings.whatsapp') }}" class="text-accent font-medium hover:underline">Tambah nomor sekarang</a>
                @endif
            </p>
        @endif
    </div>
@endif
