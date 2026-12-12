<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'DFEMS') }}</title>

        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="bg-slate-50 font-sans antialiased text-slate-800">
        @php
            $user = auth()->user();
            $role = $user->getRoleNames()->first();

            $links = [
                ['label' => 'Dashboard',             'route' => 'dashboard',       'active' => 'dashboard',   'can' => null],
                ['label' => 'Cases',                 'route' => 'cases.index',     'active' => 'cases.*',     'can' => 'case.view'],
                ['label' => 'Search',                'route' => 'search.index',    'active' => 'search.*',    'can' => null],
                ['label' => 'Custody transfers',     'route' => 'transfers.index', 'active' => 'transfers.*', 'can' => 'transfer.view'],
                ['label' => 'Retention & Lifecycle', 'route' => 'retention.index', 'active' => 'retention.*', 'can' => null],
                ['label' => 'Profile',               'route' => 'profile.edit',    'active' => 'profile.*',   'can' => null],
            ];

            $navItems = collect($links)
                ->filter(fn ($l) => \Illuminate\Support\Facades\Route::has($l['route']) && (! $l['can'] || $user->can($l['can'])));
        @endphp

        <div x-data="{ mobileOpen: false }" class="flex min-h-screen flex-col">

            {{-- Sticky Top Navigation Bar (Replaces Sidebar) --}}
            <nav class="sticky top-0 z-40 border-b border-slate-800 bg-slate-900 text-slate-200 shadow-sm">
                <div class="mx-auto flex h-16 max-w-7xl items-center justify-between gap-4 px-4 sm:px-6">

                    {{-- Brand + Main Navigation Links --}}
                    <div class="flex items-center gap-6">
                        <a href="{{ route('dashboard') }}" class="shrink-0">
                            <div class="text-base font-semibold tracking-wide text-white">DFEMS</div>
                            <div class="hidden text-[10px] text-slate-400 xl:block">Digital Forensic Evidence System</div>
                        </a>

                        <div class="hidden items-center gap-1 lg:flex">
                            @foreach ($navItems as $item)
                                @php $active = request()->routeIs($item['active']); @endphp
                                <a href="{{ route($item['route']) }}"
                                   class="rounded-md px-3 py-2 text-sm font-medium transition {{ $active ? 'bg-slate-800 text-white' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                                    {{ $item['label'] }}
                                </a>
                            @endforeach
                        </div>
                    </div>

                    {{-- Search + User Role + Logout --}}
                    <div class="flex items-center gap-3">
                        @if (\Illuminate\Support\Facades\Route::has('search.index'))
                            <form method="GET" action="{{ route('search.index') }}" class="hidden w-56 xl:block">
                                <input type="text" name="q" value="{{ request('q') }}"
                                       placeholder="Search case, EV or hash..."
                                       class="w-full rounded-md border-slate-700 bg-slate-800 px-3 py-1.5 text-xs text-white placeholder-slate-400 focus:border-amber-400 focus:ring-amber-400">
                            </form>
                        @endif

                        <div class="hidden text-right leading-tight sm:block">
                            <div class="text-sm font-medium text-white">{{ $user->name }}</div>
                            @if ($role)
                                <div class="text-xs text-slate-400">{{ $role }}</div>
                            @endif
                        </div>

                        <form method="POST" action="{{ route('logout') }}" class="hidden sm:block">
                            @csrf
                            <button class="rounded-md border border-slate-700 bg-slate-800 px-3 py-1.5 text-xs font-medium text-slate-200 hover:bg-slate-700">
                                Log out
                            </button>
                        </form>

                        {{-- Mobile Hamburger --}}
                        <button type="button" x-on:click="mobileOpen = !mobileOpen"
                                class="rounded-md p-2 text-slate-300 hover:bg-slate-800 lg:hidden" aria-label="Toggle navigation">
                            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" d="M4 6h16M4 12h16M4 18h16"/>
                            </svg>
                        </button>
                    </div>
                </div>

                {{-- Same-Page Section Jump Bar (Allows jumping to sections on the current page) --}}
                @if (request()->routeIs('dashboard'))
                    <div class="border-t border-slate-800 bg-slate-950/70">
                        <div class="mx-auto flex max-w-7xl items-center gap-2 overflow-x-auto px-4 py-2 text-xs sm:px-6">
                            <span class="font-semibold uppercase tracking-wider text-slate-400">Jump to section:</span>
                            <a href="#overview-section" class="rounded bg-slate-800 px-2.5 py-1 text-slate-200 hover:bg-amber-500 hover:text-slate-900">Overview Stats</a>
                            <a href="#cases-section" class="rounded bg-slate-800 px-2.5 py-1 text-slate-200 hover:bg-amber-500 hover:text-slate-900">Active Cases</a>
                            <a href="#evidence-section" class="rounded bg-slate-800 px-2.5 py-1 text-slate-200 hover:bg-amber-500 hover:text-slate-900">Registered Evidence</a>
                            <a href="#transfers-section" class="rounded bg-slate-800 px-2.5 py-1 text-slate-200 hover:bg-amber-500 hover:text-slate-900">Custody Transfers</a>
                        </div>
                    </div>
                @endif

                {{-- Mobile Dropdown Menu --}}
                <div x-show="mobileOpen" class="border-t border-slate-800 bg-slate-900 px-4 py-3 lg:hidden">
                    <div class="space-y-1">
                        @foreach ($navItems as $item)
                            @php $active = request()->routeIs($item['active']); @endphp
                            <a href="{{ route($item['route']) }}"
                               class="block rounded-md px-3 py-2 text-sm {{ $active ? 'bg-slate-800 text-white' : 'text-slate-300 hover:bg-slate-800' }}">
                                {{ $item['label'] }}
                            </a>
                        @endforeach
                    </div>
                    <form method="POST" action="{{ route('logout') }}" class="mt-3 border-t border-slate-800 pt-3">
                        @csrf
                        <button class="w-full rounded-md border border-slate-700 px-3 py-1.5 text-left text-sm text-slate-200 hover:bg-slate-800">
                            Log out ({{ $user->name }})
                        </button>
                    </form>
                </div>
            </nav>

            {{-- Page Header --}}
            @isset($header)
                <div class="border-b border-slate-200 bg-white">
                    <div class="mx-auto max-w-7xl px-4 py-5 sm:px-6">{{ $header }}</div>
                </div>
            @endisset

            {{-- Main Content --}}
            <main class="flex-1">
                {{ $slot }}
            </main>
        </div>
    </body>
</html>