@extends('layouts.index')

@section('title', 'Masuk|Kostify')

@section('content')
    <div class="min-h-screen lg:grid lg:grid-cols-2">

        <aside class="relative hidden lg:flex flex-col justify-between overflow-hidden bg-[#0C111D] p-12 xl:p-16">

            {{-- cahaya latar --}}
            <div
                class="pointer-events-none absolute -top-32 -left-32 h-[28rem] w-[28rem] rounded-full bg-[#465FFF]/30 blur-3xl">
            </div>
            <div class="pointer-events-none absolute bottom-0 right-0 h-96 w-96 rounded-full bg-[#465FFF]/20 blur-3xl"></div>
            <div class="pointer-events-none absolute inset-0 opacity-[0.07]"
                style="background-image: radial-gradient(#fff 1px, transparent 1px); background-size: 24px 24px;"></div>

            {{-- logo --}}
            <div class="relative flex items-center gap-3">
                <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-[#465FFF]">
                    <svg class="h-5 w-5 text-white" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                        stroke-width="2.5" stroke-linecap="round">
                        <path d="M7 18V9M12 18V5M17 18v-6" />
                    </svg>
                </span>
                <span class="text-2xl font-semibold text-white">Kostify</span>
            </div>

            {{-- judul --}}
            <div class="relative mt-14 max-w-md">
                <h2 class="text-4xl xl:text-[2.75rem] font-semibold leading-tight text-white">
                    Kelola kos jadi lebih rapi dan terpantau.
                </h2>
                <p class="mt-4 text-base leading-relaxed text-gray-400">
                    Pantau hunian kamar, tagihan penghuni, dan laporan keuangan dalam satu dashboard.
                </p>
            </div>

            {{-- pratinjau dashboard --}}
            <div class="relative mt-12 -mr-12 xl:-mr-16 -mb-12 xl:-mb-16" aria-hidden="true">
                <div
                    class="flex overflow-hidden rounded-tl-2xl border border-white/10 bg-[#101828] shadow-2xl shadow-black/50">

                    {{-- sidebar mini --}}
                    <div class="hidden xl:block w-44 shrink-0 border-r border-white/10 p-4">
                        <div class="mb-5 flex items-center gap-2">
                            <span class="h-6 w-6 rounded-md bg-[#465FFF]"></span>
                            <span class="text-sm font-semibold text-white">Kostify</span>
                        </div>
                        <div class="space-y-1.5 text-[13px] font-medium">
                            <div class="rounded-lg bg-[#465FFF]/15 px-3 py-2 text-[#7592FF]">Dashboard</div>
                            <div class="px-3 py-2 text-gray-400">Manajemen</div>
                            <div class="px-3 py-2 text-gray-400">Transaksi</div>
                            <div class="px-3 py-2 text-gray-400">Operasional</div>
                            <div class="px-3 py-2 text-gray-400">Laporan</div>
                        </div>
                    </div>

                    {{-- konten --}}
                    <div class="flex-1 space-y-4 p-5">
                        <div class="grid grid-cols-3 gap-3">
                            <div class="rounded-xl border border-white/10 bg-white/[0.03] p-3.5">
                                <p class="text-xs text-gray-400">Kamar terisi</p>
                                <p class="mt-1 text-xl font-semibold text-white">42<span
                                        class="text-sm text-gray-500">/48</span></p>
                            </div>
                            <div class="rounded-xl border border-white/10 bg-white/[0.03] p-3.5">
                                <p class="text-xs text-gray-400">Pendapatan bulan ini</p>
                                <p class="mt-1 text-xl font-semibold text-white">Rp 63 jt</p>
                            </div>
                            <div class="rounded-xl border border-white/10 bg-white/[0.03] p-3.5">
                                <p class="text-xs text-gray-400">Belum bayar</p>
                                <p class="mt-1 text-xl font-semibold text-[#FDB022]">6</p>
                            </div>
                        </div>

                        <div class="rounded-xl border border-white/10 bg-white/[0.03] p-4">
                            <p class="text-sm font-medium text-white">Pendapatan bulanan</p>
                            <div class="mt-4 flex h-28 items-end gap-2.5">
                                @foreach ([40, 55, 48, 66, 60, 78, 72, 90, 82, 96] as $h)
                                    <div class="flex-1 rounded-t-md {{ $loop->last ? 'bg-[#465FFF]' : 'bg-[#465FFF]/40' }}"
                                        style="height: {{ $h }}%"></div>
                                @endforeach
                            </div>
                        </div>

                        <div class="rounded-xl border border-white/10 bg-white/[0.03] p-4 space-y-3 text-[13px]">
                            <div class="flex items-center justify-between">
                                <span class="text-gray-300">Kamar A-03 · Sewa November</span>
                                <span
                                    class="rounded-full bg-[#12B76A]/15 px-2.5 py-0.5 text-xs font-medium text-[#32D583]">Lunas</span>
                            </div>
                            <div class="flex items-center justify-between">
                                <span class="text-gray-300">Kamar B-07 · Sewa November</span>
                                <span
                                    class="rounded-full bg-[#F79009]/15 px-2.5 py-0.5 text-xs font-medium text-[#FDB022]">Menunggu</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </aside>

        <main class="flex min-h-screen flex-col px-6 py-6 sm:px-12 lg:min-h-0">
            <div class="mx-auto flex w-full max-w-md flex-1 flex-col justify-center py-10">

                {{-- logo (mobile) --}}
                <div class="mb-10 flex items-center gap-3 lg:hidden">
                    <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-[#465FFF]">
                        <svg class="h-5 w-5 text-white" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="2.5" stroke-linecap="round">
                            <path d="M7 18V9M12 18V5M17 18v-6" />
                        </svg>
                    </span>
                    <span class="text-2xl font-semibold">Kostify</span>
                </div>

                <h1 class="text-3xl font-semibold text-gray-900 dark:text-white">Masuk ke akun Anda</h1>
                <p class="mt-2 text-gray-500 dark:text-gray-400">
                    Masukkan email dan kata sandi untuk mengelola kos Anda.
                </p>

                <x-auth-session-status class="mt-6" :status="session('status')" />

                <form method="POST" action="{{ route('login.store') }}" class="mt-8 space-y-5" x-data="{ showPassword: false, loading: false }"
                    x-on:submit="loading = true">
                    @csrf

                    {{-- Email --}}
                    <div>
                        <label for="email"
                            class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-300">Email</label>
                        <div class="relative">
                            <span
                                class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3.5 text-gray-400">
                                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                    stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round">
                                    <rect x="3" y="5" width="18" height="14" rx="2" />
                                    <path d="m3 7 9 6 9-6" />
                                </svg>
                            </span>
                            <input id="email" name="email" type="email" value="{{ old('email') }}" required
                                autofocus autocomplete="username" placeholder="nama@email.com"
                                class="block w-full rounded-xl border bg-transparent py-3 pl-11 pr-4 text-sm text-gray-900 placeholder-gray-400 shadow-sm transition
                                      focus:border-[#465FFF] focus:ring-4 focus:ring-[#465FFF]/15 dark:text-white dark:placeholder-gray-500
                                      {{ $errors->has('email') ? 'border-red-400 dark:border-red-500' : 'border-gray-300 dark:border-gray-700' }}">
                        </div>
                        <x-input-error :messages="$errors->get('email')" class="mt-2" />
                    </div>

                    {{-- Password --}}
                    <div>
                        <div class="mb-1.5 flex items-center justify-between">
                            <label for="password" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Kata
                                sandi</label>
                            @if (Route::has('password.request'))
                                <a href="{{ route('password.request') }}"
                                    class="rounded text-sm font-medium text-[#465FFF] hover:text-[#3641F5] focus:outline-none focus-visible:ring-2 focus-visible:ring-[#465FFF]/40 dark:text-[#7592FF]">
                                    Lupa kata sandi?
                                </a>
                            @endif
                        </div>
                        <div class="relative">
                            <span
                                class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3.5 text-gray-400">
                                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                    stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round">
                                    <rect x="4" y="10" width="16" height="10" rx="2" />
                                    <path d="M8 10V7a4 4 0 0 1 8 0v3" />
                                </svg>
                            </span>
                            <input id="password" name="password" type="password" required
                                autocomplete="current-password" :type="showPassword ? 'text' : 'password'"
                                placeholder="Masukkan kata sandi"
                                class="block w-full rounded-xl border bg-transparent py-3 pl-11 pr-12 text-sm text-gray-900 placeholder-gray-400 shadow-sm transition
                                      focus:border-[#465FFF] focus:ring-4 focus:ring-[#465FFF]/15 dark:text-white dark:placeholder-gray-500
                                      {{ $errors->has('password') ? 'border-red-400 dark:border-red-500' : 'border-gray-300 dark:border-gray-700' }}">
                            <button type="button" x-cloak x-on:click="showPassword = !showPassword"
                                :aria-label="showPassword ? 'Sembunyikan kata sandi' : 'Tampilkan kata sandi'"
                                class="absolute inset-y-0 right-0 flex items-center rounded-r-xl px-3.5 text-gray-400 hover:text-gray-600 focus:outline-none focus-visible:text-[#465FFF] dark:hover:text-gray-200">
                                <svg x-show="!showPassword" class="h-5 w-5" viewBox="0 0 24 24" fill="none"
                                    stroke="currentColor" stroke-width="1.6" stroke-linecap="round"
                                    stroke-linejoin="round">
                                    <path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7S2 12 2 12Z" />
                                    <circle cx="12" cy="12" r="3" />
                                </svg>
                                <svg x-show="showPassword" x-cloak class="h-5 w-5" viewBox="0 0 24 24" fill="none"
                                    stroke="currentColor" stroke-width="1.6" stroke-linecap="round"
                                    stroke-linejoin="round">
                                    <path
                                        d="M3 3l18 18M10.6 5.1A9.8 9.8 0 0 1 12 5c6.5 0 10 7 10 7a17 17 0 0 1-3.2 4.1M6.6 6.6A16.6 16.6 0 0 0 2 12s3.5 7 10 7a9.7 9.7 0 0 0 4.4-1M9.9 9.9a3 3 0 0 0 4.2 4.2" />
                                </svg>
                            </button>
                        </div>
                        <x-input-error :messages="$errors->get('password')" class="mt-2" />
                    </div>

                    {{-- Ingat saya --}}
                    <label for="remember_me" class="inline-flex cursor-pointer items-center gap-2.5">
                        <input id="remember_me" name="remember" type="checkbox"
                            class="h-4 w-4 rounded border-gray-300 text-[#465FFF] shadow-sm focus:ring-[#465FFF]/30 dark:border-gray-600 dark:bg-gray-900 dark:focus:ring-offset-gray-900">
                        <span class="text-sm text-gray-600 dark:text-gray-400">Ingat saya di perangkat ini</span>
                    </label>

                    {{-- Tombol masuk --}}
                    <button type="submit" :disabled="loading"
                        class="flex w-full items-center justify-center gap-2 rounded-xl bg-[#465FFF] px-4 py-3 text-sm font-semibold text-white shadow-lg shadow-[#465FFF]/25 transition
                               hover:bg-[#3641F5] focus:outline-none focus-visible:ring-4 focus-visible:ring-[#465FFF]/30 disabled:cursor-not-allowed disabled:opacity-70">
                        <svg x-show="loading" x-cloak class="h-4 w-4 animate-spin" viewBox="0 0 24 24" fill="none">
                            <circle cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"
                                class="opacity-25" />
                            <path d="M4 12a8 8 0 0 1 8-8" stroke="currentColor" stroke-width="4"
                                stroke-linecap="round" />
                        </svg>
                        <span x-text="loading ? 'Memproses...' : 'Masuk'">Masuk</span>
                    </button>
                </form>

                @if (Route::has('register'))
                    <p class="mt-8 text-center text-sm text-gray-500 dark:text-gray-400">
                        Belum punya akun?
                        <a href="{{ route('register') }}"
                            class="font-medium text-[#465FFF] hover:text-[#3641F5] dark:text-[#7592FF]">Daftar sekarang</a>
                    </p>
                @endif

            </div>
            <p class="text-right text-xs text-gray-400 dark:text-gray-500">
                &copy; {{ date('Y') }} Kostify. Hak cipta dilindungi. Version{{ config('app.version') }}
            </p>
        </main>
    </div>
@endsection
