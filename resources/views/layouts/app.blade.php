<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Dashboard') - SiPinjam</title>

    {{-- Untuk pengembangan. Jika proyek memakai Vite, ganti dengan @vite(['resources/css/app.css']) --}}
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: { extend: { colors: { brand: { DEFAULT: '#F0A862', dark: '#E08A2E' } } } }
        }
    </script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    {{-- CSS tambahan dari tiap halaman (@push('styles')) --}}
    @stack('styles')
</head>
<body class="bg-gray-100 text-gray-800 antialiased">
<div class="flex min-h-screen">

    {{-- ===== SIDEBAR ===== --}}
    <aside class="flex w-64 shrink-0 flex-col bg-brand text-white">
        <div class="flex items-center gap-3 px-5 py-6">
            <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-white/25 text-2xl">
                <i class="bi bi-car-front"></i>
            </div>
            <div>
                <p class="text-lg font-bold leading-tight">SiPinjam</p>
                <p class="text-xs text-white/80">PT Ciomas Adisatwa</p>
            </div>
        </div>

        <nav class="flex-1 space-y-1 px-3">
            @include('partials.menu-' . auth()->user()->role)
        </nav>

        <div class="border-t border-white/25 p-4">
            <p class="truncate text-sm font-semibold">{{ auth()->user()->name }}</p>
            <p class="mb-3 text-xs text-white/80">{{ auth()->user()->roleLabel() }}</p>

            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit"
                        class="flex w-full items-center justify-center gap-2 rounded-lg bg-white/20 px-3 py-2 text-sm font-medium hover:bg-white/30">
                    <i class="bi bi-box-arrow-right"></i> Keluar
                </button>
            </form>
        </div>
    </aside>

    {{-- ===== KONTEN ===== --}}
    <main class="min-w-0 flex-1">
        <header class="flex items-center justify-between border-b bg-white px-8 py-4">
            <h1 class="text-xl font-bold">@yield('title', 'Dashboard')</h1>
            <span class="rounded-full bg-brand/20 px-3 py-1 text-xs font-semibold text-brand-dark">
                {{ auth()->user()->roleLabel() }}
            </span>
        </header>

        <div class="p-8">
            @if (session('success'))
                <div class="mb-6 rounded-lg bg-green-50 px-4 py-3 text-sm text-green-700">
                    {{ session('success') }}
                </div>
            @endif

            @if (session('error'))
                <div class="mb-6 rounded-lg bg-red-50 px-4 py-3 text-sm text-red-700">
                    {{ session('error') }}
                </div>
            @endif

            @yield('content')
        </div>
    </main>
</div>

{{-- JavaScript tambahan dari tiap halaman (@push('scripts')) --}}
@stack('scripts')
</body>
</html>