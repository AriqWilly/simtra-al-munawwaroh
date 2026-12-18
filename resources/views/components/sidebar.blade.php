@props([
    'role' => 'admin',
    'activeMenu' => 'dashboard',
])

@php
    $roleLabels = [
        'admin' => 'Admin / Kepala Sekolah',
        'ustadz' => 'Ustadz / Wali Kelas',
        'wali_murid' => 'Wali Murid / Santri',
    ];

    $menusByRole = [
        'admin' => [
            [
                'key' => 'dashboard',
                'label' => 'Dashboard Utama',
                'href' => route('dashboard', ['role' => 'admin']),
                'section' => 'Ringkasan',
                'icon' => 'home',
            ],
            [
                'key' => 'students',
                'label' => 'Data Santri (7 Jenjang)',
                'href' => '#santri',
                'section' => 'Data Master',
                'icon' => 'users',
            ],
            [
                'key' => 'teachers',
                'label' => 'Pengajar & Kelas',
                'href' => '#pengajar',
                'section' => 'Data Master',
                'icon' => 'academic',
            ],
            [
                'key' => 'families',
                'label' => 'Relasi Family / Sibling ID',
                'href' => '#keluarga',
                'section' => 'Data Master',
                'icon' => 'family',
            ],
            [
                'key' => 'infaq',
                'label' => 'Verifikasi & Riwayat Infaq',
                'href' => '#infaq',
                'section' => 'Keuangan & Laporan',
                'icon' => 'wallet',
            ],
            [
                'key' => 'reports',
                'label' => 'Laporan Rekapitulasi',
                'href' => '#laporan',
                'section' => 'Keuangan & Laporan',
                'icon' => 'document',
            ],
        ],
        'ustadz' => [
            [
                'key' => 'dashboard',
                'label' => 'Dashboard Kelas',
                'href' => route('dashboard', ['role' => 'ustadz']),
                'section' => 'Ringkasan',
                'icon' => 'home',
            ],
            [
                'key' => 'infaq-input',
                'label' => 'Input Setoran Infaq',
                'href' => '#input-infaq',
                'section' => 'Operasional Harian',
                'icon' => 'wallet',
            ],
            [
                'key' => 'attendances',
                'label' => 'Presensi Harian Santri',
                'href' => '#presensi',
                'section' => 'Operasional Harian',
                'icon' => 'check',
            ],
            [
                'key' => 'grades',
                'label' => 'Nilai & Progres Mengaji',
                'href' => '#nilai',
                'section' => 'Operasional Harian',
                'icon' => 'academic',
            ],
            [
                'key' => 'students',
                'label' => 'Daftar Santri Kelas',
                'href' => '#daftar-santri',
                'section' => 'Kelas Ampuan',
                'icon' => 'users',
            ],
        ],
        'wali_murid' => [
            [
                'key' => 'dashboard',
                'label' => 'Portal Keluarga',
                'href' => route('dashboard', ['role' => 'wali_murid']),
                'section' => 'Ringkasan',
                'icon' => 'home',
            ],
            [
                'key' => 'family-infaq',
                'label' => 'Riwayat Infaq Keluarga',
                'href' => '#riwayat-infaq',
                'section' => 'Pemantauan Anak',
                'icon' => 'wallet',
            ],
            [
                'key' => 'attendance-recap',
                'label' => 'Rekap Kehadiran Anak',
                'href' => '#kehadiran',
                'section' => 'Pemantauan Anak',
                'icon' => 'check',
            ],
            [
                'key' => 'quran-progress',
                'label' => 'Progres Mengaji & Nilai',
                'href' => '#progres-mengaji',
                'section' => 'Pemantauan Anak',
                'icon' => 'academic',
            ],
        ],
    ];

    $activeRole = array_key_exists($role, $menusByRole) ? $role : 'admin';
    $menus = $menusByRole[$activeRole];
    $groupedMenus = collect($menus)->groupBy('section');
@endphp

<div
    id="sidebar-backdrop"
    class="fixed inset-0 z-30 hidden bg-slate-900/50 backdrop-blur-xs lg:hidden"
    aria-hidden="true"
></div>

<aside
    id="app-sidebar"
    class="fixed inset-y-0 left-0 z-40 flex w-72 -translate-x-full flex-col border-r border-slate-200 bg-white transition-transform duration-200 ease-in-out lg:static lg:translate-x-0"
    aria-label="Navigasi Sidebar"
