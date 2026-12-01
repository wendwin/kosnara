@extends('layouts.auth')

@section('title', 'Reset Kata Sandi | Kosnara')

@section('auth-content')
    <h1 class="text-3xl font-semibold text-gray-900 dark:text-white">Reset Kata Sandi</h1>
    <p class="mt-2 text-gray-500 dark:text-gray-400">
        Buat kata sandi baru untuk masuk kembali ke akun Anda.
    </p>

    <form method="POST" action="{{ route('password.store') }}" class="mt-8 space-y-5"
        x-data="{ loading: false }" x-on:submit="loading = true">
        @csrf

        <input type="hidden" name="token" value="{{ $request->route('token') }}">

        <div>
            <label for="email" class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-300">Email</label>
            <input id="email" name="email" type="email" autocomplete="username" required autofocus value="{{ old('email', $request->email) }}"
                class="block w-full rounded-xl border bg-transparent px-4 py-3 text-sm text-gray-900 shadow-sm transition
                    focus:border-[#465FFF] focus:ring-4 focus:ring-[#465FFF]/15 dark:text-white
                    {{ $errors->has('email') ? 'border-red-400 dark:border-red-500' : 'border-gray-300 dark:border-gray-700' }}">
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <div>
            <label for="password" class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-300">Kata sandi baru</label>
            <input id="password" name="password" type="password" autocomplete="new-password" required
                class="block w-full rounded-xl border bg-transparent px-4 py-3 text-sm text-gray-900 shadow-sm transition
                    focus:border-[#465FFF] focus:ring-4 focus:ring-[#465FFF]/15 dark:text-white
                    {{ $errors->has('password') ? 'border-red-400 dark:border-red-500' : 'border-gray-300 dark:border-gray-700' }}">
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <div>
            <label for="password_confirmation" class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-300">Konfirmasi kata sandi</label>
            <input id="password_confirmation" name="password_confirmation" type="password" autocomplete="new-password" required
                class="block w-full rounded-xl border bg-transparent px-4 py-3 text-sm text-gray-900 shadow-sm transition
                    focus:border-[#465FFF] focus:ring-4 focus:ring-[#465FFF]/15 dark:text-white
                    {{ $errors->has('password_confirmation') ? 'border-red-400 dark:border-red-500' : 'border-gray-300 dark:border-gray-700' }}">
            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
        </div>

        <button type="submit" :disabled="loading"
            class="flex w-full items-center justify-center gap-2 rounded-xl bg-[#465FFF] px-4 py-3 text-sm font-semibold text-white shadow-lg shadow-[#465FFF]/25 transition
                   hover:bg-[#3641F5] focus:outline-none focus-visible:ring-4 focus-visible:ring-[#465FFF]/30 disabled:cursor-not-allowed disabled:opacity-70">
            <svg x-show="loading" x-cloak class="h-4 w-4 animate-spin" viewBox="0 0 24 24" fill="none">
                <circle cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4" class="opacity-25" />
                <path d="M4 12a8 8 0 0 1 8-8" stroke="currentColor" stroke-width="4" stroke-linecap="round" />
            </svg>
            <span x-text="loading ? 'Memproses...' : 'Simpan kata sandi'">Simpan kata sandi</span>
        </button>
    </form>

    <p class="mt-8 text-center text-sm">
        <a href="{{ route('login') }}" class="font-medium text-[#465FFF] hover:text-[#3641F5] dark:text-[#7592FF]">
            Kembali ke halaman masuk
        </a>
    </p>
@endsection
