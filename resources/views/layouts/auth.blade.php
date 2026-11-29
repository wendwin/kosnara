<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'Kosnara')</title>
    <link rel="icon" type="image/png" href="{{ asset('images/logo/logo-md.png') }}">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@500;700&display=swap" rel="stylesheet">

    <style>
        [x-cloak] {
            display: none !important;
        }
    </style>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="font-outfit antialiased bg-white dark:bg-[#101828] text-gray-800 dark:text-gray-100">
    <div class="min-h-screen lg:grid lg:grid-cols-2">

        <aside class="relative hidden lg:flex flex-col justify-between overflow-hidden bg-[#0C111D] p-12 xl:p-16">

            {{-- cahaya latar --}}
            <div
                class="pointer-events-none absolute -top-32 -left-32 h-[28rem] w-[28rem] rounded-full bg-[#465FFF]/30 blur-3xl">
            </div>
            <div class="pointer-events-none absolute bottom-0 right-0 h-96 w-96 rounded-full bg-[#465FFF]/20 blur-3xl">
            </div>
            <div class="pointer-events-none absolute inset-0 opacity-[0.07]"
                style="background-image: radial-gradient(#fff 1px, transparent 1px); background-size: 24px 24px;"></div>

            {{-- logo --}}
            <x-auth-brand class="relative flex" />

            {{-- judul --}}
            <div class="relative mt-14 max-w-md">
                <h2 class="text-4xl xl:text-[2.75rem] font-semibold leading-tight text-white capitalize">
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
                            <img src="{{ asset('images/logo/logo-dark.png') }}" alt=""
                                class="h-6 w-6 shrink-0 object-contain">
                            <span class="text-sm font-semibold text-white">Kosnara</span>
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
            <div class="-mx-6 -mt-6 bg-[#0C111D] px-6 py-4 sm:-mx-12 sm:px-12 lg:hidden">
                <x-auth-brand class="mx-auto flex" />
            </div>

            <div class="mx-auto flex w-full max-w-md flex-1 flex-col justify-center py-10">
                @yield('auth-content')
            </div>
            <p class="text-right text-xs text-gray-400 dark:text-gray-500">
                &copy; {{ date('Y') }} Kosnara. Hak cipta dilindungi. Version{{ config('app.version') }}
            </p>
        </main>
    </div>
</body>

</html>
