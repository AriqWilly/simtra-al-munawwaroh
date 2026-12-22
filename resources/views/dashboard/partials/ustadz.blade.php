<div class="space-y-6">
    {{-- Page Heading --}}
    <div>
        <span class="inline-flex items-center rounded-md bg-emerald-100 px-2.5 py-1 text-[11px] font-bold tracking-wider text-emerald-800 uppercase">
            {{ $dashboard['academicYear'] }}
        </span>
        <h1 class="mt-2 text-xl font-bold tracking-tight text-slate-900 sm:text-2xl">
            {{ $dashboard['heading'] }}
        </h1>
    </div>

    {{-- 4 Stat Cards --}}
    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">
        @foreach ($dashboard['stats'] as $stat)
            @php
                $badgeBg = match ($stat['tone']) {
                    'amber' => 'bg-amber-50 text-amber-600',
                    'sky' => 'bg-sky-50 text-sky-700',
                    default => 'bg-emerald-50 text-emerald-700',
                };
            @endphp
            <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-2xs">
                <div class="flex items-start justify-between gap-3">
                    <div>
                        <p class="text-[11px] font-semibold tracking-wider text-slate-400 uppercase">{{ $stat['label'] }}</p>
                        <p class="mt-2 text-2xl font-bold text-slate-900">{{ $stat['value'] }}</p>
                    </div>
                    <span class="rounded-xl px-2.5 py-1 text-[11px] font-semibold {{ $badgeBg }}">
                        Aktif
                    </span>
                </div>
                <p class="mt-3 rounded-lg bg-slate-50 px-2.5 py-1.5 text-xs text-slate-600">{{ $stat['note'] }}</p>
            </div>
        @endforeach
    </div>

    {{-- Progres Kelas & Akses Cepat Ustadz --}}
    <div class="grid grid-cols-1 gap-6 lg:grid-cols-12">
        <section class="rounded-2xl border border-slate-200 bg-white p-5 shadow-2xs lg:col-span-7">
            <h2 class="text-base font-bold text-slate-900">Capaian Kelas Ampuan</h2>
            <p class="mt-0.5 text-xs text-slate-500">Ringkasan presensi, pelunasan infaq, dan target mengaji kelas</p>

            <div class="mt-5 space-y-4">
                @foreach ($dashboard['targets'] as $target)
                    <div>
                        <div class="flex items-center justify-between text-xs sm:text-sm">
                            <div>
                                <span class="font-semibold text-slate-800">{{ $target['name'] }}</span>
                                <span class="ml-2 text-xs text-slate-500">({{ $target['detail'] }})</span>
                            </div>
                            <span class="font-bold text-emerald-700">{{ $target['percent'] }}%</span>
                        </div>
                        <div class="mt-1.5 h-2 w-full overflow-hidden rounded-full bg-slate-100">
                            <div class="h-full rounded-full bg-emerald-700" style="width: {{ $target['percent'] }}%"></div>
                        </div>
                    </div>
                @endforeach
            </div>
        </section>

        <section class="rounded-2xl border border-slate-200 bg-white p-5 shadow-2xs lg:col-span-5">
            <h2 class="text-base font-bold text-slate-900">Akses Cepat Harian</h2>
            <p class="mt-0.5 text-xs text-slate-500">Modul operasional harian Ustadz / Wali Kelas</p>

            <div class="mt-4 space-y-3">
                <a href="#setoran-infaq" class="block rounded-xl border border-emerald-200 bg-emerald-50/70 p-4 transition hover:bg-emerald-50">
                    <p class="text-sm font-bold text-emerald-900">Input Setoran Infaq (Adik-Kakak)</p>
                    <p class="mt-0.5 text-xs text-emerald-700">Catat pembayaran tunggal maupun gabungan Family ID.</p>
                </a>
                <a href="#presensi" class="block rounded-xl border border-slate-200 bg-slate-50/70 p-4 transition hover:bg-slate-100">
                    <p class="text-sm font-bold text-slate-900">Catat Presensi Harian Santri</p>
                    <p class="mt-0.5 text-xs text-slate-600">Tandai status Hadir, Izin, Sakit, atau Alpa.</p>
                </a>
                <a href="#nilai" class="block rounded-xl border border-slate-200 bg-slate-50/70 p-4 transition hover:bg-slate-100">
                    <p class="text-sm font-bold text-slate-900">Input Nilai &amp; Progres Mengaji</p>
                    <p class="mt-0.5 text-xs text-slate-600">Perbarui capaian Iqro/Al-Qur'an dan catatan hafalan.</p>
                </a>
            </div>
        </section>
    </div>

    {{-- Tabel Kehadiran & Infaq Kelas --}}
    <section class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-2xs">
        <div class="flex items-center justify-between border-b border-slate-200 p-5">
            <div>
                <h2 class="text-base font-bold text-slate-900">Daftar Santri Kelas Hari Ini</h2>
                <p class="mt-0.5 text-xs text-slate-500">Data contoh status presensi &amp; infaq santri kelas TPQ B</p>
            </div>
            <span class="rounded-full bg-amber-50 px-2.5 py-1 text-[11px] font-semibold text-amber-700">Data Dummy</span>
        </div>

        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-200 text-left text-sm">
                <thead class="bg-slate-50 text-[11px] font-semibold tracking-wider text-slate-500 uppercase">
                    <tr>
                        <th scope="col" class="px-5 py-3">Santri</th>
                        <th scope="col" class="px-5 py-3">Tipe Kartu</th>
                        <th scope="col" class="px-5 py-3">Presensi Hari Ini</th>
                        <th scope="col" class="px-5 py-3">Status Infaq</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 bg-white">
                    @foreach ($dashboard['students'] as $student)
                        <tr class="hover:bg-slate-50/70">
                            <td class="whitespace-nowrap px-5 py-3.5">
                                <p class="font-semibold text-slate-900">{{ $student['name'] }}</p>
                                <p class="text-xs text-slate-500">{{ $student['nis'] }}</p>
                            </td>
                            <td class="whitespace-nowrap px-5 py-3.5">
                                <span class="inline-flex rounded-full px-2.5 py-0.5 text-xs font-semibold {{ str_contains($student['type'], 'Adik-Kakak') ? 'bg-emerald-100 text-emerald-800' : 'bg-slate-100 text-slate-700' }}">
                                    {{ $student['type'] }}
                                </span>
                            </td>
                            <td class="whitespace-nowrap px-5 py-3.5">
                                <span class="inline-flex rounded-full px-2.5 py-0.5 text-xs font-semibold {{ $student['attendance'] === 'Hadir' ? 'bg-emerald-50 text-emerald-700' : 'bg-sky-50 text-sky-700' }}">
                                    {{ $student['attendance'] }}
                                </span>
                            </td>
                            <td class="whitespace-nowrap px-5 py-3.5">
                                <span class="inline-flex rounded-full px-2.5 py-0.5 text-xs font-semibold {{ $student['infaq'] === 'Lunas' ? 'bg-emerald-50 text-emerald-700 ring-1 ring-emerald-200' : 'bg-amber-50 text-amber-700 ring-1 ring-amber-200' }}">
                                    {{ $student['infaq'] }}
                                </span>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </section>
</div>
