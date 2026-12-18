<div class="space-y-6">
    {{-- Baris Atas: Sapaan Wali & Daftar Anak (Adik-Kakak) --}}
    <div class="grid grid-cols-1 gap-6 lg:grid-cols-12">
        {{-- Kartu Profil Wali --}}
        <section class="flex flex-col justify-between rounded-2xl border border-slate-200 bg-white p-6 shadow-2xs lg:col-span-5">
            <div>
                <div class="flex flex-wrap items-center gap-2">
                    <span class="inline-flex items-center rounded-full bg-emerald-50 px-2.5 py-1 text-[11px] font-semibold text-emerald-800">
                        Wali Santri Terverifikasi
                    </span>
                    <span class="inline-flex items-center rounded-full bg-emerald-100 px-2.5 py-1 text-[11px] font-semibold text-emerald-800">
                        Infaq Bulan Ini: Lunas
                    </span>
                </div>

                <h1 class="mt-4 text-2xl font-bold leading-snug text-slate-900">
                    Assalamu'alaikum, {{ $dashboard['guardianName'] }}
                </h1>
                <p class="mt-2 text-sm leading-relaxed text-slate-600">
                    Pantau status infaq keluarga, presensi harian, serta perkembangan mengaji ananda secara terpadu.
                </p>
            </div>

            <div class="mt-6 grid grid-cols-1 gap-3 border-t border-slate-100 pt-4 sm:grid-cols-2">
                <div class="rounded-xl bg-slate-50 p-3">
                    <p class="text-[11px] font-medium text-slate-500">WhatsApp Terdaftar</p>
                    <p class="mt-0.5 text-sm font-bold text-slate-900">{{ $dashboard['phone'] }}</p>
                </div>
                <div class="rounded-xl bg-slate-50 p-3">
                    <p class="text-[11px] font-medium text-slate-500">Family ID (KK)</p>
                    <p class="mt-0.5 text-sm font-bold text-emerald-700">{{ $dashboard['familyCode'] }}</p>
                </div>
            </div>
        </section>

        {{-- Kartu Santri Terhubung (Adik-Kakak) --}}
        <section class="rounded-2xl border border-slate-200 bg-white p-6 shadow-2xs lg:col-span-7">
            <div class="flex flex-wrap items-start justify-between gap-2">
                <div>
                    <h2 class="text-base font-bold text-slate-900">Santri Terhubung (Adik-Kakak)</h2>
                    <p class="mt-0.5 text-xs text-slate-500">
                        Terhubung dalam satu Family ID sehingga status kartu infaq otomatis tersinkronisasi
                    </p>
                </div>
                <span class="rounded-full border border-slate-200 bg-slate-50 px-3 py-1 text-[11px] font-medium text-slate-600">
                    7 Jenjang: TKQ &bull; TPQ &bull; MDTA 1–4
                </span>
            </div>

            <div class="mt-5 grid grid-cols-1 gap-4 sm:grid-cols-2">
                @foreach ($dashboard['children'] as $child)
                    <div class="flex flex-col justify-between rounded-2xl border p-4 transition {{ $child['active'] ? 'border-emerald-600 bg-emerald-50/40 ring-1 ring-emerald-600/20' : 'border-slate-200 bg-white hover:border-slate-300' }}">
                        <div class="flex items-start justify-between gap-3">
                            <div class="flex items-center gap-3">
                                <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-emerald-800 text-xs font-bold text-white">
                                    {{ $child['initials'] }}
                                </div>
                                <div>
                                    <h3 class="text-sm font-bold text-slate-900">{{ $child['name'] }}</h3>
                                    <p class="text-xs text-slate-500">{{ $child['class'] }}</p>
                                </div>
                            </div>
                            <span class="shrink-0 rounded-full bg-emerald-100 px-2.5 py-0.5 text-[11px] font-bold text-emerald-800">
                                {{ $child['level'] }}
                            </span>
                        </div>

                        <div class="mt-4 flex items-center justify-between border-t border-slate-200/70 pt-3 text-xs">
                            <span class="text-slate-500">
                                Wali Kelas: <strong class="text-slate-800">{{ $child['teacher'] }}</strong>
                            </span>
                            <span class="h-2.5 w-2.5 rounded-full {{ $child['active'] ? 'bg-emerald-600' : 'bg-slate-300' }}"></span>
                        </div>
                    </div>
                @endforeach
            </div>
        </section>
    </div>

    {{-- Baris Bawah: Progres Mengaji & Capaian Nilai --}}
    <div class="grid grid-cols-1 gap-6 lg:grid-cols-12">
        {{-- Progres Hafalan & Mengaji --}}
        <section class="rounded-2xl border border-slate-200 bg-white p-6 shadow-2xs lg:col-span-5">
            <div class="flex items-center justify-between">
                <div>
                    <h2 class="text-base font-bold text-slate-900">Progres Hafalan &amp; Mengaji</h2>
                    <p class="mt-0.5 text-xs text-slate-500">Target Semester Genap 2025/2026</p>
                </div>
                <div class="flex h-9 w-9 items-center justify-center rounded-xl bg-emerald-50 text-emerald-700">
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                    </svg>
                </div>
            </div>

            <div class="mt-6 space-y-5">
                @foreach ($dashboard['progress'] as $item)
                    <div>
                        <div class="flex items-center justify-between text-sm">
                            <span class="font-semibold text-slate-900">{{ $item['title'] }}</span>
                            <span class="font-bold text-emerald-700">{{ $item['percent'] }}%</span>
                        </div>
                        <div class="mt-2 h-2 w-full overflow-hidden rounded-full bg-slate-100">
                            <div class="h-full rounded-full bg-emerald-700" style="width: {{ $item['percent'] }}%"></div>
                        </div>
                        <p class="mt-1.5 text-xs text-slate-500">{{ $item['subtitle'] }}</p>
                    </div>
                @endforeach
            </div>
        </section>

        {{-- Capaian Kompetensi & Nilai --}}
        <section class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-2xs lg:col-span-7">
            <div class="flex items-center justify-between border-b border-slate-200 p-6">
                <div>
                    <h2 class="text-base font-bold text-slate-900">Capaian Kompetensi &amp; Nilai</h2>
                    <p class="mt-0.5 text-xs text-slate-500">Evaluasi Ustadz / Wali Kelas</p>
                </div>
                <span class="rounded-full bg-emerald-50 px-3 py-1 text-xs font-semibold text-emerald-800">
                    Semester Genap
                </span>
            </div>

            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-slate-200 text-left text-sm">
                    <thead class="bg-slate-50 text-[11px] font-semibold tracking-wider text-slate-500 uppercase">
                        <tr>
                            <th scope="col" class="px-5 py-3">Mata Pelajaran</th>
                            <th scope="col" class="px-5 py-3">Nilai</th>
                            <th scope="col" class="px-5 py-3">Predikat</th>
                            <th scope="col" class="px-5 py-3">Catatan Ustadz</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 bg-white">
                        @foreach ($dashboard['grades'] as $grade)
                            <tr class="hover:bg-slate-50/70">
                                <td class="whitespace-nowrap px-5 py-3.5 font-semibold text-slate-900">
                                    {{ $grade['subject'] }}
                                </td>
                                <td class="whitespace-nowrap px-5 py-3.5 font-bold text-slate-900">
                                    {{ $grade['score'] }}
                                </td>
                                <td class="whitespace-nowrap px-5 py-3.5">
                                    <span class="inline-flex whitespace-nowrap rounded-full px-2.5 py-0.5 text-xs font-semibold {{ $grade['predicate'] === 'Mumtaz' ? 'bg-emerald-100 text-emerald-800' : 'bg-teal-50 text-teal-800' }}">
                                        {{ $grade['predicate'] }}
                                    </span>
                                </td>
                                <td class="px-5 py-3.5 text-xs text-slate-600">
                                    {{ $grade['note'] }}
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </section>
    </div>
</div>
