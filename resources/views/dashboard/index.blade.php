@extends('layouts.app', ['role' => $role, 'activeMenu' => 'dashboard'])

@section('title', $dashboard['title'] . ' - SIMTRA Al-Munawwaroh')
@section('page-title', $dashboard['title'])
@section('page-subtitle', $dashboard['subtitle'])

@section('content')
    @php
        $toneClasses = [
            'emerald' => 'text-emerald-700',
            'sky' => 'text-sky-700',
            'amber' => 'text-amber-600',
        ];
    @endphp

    <div class="space-y-6">
        {{-- Banner Status Preview --}}
        <div class="rounded-2xl border border-emerald-200 bg-emerald-50/70 p-5">
            <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
                <div>
                    <span class="inline-flex items-center rounded-full bg-emerald-100 px-2.5 py-0.5 text-xs font-semibold text-emerald-800">
                        Role aktif: {{ strtoupper($role) }}
                    </span>
                    <h2 class="mt-2 text-lg font-bold text-slate-900">
                        {{ $dashboard['title'] }}
                    </h2>
                    <p class="mt-1 text-sm text-slate-600">
                        {{ $dashboard['subtitle'] }}
                    </p>
                </div>

                <div class="flex flex-wrap gap-2">
                    @foreach (['admin' => 'Admin', 'ustadz' => 'Ustadz', 'wali_murid' => 'Wali Murid'] as $key => $label)
                        <a
                            href="{{ route('dashboard', ['role' => $key]) }}"
                            class="rounded-xl border px-3 py-2 text-xs font-semibold transition {{ $role === $key ? 'border-emerald-600 bg-emerald-600 text-white' : 'border-slate-200 bg-white text-slate-700 hover:bg-slate-100' }}"
                        >
                            {{ $label }}
                        </a>
                    @endforeach
                </div>
            </div>
        </div>

        {{-- Summary Cards --}}
        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-3">
            @foreach ($dashboard['stats'] as $stat)
                <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-2xs">
                    <p class="text-xs font-semibold tracking-wider text-slate-400 uppercase">
                        {{ $stat['label'] }}
                    </p>
                    <p class="mt-2 text-2xl font-bold {{ $toneClasses[$stat['tone']] ?? 'text-slate-900' }}">
                        {{ $stat['value'] }}
                    </p>
                    <p class="mt-1 text-xs text-slate-500">
                        {{ $stat['note'] }}
                    </p>
                </div>
            @endforeach
        </div>

        {{-- Tabel Data Dummy --}}
        <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-2xs">
            <div class="flex items-center justify-between border-b border-slate-200 px-5 py-4">
                <div>
                    <h3 class="text-sm font-bold text-slate-900">{{ $dashboard['tableTitle'] }}</h3>
                    <p class="mt-0.5 text-xs text-slate-500">Tampilan data contoh sebelum dihubungkan ke database MySQL</p>
                </div>
                <span class="rounded-full bg-amber-50 px-2.5 py-1 text-[11px] font-semibold text-amber-700">
                    Data Dummy
                </span>
            </div>

            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-slate-200 text-left text-sm">
                    <thead class="bg-slate-50 text-xs font-semibold tracking-wider text-slate-500 uppercase">
                        <tr>
                            @foreach ($dashboard['columns'] as $column)
                                <th scope="col" class="px-5 py-3">{{ $column }}</th>
                            @endforeach
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 bg-white">
                        @foreach ($dashboard['rows'] as $row)
                            <tr class="hover:bg-slate-50/70">
                                @foreach ($row as $index => $cell)
                                    <td class="whitespace-nowrap px-5 py-3.5 {{ $index === 0 ? 'font-semibold text-slate-900' : 'text-slate-600' }}">
                                        {{ $cell }}
                                    </td>
                                @endforeach
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
