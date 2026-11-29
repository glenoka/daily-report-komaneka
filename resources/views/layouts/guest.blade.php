<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Daily Reporting System') }}</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles

    <style>
        *{box-sizing:border-box}
        :root{--ink:#242a31;--muted:#66717d;--border:#dfe4e8}
        body{
            margin:0;
            min-height:100dvh;
            display:grid;
            place-items:center;
            padding:24px;
            font-family:Inter,ui-sans-serif,system-ui,-apple-system,BlinkMacSystemFont,"Segoe UI",sans-serif;
            color:var(--ink);
            background:#f3f5f6;
        }
        .screen{
            width:min(100%,420px);
            min-height:min(850px,calc(100dvh - 48px));
            overflow:hidden;
            position:relative;
            border-radius:34px;
            background:#fff;
            box-shadow:0 24px 70px rgba(30,40,50,.14);
            display:flex;
            flex-direction:column;
        }
        .hero{
            flex:1 1 auto;
            min-height:450px;
            padding:32px 30px 100px;
            position:relative;
            overflow:hidden;
            background:radial-gradient(ellipse at 90% 8%,rgba(255,229,212,.92),transparent 40%),linear-gradient(160deg,#ee8553 0%,#e58a62 25%,#7cc6ce 68%,#b9e9e7 100%);
            background-size: 140% 140%;
            color:white;
        }
        .status{display:flex;justify-content:space-between;align-items:center;font-size:13px;font-weight:600;opacity:.9}
        .status-icons{display:flex;gap:6px;align-items:center}
        .bars{height:11px;display:flex;align-items:flex-end;gap:2px}
        .bars span{width:3px;background:white;border-radius:3px}
        .bars span:nth-child(1){height:4px}
        .bars span:nth-child(2){height:6px}
        .bars span:nth-child(3){height:8px}
        .bars span:nth-child(4){height:10px}
        .wifi{width:13px;height:9px;border:2px solid white;border-bottom:0;border-left-color:transparent;border-right-color:transparent;border-radius:50%}
        .battery{width:18px;height:9px;border:1.5px solid white;border-radius:3px;position:relative}
        .battery:after{content:"";position:absolute;inset:2px 3px;background:white;border-radius:1px}
        .hero-copy{text-align:center;margin-top:64px}
        .eyebrow{font-size:13px;letter-spacing:.05em;opacity:.88}
        .clock{font-size:clamp(58px,15vw,76px);font-weight:700;letter-spacing:-.06em;line-height:1;margin:12px 0 12px;text-shadow:0 2px 16px rgba(255,255,255,.12);font-variant-numeric:tabular-nums}
        .date{font-size:15px;font-weight:500;opacity:.94}
        .location{font-size:13px;opacity:.82;margin-top:8px}
        .wave{position:absolute;bottom:28px;left:-5%;width:110%;height:110px;opacity:.55;transform:translateX(-4%)}
        .wave path{fill:none;stroke:#fff;stroke-width:2.2}
        .login-card{
            z-index:2;
            flex:0 0 auto;
            margin:-78px 22px 24px;
            padding:28px 24px 24px;
            position:relative;
            border-radius:28px;
            background:rgba(255,255,255,.96);
            border:1px solid rgba(255,255,255,.85);
            box-shadow:0 15px 38px rgba(35,48,60,.12);
            backdrop-filter:blur(14px);
        }
        .lock{margin:0 auto 16px;width:48px;height:48px;display:grid;place-items:center;border-radius:16px;background:#f1f4f5;color:#29333b}
        .login-card h1{margin:0;font-size:24px;letter-spacing:-.035em;text-align:center;color:var(--ink)}
        .hint{margin:8px 0 22px;text-align:center;color:var(--muted);font-size:13px}
        .pin-row{display:flex;justify-content:center;gap:10px;margin-bottom:14px}
        .pin{
            flex:1 1 0;
            width:auto;
            min-width:0;
            max-width:72px;
            height:54px;
            border:1.5px solid var(--border);
            border-radius:12px;
            background:#fff;
            text-align:center;
            font-size:25px;
            font-weight:600;
            color:var(--ink);
            outline:none;
            transition:.18s ease;
        }
        .pin:focus{border-color:#2e6973;box-shadow:0 0 0 3px rgba(46,105,115,.12);transform:translateY(-1px)}
        .pin.error{border-color:#ef4444;box-shadow:0 0 0 3px rgba(239,68,68,.12)}
        .btn{
            width:100%;
            border:0;
            border-radius:12px;
            background:#252b32;
            color:#fff;
            height:56px;
            font-size:15px;
            font-weight:600;
            cursor:pointer;
            transition:.2s ease;
            display:flex;
            align-items:center;
            justify-content:center;
            gap:8px;
        }
        .btn:hover:not(:disabled){background:#171c22;transform:translateY(-1px)}
        .btn:disabled{opacity:.55;cursor:not-allowed;transform:none}
        .message{min-height:20px;text-align:center;font-size:12px;margin-top:10px;color:#ef4444;font-weight:500}
        .footer{flex:0 0 auto;margin-top:auto;text-align:center;color:#a1a8af;font-size:11px;padding:0 20px 22px}
        @media(max-width:380px){
            body{padding:12px}
            .screen{min-height:calc(100dvh - 24px);border-radius:28px}
            .hero{padding-left:22px;padding-right:22px}
            .login-card{margin-left:16px;margin-right:16px;padding:24px 18px}
            .pin-row{gap:6px;margin-bottom:10px}
            .pin{height:46px;max-width:none;border-radius:10px;font-size:22px}
            .btn{height:52px;border-radius:10px}
        }
        @media(max-height:700px){
            body{padding:8px}
            .screen{height:calc(100dvh - 16px);min-height:0;border-radius:24px}
            .hero{min-height:0;padding:14px 20px 44px}
            .hero-copy{margin-top:16px}
            .clock{font-size:clamp(44px,12vw,64px);margin:6px 0}
            .date{font-size:13px}
            .location{margin-top:4px;font-size:12px}
            .wave{bottom:12px;height:70px}
            .login-card{margin:-38px 14px 8px;padding:14px 16px;border-radius:22px}
            .login-card h1{font-size:20px}
            .hint{margin:4px 0 10px;font-size:12px}
            .pin-row{gap:8px;margin-bottom:8px}
            .pin{height:48px;max-width:none;font-size:22px}
            .btn{height:48px;border-radius:10px}
            .message{min-height:14px;margin-top:4px;font-size:11px}
            .footer{padding:0 14px 8px}
        }
        @media(max-height:600px){
            .lock{display:none}
            .hero-copy{margin-top:12px}
            .clock{font-size:clamp(40px,11vw,56px)}
        }

        /*
         * Animated elements stay visible by default. The GSAP `from()` tweens in
         * the login component apply their own starting states only when they run,
         * so the UI remains usable if the CDN is blocked or motion is reduced.
         */
    </style>
</head>
<body>
    {{ $slot }}

    <script src="https://cdn.jsdelivr.net/npm/gsap@3.12.5/dist/gsap.min.js"></script>
    @livewireScripts
</body>
</html>
