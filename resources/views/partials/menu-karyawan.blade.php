{{-- resources/views/partials/menu-karyawan.blade.php --}}
@php
    $u = auth()->user();
    $nama = $u->name ?? 'Dewi Anggraini';
    $inisial = collect(preg_split('/\s+/', trim($nama)))->take(2)->map(fn ($w) => mb_strtoupper(mb_substr($w, 0, 1)))->implode('');

    $menu = [
        ['label' => 'Dashboard',          'icon' => 'bi-house-door',       'href' => route('karyawan.dashboard'),   'active' => request()->routeIs('karyawan.dashboard')],
        ['label' => 'Peminjaman',         'icon' => 'bi-file-earmark-text','href' => route('karyawan.peminjaman'),  'active' => request()->routeIs('karyawan.peminjaman*')],
        ['label' => 'Pengembalian',       'icon' => 'bi-truck',            'href' => route('karyawan.pengembalian'),'active' => request()->routeIs('karyawan.pengembalian*')],
        ['label' => 'Riwayat Peminjaman', 'icon' => 'bi-clock-history',    'href' => '#',                           'active' => false],
    ];
@endphp

<aside class="flex h-full w-64 shrink-0 flex-col bg-brand-dark text-white">
    {{-- Brand --}}
    <div class="flex items-center gap-3 px-5 py-5">
        <div class="grid h-11 w-11 place-items-center rounded-xl bg-white/25 text-xl">
            <i class="bi bi-car-front"></i>
        </div>
        <div class="leading-tight">
            <p class="text-lg font-bold">SiPinjam</p>
            <p class="text-xs text-white/85">Peminjaman Kendaraan</p>
        </div>
    </div>

    <p class="px-5 pb-2 pt-4 text-xs font-semibold tracking-wide text-white/80">MENU UTAMA</p>

    <nav class="flex-1 space-y-1.5 px-3">
        @foreach ($menu as $m)
            <a href="{{ $m['href'] }}"
               class="flex items-center gap-3 rounded-xl px-3 py-3 text-sm font-semibold transition
                      {{ $m['active'] ? 'bg-white/25 text-white shadow-sm' : 'text-white/90 hover:bg-white/15' }}">
                <i class="bi {{ $m['icon'] }} text-lg"></i>
                <span>{{ $m['label'] }}</span>
            </a>
        @endforeach
    </nav>

    {{-- Profil & Keluar --}}
    <div class="space-y-2 p-3">
        <div class="flex items-center gap-3 rounded-xl bg-white/20 px-3 py-2.5">
            <span class="grid h-9 w-9 place-items-center rounded-full bg-white/30 text-xs font-bold">{{ $inisial }}</span>
            <div class="min-w-0 leading-tight">
                <p class="truncate text-sm font-semibold">{{ $nama }}</p>
                <p class="text-xs text-white/85">Peminjam</p>
            </div>
        </div>
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit"
                    class="flex w-full items-center gap-3 rounded-xl px-3 py-2.5 text-sm font-semibold text-white/95 transition hover:bg-white/15">
                <i class="bi bi-box-arrow-left text-lg"></i> Keluar
            </button>
        </form>
    </div>
</aside>