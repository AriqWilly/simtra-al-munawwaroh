@extends('layouts.app', ['role' => $role, 'activeMenu' => 'dashboard'])

@section('title', 'Dashboard - SIMTRA Al-Munawwaroh')
@section('page-title', 'Kerangka Layout & Sidebar')
@section('page-subtitle', 'Preview tampilan multi-role menggunakan data dummy sebelum integrasi API backend')

@section('content')
    <div class="space-y-6">
        <div class="rounded-2xl border border-emerald-200 bg-emerald-50/70 p-5">
            <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
                <div>
                    <span class="inline-flex items-center rounded-full bg-emerald-100 px-2.5 py-0.5 text-xs font-semibold text-emerald-800">
                        Role aktif: {{ strtoupper($role) }}
                    </span>
                    <h2 class="mt-2 text-lg font-bold text-slate-900">
                        Selamat datang di SIMTRA Al-Munawwaroh
                    </h2>
                    <p class="mt-1 text-sm text-slate-600">
                        Layout induk Blade dan sidebar dinamis per role telah siap digunakan untuk seluruh modul Sprint 2 dan Sprint 3.
                    </p>
                </div>

                <div class="flex flex-wrap gap-2">
                    @foreach (['admin' => 'Admin', 'ustadz' => 'Ustadz', 'wali_murid' => 'Wali Murid'] as $key => $label)
                        <a
                            href="{{ route('dashboard', ['role' => $key]) }}"
                            class="rounded-xl border px-3 py-2 text-xs font-semibold transition {{ $role === $key ? 'border-emerald-600 bg-emerald-600 text-white' : 'border-slate-200 bg-white text-slate-700 hover:bg-slate-100' }}"
                        >
                            Lihat {{ $label }}
                        </a>
                    @endforeach
                </div>
            </div>
        </div>

        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-3">
            <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-2xs">
                <p class="text-xs font-semibold tracking-wider text-slate-400 uppercase">Jenjang Pendidikan</p>
                <p class="mt-2 text-2xl font-bold text-slate-900">7 Jenjang</p>
                <p class="mt-1 text-xs text-slate-500">TKQ, TPQ A, TPQ B, MDTA 1–4</p>
            </div>

            <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-2xs">
                <p class="text-xs font-semibold tracking-wider text-slate-400 uppercase">Struktur Layout</p>
                <p class="mt-2 text-2xl font-bold text-emerald-700">Responsif</p>
                <p class="mt-1 text-xs text-slate-500">Sidebar desktop tetap &amp; drawer mobile</p>
            </div>

            <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-2xs sm:col-span-2 lg:col-span-1">
                <p class="text-xs font-semibold tracking-wider text-slate-400 uppercase">Status Backend</p>
                <p class="mt-2 text-2xl font-bold text-amber-600">Data Dummy</p>
                <p class="mt-1 text-xs text-slate-500">Siap disambungkan ke endpoint Laravel</p>
            </div>
        </div>
    </div>
@endsection
