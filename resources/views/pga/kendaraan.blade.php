<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Kelola Kendaraan - SiPinjam</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: { extend: { fontFamily: { sans: ['"Plus Jakarta Sans"', '"Segoe UI"', 'Arial', 'sans-serif'] } } }
        };
    </script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
</head>
<body class="min-h-screen bg-[#FAF7F3] font-sans text-slate-900 antialiased">
@php
    $warna = [
        'tersedia'  => 'bg-emerald-50 text-emerald-700 border-emerald-200',
        'dipinjam'  => 'bg-amber-50 text-amber-800 border-amber-200',
        'terlambat' => 'bg-rose-50 text-rose-700 border-rose-200',
        'perawatan' => 'bg-slate-100 text-slate-700 border-slate-300',
    ];
    $titik = [
        'tersedia'  => 'bg-emerald-500',
        'dipinjam'  => 'bg-amber-500',
        'terlambat' => 'bg-rose-500',
        'perawatan' => 'bg-slate-500',
    ];
    $kartu = [
        'total'     => ['Total kendaraan', 'bi-collection',           'bg-[#FEF3E6] text-[#E08A2E]'],
        'tersedia'  => ['Tersedia',        'bi-check-circle',         'bg-emerald-50 text-emerald-600'],
        'dipinjam'  => ['Dipinjam',        'bi-key',                  'bg-amber-50 text-amber-600'],
        'terlambat' => ['Terlambat',       'bi-exclamation-triangle', 'bg-rose-50 text-rose-600'],
        'perawatan' => ['Perawatan',       'bi-tools',                'bg-slate-100 text-slate-600'],
    ];
    $chipBbm = [
        'Bensin'   => 'bg-orange-50 text-orange-700',
        'Pertamax' => 'bg-rose-50 text-rose-700',
        'Solar'    => 'bg-slate-100 text-slate-700',
        'Dexlite'  => 'bg-sky-50 text-sky-700',
        'Hybrid'   => 'bg-emerald-50 text-emerald-700',
        'Listrik'  => 'bg-violet-50 text-violet-700',
    ];
    $btnUtama = 'inline-flex items-center gap-2 rounded-xl bg-[#F0A862] px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-[#E08A2E]';
    $btnGaris = 'inline-flex items-center gap-2 rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-sm font-semibold text-slate-700 transition hover:border-[#F0A862] hover:bg-[#FEF3E6]';
    $adaFilter = request('q') || request('status');
    $urlStatus = fn ($s) => rtrim(url()->current() . '?' . http_build_query(array_filter(['q' => request('q'), 'status' => $s])), '?');
@endphp