>
    {{-- Brand Header --}}
    <div class="flex h-16 items-center justify-between border-b border-slate-200 px-5">
        <a href="{{ route('dashboard', ['role' => $activeRole]) }}" class="flex items-center gap-3">
            <div class="flex h-9 w-9 items-center justify-center rounded-xl bg-emerald-600 text-sm font-bold text-white shadow-xs">
                SA
            </div>
            <div>
                <p class="text-sm font-bold tracking-tight text-slate-900">SIMTRA</p>
                <p class="text-[11px] font-medium text-emerald-700">Al-Munawwaroh</p>
            </div>
        </a>

        <button
            id="sidebar-close-btn"
            type="button"
            class="rounded-lg p-1.5 text-slate-500 hover:bg-slate-100 hover:text-slate-700 lg:hidden"
            aria-label="Tutup menu"
        >
            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
            </svg>
        </button>
    </div>

    {{-- Role Badge --}}
    <div class="border-b border-slate-100 bg-emerald-50/60 px-5 py-3">
        <p class="text-[11px] font-semibold tracking-wider text-emerald-700 uppercase">Hak Akses Aktif</p>
        <p class="mt-0.5 text-sm font-semibold text-slate-800">{{ $roleLabels[$activeRole] }}</p>
    </div>

    {{-- Navigation Links --}}
    <nav class="flex-1 space-y-5 overflow-y-auto px-3 py-4">
        @foreach ($groupedMenus as $section => $items)
            <div>
                <p class="mb-2 px-3 text-[11px] font-semibold tracking-wider text-slate-400 uppercase">
                    {{ $section }}
                </p>
                <ul class="space-y-1">
                    @foreach ($items as $item)
                        @php
                            $isActive = $activeMenu === $item['key'];
                        @endphp
                        <li>
                            <a
                                href="{{ $item['href'] }}"
                                class="flex items-center gap-3 rounded-xl px-3 py-2.5 text-sm font-medium transition-colors {{ $isActive ? 'bg-emerald-600 text-white shadow-xs' : 'text-slate-600 hover:bg-slate-100 hover:text-slate-900' }}"
                            >
                                @switch($item['icon'])
                                    @case('home')
                                        <svg class="h-5 w-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 10.5L12 3l9 7.5V20a1 1 0 01-1 1h-5.5v-6h-5v6H4a1 1 0 01-1-1v-9.5z" />
                                        </svg>
                                        @break
                                    @case('users')
                                        <svg class="h-5 w-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a4 4 0 00-5-3.87M9 20H4v-2a4 4 0 015-3.87m6-4.13a4 4 0 11-8 0 4 4 0 018 0zm6 3a3 3 0 11-6 0 3 3 0 016 0z" />
                                        </svg>
                                        @break
                                    @case('academic')
                                        <svg class="h-5 w-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 14l9-5-9-5-9 5 9 5zm0 0l6.16-3.422A12.083 12.083 0 0118 20.055M12 14L5.84 10.578A12.083 12.083 0 006 20.055" />
                                        </svg>
                                        @break
                                    @case('family')
                                        <svg class="h-5 w-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5a3 3 0 100 6 3 3 0 000-6zM6.5 13a2.5 2.5 0 100 5 2.5 2.5 0 000-5zm11 0a2.5 2.5 0 100 5 2.5 2.5 0 000-5zM9 19.5c0-1.657 1.343-3 3-3s3 1.343 3 3" />
                                        </svg>
                                        @break
                                    @case('wallet')
                                        <svg class="h-5 w-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 7.5A2.5 2.5 0 015.5 5h13A2.5 2.5 0 0121 7.5v9a2.5 2.5 0 01-2.5 2.5h-13A2.5 2.5 0 013 16.5v-9zM16 12h5" />
                                        </svg>
                                        @break
                                    @case('check')
                                        <svg class="h-5 w-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                                        </svg>
                                        @break
                                    @default
                                        <svg class="h-5 w-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                                        </svg>
                                @endswitch
                                <span>{{ $item['label'] }}</span>
                            </a>
                        </li>
                    @endforeach
                </ul>
            </div>
        @endforeach
    </nav>

    {{-- Sidebar Footer --}}
    <div class="border-t border-slate-200 p-4">
        <div class="rounded-xl bg-slate-50 p-3 text-xs text-slate-600">
            <p class="font-semibold text-slate-800">Yayasan Al-Munawwaroh</p>
            <p class="mt-0.5">7 Jenjang: TKQ, TPQ A/B, MDTA 1–4</p>
        </div>
    </div>
</aside>
