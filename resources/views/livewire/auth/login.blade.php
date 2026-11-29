<div class="entry-shell">
    <div class="entry-mesh" aria-hidden="true"></div>

    <div class="relative z-10 w-full max-w-[420px] flex flex-col items-center">
        <!-- Brand & Live Time Header -->
        <div class="mb-6 text-center">
            <span class="eyebrow-pill">
                <span>Ubud, Bali</span>
                <span aria-hidden="true">·</span>
                <span id="liveClock" class="tabular-nums">--:--</span>
            </span>

            <h1 class="mt-4 text-3xl sm:text-4xl font-bold tracking-tight text-ink">
                Daily Report
            </h1>
            <p id="liveDate" class="mt-1.5 text-sm text-ink-muted">
                Loading date…
            </p>
        </div>

        <!-- Elevated Sign-In Card -->
        <section class="entry-card" aria-labelledby="pin-heading">
            <div class="mb-6 text-center">
                <div class="mx-auto mb-3 flex h-11 w-11 items-center justify-center rounded-xl bg-badge-bg text-accent">
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <rect x="4.5" y="10" width="15" height="11" rx="2.5"/>
                        <path d="M7.5 10V7a4.5 4.5 0 0 1 9 0v3"/>
                    </svg>
                </div>
                <h2 id="pin-heading" class="text-xl font-bold text-ink">Enter your PIN</h2>
                <p class="mt-1 text-sm text-ink-muted">Enter your 4-character PIN to sign in</p>
            </div>

            <form wire:submit="login" id="pinForm">
                <div class="pin-row" id="pinRow">
                    <input class="pin" type="password" inputmode="text" autocomplete="one-time-code" maxlength="1" aria-label="PIN character 1" aria-describedby="pinMessage" data-index="0">
                    <input class="pin" type="password" inputmode="text" maxlength="1" aria-label="PIN character 2" aria-describedby="pinMessage" data-index="1">
                    <input class="pin" type="password" inputmode="text" maxlength="1" aria-label="PIN character 3" aria-describedby="pinMessage" data-index="2">
                    <input class="pin" type="password" inputmode="text" maxlength="1" aria-label="PIN character 4" aria-describedby="pinMessage" data-index="3">
                </div>

                <input type="hidden" wire:model="pin" id="pinHidden">

                <button class="btn btn--primary w-full" type="submit" id="submitBtn" wire:loading.attr="disabled" wire:target="login">
                    <span wire:loading.remove wire:target="login">Sign in</span>
                    <span wire:loading wire:target="login">Signing in…</span>
                </button>

                <div class="pin-message" id="pinMessage" role="alert" aria-live="polite" aria-atomic="true">
                    @error('pin')
                        {{ $message }}
                    @enderror
                </div>
            </form>
        </section>

        <p class="mt-6 text-center text-xs text-ink-light">
            Secure access · Daily Reporting System
        </p>
    </div>
</div>

@script
<script>
    (() => {
        const tz = 'Asia/Makassar';

        // Ubud live clock.
        const clockEl = document.getElementById('liveClock');
        const dateEl = document.getElementById('liveDate');

        function updateClock() {
            if (!clockEl || !dateEl) return;

            const now = new Date();
            clockEl.textContent = new Intl.DateTimeFormat('en-GB', {
                timeZone: tz,
                hour: '2-digit',
                minute: '2-digit',
                hour12: false,
            }).format(now);

            dateEl.textContent = new Intl.DateTimeFormat('en-US', {
                timeZone: tz,
                weekday: 'long',
                month: 'long',
                day: 'numeric',
                year: 'numeric',
            }).format(now);
        }

        updateClock();
        setInterval(updateClock, 1000);

        // PIN behavior and Livewire state sync.
        const inputs = Array.from(document.querySelectorAll('.pin'));
        const form = document.getElementById('pinForm');
        const hidden = document.getElementById('pinHidden');
        const message = document.getElementById('pinMessage');

        function currentPin() {
            return inputs.map((input) => input.value).join('');
        }

        function clearFeedback() {
            inputs.forEach((input) => input.classList.remove('error'));
            if (message) message.textContent = '';
        }

        function syncPin() {
            const value = currentPin();

            if (hidden) {
                hidden.value = value;
                hidden.dispatchEvent(new Event('input', { bubbles: true }));
            }

            if (typeof $wire !== 'undefined') {
                $wire.set('pin', value, false);
            }

            return value;
        }

        function submitPin() {
            const value = syncPin();
            if (value.length !== inputs.length) return;

            if (typeof $wire !== 'undefined') {
                $wire.login();
            } else {
                form.dispatchEvent(new Event('submit', { bubbles: true, cancelable: true }));
            }
        }

        inputs.forEach((input, index) => {
            input.addEventListener('input', () => {
                input.value = input.value.slice(-1);
                clearFeedback();
                syncPin();

                if (input.value && index < inputs.length - 1) {
                    inputs[index + 1].focus();
                }

                if (currentPin().length === inputs.length) {
                    submitPin();
                }
            });

            input.addEventListener('keydown', (event) => {
                if (event.key === 'Backspace' && !input.value && index > 0) {
                    event.preventDefault();
                    const previous = inputs[index - 1];
                    previous.value = '';
                    previous.focus();
                    clearFeedback();
                    syncPin();
                }

                if (event.key === 'ArrowLeft' && index > 0) {
                    event.preventDefault();
                    inputs[index - 1].focus();
                }

                if (event.key === 'ArrowRight' && index < inputs.length - 1) {
                    event.preventDefault();
                    inputs[index + 1].focus();
                }
            });

            input.addEventListener('paste', (event) => {
                event.preventDefault();

                const clipboard = event.clipboardData || window.clipboardData;
                const pasted = clipboard
                    ? clipboard.getData('text').replace(/\s/g, '').slice(0, inputs.length - index)
                    : '';

                if (!pasted) return;

                clearFeedback();
                pasted.split('').forEach((character, offset) => {
                    const target = inputs[index + offset];
                    if (target) target.value = character;
                });
                syncPin();

                inputs[Math.min(index + pasted.length, inputs.length - 1)].focus();

                if (currentPin().length === inputs.length) {
                    submitPin();
                }
            });
        });

        inputs[0]?.focus();

        // On failed authentication: keep the error visible, clear the boxes, refocus.
        Livewire.hook('morph.updated', () => {
            if (!message || !message.textContent.trim()) return;

            inputs.forEach((input) => {
                input.value = '';
                input.classList.add('error');
            });
            syncPin();
            inputs[0]?.focus();
        });
    })();
</script>
@endscript
