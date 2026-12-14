/**
 * Blue Monkey header mascot: gaze follows the cursor, blinks, idle
 * look-around, drag with spring-back, tap moods (happy/angry), and a dizzy
 * mood when the cursor circles the monkey twice. No-op when the logo is
 * not present on the page (e.g. guest layout).
 */
export function initBlueMonkeyLogo() {
    const $ = (id) => document.getElementById(id);
    const svg = $('bm-monkey');
    if (!svg || svg.dataset.bmInit) return;
    svg.dataset.bmInit = '1';

    const calm = matchMedia('(prefers-reduced-motion: reduce)').matches;
    let tx = 0, ty = 0, x = 0, y = 0, lastMove = -1e9, nextBlink = 1500;

    const clamp = (v, m = 1) => Math.max(-m, Math.min(m, v));
    let mood = '', moodUntil = 0, drag = null, taps = [];
    let ox = 0, oy = 0, vx = 0, vy = 0, lastAngle = null, turn = 0;

    function setMood(name, ms) {
        mood = name;
        moodUntil = performance.now() + ms;
    }
    // Cache the logo rect (fixed header: only changes on resize) to avoid a
    // layout read on every pointermove. Pointer events are coalesced and
    // processed once per animation frame.
    let rect = svg.getBoundingClientRect();
    addEventListener('resize', () => { rect = svg.getBoundingClientRect(); });
    let pending = null;
    function aim(clientX, clientY) {
        const dx = clientX - rect.left - rect.width / 2, dy = clientY - rect.top - rect.height / 2;
        tx = clamp(dx / (innerWidth / 2.5));
        ty = clamp(dy / (innerHeight / 2.5));
        lastMove = performance.now();

        // Rotations around the monkey (cursor circling, or dragging around it)
        if (Math.hypot(dx, dy) > 30) {
            const angle = Math.atan2(dy, dx);
            if (lastAngle !== null) turn += Math.atan2(Math.sin(angle - lastAngle), Math.cos(angle - lastAngle));
            lastAngle = angle;
            if (Math.abs(turn) > Math.PI * 4 && mood !== 'angry') { setMood('dizzy', 4000); turn = 0; }
        }
        if (drag) {
            const k = 1320 / rect.width;
            ox = clamp((clientX - drag.x) * k, 700);
            oy = clamp((clientY - drag.y) * k, 600);
            drag.far = Math.max(drag.far, Math.hypot(clientX - drag.x, clientY - drag.y));
        }
    }
    function queueAim(e) {
        pending = { x: e.clientX, y: e.clientY };
    }
    function processPending() {
        if (pending) {
            aim(pending.x, pending.y);
            pending = null;
        }
    }
    addEventListener('pointermove', queueAim);
    svg.addEventListener('pointerdown', (e) => {
        drag = { x: e.clientX, y: e.clientY, far: 0 };
        vx = vy = 0;
        svg.setPointerCapture(e.pointerId);
        queueAim(e);
    });
    function release(e) {
        if (!drag) return;
        processPending();
        if (e.type === 'pointerup' && drag.far < 10) {
            const now = performance.now();
            taps = taps.filter((t) => now - t < 2500).concat(now);
            if (taps.length >= 5) setMood('angry', 4000);
            else if (mood !== 'angry') setMood('happy', 1200);
        }
        drag = null;
    }
    addEventListener('pointerup', release);
    addEventListener('pointercancel', release);

    // Spiral eyes and orbiting stars (dizzy mood)
    let spiral = 'M0 0';
    for (let i = 1; i <= 60; i++) {
        const a = i * 0.28, r = i * 1.2;
        spiral += `L${(Math.cos(a) * r).toFixed(1)} ${(Math.sin(a) * r).toFixed(1)}`;
    }
    $('bm-spL').setAttribute('d', spiral);
    $('bm-spR').setAttribute('d', spiral);
    for (let i = 0; i < 3; i++) {
        const star = document.createElementNS('http://www.w3.org/2000/svg', 'path');
        star.setAttribute('d', 'M0 -42L12 -13L42 -12L18 8L26 38L0 21L-26 38L-18 8L-42 -12L-12 -13Z');
        $('bm-stars').appendChild(star);
    }
    const show = (id, on) => $(id).style.display = on ? 'inline' : 'none';
    const move = (id, dx, dy) => $(id).setAttribute('transform', `translate(${dx} ${dy})`);
    function blink(el, cy, s) {
        el.setAttribute('transform', `translate(0 ${cy}) scale(1 ${s}) translate(0 ${-cy})`);
    }

    let lastFaceMood = null; // mouth/face fill only rewritten when mood changes

    function frame(t) {
        processPending();
        // No cursor movement for 3s: look around on its own
        if (t - lastMove > 3000) {
            tx = calm ? 0 : Math.sin(t / 1700) * 0.45;
            ty = calm ? 0 : Math.sin(t / 2300) * 0.25;
        }
        x += (tx - x) * 0.09;
        y += (ty - y) * 0.09;
        turn *= 0.985;
        if (mood && t > moodUntil) mood = '';
        if (!drag) {
            // Spring back after drag
            vx = (vx - ox * 0.08) * 0.85;
            vy = (vy - oy * 0.08) * 0.85;
            ox += vx;
            oy += vy;
        }

        const float = calm ? 0 : Math.sin(t / 700) * 7;
        const wobble = mood === 'dizzy' && !calm ? Math.sin(t / 180) * 11 : 0;
        const shake = mood === 'angry' && !calm ? Math.sin(t / 25) * 12 : 0;
        $('bm-all').setAttribute('transform',
            `translate(${ox + x * 14 + shake} ${oy + y * 10 + float}) rotate(${x * 4 + clamp(ox / 30, 18) + wobble} 757 800)`);
        move('bm-back', -x * 26, -y * 18);
        move('bm-lobe', -x * 10, -y * 8);
        move('bm-earL', -x * 18, -y * 10);
        move('bm-earR', -x * 18, -y * 10);
        move('bm-inL', -x * 6, -y * 4);
        move('bm-inR', -x * 6, -y * 4);
        move('bm-face', x * 30, y * 22);
        move('bm-feat', x * 34, y * 24);

        const dizzy = mood === 'dizzy', angry = mood === 'angry', happy = mood === 'happy';
        const p = (t - nextBlink) / 160;
        let open = p > 0 && p < 1 ? Math.max(0.08, Math.abs(1 - 2 * p)) : 1;
        if (p >= 1) nextBlink = t + 1800 + Math.random() * 3200;
        if (angry) open = Math.min(open, 0.65);
        blink($('bm-eyeL'), 664, open);
        blink($('bm-eyeR'), 652, open);
        show('bm-eyeL', !happy && !dizzy);
        show('bm-eyeR', !happy && !dizzy);
        show('bm-happy', happy);
        show('bm-dizzy', dizzy);
        show('bm-brows', angry);
        show('bm-anger', angry);
        show('bm-stars', dizzy);

        if (dizzy) {
            $('bm-spL').setAttribute('transform', `translate(607 664) rotate(${t / 3})`);
            $('bm-spR').setAttribute('transform', `translate(922 652) rotate(${-t / 3})`);
            [...$('bm-stars').children].forEach((star, i) => {
                const a = t / 350 + i * 2.09;
                star.setAttribute('transform', `translate(${757 + ox + Math.cos(a) * 320} ${130 + oy + Math.sin(a) * 75})`);
            });
        }
        if (mood !== lastFaceMood) {
            lastFaceMood = mood;
            $('bm-mouth').setAttribute('d',
                angry ? 'M705 800C735 750 800 750 828 795'
                : dizzy ? 'M695 780Q730 745 765 780T835 780'
                : 'M705 762C735 806 800 806 828 757');
            $('bm-face').firstElementChild.setAttribute('fill', angry ? '#ffb09c' : '#fdead0');
        }
        requestAnimationFrame(frame);
    }
    requestAnimationFrame(frame);
}
