<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full bg-canvas">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ $title ?? 'Dashboard' }} — {{ config('app.name', 'Daily Reporting System') }}</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Fragment+Mono&family=Inter:wght@400;500;600;700&family=Manrope:wght@500;600;700&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
</head>
<body class="h-full font-sans antialiased text-ink bg-canvas">
    <div class="min-h-full flex flex-col" x-data="{ mobileMenuOpen: false }">
        <!-- Floating Capsule Navigation -->
        <header class="nav-capsule print:hidden">
            <div class="nav-capsule__inner">
                <!-- Brand -->
                <a href="{{ route('dashboard') }}" class="flex items-center gap-2.5 min-w-0 shrink-0">
                    <span class="h-8 w-8 rounded-full bg-accent text-white flex items-center justify-center text-xs font-bold shrink-0">
                        DR
                    </span>
                    <div class="min-w-0">
                        <p class="text-sm font-bold leading-tight text-ink whitespace-nowrap">Daily Report</p>
                        <p class="hidden sm:block text-[11px] text-ink-muted truncate max-w-44">
                            {{ auth()->user()->hotel?->name ?? 'Hospitality Portal' }}
                        </p>
                    </div>
                </a>

                <!-- Desktop Navigation -->
                <nav class="hidden md:flex items-center gap-1" aria-label="Primary navigation">
                    @if(auth()->user()->canAccessMenu('dashboard'))
                        <a href="{{ route('dashboard') }}"
                           class="nav-link"
                           @if(request()->routeIs('dashboard')) aria-current="page" @endif>
                            <svg class="h-4 w-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M3 10.5 12 3l9 7.5M5.25 9.75V20a1 1 0 0 0 1 1h3.5v-5.25a1 1 0 0 1 1-1h2.5a1 1 0 0 1 1 1V21h3.5a1 1 0 0 0 1-1V9.75" />
                            </svg>
                            <span>Dashboard</span>
                        </a>
                    @endif

                    @if(auth()->user()->canAccessMenu('reports'))
                        <a href="{{ route('reports.index') }}"
                           class="nav-link"
                           @if(request()->routeIs('reports.*')) aria-current="page" @endif>
                            <svg class="h-4 w-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2.25 5H6.75A1.75 1.75 0 0 1 5 19.25V4.75C5 3.784 5.784 3 6.75 3h7.5L19 7.75v11.5c0 .966-.784 1.75-1.75 1.75Zm2.25-13h-4.5V3" />
                            </svg>
                            <span>Daily Reports</span>
                        </a>
                    @endif

                    @if(auth()->user()->canAccessMenu('guest_follow_up'))
                        <a href="{{ route('guest-follow-up.index') }}"
                           class="nav-link"
                           @if(request()->routeIs('guest-follow-up.*')) aria-current="page" @endif>
                            <svg class="h-4 w-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25H12" />
                            </svg>
                            <span>Guest Follow Up</span>
                        </a>
                    @endif

                    @if(auth()->user()->isAdmin())
                        <a href="{{ route('hotels.index') }}"
                           class="nav-link"
                           @if(request()->routeIs('hotels.*')) aria-current="page" @endif>
                            <span>Hotels &amp; Settings</span>
                        </a>
                    @endif

                    @if(auth()->user()->canAccessMenu('users'))
                        <a href="{{ route('users.index') }}"
                           class="nav-link"
                           @if(request()->routeIs('users.*')) aria-current="page" @endif>
                            <span>Users &amp; Roles</span>
                        </a>
                    @endif
                </nav>

                <!-- Desktop Utilities -->
                <div class="hidden md:flex items-center gap-3 shrink-0">
                    <span class="hidden xl:inline text-xs text-ink-muted whitespace-nowrap">{{ now()->format('l, d F Y') }}</span>
                    <div class="hidden xl:block h-5 w-px bg-line" aria-hidden="true"></div>
                    <div class="flex items-center gap-2">
                        <div class="h-8 w-8 rounded-full bg-surface-muted border border-line flex items-center justify-center text-xs font-semibold text-ink">
                            {{ substr(auth()->user()->name, 0, 1) }}
                        </div>
                        <div class="hidden lg:block leading-tight">
                            <p class="text-xs font-semibold text-ink whitespace-nowrap">{{ auth()->user()->name }}</p>
                            <p class="text-[11px] text-ink-muted whitespace-nowrap">{{ auth()->user()->isAdmin() ? 'Admin' : 'Staff' }}</p>
                        </div>
                    </div>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit"
                                class="inline-flex h-9 w-9 items-center justify-center rounded-full border border-line bg-surface text-ink-muted transition-colors hover:bg-surface-muted hover:text-ink"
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
                        class="md:hidden inline-flex h-11 w-11 -mr-2 items-center justify-center rounded-full text-ink-muted transition-colors hover:bg-surface-muted hover:text-ink"
                        :aria-expanded="mobileMenuOpen"
                        aria-controls="mobile-navigation"
                        aria-label="Toggle navigation">
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75" aria-hidden="true">
                        <path x-show="!mobileMenuOpen" x-cloak stroke-linecap="round" stroke-linejoin="round" d="M4 7h16M4 12h16M4 17h16" />
                        <path x-show="mobileMenuOpen" x-cloak stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>

            <!-- Mobile Navigation Panel -->
            <div id="mobile-navigation"
                 x-show="mobileMenuOpen"
                 x-cloak
                 @click.outside="mobileMenuOpen = false"
                 class="md:hidden mt-2 max-w-[var(--content-max-width)] mx-auto card-surface shadow-md overflow-hidden pointer-events-auto"
                 x-transition:enter="transition-opacity duration-150"
                 x-transition:enter-start="opacity-0"
                 x-transition:enter-end="opacity-100"
                 x-transition:leave="transition-opacity duration-150"
                 x-transition:leave-start="opacity-100"
                 x-transition:leave-end="opacity-0">
                <nav class="p-3 space-y-1" aria-label="Mobile navigation">
                    @if(auth()->user()->canAccessMenu('dashboard'))
                        <a href="{{ route('dashboard') }}"
                           class="nav-link w-full min-h-[44px]"
                           @if(request()->routeIs('dashboard')) aria-current="page" @endif>
                            <svg class="h-4 w-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M3 10.5 12 3l9 7.5M5.25 9.75V20a1 1 0 0 0 1 1h3.5v-5.25a1 1 0 0 1 1-1h2.5a1 1 0 0 1 1 1V21h3.5a1 1 0 0 0 1-1V9.75" />
                            </svg>
                            <span>Dashboard</span>
                        </a>
                    @endif
                    @if(auth()->user()->canAccessMenu('reports'))
                        <a href="{{ route('reports.index') }}"
                           class="nav-link w-full min-h-[44px]"
                           @if(request()->routeIs('reports.*')) aria-current="page" @endif>
                            <svg class="h-4 w-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2.25 5H6.75A1.75 1.75 0 0 1 5 19.25V4.75C5 3.784 5.784 3 6.75 3h7.5L19 7.75v11.5c0 .966-.784 1.75-1.75 1.75Zm2.25-13h-4.5V3" />
                            </svg>
                            <span>Daily Reports</span>
                        </a>
                    @endif

                    @if(auth()->user()->canAccessMenu('guest_follow_up'))
                        <a href="{{ route('guest-follow-up.index') }}"
                           class="nav-link w-full min-h-[44px]"
                           @if(request()->routeIs('guest-follow-up.*')) aria-current="page" @endif>
                            <svg class="h-4 w-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25H12" />
                            </svg>
                            <span>Guest Follow Up</span>
                        </a>
                    @endif

                    @if(auth()->user()->isAdmin() || auth()->user()->canAccessMenu('users'))
                        <p class="px-3.5 pt-2 text-xs font-medium text-ink-light">Administration</p>
                        @if(auth()->user()->isAdmin())
                            <a href="{{ route('hotels.index') }}"
                               class="nav-link w-full min-h-[44px]"
                               @if(request()->routeIs('hotels.*')) aria-current="page" @endif>
                                Hotels &amp; Settings
                            </a>
                        @endif
                        @if(auth()->user()->canAccessMenu('users'))
                            <a href="{{ route('users.index') }}"
                               class="nav-link w-full min-h-[44px]"
                               @if(request()->routeIs('users.*')) aria-current="page" @endif>
                                Users &amp; Roles
                            </a>
                        @endif
                    @endif
                </nav>

                <div class="border-t border-line px-4 py-3 flex items-center justify-between gap-3 bg-surface-muted">
                    <div class="flex items-center gap-2.5 min-w-0">
                        <div class="h-8 w-8 rounded-full bg-surface border border-line flex items-center justify-center text-xs font-semibold text-ink">
                            {{ substr(auth()->user()->name, 0, 1) }}
                        </div>
                        <div class="min-w-0">
                            <p class="truncate text-xs font-semibold text-ink">{{ auth()->user()->name }}</p>
                            <p class="text-[11px] text-ink-muted">{{ auth()->user()->isAdmin() ? 'Admin' : 'Staff' }}</p>
                        </div>
                    </div>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="btn btn--secondary btn--sm">
                            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 8.25V6a1.5 1.5 0 0 0-1.5-1.5h-9A1.5 1.5 0 0 0 3.75 6v12A1.5 1.5 0 0 0 5.25 19.5h9a1.5 1.5 0 0 0 1.5-1.5v-2.25M12 12h8.25m0 0-2.25-2.25M20.25 12 18 14.25" />
                            </svg>
                            <span>Log out</span>
                        </button>
                    </form>
                </div>
            </div>
        </header>

        <!-- Page Body -->
        <main class="flex-1 w-full pt-20 sm:pt-24 pb-12 print:pt-0 print:pb-0">
            <div class="max-w-[var(--content-max-width)] mx-auto px-4 sm:px-6 lg:px-10 print:px-0 print:max-w-none">
                {{ $slot }}
            </div>
        </main>
    </div>

    @livewireScripts
</body>
</html>
