<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Dashboard') - SiPinjam</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    {{-- Untuk pengembangan. Jika proyek memakai Vite, ganti dengan @vite(['resources/css/app.css']) --}}
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: { brand: { DEFAULT: '#F0A862', dark: '#E08A2E' } },
                    fontFamily: { sans: ['"Plus Jakarta Sans"', 'system-ui', 'sans-serif'] }
                }
            }
        }
    </script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.14.1/dist/cdn.min.js"></script>

    <style>
        [x-cloak] { display: none !important; }
        body { background: #F6F4F1; }

        /* Sidebar */
        .sb { background: linear-gradient(170deg, #F7B267 0%, #F2A65A 45%, #E8833A 100%); position: sticky; top: 0; height: 100vh; overflow: hidden; }
        .sb::before, .sb::after { content: ""; position: absolute; border-radius: 50%; background: rgba(255,255,255,.12); pointer-events: none; }
        .sb::before { width: 220px; height: 220px; right: -90px; bottom: 90px; }
        .sb::after  { width: 150px; height: 150px; left: -60px; bottom: -40px; }
        .sb > * { position: relative; z-index: 1; }

        /* Gaya menu (berlaku untuk partials.menu-*) */
        .sb nav a { border-radius: 12px; transition: .2s; font-weight: 600; }
        .sb nav a:not(.bg-white):hover { background: rgba(255,255,255,.18); transform: translateX(3px); }
        .sb nav a.bg-white { box-shadow: 0 8px 20px -6px rgba(120,53,15,.35); }

        /* Header */
        .hd { background: rgba(255,255,255,.82); backdrop-filter: blur(10px); position: sticky; top: 0; z-index: 20; }

        /* Animasi masuk halaman */
        .page-in { animation: pageIn .45s both; }
        @keyframes pageIn { from { opacity: 0; transform: translateY(10px); } to { opacity: 1; transform: none; } }
    </style>

    {{-- CSS tambahan dari tiap halaman (@push('styles')) --}}
    @stack('styles')
</head>
<body class="font-sans text-gray-800 antialiased">
<div class="flex min-h-screen">

    {{-- ===== SIDEBAR ===== --}}
    <aside class="sb flex w-64 shrink-0 flex-col text-white">
        <div class="flex items-center gap-3 px-5 py-6">
            <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-white/25 text-2xl shadow-[inset_0_0_0_1px_rgba(255,255,255,.35)] backdrop-blur">
                <i class="bi bi-car-front"></i>
            </div>
            <div>
                <p class="text-lg font-extrabold leading-tight tracking-tight">SiPinjam</p>
                <p class="text-xs text-white/85">PT Ciomas Adisatwa</p>
            </div>
        </div>

        <nav class="flex-1 space-y-1 px-3">
            @include('partials.menu-' . auth()->user()->role)
        </nav>

        <div class="m-4 rounded-2xl bg-white/20 p-3 backdrop-blur">
            <div class="mb-3 flex items-center gap-3">
                <x-avatar class="h-10 w-10 !bg-none !bg-white !text-brand-dark" />
                <div class="min-w-0">
                    <p class="truncate text-sm font-bold">{{ auth()->user()->name }}</p>
                    <p class="text-xs text-white/85">{{ auth()->user()->roleLabel() }}</p>
                </div>
            </div>

            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit"
                        class="flex w-full items-center justify-center gap-2 rounded-lg bg-white/25 px-3 py-2 text-sm font-semibold transition hover:bg-white hover:text-brand-dark">
                    <i class="bi bi-box-arrow-right"></i> Keluar
                </button>
            </form>
        </div>
    </aside>

    {{-- ===== KONTEN ===== --}}
    <main class="min-w-0 flex-1">
        <header class="hd flex items-center justify-between border-b border-[#EEE9E3] px-8 py-3">
            <h1 class="text-xl font-extrabold tracking-tight">@yield('title', 'Dashboard')</h1>

            {{-- Bar aksi: tanggal | notifikasi | profil (satu kapsul, tinggi seragam) --}}
            <div class="flex h-14 items-center gap-1 rounded-2xl border border-[#EEE9E3] bg-white p-1.5 shadow-[0_8px_24px_-14px_rgba(120,53,15,.4)]">

                {{-- Tanggal hari ini (otomatis berganti tiap hari) --}}
                <div class="hidden h-full items-center gap-2.5 rounded-xl bg-[#FFF7EB] px-3 md:flex">
                    <span class="grid h-8 w-8 place-items-center rounded-lg text-sm text-white shadow-sm"
                          style="background:linear-gradient(135deg,#FFC98B,#E8833A)">
                        <i class="bi bi-calendar3"></i>
                    </span>
                    <span class="leading-tight">
                        <b id="tglHariIni" class="block text-[13px] font-bold">{{ now()->translatedFormat('j F Y') }}</b>
                        <small id="namaHari" class="text-[11px] font-medium text-gray-400">{{ now()->translatedFormat('l') }}</small>
                    </span>
                </div>

                <span class="mx-1 hidden h-7 w-px bg-[#EEE9E3] md:block"></span>

                {{-- Notifikasi --}}
                <button type="button" title="Notifikasi"
                        class="relative grid h-full w-11 place-items-center rounded-xl text-gray-400 transition hover:bg-orange-50 hover:text-brand-dark">
                    <i class="bi bi-bell text-[17px]"></i>
                </button>

                <span class="mx-1 h-7 w-px bg-[#EEE9E3]"></span>

                {{-- Profil (bisa diklik) --}}
                <div class="relative h-full" x-data="{ open: false }" @click.outside="open = false" @keydown.escape.window="open = false">
                    <button type="button" @click="open = !open"
                            class="flex h-full items-center gap-2.5 rounded-xl pl-1 pr-2.5 transition hover:bg-orange-50"
                            :class="open && 'bg-orange-50'">
                        <x-avatar class="h-10 w-10" />
                        <span class="hidden text-left leading-tight sm:block">
                            <b class="block max-w-[120px] truncate text-[13px] font-bold">{{ auth()->user()->name }}</b>
                            <small class="text-[11px] font-medium text-gray-400">{{ auth()->user()->roleLabel() }}</small>
                        </span>
                        <i class="bi bi-chevron-down text-[11px] text-gray-400 transition duration-200" :class="open && 'rotate-180'"></i>
                    </button>

                    <div x-show="open" x-cloak
                         x-transition:enter="transition ease-out duration-150"
                         x-transition:enter-start="-translate-y-1 opacity-0"
                         x-transition:enter-end="translate-y-0 opacity-100"
                         class="absolute right-0 top-full z-30 mt-4 w-72 overflow-hidden rounded-2xl border border-[#EEE9E3] bg-white shadow-xl">
                        <div class="flex items-center gap-3 border-b border-[#EEE9E3] p-4" style="background:linear-gradient(135deg,#FFF7EB,#FFEBD0)">
                            <x-avatar class="h-12 w-12 text-lg" />
                            <div class="min-w-0">
                                <p class="truncate font-bold">{{ auth()->user()->name }}</p>
                                <p class="truncate text-xs text-gray-500">{{ auth()->user()->email }}</p>
                                <span class="mt-1 inline-block rounded-full bg-white px-2 py-0.5 text-[10px] font-bold text-brand-dark">{{ auth()->user()->roleLabel() }}</span>
                            </div>
                        </div>
                        <div class="p-2">
                            <button type="button" @click="open = false; $dispatch('buka-profil')"
                                    class="flex w-full items-center gap-3 rounded-xl px-3 py-2.5 text-sm font-semibold text-gray-700 transition hover:bg-orange-50 hover:text-brand-dark">
                                <i class="bi bi-person-gear text-base"></i> Edit Profil
                            </button>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit"
                                        class="flex w-full items-center gap-3 rounded-xl px-3 py-2.5 text-sm font-semibold text-red-600 transition hover:bg-red-50">
                                    <i class="bi bi-box-arrow-right text-base"></i> Keluar
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </header>

        <div class="page-in p-8">
            @if (session('success'))
                <div class="mb-6 flex items-center gap-2 rounded-xl border border-green-100 bg-green-50 px-4 py-3 text-sm font-medium text-green-700">
                    <i class="bi bi-check-circle-fill"></i> {{ session('success') }}
                </div>
            @endif

            @if (session('error'))
                <div class="mb-6 flex items-center gap-2 rounded-xl border border-red-100 bg-red-50 px-4 py-3 text-sm font-medium text-red-700">
                    <i class="bi bi-exclamation-circle-fill"></i> {{ session('error') }}
                </div>
            @endif

            @yield('content')
        </div>
    </main>
</div>

{{-- Modal edit profil (di luar header supaya posisinya benar) --}}
@include('partials.profil-modal')

<script>
    // Tanggal hari ini: otomatis ganti saat lewat tengah malam (dicek tiap menit)
    (function () {
        function set() {
            var d = new Date();
            document.getElementById('tglHariIni').textContent = d.toLocaleDateString('id-ID', {day: 'numeric', month: 'long', year: 'numeric'});
            document.getElementById('namaHari').textContent = d.toLocaleDateString('id-ID', {weekday: 'long'});
        }
        set();
        setInterval(set, 60000);
    })();
</script>

{{-- JavaScript tambahan dari tiap halaman (@push('scripts')) --}}
@stack('scripts')
</body>
</html>