<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full bg-canvas">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ $title ?? 'Dashboard' }} — {{ config('app.name', 'Daily Reporting System') }}</title>

    <link rel="icon" type="image/png" href="{{ asset('images/luga_logo.png') }}">
    <link rel="shortcut icon" type="image/png" href="{{ asset('images/luga_logo.png') }}">
    <link rel="apple-touch-icon" href="{{ asset('images/luga_logo.png') }}">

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
                    <img src="{{ asset('images/luga_logo.png') }}"
                         alt="{{ config('app.name', 'Daily Report') }}"
                         class="h-8 w-8 rounded-lg object-contain shrink-0">
                    <div class="min-w-0">
                        <p class="text-sm font-bold leading-tight text-ink whitespace-nowrap">Daily Report</p>
                        <p class="hidden sm:block text-[11px] text-ink-muted truncate max-w-44">
                            {{ auth()->user()->hotel?->name ?? 'Hospitality Portal' }}
                        </p>
                    </div>
                </a>

                <!-- Desktop Navigation -->
                <nav class="hidden md:flex items-center gap-1 min-w-0" aria-label="Primary navigation">
                    @if(auth()->user()->canAccessMenu('dashboard'))
                        <a href="{{ route('dashboard') }}"
                           class="nav-link whitespace-nowrap shrink-0"
                           @if(request()->routeIs('dashboard')) aria-current="page" @endif>
                            <svg class="h-4 w-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M3 10.5 12 3l9 7.5M5.25 9.75V20a1 1 0 0 0 1 1h3.5v-5.25a1 1 0 0 1 1-1h2.5a1 1 0 0 1 1 1V21h3.5a1 1 0 0 0 1-1V9.75" />
                            </svg>
                            <span>Dashboard</span>
                        </a>
                    @endif

                    @if(auth()->user()->canAccessMenu('reports'))
                        <a href="{{ route('reports.index') }}"
                           class="nav-link whitespace-nowrap shrink-0"
                           @if(request()->routeIs('reports.*')) aria-current="page" @endif>
                            <svg class="h-4 w-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2.25 5H6.75A1.75 1.75 0 0 1 5 19.25V4.75C5 3.784 5.784 3 6.75 3h7.5L19 7.75v11.5c0 .966-.784 1.75-1.75 1.75Zm2.25-13h-4.5V3" />
                            </svg>
                            <span>Daily Reports</span>
                        </a>
                    @endif

                    @if(auth()->user()->canAccessMenu('guest_follow_up'))
                        <a href="{{ route('guest-follow-up.index') }}"
                           class="nav-link whitespace-nowrap shrink-0"
                           @if(request()->routeIs('guest-follow-up.*')) aria-current="page" @endif>
                            <svg class="h-4 w-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25H12" />
                            </svg>
                            <span>Guest Follow Up</span>
                        </a>
                    @endif

                    @if(auth()->user()->canAccessMenu('konsumsi_staff'))
                        <a href="{{ route('konsumsi-staff.index') }}"
                           class="nav-link whitespace-nowrap shrink-0"
                           @if(request()->routeIs('konsumsi-staff.*')) aria-current="page" @endif>
                            <svg class="h-4 w-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 5.25h16.5m-16.5 4.5h16.5m-16.5 4.5h16.5m-16.5 4.5h16.5" />
                            </svg>
                            <span>Consumption List</span>
                        </a>
                    @endif

                    @if(auth()->user()->isAdmin() || auth()->user()->canAccessMenu('users'))
                        <div class="relative shrink-0" x-data="{ settingMenuOpen: false }">
                            <button type="button"
                                    @click="settingMenuOpen = !settingMenuOpen"
                                    :aria-expanded="settingMenuOpen"
                                    aria-haspopup="true"
                                    class="nav-link whitespace-nowrap shrink-0 cursor-pointer"
                                    @if(request()->routeIs('hotels.*') || request()->routeIs('users.*') || request()->routeIs('settings.*')) aria-current="page" @endif>
                                <svg class="h-4 w-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M9.594 3.94c.09-.542.56-.94 1.11-.94h2.593c.55 0 1.02.398 1.11.94l.213 1.281c.063.374.313.686.645.87.074.04.147.083.22.127.325.196.72.257 1.075.124l1.217-.456a1.125 1.125 0 0 1 1.37.49l1.296 2.247a1.125 1.125 0 0 1-.26 1.431l-1.003.827c-.293.241-.438.613-.43.992a7.723 7.723 0 0 1 0 .255c-.008.378.137.75.43.991l1.004.827c.424.35.534.955.26 1.43l-1.298 2.247a1.125 1.125 0 0 1-1.369.491l-1.217-.456c-.355-.133-.75-.072-1.076.124a6.47 6.47 0 0 1-.22.128c-.331.183-.581.495-.644.869l-.213 1.281c-.09.543-.56.94-1.11.94h-2.594c-.55 0-1.019-.398-1.11-.94l-.213-1.281c-.062-.374-.312-.686-.644-.87a6.52 6.52 0 0 1-.22-.127c-.325-.196-.72-.257-1.076-.124l-1.217.456a1.125 1.125 0 0 1-1.369-.49l-1.297-2.247a1.125 1.125 0 0 1 .26-1.431l1.004-.827c.292-.24.437-.613.43-.991a6.932 6.932 0 0 1 0-.255c.007-.38-.138-.751-.43-.992l-1.004-.827a1.125 1.125 0 0 1-.26-1.43l1.297-2.247a1.125 1.125 0 0 1 1.37-.491l1.216.456c.356.133.751.072 1.076-.124.072-.044.146-.086.22-.128.332-.183.582-.495.644-.869l.214-1.28Z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                                </svg>
                                <span>Setting</span>
                                <svg class="h-3.5 w-3.5 text-ink-muted shrink-0 transition-transform duration-150"
                                     :class="settingMenuOpen ? 'rotate-180' : ''"
                                     fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="m19.5 8.25-7.5 7.5-7.5-7.5" />
                                </svg>
                            </button>

                            <div x-show="settingMenuOpen"
                                 x-cloak
                                 @click.outside="settingMenuOpen = false"
                                 @keydown.escape.window="settingMenuOpen = false"
                                 x-transition:enter="transition ease-out duration-150"
                                 x-transition:enter-start="opacity-0 scale-95 -translate-y-1"
                                 x-transition:enter-end="opacity-100 scale-100 translate-y-0"
                                 x-transition:leave="transition ease-in duration-100"
                                 x-transition:leave-start="opacity-100 scale-100 translate-y-0"
                                 x-transition:leave-end="opacity-0 scale-95 -translate-y-1"
                                 class="absolute left-0 top-full mt-2 w-52 rounded-2xl border border-line bg-surface shadow-lg overflow-hidden z-50 p-1.5 space-y-0.5">
                                @if(auth()->user()->isAdmin())
                                    <a href="{{ route('hotels.index') }}"
                                       class="flex items-center gap-2.5 px-3 py-2 rounded-xl text-xs font-medium transition-colors {{ request()->routeIs('hotels.*') ? 'bg-badge-bg text-accent font-semibold' : 'text-ink hover:bg-surface-muted' }}">
                                        <span>Hotels &amp; Settings</span>
                                    </a>
                                    <a href="{{ route('settings.whatsapp') }}"
                                       class="flex items-center gap-2.5 px-3 py-2 rounded-xl text-xs font-medium transition-colors {{ request()->routeIs('settings.whatsapp') ? 'bg-badge-bg text-accent font-semibold' : 'text-ink hover:bg-surface-muted' }}">
                                        <span>WhatsApp Recipients</span>
                                    </a>
                                @endif
                                @if(auth()->user()->canAccessMenu('users'))
                                    <a href="{{ route('users.index') }}"
                                       class="flex items-center gap-2.5 px-3 py-2 rounded-xl text-xs font-medium transition-colors {{ request()->routeIs('users.*') ? 'bg-badge-bg text-accent font-semibold' : 'text-ink hover:bg-surface-muted' }}">
                                        <span>Users &amp; Roles</span>
                                    </a>
                                @endif
                            </div>
                        </div>
                    @endif
                </nav>

                <!-- Desktop User Dropdown -->
                <div class="hidden md:flex items-center shrink-0 relative" x-data="{ userMenuOpen: false }">
                    <button type="button"
                            @click="userMenuOpen = !userMenuOpen"
                            :aria-expanded="userMenuOpen"
                            aria-haspopup="true"
                            class="inline-flex items-center gap-2 rounded-full border border-line bg-surface pl-1 pr-2.5 py-1 text-left transition-colors hover:bg-surface-muted cursor-pointer">
                        <div class="h-7 w-7 rounded-full bg-surface-muted border border-line flex items-center justify-center text-xs font-semibold text-ink shrink-0">
                            {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                        </div>
                        <span class="hidden lg:inline text-xs font-semibold text-ink max-w-28 truncate">
                            {{ auth()->user()->name }}
                        </span>
                        <svg class="h-3.5 w-3.5 text-ink-muted shrink-0 transition-transform duration-150"
                             :class="userMenuOpen ? 'rotate-180' : ''"
                             fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="m19.5 8.25-7.5 7.5-7.5-7.5" />
                        </svg>
                    </button>

                    <!-- Dropdown Panel -->
                    <div x-show="userMenuOpen"
                         x-cloak
                         @click.outside="userMenuOpen = false"
                         @keydown.escape.window="userMenuOpen = false"
                         x-transition:enter="transition ease-out duration-150"
                         x-transition:enter-start="opacity-0 scale-95 -translate-y-1"
                         x-transition:enter-end="opacity-100 scale-100 translate-y-0"
                         x-transition:leave="transition ease-in duration-100"
                         x-transition:leave-start="opacity-100 scale-100 translate-y-0"
                         x-transition:leave-end="opacity-0 scale-95 -translate-y-1"
                         class="absolute right-0 top-full mt-2 w-56 rounded-2xl border border-line bg-surface shadow-lg overflow-hidden z-50">
                        <div class="px-4 py-3 border-b border-line bg-surface-muted/50">
                            <p class="text-xs font-semibold text-ink truncate">{{ auth()->user()->name }}</p>
                            <p class="text-[11px] text-ink-muted mt-0.5">{{ auth()->user()->isAdmin() ? 'Admin' : 'Staff' }}</p>
                            <p class="text-[11px] text-ink-light mt-1">{{ now()->format('l, d F Y') }}</p>
                        </div>

                        <div class="p-1.5">
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit"
                                        class="w-full flex items-center gap-2.5 px-3 py-2 rounded-xl text-xs font-medium text-red-600 hover:bg-red-50 transition-colors cursor-pointer text-left">
                                    <svg class="h-4 w-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 8.25V6a1.5 1.5 0 0 0-1.5-1.5h-9A1.5 1.5 0 0 0 3.75 6v12A1.5 1.5 0 0 0 5.25 19.5h9a1.5 1.5 0 0 0 1.5-1.5v-2.25M12 12h8.25m0 0-2.25-2.25M20.25 12 18 14.25" />
                                    </svg>
                                    <span>Log out</span>
                                </button>
                            </form>
                        </div>
                    </div>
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

                    @if(auth()->user()->canAccessMenu('konsumsi_staff'))
                        <a href="{{ route('konsumsi-staff.index') }}"
                           class="nav-link w-full min-h-[44px]"
                           @if(request()->routeIs('konsumsi-staff.*')) aria-current="page" @endif>
                            <svg class="h-4 w-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 5.25h16.5m-16.5 4.5h16.5m-16.5 4.5h16.5m-16.5 4.5h16.5" />
                            </svg>
                            <span>Consumption List</span>
                        </a>
                    @endif

                    @if(auth()->user()->isAdmin() || auth()->user()->canAccessMenu('users'))
                        <p class="px-3.5 pt-2 text-xs font-medium text-ink-light">Setting</p>
                        @if(auth()->user()->isAdmin())
                            <a href="{{ route('hotels.index') }}"
                               class="nav-link w-full min-h-[44px] pl-6"
                               @if(request()->routeIs('hotels.*')) aria-current="page" @endif>
                                Hotels &amp; Settings
                            </a>
                            <a href="{{ route('settings.whatsapp') }}"
                               class="nav-link w-full min-h-[44px] pl-6"
                               @if(request()->routeIs('settings.whatsapp')) aria-current="page" @endif>
                                WhatsApp Recipients
                            </a>
                        @endif
                        @if(auth()->user()->canAccessMenu('users'))
                            <a href="{{ route('users.index') }}"
                               class="nav-link w-full min-h-[44px] pl-6"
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
