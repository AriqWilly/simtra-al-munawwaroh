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
                'ustadz' => 'Ustadz Ahmad',
                'wali_murid' => 'Bapak Hendra (Wali)',
                default => 'Kepala Sekolah (Admin)',
            };
        @endphp

        <div class="flex min-h-screen">
            <x-sidebar :role="$currentRole" :active-menu="$currentMenu" />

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

                        <div>
                            <h1 class="text-base font-semibold text-slate-900 sm:text-lg">
                                @yield('page-title', 'Dashboard')
                            </h1>
                            <p class="hidden text-xs text-slate-500 sm:block">
                                @yield('page-subtitle', 'Sistem Informasi Manajemen Terpadu Al-Munawwaroh')
                            </p>
                        </div>
                    </div>

                    <div class="flex items-center gap-3">
                        {{-- Switcher preview role sementara sebelum integrasi backend Auth --}}
                        <div class="hidden items-center gap-1 rounded-lg border border-slate-200 bg-slate-50 p-1 md:flex">
                            @foreach (['admin' => 'Admin', 'ustadz' => 'Ustadz', 'wali_murid' => 'Wali Murid'] as $roleKey => $roleText)
                                <a
                                    href="{{ route('dashboard', ['role' => $roleKey]) }}"
                                    class="rounded-md px-2.5 py-1 text-xs font-medium transition {{ $currentRole === $roleKey ? 'bg-emerald-600 text-white shadow-2xs' : 'text-slate-600 hover:text-slate-900' }}"
                                >
                                    {{ $roleText }}
                                </a>
                            @endforeach
                        </div>

                        <div class="flex items-center gap-2.5 rounded-full border border-slate-200 bg-white py-1 pr-3 pl-1.5">
                            <span class="flex h-7 w-7 items-center justify-center rounded-full bg-emerald-100 text-xs font-bold text-emerald-700">
                                {{ strtoupper(substr($userDisplay, 0, 1)) }}
                            </span>
                            <span class="hidden text-xs font-medium text-slate-700 sm:inline">
                                {{ $userDisplay }}
                            </span>
                        </div>

                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button
                                type="submit"
                                class="rounded-lg border border-slate-200 px-3 py-1.5 text-xs font-semibold text-slate-600 transition hover:border-rose-200 hover:bg-rose-50 hover:text-rose-700"
                            >
                                Keluar
                            </button>
                        </form>
                    </div>
                </header>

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
