@extends('layouts.auth')

@section('title', 'Verifikasi Email | Kosnara')

@section('auth-content')
    <h1 class="text-3xl font-semibold text-gray-900 dark:text-white">Verifikasi Email</h1>
    <p class="mt-2 text-gray-500 dark:text-gray-400">
        Buka tautan verifikasi di email Anda untuk melanjutkan. Jika email belum diterima, kirim ulang tautannya.
    </p>

    @if (session('status') === 'verification-link-sent')
        <x-auth-session-status class="mt-6" status="Tautan verifikasi baru telah dikirim ke email Anda." />
    @endif

    <form method="POST" action="{{ route('verification.send') }}" class="mt-8 space-y-5"
        x-data="{ loading: false }" x-on:submit="loading = true">
        @csrf

        <button type="submit" :disabled="loading"
            class="flex w-full items-center justify-center gap-2 rounded-xl bg-[#465FFF] px-4 py-3 text-sm font-semibold text-white shadow-lg shadow-[#465FFF]/25 transition
                   hover:bg-[#3641F5] focus:outline-none focus-visible:ring-4 focus-visible:ring-[#465FFF]/30 disabled:cursor-not-allowed disabled:opacity-70">
            <svg x-show="loading" x-cloak class="h-4 w-4 animate-spin" viewBox="0 0 24 24" fill="none">
                <circle cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4" class="opacity-25" />
                <path d="M4 12a8 8 0 0 1 8-8" stroke="currentColor" stroke-width="4" stroke-linecap="round" />
            </svg>
            <span x-text="loading ? 'Memproses...' : 'Kirim ulang tautan verifikasi'">Kirim ulang tautan verifikasi</span>
        </button>
    </form>

    <form method="POST" action="{{ route('logout') }}" class="mt-8 text-center">
        @csrf
        <button type="submit" class="text-sm font-medium text-[#465FFF] hover:text-[#3641F5] dark:text-[#7592FF]">
            Keluar
        </button>
    </form>
@endsection
