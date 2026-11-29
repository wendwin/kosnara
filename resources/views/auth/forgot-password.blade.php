@extends('layouts.auth')

@section('title', 'Lupa Kata Sandi | Kosnara')

@section('auth-content')
    <h1 class="text-3xl font-semibold text-gray-900 dark:text-white">Lupa kata sandi</h1>
    <p class="mt-2 text-gray-500 dark:text-gray-400">
        Masukkan email akun Anda untuk menerima tautan reset kata sandi.
    </p>

    <x-auth-session-status class="mt-6" :status="session('status')" />

    <form method="POST" action="{{ route('password.email') }}" class="mt-8 space-y-5" x-data="{ loading: false }"
        x-on:submit="loading = true">
        @csrf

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
                <input id="email" name="email" type="email" value="{{ old('email') }}" required autofocus
                    autocomplete="username" placeholder="nama@email.com"
                    class="block w-full rounded-xl border bg-transparent py-3 pl-11 pr-4 text-sm text-gray-900 placeholder-gray-400 shadow-sm transition
                          focus:border-[#465FFF] focus:ring-4 focus:ring-[#465FFF]/15 dark:text-white dark:placeholder-gray-500
                          {{ $errors->has('email') ? 'border-red-400 dark:border-red-500' : 'border-gray-300 dark:border-gray-700' }}">
            </div>
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <button type="submit" :disabled="loading"
            class="flex w-full items-center justify-center gap-2 rounded-xl bg-[#465FFF] px-4 py-3 text-sm font-semibold text-white shadow-lg shadow-[#465FFF]/25 transition
                   hover:bg-[#3641F5] focus:outline-none focus-visible:ring-4 focus-visible:ring-[#465FFF]/30 disabled:cursor-not-allowed disabled:opacity-70">
            <svg x-show="loading" x-cloak class="h-4 w-4 animate-spin" viewBox="0 0 24 24" fill="none">
                <circle cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4" class="opacity-25" />
                <path d="M4 12a8 8 0 0 1 8-8" stroke="currentColor" stroke-width="4" stroke-linecap="round" />
            </svg>
            <span x-text="loading ? 'Memproses...' : 'Kirim tautan reset'">Kirim tautan reset</span>
        </button>
    </form>

    <p class="mt-8 text-center text-sm">
        <a href="{{ route('login') }}" class="font-medium text-[#465FFF] hover:text-[#3641F5] dark:text-[#7592FF]">
            Kembali ke halaman masuk
        </a>
    </p>
@endsection
