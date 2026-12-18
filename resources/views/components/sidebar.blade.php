@props([
    'role' => 'admin',
    'activeMenu' => 'dashboard',
    'userName' => 'Admin Yayasan',
])

@php
    $roleLabels = [
        'admin' => 'Admin Yayasan',
        'ustadz' => 'Ustadz / Wali Kelas',
        'wali_murid' => 'Wali Murid',
    ];

    $menusByRole = [
        'admin' => [
            ['key' => 'dashboard', 'label' => 'Dashboard', 'href' => route('dashboard', ['role' => 'admin']), 'icon' => 'grid'],
            ['key' => 'students', 'label' => 'Data Master Santri', 'href' => '#santri', 'icon' => 'users'],
            ['key' => 'teachers', 'label' => 'Pengajar & Kelas', 'href' => '#pengajar', 'icon' => 'academic'],
            ['key' => 'families', 'label' => 'Relasi Family / Sibling ID', 'href' => '#family', 'icon' => 'family'],
            ['key' => 'infaq', 'label' => 'Transaksi Infaq', 'href' => '#infaq', 'icon' => 'wallet'],
            ['key' => 'academic', 'label' => 'Presensi & Nilai', 'href' => '#presensi-nilai', 'icon' => 'check'],
            ['key' => 'reports', 'label' => 'Laporan Keuangan', 'href' => '#laporan', 'icon' => 'chart'],
        ],
        'ustadz' => [
            ['key' => 'dashboard', 'label' => 'Dashboard', 'href' => route('dashboard', ['role' => 'ustadz']), 'icon' => 'grid'],
            ['key' => 'infaq-input', 'label' => 'Setoran Infaq (Adik-Kakak)', 'href' => '#setoran-infaq', 'icon' => 'wallet'],
            ['key' => 'attendances', 'label' => 'Presensi Harian', 'href' => '#presensi', 'icon' => 'check'],
            ['key' => 'grades', 'label' => 'Nilai & Progres Mengaji', 'href' => '#nilai', 'icon' => 'book'],
            ['key' => 'students', 'label' => 'Daftar Santri Kelas', 'href' => '#daftar-santri', 'icon' => 'users'],
        ],
        'wali_murid' => [
            ['key' => 'dashboard', 'label' => 'Dashboard', 'href' => route('dashboard', ['role' => 'wali_murid']), 'icon' => 'grid'],
            ['key' => 'family-infaq', 'label' => 'Infaq Keluarga', 'href' => '#infaq-keluarga', 'icon' => 'wallet'],
            ['key' => 'attendance-recap', 'label' => 'Presensi Kehadiran', 'href' => '#presensi-kehadiran', 'icon' => 'check'],
            ['key' => 'quran-progress', 'label' => 'Perkembangan Mengaji', 'href' => '#perkembangan-mengaji', 'icon' => 'book'],
        ],
    ];

    $activeRole = array_key_exists($role, $menusByRole) ? $role : 'admin';
    $menus = $menusByRole[$activeRole];
@endphp

<div
    id="sidebar-backdrop"
    class="fixed inset-0 z-30 hidden bg-slate-900/50 backdrop-blur-xs lg:hidden"
    aria-hidden="true"
></div>

<aside
    id="app-sidebar"
    class="fixed inset-y-0 left-0 z-40 flex w-68 -translate-x-full flex-col bg-emerald-900 text-white transition-transform duration-200 ease-in-out lg:sticky lg:top-0 lg:h-screen lg:shrink-0 lg:translate-x-0"
    aria-label="Navigasi Sidebar"
