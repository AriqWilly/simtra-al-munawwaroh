<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>Masuk - SIMTRA Al-Munawwaroh</title>

        @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
            @vite(['resources/css/app.css', 'resources/js/app.js'])
        @endif
    </head>
    <body class="min-h-screen bg-slate-50 text-slate-800 antialiased">
        <div class="flex min-h-screen flex-col lg:flex-row">
            {{-- Panel Informasi Yayasan --}}
            <div class="relative flex flex-col justify-between bg-emerald-700 px-6 py-8 text-white sm:px-10 lg:w-5/12 lg:p-12">
                <div>
                    <div class="flex items-center gap-3">
                        <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-white/15 text-base font-bold backdrop-blur-xs">
                            SA
                        </div>
                        <div>
                            <p class="text-base font-bold tracking-tight">SIMTRA Al-Munawwaroh</p>
                            <p class="text-xs text-emerald-100">Yayasan Al-Munawwaroh Nusantara</p>
                        </div>
                    </div>

                    <div class="mt-8 lg:mt-14">
                        <span class="inline-flex items-center rounded-full bg-white/15 px-3 py-1 text-xs font-medium text-emerald-50">
                            7 Jenjang Pendidikan Terintegrasi
                        </span>
                        <h1 class="mt-4 text-2xl font-bold leading-snug sm:text-3xl">
                            Sistem Informasi Manajemen Terpadu Santri &amp; Infaq
                        </h1>
                        <p class="mt-3 max-w-md text-sm leading-relaxed text-emerald-100">
                            Mengintegrasikan data santri TKQ hingga MDTA 4, pencatatan infaq kartu keluarga (Adik-Kakak), presensi harian, serta portal pemantauan Wali Murid.
                        </p>
                    </div>
                </div>

                <div class="mt-8 rounded-2xl border border-white/15 bg-white/10 p-4 text-xs backdrop-blur-xs">
                    <p class="font-semibold text-white">Akun Demo Preview (Data Dummy)</p>
                    <div class="mt-2 space-y-1 text-emerald-50">
                        <p><span class="font-semibold">Admin:</span> username <code class="rounded bg-black/20 px-1.5 py-0.5">admin</code></p>
                        <p><span class="font-semibold">Ustadz:</span> username <code class="rounded bg-black/20 px-1.5 py-0.5">ustadz</code></p>
                        <p><span class="font-semibold">Wali Murid:</span> username <code class="rounded bg-black/20 px-1.5 py-0.5">wali</code></p>
                        <p class="pt-1 text-emerald-200">Kata sandi seluruh akun demo: <code class="rounded bg-black/20 px-1.5 py-0.5">password123</code></p>
                    </div>
                </div>
            </div>

            {{-- Form Login --}}
            <main class="flex flex-1 items-center justify-center px-4 py-10 sm:px-8">
                <div class="w-full max-w-md rounded-2xl border border-slate-200 bg-white p-6 shadow-sm sm:p-8">
                    <div class="mb-6">
                        <h2 class="text-xl font-bold text-slate-900">Masuk ke Akun Anda</h2>
                        <p class="mt-1 text-sm text-slate-500">
                            Masukkan username dan kata sandi sesuai peran Anda di sistem.
                        </p>
                    </div>

                    @if (session('success'))
                        <div class="mb-4 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800">
                            {{ session('success') }}
                        </div>
                    @endif

                    @if ($errors->any())
                        <div class="mb-4 rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-700" role="alert">
                            <p class="font-semibold">Login gagal, periksa kembali data Anda:</p>
                            <ul class="mt-1 list-inside list-disc text-xs">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form id="login-form" method="POST" action="{{ route('login.submit') }}" class="space-y-5" novalidate>
                        @csrf

                        <div>
                            <label for="username" class="block text-sm font-semibold text-slate-700">
                                Username
                            </label>
                            <input
                                id="username"
                                name="username"
                                type="text"
                                value="{{ old('username') }}"
                                autocomplete="username"
                                required
                                minlength="3"
                                placeholder="Contoh: admin, ustadz, atau wali"
                                class="mt-1.5 block w-full rounded-xl border px-3.5 py-2.5 text-sm text-slate-900 shadow-2xs transition focus:outline-none focus:ring-2 {{ $errors->has('username') ? 'border-rose-400 focus:border-rose-500 focus:ring-rose-200' : 'border-slate-300 focus:border-emerald-500 focus:ring-emerald-200' }}"
                            >
                            <p id="username-client-error" class="mt-1.5 hidden text-xs font-medium text-rose-600"></p>
                            @error('username')
                                <p class="mt-1.5 text-xs font-medium text-rose-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="password" class="block text-sm font-semibold text-slate-700">
                                Kata Sandi
                            </label>
                            <div class="relative mt-1.5">
                                <input
                                    id="password"
                                    name="password"
                                    type="password"
                                    autocomplete="current-password"
                                    required
                                    minlength="6"
                                    placeholder="Minimal 6 karakter"
                                    class="block w-full rounded-xl border px-3.5 py-2.5 pr-11 text-sm text-slate-900 shadow-2xs transition focus:outline-none focus:ring-2 {{ $errors->has('password') ? 'border-rose-400 focus:border-rose-500 focus:ring-rose-200' : 'border-slate-300 focus:border-emerald-500 focus:ring-emerald-200' }}"
                                >
                                <button
                                    id="toggle-password-btn"
                                    type="button"
                                    class="absolute inset-y-0 right-0 flex items-center px-3 text-xs font-semibold text-slate-500 hover:text-slate-800"
                                    aria-label="Tampilkan atau sembunyikan kata sandi"
                                >
                                    Lihat
                                </button>
                            </div>
                            <p id="password-client-error" class="mt-1.5 hidden text-xs font-medium text-rose-600"></p>
                            @error('password')
                                <p class="mt-1.5 text-xs font-medium text-rose-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="flex items-center justify-between text-xs">
                            <label class="inline-flex items-center gap-2 text-slate-600">
                                <input
                                    type="checkbox"
                                    name="remember"
                                    value="1"
                                    class="h-4 w-4 rounded border-slate-300 text-emerald-600 focus:ring-emerald-500"
                                >
                                <span>Ingat sesi saya</span>
                            </label>

                            <a href="{{ route('dashboard') }}" class="font-medium text-emerald-700 hover:text-emerald-800">
                                Preview Dashboard &rarr;
                            </a>
                        </div>

                        <button
                            type="submit"
                            class="flex w-full items-center justify-center rounded-xl bg-emerald-600 px-4 py-2.5 text-sm font-semibold text-white shadow-xs transition hover:bg-emerald-700 focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:ring-offset-2"
                        >
                            Masuk ke Sistem
                        </button>
                    </form>
                </div>
            </main>
        </div>
    </body>
</html>
