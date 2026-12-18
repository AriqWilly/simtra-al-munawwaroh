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

    {{-- 4 Summary Cards --}}
    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">
        @foreach ($dashboard['stats'] as $stat)
            @php
                $badgeBg = match ($stat['tone']) {
                    'amber' => 'bg-amber-50 text-amber-600',
                    'sky' => 'bg-sky-50 text-sky-700',
                    default => 'bg-emerald-50 text-emerald-700',
                };
                $valueColor = $stat['tone'] === 'amber' ? 'text-amber-600' : 'text-slate-900';
            @endphp
            <div class="flex flex-col justify-between rounded-2xl border border-slate-200 bg-white p-5 shadow-2xs">
                <div class="flex items-start justify-between gap-3">
                    <div>
                        <p class="text-[11px] font-semibold tracking-wider text-slate-400 uppercase">
                            {{ $stat['label'] }}
                        </p>
                        <p class="mt-2 text-2xl font-bold tracking-tight {{ $valueColor }}">
                            {{ $stat['value'] }}
                        </p>
                    </div>
                    <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl {{ $badgeBg }}">
                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 13.125C3 12.504 3.504 12 4.125 12h2.25c.621 0 1.125.504 1.125 1.125v6.75C7.5 20.496 6.996 21 6.375 21h-2.25A1.125 1.125 0 013 19.875v-6.75zM9.75 8.625c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125v11.25c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 01-1.125-1.125V8.625zM16.5 4.125c0-.621.504-1.125 1.125-1.125h2.25C20.496 3 21 3.504 21 4.125v15.75c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 01-1.125-1.125V4.125z" />
                        </svg>
                    </div>
                </div>

                @if (isset($stat['progress']))
                    <div class="mt-3 h-1.5 w-full overflow-hidden rounded-full bg-slate-100">
                        <div class="h-full rounded-full bg-emerald-600" style="width: {{ $stat['progress'] }}%"></div>
                    </div>
                @endif

                <p class="mt-3 rounded-lg bg-slate-50 px-2.5 py-1.5 text-xs text-slate-600">
                    {{ $stat['note'] }}
                </p>
            </div>
        @endforeach
    </div>

    {{-- Sebaran 7 Jenjang & Ringkasan Operasional --}}
    <div class="grid grid-cols-1 gap-6 lg:grid-cols-12">
        {{-- Sebaran Santri & Progres Infaq 7 Jenjang --}}
        <section class="rounded-2xl border border-slate-200 bg-white p-5 shadow-2xs lg:col-span-7">
            <div class="flex flex-wrap items-center justify-between gap-2">
                <div>
                    <h2 class="text-base font-bold text-slate-900">
                        Sebaran Santri &amp; Progres Infaq (7 Jenjang)
                    </h2>
                    <p class="mt-0.5 text-xs text-slate-500">
                        Tingkat pelunasan infaq bulan berjalan per jenjang pendidikan
                    </p>
                </div>
                <span class="rounded-full border border-slate-200 bg-slate-50 px-3 py-1 text-xs font-semibold text-slate-700">
                    Total: 684 Santri
                </span>
            </div>

            <div class="mt-5 space-y-4">
                @foreach ($dashboard['levels'] as $level)
                    <div>
                        <div class="flex items-center justify-between gap-2 text-xs sm:text-sm">
                            <span class="font-semibold text-slate-800">{{ $level['name'] }}</span>
                            <div class="flex shrink-0 items-center gap-3">
                                <span class="text-xs text-slate-500">{{ $level['students'] }} Santri</span>
                                <span class="font-bold text-emerald-700">{{ $level['percent'] }}% Lunas</span>
                            </div>
                        </div>
                        <div class="mt-1.5 h-2 w-full overflow-hidden rounded-full bg-slate-100">
                            <div class="h-full rounded-full bg-emerald-700" style="width: {{ $level['percent'] }}%"></div>
                        </div>
                    </div>
                @endforeach
            </div>
        </section>

        {{-- Ringkasan Fokus Operasional Yayasan --}}
        <section class="rounded-2xl border border-slate-200 bg-white p-5 shadow-2xs lg:col-span-5">
            <div class="flex items-center justify-between gap-2">
                <div>
                    <h2 class="text-base font-bold text-slate-900">Fokus Operasional</h2>
                    <p class="mt-0.5 text-xs text-slate-500">Tindak lanjut utama admin yayasan</p>
                </div>
                <span class="rounded-full bg-emerald-50 px-2.5 py-1 text-[11px] font-semibold text-emerald-800">
                    Data Dummy
                </span>
            </div>

            <div class="mt-5 space-y-3.5">
                @foreach ($dashboard['highlights'] as $item)
                    @php
                        $tagClass = match ($item['tone']) {
                            'amber' => 'bg-amber-100 text-amber-800',
                            'sky' => 'bg-sky-100 text-sky-800',
                            default => 'bg-emerald-100 text-emerald-800',
                        };
                    @endphp
                    <div class="rounded-xl border border-slate-200/80 bg-slate-50/70 p-4">
                        <span class="inline-flex rounded-md px-2 py-0.5 text-[11px] font-semibold {{ $tagClass }}">
                            {{ $item['tag'] }}
                        </span>
                        <h3 class="mt-2 text-sm font-bold text-slate-900">
                            {{ $item['title'] }}
                        </h3>
                        <p class="mt-1 text-xs leading-relaxed text-slate-600">
                            {{ $item['detail'] }}
                        </p>
                    </div>
                @endforeach
            </div>
        </section>
    </div>

    {{-- Tabel Daftar Transaksi Infaq Terbaru --}}
    <section class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-2xs">
        <div class="flex flex-col justify-between gap-3 border-b border-slate-200 p-5 sm:flex-row sm:items-center">
            <div>
                <h2 class="text-base font-bold text-slate-900">Daftar Transaksi Infaq Terbaru</h2>
                <p class="mt-0.5 text-xs text-slate-500">
                    Pencatatan penerimaan infaq individu maupun gabungan keluarga (Adik-Kakak)
                </p>
            </div>

            <div class="flex flex-wrap items-center gap-2">
                <input
                    type="text"
                    placeholder="Cari santri / NIS..."
                    aria-label="Cari santri atau NIS"
                    class="w-full rounded-xl border border-slate-200 bg-slate-50 px-3 py-1.5 text-xs text-slate-700 focus:border-emerald-600 focus:bg-white focus:outline-none sm:w-44"
                >
                <select
                    aria-label="Filter jenjang"
                    class="rounded-xl border border-slate-200 bg-slate-50 px-3 py-1.5 text-xs font-medium text-slate-700 focus:border-emerald-600 focus:bg-white focus:outline-none"
                >
                    <option>Semua Jenjang</option>
                    <option>TKQ</option>
                    <option>TPQ A</option>
                    <option>TPQ B</option>
                    <option>MDTA 1–4</option>
                </select>
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-200 text-left text-sm">
                <thead class="bg-slate-50 text-[11px] font-semibold tracking-wider text-slate-500 uppercase">
                    <tr>
                        <th scope="col" class="px-5 py-3">No &amp; Tanggal</th>
                        <th scope="col" class="px-5 py-3">Nama Santri &amp; ID</th>
                        <th scope="col" class="px-5 py-3">Jenjang</th>
                        <th scope="col" class="px-5 py-3">Nominal</th>
                        <th scope="col" class="px-5 py-3">Tipe Pembayaran</th>
                        <th scope="col" class="px-5 py-3">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 bg-white">
                    @foreach ($dashboard['transactions'] as $trx)
                        <tr class="hover:bg-slate-50/70">
                            <td class="whitespace-nowrap px-5 py-3.5">
                                <p class="text-xs font-medium text-slate-700">{{ $trx['time'] }}</p>
                                <p class="text-[11px] text-slate-400">{{ $trx['code'] }}</p>
                            </td>
                            <td class="whitespace-nowrap px-5 py-3.5">
                                <p class="font-semibold text-slate-900">{{ $trx['name'] }}</p>
                                <p class="text-xs text-slate-500">{{ $trx['nis'] }}</p>
                            </td>
                            <td class="whitespace-nowrap px-5 py-3.5">
                                <div class="flex flex-wrap gap-1">
                                    @foreach ($trx['levels'] as $lvl)
                                        <span class="rounded-md bg-emerald-50 px-2 py-0.5 text-[11px] font-semibold text-emerald-700">
                                            {{ $lvl }}
                                        </span>
                                    @endforeach
                                </div>
                            </td>
                            <td class="whitespace-nowrap px-5 py-3.5 font-bold text-slate-900">
                                {{ $trx['amount'] }}
                            </td>
                            <td class="whitespace-nowrap px-5 py-3.5">
                                <span class="inline-flex rounded-full px-2.5 py-0.5 text-xs font-semibold {{ $trx['isFamily'] ? 'bg-emerald-100 text-emerald-800' : 'bg-slate-100 text-slate-700' }}">
                                    {{ $trx['type'] }}
                                </span>
                            </td>
                            <td class="whitespace-nowrap px-5 py-3.5">
                                <span class="inline-flex rounded-full px-2.5 py-0.5 text-xs font-semibold {{ $trx['status'] === 'Terverifikasi' ? 'bg-emerald-50 text-emerald-700 ring-1 ring-emerald-200' : 'bg-amber-50 text-amber-700 ring-1 ring-amber-200' }}">
                                    {{ $trx['status'] }}
                                </span>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </section>
</div>
