@extends('layouts.app')

@section('title', 'Pengguna & Peran')

@section('content')
@php
    $warnaPeran = [
        'karyawan' => 'bg-blue-50 text-blue-700',
        'atasan'   => 'bg-amber-50 text-amber-800',
        'pga'      => 'bg-slate-100 text-slate-700',
    ];
    $kartu = [
        ['Total akun',  $stats['total'],    'bi-people',        'bg-blue-50 text-blue-600'],
        ['Akun aktif',  $stats['aktif'],    'bi-person-check',  'bg-emerald-50 text-emerald-600'],
        ['Akun nonaktif', $stats['nonaktif'], 'bi-person-x',    'bg-rose-50 text-rose-600'],
        ['Admin PGA',   $stats['pga'],      'bi-shield-check',  'bg-slate-100 text-slate-600'],
    ];
    $urlPeran = fn ($p) => route('pga.pengguna', array_filter(['q' => request('q'), 'status' => request('status'), 'peran' => $p]));
    $adaFilter = request('q') || request('status') || request('peran');
    $btnUtama = 'inline-flex items-center gap-2 rounded-xl bg-brand px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-brand-dark';
    $btnGaris = 'inline-flex items-center gap-2 rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-sm font-semibold text-slate-700 transition hover:border-brand hover:bg-orange-50';
    $input    = 'w-full rounded-xl border border-slate-200 bg-slate-50 px-3 py-2.5 text-sm outline-none focus:border-brand-dark focus:bg-white focus:ring-4 focus:ring-brand/30';
@endphp

<div class="mb-6 flex flex-wrap items-start justify-between gap-4">
    <div>
        <h2 class="text-lg font-bold">Pengguna &amp; Peran</h2>
        <p class="text-sm text-gray-500">Setiap pengguna hanya dapat mengakses menu sesuai peran. Perubahan peran berlaku pada proses masuk berikutnya.</p>
    </div>
    <button type="button" onclick="openAdd()" class="{{ $btnUtama }}"><i class="bi bi-person-plus"></i> Tambah Pengguna</button>
</div>

@if (session('password_baru'))
    <div class="mb-6 rounded-xl border border-amber-200 bg-amber-50 p-4 text-sm text-amber-900">
        <p class="font-semibold"><i class="bi bi-key mr-1"></i>Kata sandi sementara untuk {{ session('password_baru.nama') }}</p>
        <p class="mt-1">Salin sekarang, kata sandi ini tidak akan ditampilkan lagi:
            <code class="rounded bg-white px-2 py-0.5 font-mono text-base font-bold">{{ session('password_baru.password') }}</code>
        </p>
    </div>
@endif

<div class="mb-6 grid grid-cols-2 gap-4 xl:grid-cols-4">
    @foreach ($kartu as [$label, $nilai, $ikon, $chip])
        <div class="flex items-center gap-4 rounded-xl bg-white p-5 shadow-sm">
            <div class="flex h-12 w-12 items-center justify-center rounded-lg text-2xl {{ $chip }}"><i class="bi {{ $ikon }}"></i></div>
            <div>
                <p class="text-2xl font-bold leading-none">{{ $nilai }}</p>
                <p class="mt-1 text-sm text-gray-500">{{ $label }}</p>
            </div>
        </div>
    @endforeach
</div>

