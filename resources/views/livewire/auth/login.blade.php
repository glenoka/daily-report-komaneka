<div class="screen">
    <section class="hero">
        <div class="status">
            <span id="statusTime">--:--</span>
            <div class="status-icons">
                <div class="bars"><span></span><span></span><span></span><span></span></div>
                <div class="wifi"></div>
                <div class="battery"></div>
            </div>
        </div>

        <div class="hero-copy">
            <div class="eyebrow">LOCAL TIME · UBUD</div>
            <div class="clock" id="liveClock">--:--</div>
            <div class="date" id="liveDate">Loading date…</div>
            <div class="location">Ubud, Bali · Indonesia</div>
        </div>

        <svg class="wave" viewBox="0 0 500 120" preserveAspectRatio="none" aria-hidden="true">
            <path d="M0 82 C100 105 155 45 230 70 S350 112 500 30"/>
            <path d="M0 96 C100 118 165 62 240 84 S360 120 500 50" opacity=".4"/>
        </svg>
    </section>

    <section class="login-card">
        <div class="lock" aria-hidden="true">
            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                <rect x="4.5" y="10" width="15" height="11" rx="2.5"/>
                <path d="M7.5 10V7a4.5 4.5 0 0 1 9 0v3"/>
            </svg>
        </div>

        <h1>Enter PIN</h1>
        <p class="hint">Enter your 4-character PIN to sign in</p>

        <form wire:submit="login" id="pinForm">
            <div class="pin-row" id="pinRow">
                <input class="pin" type="password" inputmode="text" autocomplete="one-time-code" maxlength="1" aria-label="PIN character 1" aria-describedby="pinMessage" data-index="0">
                <input class="pin" type="password" inputmode="text" maxlength="1" aria-label="PIN character 2" aria-describedby="pinMessage" data-index="1">
                <input class="pin" type="password" inputmode="text" maxlength="1" aria-label="PIN character 3" aria-describedby="pinMessage" data-index="2">
                <input class="pin" type="password" inputmode="text" maxlength="1" aria-label="PIN character 4" aria-describedby="pinMessage" data-index="3">
            </div>

            <input type="hidden" wire:model="pin" id="pinHidden">

            <button class="btn" type="submit" id="submitBtn" wire:loading.attr="disabled" wire:target="login">
                <span wire:loading.remove wire:target="login">Login</span>
                <span wire:loading wire:target="login">Logging in...</span>
            </button>

            <div class="message" id="pinMessage" role="alert" aria-live="polite" aria-atomic="true">
                @error('pin')
                    {{ $message }}
                @enderror
            </div>
        </form>
    </section>

    <div class="footer">Secure access · Daily Reporting System</div>
</div>

@script
<script>
    (() => {
        const tz = 'Asia/Makassar';
        const prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
        const animate = Boolean(window.gsap) && !prefersReducedMotion;

        // GSAP intro animates position only: PIN boxes and the button must be
        // visible on first paint. Livewire morphs can replace nodes and drop
        // inline styles, which previously made them appear only after an error.
        if (animate) {
            const gsap = window.gsap;
            const intro = gsap.timeline({ defaults: { ease: 'power3.out' } });

            intro
                .from('.screen', { y: 24, scale: .985, duration: .75 })
                .from('.hero-copy > *', { opacity: 0, y: 18, stagger: .12, duration: .55 }, '-=.35')
                .from('.login-card', { y: 36, scale: .98, duration: .65 }, '-=.25')
                .from('.lock', { scale: .7, rotation: -12, duration: .5, ease: 'back.out(1.8)' }, '-=.35');

            gsap.to('.hero', { backgroundPosition: '100% 100%', duration: 12, repeat: -1, yoyo: true, ease: 'sine.inOut' });
            gsap.to('.wave', { x: '4%', duration: 5, repeat: -1, yoyo: true, ease: 'sine.inOut' });
            gsap.to('.lock', { y: -3, duration: 2, repeat: -1, yoyo: true, ease: 'sine.inOut', delay: 1.3 });

            document.querySelectorAll('.pin').forEach((pin) => {
                pin.addEventListener('focus', () => gsap.to(pin, { scale: 1.06, duration: .16, ease: 'power2.out' }));
                pin.addEventListener('blur', () => gsap.to(pin, { scale: 1, duration: .16 }));
            });

            const loginButton = document.getElementById('submitBtn');
            loginButton.addEventListener('mouseenter', () => gsap.to(loginButton, { scale: 1.025, duration: .18 }));
            loginButton.addEventListener('mouseleave', () => gsap.to(loginButton, { scale: 1, duration: .18 }));
        }

        // Ubud live clock.
        const clockEl = document.getElementById('liveClock');
        const dateEl = document.getElementById('liveDate');
        const statusEl = document.getElementById('statusTime');

        function updateClock() {
            if (!clockEl || !dateEl || !statusEl) return;

            const now = new Date();
            const time = new Intl.DateTimeFormat('en-GB', {
                timeZone: tz,
                hour: '2-digit',
                minute: '2-digit',
                hour12: false,
            }).format(now);

            clockEl.textContent = time;
            statusEl.textContent = time;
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
        const pinRow = document.getElementById('pinRow');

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

            // Defer the request: the value is sent with the following login action.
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

        // On failed authentication: keep the error visible, clear the boxes, shake, refocus.
        Livewire.hook('morph.updated', () => {
            if (!message || !message.textContent.trim()) return;

            inputs.forEach((input) => {
                input.value = '';
                input.classList.add('error');
            });
            syncPin();

            if (animate && pinRow) {
                window.gsap.fromTo(pinRow, { x: -8 }, {
                    x: 8,
                    duration: .06,
                    repeat: 5,
                    yoyo: true,
                    onComplete: () => window.gsap.set(pinRow, { x: 0 }),
                });
            }

            inputs[0]?.focus();
        });
    })();
</script>
@endscript