>
    {{-- Brand Header --}}
    <div class="flex h-16 items-center justify-between px-5 pt-2">
        <a href="{{ route('dashboard', ['role' => $activeRole]) }}" class="flex items-center gap-3">
            <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-white/15 text-white ring-1 ring-white/20">
                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 3L4 8v12h16V8l-8-5z" />
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9.5 20v-5a2.5 2.5 0 015 0v5" />
                </svg>
            </div>
            <div>
                <p class="text-base font-bold tracking-tight text-white leading-tight">SIMTRA</p>
                <p class="text-[11px] font-medium text-emerald-200">Yayasan Al-Munawwaroh</p>
            </div>
        </a>

        <button
            id="sidebar-close-btn"
            type="button"
            class="rounded-lg p-1.5 text-emerald-200 hover:bg-emerald-800 hover:text-white lg:hidden"
            aria-label="Tutup menu"
        >
            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
            </svg>
        </button>
    </div>

    {{-- Navigation Links --}}
    <nav class="flex-1 overflow-y-auto px-3.5 py-6">
        <p class="mb-3 px-3 text-[11px] font-semibold tracking-wider text-emerald-300/80 uppercase">
            Menu Institusi
        </p>

        <ul class="space-y-1">
            @foreach ($menus as $item)
                @php
                    $isActive = $activeMenu === $item['key'];
                @endphp
                <li>
                    <a
                        href="{{ $item['href'] }}"
                        class="flex items-center gap-3 rounded-xl px-3.5 py-2.5 text-sm font-medium transition-colors {{ $isActive ? 'bg-emerald-700/90 text-white shadow-xs ring-1 ring-white/15' : 'text-emerald-100/85 hover:bg-emerald-800/75 hover:text-white' }}"
                    >
                        @switch($item['icon'])
                            @case('grid')
                                <svg class="h-4.5 w-4.5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M4 4h6v6H4V4zm10 0h6v6h-6V4zM4 14h6v6H4v-6zm10 0h6v6h-6v-6z" />
                                </svg>
                                @break
                            @case('users')
                                <svg class="h-4.5 w-4.5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a4 4 0 00-5-3.87M9 20H4v-2a4 4 0 015-3.87m6-4.13a4 4 0 11-8 0 4 4 0 018 0zm6 3a3 3 0 11-6 0 3 3 0 016 0z" />
                                </svg>
                                @break
                            @case('academic')
                                <svg class="h-4.5 w-4.5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 14l9-5-9-5-9 5 9 5zm0 0l6.16-3.422A12.083 12.083 0 0118 20.055M12 14L5.84 10.578A12.083 12.083 0 006 20.055" />
                                </svg>
                                @break
                            @case('family')
                                <svg class="h-4.5 w-4.5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5a3 3 0 100 6 3 3 0 000-6zM6.5 13a2.5 2.5 0 100 5 2.5 2.5 0 000-5zm11 0a2.5 2.5 0 100 5 2.5 2.5 0 000-5zM9 19.5c0-1.657 1.343-3 3-3s3 1.343 3 3" />
                                </svg>
                                @break
                            @case('wallet')
                                <svg class="h-4.5 w-4.5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 7.5A2.5 2.5 0 015.5 5h13A2.5 2.5 0 0121 7.5v9a2.5 2.5 0 01-2.5 2.5h-13A2.5 2.5 0 013 16.5v-9zM16 12h5" />
                                </svg>
                                @break
                            @case('check')
                                <svg class="h-4.5 w-4.5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                                @break
                            @case('book')
                                <svg class="h-4.5 w-4.5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                                </svg>
                                @break
                            @default
                                <svg class="h-4.5 w-4.5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
                                </svg>
                        @endswitch
                        <span>{{ $item['label'] }}</span>
                    </a>
                </li>
            @endforeach
        </ul>
    </nav>

    {{-- User Profile Footer --}}
    <div class="border-t border-emerald-800/80 p-3.5">
        <div class="flex items-center justify-between gap-2 rounded-xl bg-emerald-950/35 px-3 py-2.5">
            <div class="flex min-w-0 items-center gap-2.5">
                <div class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-emerald-700 text-xs font-bold text-white">
                    {{ strtoupper(substr($userName, 0, 1)) }}
                </div>
                <div class="min-w-0">
                    <p class="truncate text-xs font-semibold text-white">{{ $userName }}</p>
                    <p class="truncate text-[11px] text-emerald-200">{{ $roleLabels[$activeRole] }}</p>
                </div>
            </div>

            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button
                    type="submit"
                    title="Keluar dari sistem"
                    aria-label="Keluar dari sistem"
                    class="rounded-lg p-1.5 text-emerald-200 transition hover:bg-emerald-800 hover:text-white"
                >
                    <svg class="h-4.5 w-4.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 9V5.25A2.25 2.25 0 0013.5 3h-6a2.25 2.25 0 00-2.25 2.25v13.5A2.25 2.25 0 007.5 21h6a2.25 2.25 0 002.25-2.25V15m3 0l3-3m0 0l-3-3m3 3H9" />
                    </svg>
                </button>
            </form>
        </div>
    </div>
</aside>