<section class="overflow-hidden rounded-xl bg-white shadow-sm">
    <div class="flex flex-wrap items-center gap-3 border-b border-slate-100 p-4">
        <form method="GET" action="{{ route('pga.pengguna') }}" class="flex min-w-[260px] flex-1 flex-wrap items-center gap-2">
            @if (request('peran')) <input type="hidden" name="peran" value="{{ request('peran') }}"> @endif
            <div class="relative min-w-[200px] flex-1">
                <i class="bi bi-search pointer-events-none absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400"></i>
                <input type="search" name="q" value="{{ request('q') }}" placeholder="Cari nama, email, NIP, atau unit kerja"
                       class="{{ $input }} pl-10">
            </div>
            <select name="status" onchange="this.form.submit()" class="cursor-pointer rounded-xl border border-slate-200 bg-slate-50 px-3 py-2.5 text-sm font-medium outline-none">
                <option value="">Semua status</option>
                <option value="aktif" @selected(request('status') === 'aktif')>Aktif</option>
                <option value="nonaktif" @selected(request('status') === 'nonaktif')>Nonaktif</option>
            </select>
            @if ($adaFilter)
                <a href="{{ route('pga.pengguna') }}" class="rounded-xl px-3 py-2.5 text-sm font-semibold text-rose-600 hover:bg-rose-50"><i class="bi bi-x-circle"></i> Reset</a>
            @endif
        </form>

        <div class="flex gap-1 rounded-xl bg-slate-100 p-1 text-sm font-medium">
            <a href="{{ $urlPeran(null) }}" class="rounded-lg px-3 py-1.5 {{ ! request('peran') ? 'bg-white shadow-sm' : 'text-slate-600' }}">Semua peran</a>
            @foreach ($peranList as $kode => $label)
                <a href="{{ $urlPeran($kode) }}" class="rounded-lg px-3 py-1.5 {{ request('peran') === $kode ? 'bg-white shadow-sm' : 'text-slate-600' }}">{{ $label }}</a>
            @endforeach
        </div>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full min-w-[900px] text-left text-sm">
            <thead class="bg-slate-50 text-[11px] uppercase tracking-wider text-slate-500">
                <tr>
                    <th class="px-5 py-3 font-semibold">Pengguna</th>
                    <th class="px-3 py-3 font-semibold">NIP</th>
                    <th class="px-3 py-3 font-semibold">Unit kerja</th>
                    <th class="px-3 py-3 font-semibold">Atasan</th>
                    <th class="px-3 py-3 font-semibold">Peran</th>
                    <th class="px-3 py-3 font-semibold">Status</th>
                    <th class="px-5 py-3 text-right font-semibold">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse ($pengguna as $u)
                    @php
                        $saya  = $u->id === auth()->id();
                        $aktif = (bool) $u->is_active;
                        $inisial = \Illuminate\Support\Str::of($u->name)->explode(' ')->take(2)
                            ->map(fn ($s) => mb_strtoupper(mb_substr($s, 0, 1)))->implode('');
                        $row = [
                            'id' => $u->id, 'name' => $u->name, 'email' => $u->email, 'nip' => $u->nip,
                            'unit_kerja' => $u->unit_kerja, 'atasan_id' => $u->atasan_id, 'role' => $u->role,
                        ];
                    @endphp
                    <tr class="hover:bg-orange-50/40">
                        <td class="px-5 py-3">
                            <div class="flex items-center gap-3">
                                <div class="flex h-10 w-10 flex-none items-center justify-center rounded-full bg-slate-800 text-xs font-bold text-white">{{ $inisial }}</div>
                                <div class="min-w-0">
                                    <div class="font-semibold">{{ $u->name }}
                                        @if ($saya)<span class="ml-1 rounded bg-blue-50 px-1.5 py-0.5 text-[10px] font-bold text-blue-700">Anda</span>@endif
                                    </div>
                                    <div class="truncate text-xs text-slate-400">{{ $u->email }}</div>
                                </div>
                            </div>
                        </td>
                        <td class="px-3 py-3 font-mono text-xs text-slate-600">{{ $u->nip ?: '-' }}</td>
                        <td class="px-3 py-3">{{ $u->unit_kerja ?: '-' }}</td>
                        <td class="px-3 py-3">{{ $namaAtasan[$u->atasan_id] ?? '-' }}</td>
                        <td class="px-3 py-3">
                            <span class="rounded-full px-2.5 py-1 text-xs font-semibold {{ $warnaPeran[$u->role] ?? 'bg-slate-100 text-slate-700' }}">
                                {{ $peranList[$u->role] ?? $u->role }}
                            </span>
                        </td>
                        <td class="px-3 py-3">
                            <span class="inline-flex items-center gap-1.5 rounded-full border px-2.5 py-1 text-xs font-semibold {{ $aktif ? 'border-emerald-200 bg-emerald-50 text-emerald-700' : 'border-rose-200 bg-rose-50 text-rose-700' }}">
                                <span class="h-1.5 w-1.5 rounded-full {{ $aktif ? 'bg-emerald-500' : 'bg-rose-500' }}"></span>{{ $aktif ? 'Aktif' : 'Nonaktif' }}
                            </span>
                        </td>
                        <td class="px-5 py-3">
                            <div class="flex justify-end gap-1.5">
                                <button type="button" onclick="openEdit(this)" data-row="{{ json_encode($row) }}" title="Ubah data dan peran"
                                        class="inline-flex h-8 w-8 items-center justify-center rounded-lg border border-slate-200 bg-white text-slate-600 hover:border-brand hover:bg-orange-50">
                                    <i class="bi bi-pencil-square"></i>
                                </button>

                                <form method="POST" action="{{ route('pga.pengguna.reset', $u) }}"
                                      onsubmit="return confirm('Reset kata sandi {{ e($u->name) }}? Kata sandi lama tidak berlaku lagi.')">
                                    @csrf
                                    <button type="submit" title="Reset kata sandi"
                                            class="inline-flex h-8 w-8 items-center justify-center rounded-lg border border-slate-200 bg-white text-slate-600 hover:border-brand hover:bg-orange-50">
                                        <i class="bi bi-key"></i>
                                    </button>
                                </form>

                                <form method="POST" action="{{ route('pga.pengguna.status', $u) }}"
                                      onsubmit="return confirm('{{ $aktif ? 'Nonaktifkan' : 'Aktifkan' }} akun {{ e($u->name) }}?')">
                                    @csrf @method('PATCH')
                                    <button type="submit" @disabled($saya)
                                            title="{{ $saya ? 'Tidak bisa mengubah akun sendiri' : ($aktif ? 'Nonaktifkan akun' : 'Aktifkan akun') }}"
                                            class="inline-flex h-8 w-8 items-center justify-center rounded-lg border bg-white disabled:cursor-not-allowed disabled:opacity-40
                                                   {{ $aktif ? 'border-rose-100 text-rose-500 hover:bg-rose-50' : 'border-emerald-100 text-emerald-600 hover:bg-emerald-50' }}">
                                        <i class="bi {{ $aktif ? 'bi-person-x' : 'bi-person-check' }}"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="px-6 py-12 text-center text-gray-400">Tidak ada pengguna yang cocok.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="flex flex-wrap items-center justify-between gap-3 border-t border-slate-100 bg-slate-50/70 px-5 py-3 text-xs text-slate-500">
        <span>Menampilkan <b class="text-slate-700">{{ $pengguna->count() }}</b> dari <b class="text-slate-700">{{ $pengguna->total() }}</b> pengguna</span>
        @if ($pengguna->hasPages()) <div>{{ $pengguna->links() }}</div> @endif
    </div>