{{-- ================= TOPBAR ================= --}}
<header class="sticky top-0 z-30 border-b border-slate-200 bg-white/90 backdrop-blur">
    <div class="flex items-center justify-between gap-4 px-6 py-3.5 lg:px-10">
        <div class="flex items-center gap-3">
            <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-[#F0A862] text-xl text-white"><i class="bi bi-car-front-fill"></i></div>
            <div class="leading-tight">
                <h1 class="text-lg font-bold">Kelola Kendaraan</h1>
                <p class="text-xs text-slate-500">SiPinjam · PT Ciomas Adisatwa</p>
            </div>
        </div>
        <a href="{{ route('pga.dashboard') }}" class="{{ $btnGaris }}"><i class="bi bi-arrow-left"></i> Dasbor</a>
    </div>
</header>

<main class="space-y-5 px-6 py-6 lg:px-10">

    {{-- ================= STATISTIK (klik untuk filter) ================= --}}
    <div class="grid grid-cols-2 gap-3 sm:grid-cols-3 lg:grid-cols-5">
        @foreach ($kartu as $kunci => [$label, $ikon, $chip])
            @php
                $aktif  = (string) request('status') === ($kunci === 'total' ? '' : $kunci);
                $persen = $kunci === 'total' ? null : round($stats[$kunci] / max(1, $stats['total']) * 100);
            @endphp
            <a href="{{ $urlStatus($kunci === 'total' ? null : $kunci) }}"
               class="flex items-center gap-3 rounded-2xl border bg-white p-4 transition hover:border-[#F0A862] hover:shadow-md {{ $aktif ? 'border-[#F0A862] bg-[#FFFBF5] ring-4 ring-[#F0A862]/20' : 'border-slate-200' }}">
                <div class="flex h-11 w-11 flex-none items-center justify-center rounded-xl text-xl {{ $chip }}"><i class="bi {{ $ikon }}"></i></div>
                <div class="min-w-0">
                    <div class="text-2xl font-bold leading-none">{{ $stats[$kunci] }}</div>
                    <div class="mt-1 truncate text-xs font-medium text-slate-500">{{ $label }}</div>
                </div>
                @if ($persen !== null)
                    <span class="ml-auto self-start rounded-full bg-slate-100 px-2 py-0.5 text-[11px] font-semibold text-slate-500">{{ $persen }}%</span>
                @endif
            </a>
        @endforeach
    </div>

    {{-- ================= NOTIFIKASI ================= --}}
    @if (session('success') || session('error') || session('import_report'))
        <div class="space-y-3">
            @if (session('success'))
                <div class="flex items-start gap-3 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800">
                    <i class="bi bi-check-circle-fill mt-0.5 text-emerald-500"></i><span>{{ session('success') }}</span>
                </div>
            @endif
            @if (session('error'))
                <div class="flex items-start gap-3 rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-700">
                    <i class="bi bi-x-circle-fill mt-0.5 text-rose-500"></i><span>{{ session('error') }}</span>
                </div>
            @endif
            @if (session('import_report'))
                <div class="rounded-xl border border-amber-200 bg-amber-50 px-4 py-3 text-sm text-amber-900">
                    <p class="mb-1 font-semibold"><i class="bi bi-exclamation-circle mr-1"></i>{{ count(session('import_report')) }} baris dilewati:</p>
                    <ul class="list-disc space-y-0.5 pl-6">
                        @foreach (array_slice(session('import_report'), 0, 15) as $pesan)
                            <li>{{ $pesan }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
        </div>
    @endif

    {{-- ================= TABEL ================= --}}
    <section class="overflow-hidden rounded-2xl border border-slate-200 bg-white">

        {{-- Toolbar di dalam kartu --}}
        <div class="flex flex-wrap items-center gap-3 border-b border-slate-100 p-4">
            <div class="mr-2 hidden items-center gap-2 lg:flex">
                <h2 class="text-base font-bold">Daftar Kendaraan</h2>
                <span class="rounded-full bg-[#FEF3E6] px-2.5 py-0.5 text-xs font-bold text-[#E08A2E]">{{ count($daftar) }}</span>
            </div>

            <form method="GET" action="{{ url()->current() }}" class="flex min-w-[260px] flex-1 flex-wrap items-center gap-2">
                <div class="relative min-w-[200px] flex-1">
                    <i class="bi bi-search pointer-events-none absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400"></i>
                    <input type="search" name="q" value="{{ request('q') }}" autocomplete="off"
                           placeholder="Cari kode, nama, plat, atau keterangan"
                           class="w-full rounded-xl border border-slate-200 bg-slate-50 py-2.5 pl-10 pr-3 text-sm outline-none transition focus:border-[#E08A2E] focus:bg-white focus:ring-4 focus:ring-[#F0A862]/30">
                </div>
                <div class="relative">
                    <select name="status" autocomplete="off" onchange="this.form.submit()"
                            class="cursor-pointer appearance-none rounded-xl border border-slate-200 bg-slate-50 py-2.5 pl-3.5 pr-9 text-sm font-medium outline-none transition focus:border-[#E08A2E] focus:ring-4 focus:ring-[#F0A862]/30">
                        <option value="">Semua status</option>
                        @foreach ($status as $kode => $label)
                            <option value="{{ $kode }}" {{ request('status') === $kode ? 'selected' : '' }}>{{ $label }}</option>
                        @endforeach
                    </select>
                    <i class="bi bi-chevron-down pointer-events-none absolute right-3.5 top-1/2 -translate-y-1/2 text-xs text-slate-500"></i>
                </div>
                <button type="submit" class="{{ $btnGaris }}"><i class="bi bi-funnel"></i> Terapkan</button>
                @if ($adaFilter)
                    <a href="{{ url()->current() }}" class="inline-flex items-center gap-1.5 rounded-xl px-3 py-2.5 text-sm font-semibold text-rose-600 hover:bg-rose-50"><i class="bi bi-x-circle"></i> Reset</a>
                @endif
            </form>

            <div class="flex flex-wrap items-center gap-2">
                <button type="button" onclick="openModal('modal-add')" class="{{ $btnUtama }}"><i class="bi bi-plus-lg"></i> Tambah Kendaraan</button>
                <button type="button" onclick="openModal('modal-import')" class="{{ $btnGaris }}"><i class="bi bi-upload"></i> Import</button>
                <a href="{{ route('pga.kendaraan.download') }}" class="{{ $btnGaris }}"><i class="bi bi-download"></i> Download</a>
            </div>
        </div>

        @if (count($daftar) === 0)
            <div class="flex flex-col items-center px-6 py-16 text-center">
                <div class="mb-4 flex h-16 w-16 items-center justify-center rounded-2xl bg-[#FEF3E6] text-3xl text-[#E08A2E]"><i class="bi bi-car-front"></i></div>
                <p class="text-base font-semibold">Tidak ada kendaraan yang cocok</p>
                <p class="mt-1 text-sm text-slate-500">Coba ubah kata kunci atau filter status, atau tambahkan kendaraan baru.</p>
                @if ($adaFilter)
                    <a href="{{ url()->current() }}" class="{{ $btnGaris }} mt-5"><i class="bi bi-x-circle"></i> Reset filter</a>
                @endif
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full min-w-[920px] table-fixed text-left text-sm">
                    <colgroup>
                        <col style="width:27%">
                        <col style="width:15%">
                        <col style="width:8%">
                        <col style="width:11%">
                        <col style="width:15%">
                        <col style="width:16%">
                        <col style="width:8%">
                    </colgroup>
                    <thead class="bg-slate-50 text-[11px] uppercase tracking-wider text-slate-500">
                        <tr>
                            <th class="px-5 py-3 font-semibold">Kendaraan</th>
                            <th class="px-3 py-3 font-semibold">Plat nomor</th>
                            <th class="px-3 py-3 text-center font-semibold">Kursi</th>
                            <th class="px-3 py-3 text-center font-semibold">BBM</th>
                            <th class="px-3 py-3 text-center font-semibold">Status</th>
                            <th class="px-3 py-3 font-semibold">Keterangan</th>
                            <th class="px-5 py-3 text-right font-semibold">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                    @foreach ($daftar as $k)
                        @php
                            $ikonJenis = $k['kapasitas'] >= 12 ? 'bi-bus-front' : ($k['kapasitas'] <= 3 ? 'bi-truck' : 'bi-car-front');
                            $kelasBbm  = $chipBbm[$k['jenis_bbm']] ?? 'bg-slate-100 text-slate-700';
                        @endphp
                        <tr class="transition hover:bg-[#FFF9F2]">
                            <td class="px-5 py-3">
                                <div class="flex items-center gap-3">
                                    <div class="flex h-10 w-10 flex-none items-center justify-center rounded-xl bg-[#FEF3E6] text-lg text-[#E08A2E]"><i class="bi {{ $ikonJenis }}"></i></div>
                                    <div class="min-w-0">
                                        <div class="truncate font-semibold">{{ $k['nama_kendaraan'] }}</div>
                                        <div class="font-mono text-[11px] text-slate-400">{{ $k['kode_unit'] }}</div>
                                    </div>
                                </div>
                            </td>
                            <td class="px-3 py-3">
                                <span class="inline-block rounded-md border-2 border-slate-800 bg-white px-2.5 py-0.5 font-mono text-xs font-bold tracking-wider text-slate-800">{{ $k['plat_nomor'] }}</span>
                            </td>
                            <td class="px-3 py-3 text-center">
                                <span class="inline-flex items-center justify-center gap-1.5 text-slate-700"><i class="bi bi-people text-slate-400"></i>{{ $k['kapasitas'] }}</span>
                            </td>
                            <td class="px-3 py-3 text-center">
                                <span class="inline-block rounded-full px-3 py-1 text-xs font-semibold {{ $kelasBbm }}">{{ $k['jenis_bbm'] }}</span>
                            </td>
                            <td class="px-3 py-3 text-center">
                                <form method="POST" action="{{ route('pga.kendaraan.status', $k['kode_unit']) }}">
                                    @csrf @method('PATCH')
                                    <div class="relative inline-block w-[132px]">
                                        <span class="pointer-events-none absolute left-3.5 top-1/2 h-2 w-2 -translate-y-1/2 rounded-full {{ $titik[$k['status']] }}"></span>
                                        <select name="status" autocomplete="off" onchange="this.form.submit()" aria-label="Ubah status"
                                                class="w-full cursor-pointer appearance-none rounded-full border py-1.5 pl-8 pr-7 text-xs font-semibold outline-none {{ $warna[$k['status']] }}">
                                            @foreach ($status as $kode => $label)
                                                <option value="{{ $kode }}" {{ $k['status'] === $kode ? 'selected' : '' }}>{{ $label }}</option>
                                            @endforeach
                                        </select>
                                        <i class="bi bi-chevron-down pointer-events-none absolute right-3 top-1/2 -translate-y-1/2 text-[10px] opacity-60"></i>
                                    </div>
                                </form>
                            </td>
                            <td class="truncate px-3 py-3 text-slate-500" title="{{ $k['keterangan'] }}">{{ $k['keterangan'] ?: '-' }}</td>
                            <td class="px-5 py-3">
                                <div class="flex justify-end gap-1.5">
                                    <button type="button" onclick="openEdit(this)" data-row="{{ json_encode($k) }}" title="Ubah"
                                            class="inline-flex h-8 w-8 items-center justify-center rounded-lg border border-slate-200 bg-white text-slate-600 transition hover:border-[#F0A862] hover:bg-[#FEF3E6] hover:text-[#E08A2E]">
                                        <i class="bi bi-pencil-square"></i>
                                    </button>
                                    <form method="POST" action="{{ route('pga.kendaraan.destroy', $k['kode_unit']) }}"
                                          onsubmit="return confirm('Hapus {{ e($k['plat_nomor']) }} dari daftar kendaraan?')">
                                        @csrf @method('DELETE')
                                        <button type="submit" title="Hapus"
                                                class="inline-flex h-8 w-8 items-center justify-center rounded-lg border border-rose-100 bg-white text-rose-500 transition hover:border-rose-300 hover:bg-rose-50">
                                            <i class="bi bi-trash3"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
            </div>
            <div class="border-t border-slate-100 bg-slate-50/70 px-5 py-3 text-xs text-slate-500">
                Menampilkan <b class="text-slate-700">{{ count($daftar) }}</b> dari <b class="text-slate-700">{{ $stats['total'] }}</b> kendaraan
            </div>
        @endif
    </section>
</main>

{{-- ================= MODAL TAMBAH ================= --}}
<div id="modal-add" class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-900/50 p-4 backdrop-blur-sm">
    <div class="max-h-[92vh] w-full max-w-xl overflow-y-auto rounded-3xl bg-white p-6 shadow-2xl">
        <div class="mb-5 flex items-center justify-between">
            <div class="flex items-center gap-3">
                <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-[#FEF3E6] text-xl text-[#E08A2E]"><i class="bi bi-plus-circle"></i></div>
                <h2 class="text-lg font-bold">Tambah Kendaraan</h2>
            </div>
            <button type="button" onclick="closeModal('modal-add')" class="text-xl text-slate-400 hover:text-slate-700" aria-label="Tutup"><i class="bi bi-x-lg"></i></button>
        </div>
        @if ($errors->any() && ! old('edit_kode'))
            <div class="mb-4 rounded-xl bg-rose-50 px-4 py-3 text-sm text-rose-700"><ul class="list-disc pl-5">@foreach ($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul></div>
        @endif
        <form method="POST" action="{{ route('pga.kendaraan.store') }}">
            @csrf
            @include('pga._form-kendaraan', ['prefix' => 'add'])
            <div class="mt-6 flex justify-end gap-2">
                <button type="button" onclick="closeModal('modal-add')" class="{{ $btnGaris }}">Batal</button>
                <button type="submit" class="{{ $btnUtama }}"><i class="bi bi-check-lg"></i> Simpan</button>
            </div>
        </form>
    </div>
</div>

{{-- ================= MODAL UBAH ================= --}}
<div id="modal-edit" class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-900/50 p-4 backdrop-blur-sm">
    <div class="max-h-[92vh] w-full max-w-xl overflow-y-auto rounded-3xl bg-white p-6 shadow-2xl">
        <div class="mb-5 flex items-center justify-between">
            <div class="flex items-center gap-3">
                <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-[#FEF3E6] text-xl text-[#E08A2E]"><i class="bi bi-pencil-square"></i></div>
                <h2 class="text-lg font-bold">Ubah Kendaraan <span id="edit-kode-label" class="font-mono text-sm font-medium text-slate-400"></span></h2>
            </div>
            <button type="button" onclick="closeModal('modal-edit')" class="text-xl text-slate-400 hover:text-slate-700" aria-label="Tutup"><i class="bi bi-x-lg"></i></button>
        </div>
        @if ($errors->any() && old('edit_kode'))
            <div class="mb-4 rounded-xl bg-rose-50 px-4 py-3 text-sm text-rose-700"><ul class="list-disc pl-5">@foreach ($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul></div>
        @endif
        <form id="form-edit" method="POST" action="">
            @csrf @method('PUT')
            <input type="hidden" name="edit_kode" value="">
            @include('pga._form-kendaraan', ['prefix' => 'edit'])
            <div class="mt-6 flex justify-end gap-2">
                <button type="button" onclick="closeModal('modal-edit')" class="{{ $btnGaris }}">Batal</button>
                <button type="submit" class="{{ $btnUtama }}"><i class="bi bi-check-lg"></i> Simpan perubahan</button>
            </div>
        </form>
    </div>
</div>

{{-- ================= MODAL IMPORT ================= --}}
<div id="modal-import" class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-900/50 p-4 backdrop-blur-sm">
    <div class="w-full max-w-lg rounded-3xl bg-white p-6 shadow-2xl">
        <div class="mb-5 flex items-center justify-between">
            <div class="flex items-center gap-3">
                <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-[#FEF3E6] text-xl text-[#E08A2E]"><i class="bi bi-file-earmark-spreadsheet"></i></div>
                <h2 class="text-lg font-bold">Import Excel</h2>
            </div>
            <button type="button" onclick="closeModal('modal-import')" class="text-xl text-slate-400 hover:text-slate-700" aria-label="Tutup"><i class="bi bi-x-lg"></i></button>
        </div>
        @if ($errors->import->any())
            <div class="mb-4 rounded-xl bg-rose-50 px-4 py-3 text-sm text-rose-700"><ul class="list-disc pl-5">@foreach ($errors->import->all() as $e)<li>{{ $e }}</li>@endforeach</ul></div>
        @endif
        <p class="mb-4 text-sm text-slate-600">
            Baris pertama file harus berisi header:
            <code class="text-xs">kode_unit, nama_kendaraan, plat_nomor, kapasitas, jenis_bbm, status, keterangan</code>.
            Cara termudah: unduh dulu file lewat "Download", edit, lalu unggah kembali.
        </p>
        <form method="POST" action="{{ route('pga.kendaraan.import') }}" enctype="multipart/form-data" class="space-y-4">
            @csrf
            <input type="file" name="file" accept=".xlsx" required
                   class="block w-full rounded-xl border border-slate-200 p-2 text-sm file:mr-3 file:rounded-lg file:border-0 file:bg-[#F0A862] file:px-3 file:py-1.5 file:text-sm file:font-semibold file:text-white">
            <div class="space-y-2 text-sm">
                <label class="flex items-start gap-2"><input type="radio" name="mode" value="tambah" checked class="mt-1 accent-[#E08A2E]"> <span><b>Tambahkan</b> ke data yang ada (plat yang sudah ada dilewati)</span></label>
                <label class="flex items-start gap-2"><input type="radio" name="mode" value="ganti" class="mt-1 accent-[#E08A2E]"> <span><b>Ganti semua</b> data dengan isi file ini</span></label>
            </div>
            <div class="flex justify-end gap-2">
                <button type="button" onclick="closeModal('modal-import')" class="{{ $btnGaris }}">Batal</button>
                <button type="submit" class="{{ $btnUtama }}" onclick="return confirmImport(this.form)"><i class="bi bi-upload"></i> Import</button>
            </div>
        </form>
    </div>
</div>

<script>
    function openModal(id)  { const m = document.getElementById(id); m.classList.remove('hidden'); m.classList.add('flex'); }
    function closeModal(id) { const m = document.getElementById(id); m.classList.add('hidden'); m.classList.remove('flex'); }

    const editUrl = @json(route('pga.kendaraan.update', '__KODE__'));

    function fillEdit(k) {
        const f = document.getElementById('form-edit');
        f.action = editUrl.replace('__KODE__', encodeURIComponent(k.kode_unit));
        f.elements['edit_kode'].value = k.kode_unit;
        ['nama_kendaraan', 'plat_nomor', 'kapasitas', 'jenis_bbm', 'status', 'keterangan'].forEach(n => {
            f.elements[n].value = k[n] ?? '';
        });
        document.getElementById('edit-kode-label').textContent = '(' + k.kode_unit + ')';
    }
    function openEdit(btn) { fillEdit(JSON.parse(btn.dataset.row)); openModal('modal-edit'); }

    function confirmImport(form) {
        return form.elements['mode'].value !== 'ganti'
            || confirm('Semua data kendaraan saat ini akan diganti dengan isi file. Lanjutkan?');
    }

    document.addEventListener('keydown', e => {
        if (e.key === 'Escape') ['modal-add', 'modal-edit', 'modal-import'].forEach(closeModal);
    });

    @php
        $editLama = [
            'kode_unit'      => old('edit_kode'),
            'nama_kendaraan' => old('nama_kendaraan'),
            'plat_nomor'     => old('plat_nomor'),
            'kapasitas'      => old('kapasitas'),
            'jenis_bbm'      => old('jenis_bbm'),
            'status'         => old('status'),
            'keterangan'     => old('keterangan'),
        ];
    @endphp

    @if (old('edit_kode'))
        fillEdit(@json($editLama));
        openModal('modal-edit');
    @elseif ($errors->import->any())
        openModal('modal-import');
    @elseif ($errors->any())
        openModal('modal-add');
    @endif
</script>
</body>
</html>