<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full bg-app-bg">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ $title ?? 'Dashboard' }} — {{ config('app.name', 'Daily Reporting System') }}</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
</head>
<body class="h-full font-sans antialiased text-ink bg-app-bg">
    <div class="min-h-full flex flex-col" x-data="{ mobileMenuOpen: false }">
        <!-- App Header -->
        <header class="bg-surface border-b border-line">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="h-14 flex items-center justify-between gap-3">
                    <!-- Brand -->
                    <div class="flex items-center gap-2.5 min-w-0">
                        <div class="h-8 w-8 rounded-lg bg-accent-soft text-accent-hover flex items-center justify-center text-xs font-semibold">
                            DR
                        </div>
                        <div class="min-w-0">
                            <p class="text-sm font-semibold leading-tight text-ink">Daily Report</p>
                            <p class="hidden sm:block text-micro text-ink-muted truncate max-w-48">
                                {{ auth()->user()->hotel?->name ?? 'Hospitality Portal' }}
                            </p>
                        </div>
                    </div>

                    <!-- Desktop Navigation -->
                    <nav class="hidden md:flex items-center gap-1" aria-label="Primary navigation">
                        <a href="{{ route('dashboard') }}"
                           class="inline-flex items-center gap-2 rounded-lg px-3 py-2 text-sm font-medium transition-colors {{ request()->routeIs('dashboard') ? 'bg-accent-soft text-ink' : 'text-ink-soft hover:bg-surface-warm hover:text-ink' }}"
                           @if(request()->routeIs('dashboard')) aria-current="page" @endif>
                            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M3 10.5 12 3l9 7.5M5.25 9.75V20a1 1 0 0 0 1 1h3.5v-5.25a1 1 0 0 1 1-1h2.5a1 1 0 0 1 1 1V21h3.5a1 1 0 0 0 1-1V9.75" />
                            </svg>
                            Dashboard
                        </a>

                        <a href="{{ route('reports.index') }}"
                           class="inline-flex items-center gap-2 rounded-lg px-3 py-2 text-sm font-medium transition-colors {{ request()->routeIs('reports.*') ? 'bg-accent-soft text-ink' : 'text-ink-soft hover:bg-surface-warm hover:text-ink' }}"
                           @if(request()->routeIs('reports.*')) aria-current="page" @endif>
                            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2.25 5H6.75A1.75 1.75 0 0 1 5 19.25V4.75C5 3.784 5.784 3 6.75 3h7.5L19 7.75v11.5c0 .966-.784 1.75-1.75 1.75Zm2.25-13h-4.5V3" />
                            </svg>
                            Daily Reports
                        </a>

                        @if(auth()->user()->isAdmin())
                            <span class="inline-flex items-center gap-2 rounded-lg px-3 py-2 text-sm font-medium text-ink-muted opacity-80" aria-disabled="true">
                                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 20.25h15M6 20.25V5.25A1.5 1.5 0 0 1 7.5 3.75h9A1.5 1.5 0 0 1 18 5.25v15M9 8.25h1.5m-1.5 3.75h1.5m3-3.75h1.5m-1.5 3.75h1.5m-5.25 8.25v-3a1.5 1.5 0 0 1 3 0v3" />
                                </svg>
                                Hotels &amp; Settings
                            </span>
                            <span class="inline-flex items-center gap-2 rounded-lg px-3 py-2 text-sm font-medium text-ink-muted opacity-80" aria-disabled="true">
                                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5a3.75 3.75 0 1 1 0 7.5 3.75 3.75 0 0 1 0-7.5ZM4.5 20.25v-.75a6 6 0 0 1 12 0v.75H4.5Zm13.5-8.25a3 3 0 1 1 0 6 3 3 0 0 1 0-6Zm1.5 8.25v-.75a5.25 5.25 0 0 0-3-4.74" />
                                </svg>
                                Users &amp; Roles
                            </span>
                        @endif
                    </nav>

                    <!-- Desktop Utilities -->
                    <div class="hidden md:flex items-center gap-3">
                        <span class="text-xs text-ink-muted">{{ now()->format('l, d F Y') }}</span>
                        <div class="h-6 w-px bg-line-strong" aria-hidden="true"></div>
                        <div class="flex items-center gap-2">
                            <div class="h-8 w-8 rounded-full bg-surface-warm border border-line flex items-center justify-center text-xs font-semibold text-ink">
                                {{ substr(auth()->user()->name, 0, 1) }}
                            </div>
                            <div class="hidden lg:block leading-tight">
                                <p class="text-xs font-medium text-ink">{{ auth()->user()->name }}</p>
                                <p class="text-micro text-ink-muted">{{ ucfirst(auth()->user()->role) }}</p>
                            </div>
                        </div>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit"
                                    class="rounded-lg p-2 text-ink-soft transition-colors hover:bg-surface-warm hover:text-ink focus:outline-none focus:ring-2 focus:ring-accent/30"
                                    aria-label="Log out"
                                    title="Log out">
                                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 8.25V6a1.5 1.5 0 0 0-1.5-1.5h-9A1.5 1.5 0 0 0 3.75 6v12A1.5 1.5 0 0 0 5.25 19.5h9a1.5 1.5 0 0 0 1.5-1.5v-2.25M12 12h8.25m0 0-2.25-2.25M20.25 12 18 14.25" />
                                </svg>
                            </button>
                        </form>
                    </div>

                    <!-- Mobile Menu Toggle -->
                    <button @click="mobileMenuOpen = !mobileMenuOpen"
                            type="button"
                            class="md:hidden rounded-lg p-2 text-ink-soft transition-colors hover:bg-surface-warm hover:text-ink focus:outline-none focus:ring-2 focus:ring-accent/30"
                            :aria-expanded="mobileMenuOpen"
                            aria-controls="mobile-navigation"
                            aria-label="Toggle navigation">
                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75" aria-hidden="true">
                            <path x-show="!mobileMenuOpen" x-cloak stroke-linecap="round" stroke-linejoin="round" d="M4 7h16M4 12h16M4 17h16" />
                            <path x-show="mobileMenuOpen" x-cloak stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>
            </div>

            <!-- Mobile Navigation Panel -->
            <div id="mobile-navigation"
                 x-show="mobileMenuOpen"
                 x-cloak
                 class="md:hidden border-t border-line bg-surface-soft"
                 x-transition:enter="transition-opacity duration-150"
                 x-transition:enter-start="opacity-0"
                 x-transition:enter-end="opacity-100"
                 x-transition:leave="transition-opacity duration-150"
                 x-transition:leave-start="opacity-100"
                 x-transition:leave-end="opacity-0">
                <nav class="px-4 py-3 space-y-1" aria-label="Mobile navigation">
                    <a href="{{ route('dashboard') }}"
                       class="flex items-center gap-2 rounded-lg px-3 py-2.5 text-sm font-medium transition-colors {{ request()->routeIs('dashboard') ? 'bg-accent-soft text-ink' : 'text-ink-soft hover:bg-surface-warm hover:text-ink' }}">
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 10.5 12 3l9 7.5M5.25 9.75V20a1 1 0 0 0 1 1h3.5v-5.25a1 1 0 0 1 1-1h2.5a1 1 0 0 1 1 1V21h3.5a1 1 0 0 0 1-1V9.75" />
                        </svg>
                        Dashboard
                    </a>
                    <a href="{{ route('reports.index') }}"
                       class="flex items-center gap-2 rounded-lg px-3 py-2.5 text-sm font-medium transition-colors {{ request()->routeIs('reports.*') ? 'bg-accent-soft text-ink' : 'text-ink-soft hover:bg-surface-warm hover:text-ink' }}">
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2.25 5H6.75A1.75 1.75 0 0 1 5 19.25V4.75C5 3.784 5.784 3 6.75 3h7.5L19 7.75v11.5c0 .966-.784 1.75-1.75 1.75Zm2.25-13h-4.5V3" />
                        </svg>
                        Daily Reports
                    </a>

                    @if(auth()->user()->isAdmin())
                        <p class="px-3 pt-3 text-micro font-medium uppercase tracking-wider text-ink-muted">Administration</p>
                        <span class="flex items-center gap-2 rounded-lg px-3 py-2.5 text-sm font-medium text-ink-muted opacity-80" aria-disabled="true">Hotels &amp; Settings</span>
                        <span class="flex items-center gap-2 rounded-lg px-3 py-2.5 text-sm font-medium text-ink-muted opacity-80" aria-disabled="true">Users &amp; Roles</span>
                    @endif
                </nav>

                <div class="border-t border-line px-4 py-3 flex items-center justify-between gap-3">
                    <div class="flex items-center gap-2.5 min-w-0">
                        <div class="h-8 w-8 rounded-full bg-surface-warm border border-line flex items-center justify-center text-xs font-semibold text-ink">
                            {{ substr(auth()->user()->name, 0, 1) }}
                        </div>
                        <div class="min-w-0">
                            <p class="truncate text-xs font-medium text-ink">{{ auth()->user()->name }}</p>
                            <p class="text-micro text-ink-muted">{{ ucfirst(auth()->user()->role) }}</p>
                        </div>
                    </div>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit"
                                class="inline-flex items-center gap-1.5 rounded-lg border border-line bg-surface px-3 py-2 text-xs font-medium text-ink-soft transition-colors hover:bg-surface-warm hover:text-ink focus:outline-none focus:ring-2 focus:ring-accent/30">
                            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 8.25V6a1.5 1.5 0 0 0-1.5-1.5h-9A1.5 1.5 0 0 0 3.75 6v12A1.5 1.5 0 0 0 5.25 19.5h9a1.5 1.5 0 0 0 1.5-1.5v-2.25M12 12h8.25m0 0-2.25-2.25M20.25 12 18 14.25" />
                            </svg>
                            Log out
                        </button>
                    </form>
                </div>
            </div>
        </header>

        <!-- Page Body -->
        <main class="flex-1 w-full">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-5 sm:py-6 lg:py-8">
                {{ $slot }}
            </div>
        </main>
    </div>

    @livewireScripts
</body>
</html>