</section>

{{-- ================= MODAL TAMBAH / UBAH ================= --}}
<div id="modal-user" class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-900/50 p-4 backdrop-blur-sm">
    <div class="max-h-[92vh] w-full max-w-xl overflow-y-auto rounded-3xl bg-white p-6 shadow-2xl">
        <div class="mb-5 flex items-center justify-between">
            <h2 id="modal-judul" class="text-lg font-bold">Tambah Pengguna</h2>
            <button type="button" onclick="closeModal()" class="text-xl text-slate-400 hover:text-slate-700" aria-label="Tutup"><i class="bi bi-x-lg"></i></button>
        </div>

        @if ($errors->any())
            <div class="mb-4 rounded-xl bg-rose-50 px-4 py-3 text-sm text-rose-700">
                <ul class="list-disc pl-5">@foreach ($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
            </div>
        @endif

        <form id="form-user" method="POST" action="{{ route('pga.pengguna.store') }}" class="space-y-4">
            @csrf
            <input type="hidden" name="_method" id="f-method" value="POST" disabled>
            <input type="hidden" name="mode" id="f-mode" value="add">
            <input type="hidden" name="edit_id" id="f-edit-id" value="">

            <div>
                <label class="mb-1 block text-sm font-medium">Nama lengkap</label>
                <input name="name" required maxlength="120" class="{{ $input }}">
            </div>
            <div class="grid gap-4 sm:grid-cols-2">
                <div>
                    <label class="mb-1 block text-sm font-medium">Email</label>
                    <input type="email" name="email" required class="{{ $input }}">
                </div>
                <div>
                    <label class="mb-1 block text-sm font-medium">NIP</label>
                    <input name="nip" maxlength="30" class="{{ $input }}">
                    <p class="mt-1 text-[11px] text-slate-400">Wajib untuk Peminjam (dipakai untuk masuk).</p>
                </div>
            </div>
            <div class="grid gap-4 sm:grid-cols-2">
                <div>
                    <label class="mb-1 block text-sm font-medium">Unit kerja</label>
                    <input name="unit_kerja" maxlength="100" class="{{ $input }}">
                </div>
                <div>
                    <label class="mb-1 block text-sm font-medium">Atasan</label>
                    <select name="atasan_id" class="{{ $input }}">
                        <option value="">- Tidak ada -</option>
                        @foreach ($atasanList as $a)
                            <option value="{{ $a->id }}">{{ $a->name }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
            <div class="grid gap-4 sm:grid-cols-2">
                <div>
                    <label class="mb-1 block text-sm font-medium">Peran</label>
                    <select name="role" required class="{{ $input }}">
                        @foreach ($peranList as $kode => $label)
                            <option value="{{ $kode }}">{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="mb-1 block text-sm font-medium">Kata sandi</label>
                    <input type="text" name="password" minlength="8" autocomplete="off" class="{{ $input }}">
                    <p id="f-pw-hint" class="mt-1 text-[11px] text-slate-400">Kosongkan agar dibuat otomatis.</p>
                </div>
            </div>

            <div class="flex justify-end gap-2 pt-2">
                <button type="button" onclick="closeModal()" class="{{ $btnGaris }}">Batal</button>
                <button type="submit" class="{{ $btnUtama }}"><i class="bi bi-check-lg"></i> Simpan</button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
    const urlStore  = @json(route('pga.pengguna.store'));
    const urlUpdate = @json(route('pga.pengguna.update', '__ID__'));
    const modal = document.getElementById('modal-user');
    const form  = document.getElementById('form-user');

    function setMode(mode, id) {
        form.elements['mode'].value = mode;
        form.elements['edit_id'].value = id ?? '';
        const edit = mode === 'edit';
        form.action = edit ? urlUpdate.replace('__ID__', id) : urlStore;
        form.elements['_method'].value = 'PUT';
        form.elements['_method'].disabled = ! edit;
        document.getElementById('modal-judul').textContent = edit ? 'Ubah Pengguna' : 'Tambah Pengguna';
        document.getElementById('f-pw-hint').textContent = edit
            ? 'Kosongkan jika tidak ingin mengganti kata sandi.'
            : 'Kosongkan agar dibuat otomatis.';
    }
    function fill(d) {
        ['name', 'email', 'nip', 'unit_kerja', 'atasan_id', 'role'].forEach(n => form.elements[n].value = d[n] ?? '');
        form.elements['password'].value = '';
    }
    function show() { modal.classList.remove('hidden'); modal.classList.add('flex'); }
    function closeModal() { modal.classList.add('hidden'); modal.classList.remove('flex'); }

    function openAdd() {
        setMode('add');
        fill({ role: 'karyawan' });
        show();
    }
    function openEdit(btn) {
        const d = JSON.parse(btn.dataset.row);
        setMode('edit', d.id);
        fill(d);
        show();
    }
    document.addEventListener('keydown', e => { if (e.key === 'Escape') closeModal(); });

    @if ($errors->any() || old('mode'))
        setMode(@json(old('mode', 'add')), @json(old('edit_id')));
        fill({
            name: @json(old('name')), email: @json(old('email')), nip: @json(old('nip')),
            unit_kerja: @json(old('unit_kerja')), atasan_id: @json(old('atasan_id')),
            role: @json(old('role', 'karyawan')),
        });
        show();
    @endif
</script>
@endpush