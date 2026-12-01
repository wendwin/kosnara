@extends('layouts.auth')

@section('title', 'Daftar Akun | Kosnara')

@section('auth-content')
    <h1 class="text-3xl font-semibold text-gray-900 dark:text-white">Daftar Akun</h1>
    <p class="mt-2 text-gray-500 dark:text-gray-400">
        Isi data berikut untuk membuat akun Kosnara.
    </p>

    <form method="POST" action="{{ route('register') }}" class="mt-8 space-y-5" x-data="{ loading: false }"
        x-on:submit="loading = true">
        @csrf

        <div>
            <label for="name" class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-300">Nama
                lengkap</label>
            <div class="relative">
                <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3.5 text-gray-400">
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6"
                        stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="12" cy="8" r="4" />
                        <path d="M4 21v-2a8 8 0 0 1 16 0v2" />
                    </svg>
                </span>
                <input id="name" name="name" type="text" value="{{ old('name') }}" required autofocus
                    autocomplete="name" placeholder="Nama lengkap Anda"
                    class="block w-full rounded-xl border bg-transparent py-3 pl-11 pr-4 text-sm text-gray-900 placeholder-gray-400 shadow-sm transition
                          focus:border-[#465FFF] focus:ring-4 focus:ring-[#465FFF]/15 dark:text-white dark:placeholder-gray-500
                          {{ $errors->has('name') ? 'border-red-400 dark:border-red-500' : 'border-gray-300 dark:border-gray-700' }}">
            </div>
            <x-input-error :messages="$errors->get('name')" class="mt-2" />
        </div>

        <div>
            <label for="email" class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-300">Email</label>
            <div class="relative">
                <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3.5 text-gray-400">
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6"
                        stroke-linecap="round" stroke-linejoin="round">
                        <rect x="3" y="5" width="18" height="14" rx="2" />
                        <path d="m3 7 9 6 9-6" />
                    </svg>
                </span>
                <input id="email" name="email" type="email" value="{{ old('email') }}" required
                    autocomplete="username" placeholder="nama@email.com"
                    class="block w-full rounded-xl border bg-transparent py-3 pl-11 pr-4 text-sm text-gray-900 placeholder-gray-400 shadow-sm transition
                          focus:border-[#465FFF] focus:ring-4 focus:ring-[#465FFF]/15 dark:text-white dark:placeholder-gray-500
                          {{ $errors->has('email') ? 'border-red-400 dark:border-red-500' : 'border-gray-300 dark:border-gray-700' }}">
            </div>
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <div x-data="{ showPassword: false }">
            <label for="password" class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-300">Kata
                sandi</label>
            <div class="relative">
                <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3.5 text-gray-400">
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6"
                        stroke-linecap="round" stroke-linejoin="round">
                        <rect x="4" y="10" width="16" height="10" rx="2" />
                        <path d="M8 10V7a4 4 0 0 1 8 0v3" />
                    </svg>
                </span>
                <input id="password" name="password" type="password" required autocomplete="new-password"
                    :type="showPassword ? 'text' : 'password'" placeholder="Masukkan kata sandi"
                    class="block w-full rounded-xl border bg-transparent py-3 pl-11 pr-12 text-sm text-gray-900 placeholder-gray-400 shadow-sm transition
                          focus:border-[#465FFF] focus:ring-4 focus:ring-[#465FFF]/15 dark:text-white dark:placeholder-gray-500
                          {{ $errors->has('password') ? 'border-red-400 dark:border-red-500' : 'border-gray-300 dark:border-gray-700' }}">
                <button type="button" aria-controls="password" x-cloak x-on:click="showPassword = !showPassword"
                    :aria-label="showPassword ? 'Sembunyikan kata sandi' : 'Tampilkan kata sandi'"
                    class="absolute inset-y-0 right-0 flex items-center rounded-r-xl px-3.5 text-gray-400 hover:text-gray-600 focus:outline-none focus-visible:text-[#465FFF] dark:hover:text-gray-200">
                    <svg x-show="!showPassword" class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                        stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7S2 12 2 12Z" />
                        <circle cx="12" cy="12" r="3" />
                    </svg>
                    <svg x-show="showPassword" x-cloak class="h-5 w-5" viewBox="0 0 24 24" fill="none"
                        stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round">
                        <path
                            d="M3 3l18 18M10.6 5.1A9.8 9.8 0 0 1 12 5c6.5 0 10 7 10 7a17 17 0 0 1-3.2 4.1M6.6 6.6A16.6 16.6 0 0 0 2 12s3.5 7 10 7a9.7 9.7 0 0 0 4.4-1M9.9 9.9a3 3 0 0 0 4.2 4.2" />
                    </svg>
                </button>
            </div>
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <div x-data="{ showPassword: false }">
            <label for="password_confirmation"
                class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-300">Konfirmasi kata sandi</label>
            <div class="relative">
                <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3.5 text-gray-400">
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6"
                        stroke-linecap="round" stroke-linejoin="round">
                        <rect x="4" y="10" width="16" height="10" rx="2" />
                        <path d="M8 10V7a4 4 0 0 1 8 0v3" />
                    </svg>
                </span>
                <input id="password_confirmation" name="password" type="password" required autocomplete="new-password"
                    :type="showPassword ? 'text' : 'password'" placeholder="Ulangi kata sandi"
                    class="block w-full rounded-xl border bg-transparent py-3 pl-11 pr-12 text-sm text-gray-900 placeholder-gray-400 shadow-sm transition
                          focus:border-[#465FFF] focus:ring-4 focus:ring-[#465FFF]/15 dark:text-white dark:placeholder-gray-500
                          {{ $errors->has('password_confirmation') ? 'border-red-400 dark:border-red-500' : 'border-gray-300 dark:border-gray-700' }}">
                <button type="button" aria-controls="password_confirmation" x-cloak
                    x-on:click="showPassword = !showPassword"
                    :aria-label="showPassword ? 'Sembunyikan konfirmasi kata sandi' : 'Tampilkan konfirmasi kata sandi'"
                    class="absolute inset-y-0 right-0 flex items-center rounded-r-xl px-3.5 text-gray-400 hover:text-gray-600 focus:outline-none focus-visible:text-[#465FFF] dark:hover:text-gray-200">
                    <svg x-show="!showPassword" class="h-5 w-5" viewBox="0 0 24 24" fill="none"
                        stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7S2 12 2 12Z" />
                        <circle cx="12" cy="12" r="3" />
                    </svg>
                    <svg x-show="showPassword" x-cloak class="h-5 w-5" viewBox="0 0 24 24" fill="none"
                        stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round">
                        <path
                            d="M3 3l18 18M10.6 5.1A9.8 9.8 0 0 1 12 5c6.5 0 10 7 10 7a17 17 0 0 1-3.2 4.1M6.6 6.6A16.6 16.6 0 0 0 2 12s3.5 7 10 7a9.7 9.7 0 0 0 4.4-1M9.9 9.9a3 3 0 0 0 4.2 4.2" />
                    </svg>
                </button>
            </div>
            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
        </div>

        <button type="submit" :disabled="loading"
            class="flex w-full items-center justify-center gap-2 rounded-xl bg-[#465FFF] px-4 py-3 text-sm font-semibold text-white shadow-lg shadow-[#465FFF]/25 transition
                   hover:bg-[#3641F5] focus:outline-none focus-visible:ring-4 focus-visible:ring-[#465FFF]/30 disabled:cursor-not-allowed disabled:opacity-70">
            <svg x-show="loading" x-cloak class="h-4 w-4 animate-spin" viewBox="0 0 24 24" fill="none">
                <circle cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"
                    class="opacity-25" />
                <path d="M4 12a8 8 0 0 1 8-8" stroke="currentColor" stroke-width="4" stroke-linecap="round" />
            </svg>
            <span x-text="loading ? 'Memproses...' : 'Daftar'">Daftar</span>
        </button>
    </form>

    <p class="mt-8 text-center text-sm">
        <a href="{{ route('login') }}" class="font-medium text-[#465FFF] hover:text-[#3641F5] dark:text-[#7592FF]">
            Kembali ke halaman masuk
        </a>
    </p>
@endsection
