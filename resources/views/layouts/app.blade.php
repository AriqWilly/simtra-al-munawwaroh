<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>@yield('title', 'SIMTRA Al-Munawwaroh')</title>

        @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
            @vite(['resources/css/app.css', 'resources/js/app.js'])
        @endif
    </head>
    <body class="min-h-screen bg-slate-50 text-slate-800 antialiased">
        @php
            $currentRole = $role ?? 'admin';
            $currentMenu = $activeMenu ?? 'dashboard';
            $userDisplay = $userName ?? match ($currentRole) {
                'ustadz' => 'Ustadz Fauzan',
                'wali_murid' => 'H. Rahmat Santoso',
                default => 'Ustadz Abdullah, S.Pd',
            };
        @endphp

        <div class="flex min-h-screen">
            <x-sidebar :role="$currentRole" :active-menu="$currentMenu" :user-name="$userDisplay" />

            <div class="flex min-w-0 flex-1 flex-col">
                {{-- Top Header --}}
                <header class="sticky top-0 z-20 flex h-16 items-center justify-between border-b border-slate-200 bg-white/95 px-4 backdrop-blur-xs sm:px-6">
                    <div class="flex items-center gap-3">
                        <button
                            id="sidebar-open-btn"
                            type="button"
                            class="rounded-lg border border-slate-200 p-2 text-slate-600 hover:bg-slate-100 lg:hidden"
                            aria-label="Buka navigasi"
                        >
                            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16" />
                            </svg>
                        </button>

                        <div class="flex items-center gap-2 text-xs text-slate-500 sm:text-sm">
                            <span class="hidden text-slate-400 sm:inline">SIMTRA</span>
                            <span class="hidden text-slate-300 sm:inline">&rsaquo;</span>
                            <span class="font-semibold text-slate-800">@yield('breadcrumb', 'Dashboard')</span>
                        </div>
                    </div>

                    <div class="flex items-center gap-2.5 sm:gap-3">
                        {{-- Switcher preview role sementara sebelum integrasi backend Auth --}}
                        <div class="hidden items-center gap-1 rounded-lg border border-slate-200 bg-slate-50 p-1 md:flex">
                            @foreach (['admin' => 'Admin', 'ustadz' => 'Ustadz', 'wali_murid' => 'Wali Murid'] as $roleKey => $roleText)
                                <a
                                    href="{{ route('dashboard', ['role' => $roleKey]) }}"
                                    class="rounded-md px-2.5 py-1 text-xs font-medium transition {{ $currentRole === $roleKey ? 'bg-emerald-700 text-white shadow-2xs' : 'text-slate-600 hover:text-slate-900' }}"
                                >
                                    {{ $roleText }}
                                </a>
                            @endforeach
                        </div>

                        <div class="hidden items-center gap-1.5 rounded-lg border border-slate-200 bg-slate-50 px-3 py-1.5 text-xs font-medium text-slate-600 sm:flex">
                            <svg class="h-3.5 w-3.5 text-emerald-700" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                            </svg>
                            <span>{{ now()->format('d M Y') }}</span>
                        </div>

                        <div class="flex h-8 w-8 items-center justify-center rounded-full bg-emerald-800 text-xs font-bold text-white" title="{{ $userDisplay }}">
                            {{ strtoupper(substr($userDisplay, 0, 1)) }}
                        </div>
                    </div>
                </header>

                {{-- Role switcher untuk layar mobile --}}
                <div class="flex items-center gap-1.5 border-b border-slate-200 bg-white px-4 py-2 md:hidden">
                    <span class="text-[11px] font-medium text-slate-500">Preview:</span>
                    @foreach (['admin' => 'Admin', 'ustadz' => 'Ustadz', 'wali_murid' => 'Wali Murid'] as $roleKey => $roleText)
                        <a
                            href="{{ route('dashboard', ['role' => $roleKey]) }}"
                            class="rounded-md px-2.5 py-1 text-[11px] font-semibold transition {{ $currentRole === $roleKey ? 'bg-emerald-700 text-white' : 'bg-slate-100 text-slate-600' }}"
                        >
                            {{ $roleText }}
                        </a>
                    @endforeach
                </div>

                {{-- Main Content --}}
                <main class="flex-1 p-4 sm:p-6">
                    @if (session('success'))
                        <div class="mb-4 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800">
                            {{ session('success') }}
                        </div>
                    @endif

                    @if (session('error'))
                        <div class="mb-4 rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-800">
                            {{ session('error') }}
                        </div>
                    @endif

                    @yield('content')
                </main>
            </div>
        </div>

        @stack('scripts')
    </body>
</html>
