<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full bg-canvas">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Daily Reporting System') }}</title>

    <link rel="icon" type="image/png" href="{{ asset('images/luga_logo.png') }}">
    <link rel="shortcut icon" type="image/png" href="{{ asset('images/luga_logo.png') }}">
    <link rel="apple-touch-icon" href="{{ asset('images/luga_logo.png') }}">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Fragment+Mono&family=Inter:wght@400;500;600;700&family=Manrope:wght@500;600;700&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles

    <style>
        .entry-shell {
            position: relative;
            min-height: 100dvh;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 24px 16px;
            background-color: var(--color-bg);
            overflow-x: hidden;
        }

        .entry-mesh {
            position: fixed;
            inset: 0;
            pointer-events: none;
            z-index: 0;
            background:
                radial-gradient(ellipse 55% 45% at 18% 22%, rgba(0, 115, 255, 0.14) 0%, transparent 70%),
                radial-gradient(ellipse 50% 42% at 82% 18%, rgba(132, 0, 255, 0.08) 0%, transparent 68%),
                radial-gradient(ellipse 45% 40% at 50% 85%, rgba(34, 197, 94, 0.08) 0%, transparent 70%);
        }

        .entry-card {
            position: relative;
            z-index: 1;
            width: min(100%, 420px);
            padding: 32px 28px;
            background-color: var(--color-surface);
            border: 1px solid var(--color-border);
            border-radius: var(--radius-lg);
            box-shadow: var(--shadow-md);
        }

        .pin-row {
            display: flex;
            justify-content: center;
            gap: 10px;
            margin-bottom: 16px;
        }

        .pin {
            flex: 1 1 0;
            min-width: 0;
            max-width: 68px;
            height: 54px;
            border: 1px solid var(--color-border);
            border-radius: var(--radius-sm);
            background-color: var(--color-surface);
            text-align: center;
            font-family: var(--font-display);
            font-size: 1.5rem;
            font-weight: 700;
            color: var(--color-text);
            transition: border-color var(--duration-fast) var(--ease-default),
                box-shadow var(--duration-fast) var(--ease-default);
        }

        .pin:focus {
            outline: none;
            border-color: var(--color-accent);
            box-shadow: 0 0 0 3px var(--color-badge-bg);
        }

        .pin.error {
            border-color: var(--color-purple);
            box-shadow: 0 0 0 3px var(--color-surface-gray);
        }

        .pin-message {
            min-height: 20px;
            margin-top: 12px;
            text-align: center;
            font-size: var(--font-size-caption);
            font-weight: 500;
            color: var(--color-purple);
        }

        @media (max-width: 380px) {
            .entry-card {
                padding: 24px 18px;
            }
            .pin {
                height: 48px;
            }
        }
    </style>
</head>
<body class="h-full font-sans antialiased text-ink bg-canvas">
    {{ $slot }}

    @livewireScripts
</body>
</html>
