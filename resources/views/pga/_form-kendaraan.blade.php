@php
    $isAdd = $prefix === 'add';
    $in = 'w-full rounded-lg border border-slate-800 px-3 py-2.5 text-sm outline-none focus:border-[#E08A2E] focus:ring-4 focus:ring-[#F0A862]/30';
@endphp
<div class="grid gap-4 sm:grid-cols-2">
    <div class="sm:col-span-2">
        <label class="mb-1.5 block text-sm font-semibold">Nama kendaraan</label>
        <input name="nama_kendaraan" value="{{ $isAdd ? old('nama_kendaraan') : '' }}" placeholder="Toyota Avanza" required class="{{ $in }}">
    </div>
    <div>
        <label class="mb-1.5 block text-sm font-semibold">Plat nomor</label>
        <input name="plat_nomor" value="{{ $isAdd ? old('plat_nomor') : '' }}" placeholder="DA 1234 AB" required class="{{ $in }}">
    </div>
    <div>
        <label class="mb-1.5 block text-sm font-semibold">Kapasitas (kursi)</label>
        <input name="kapasitas" type="number" min="1" max="60" value="{{ $isAdd ? old('kapasitas', 4) : '' }}" required class="{{ $in }}">
    </div>
    <div>
        <label class="mb-1.5 block text-sm font-semibold">Jenis BBM</label>
        <select name="jenis_bbm" class="{{ $in }}">
            @foreach ($bbm as $b)
                <option value="{{ $b }}" {{ $isAdd && old('jenis_bbm', 'Bensin') === $b ? 'selected' : '' }}>{{ $b }}</option>
            @endforeach
        </select>
    </div>
    <div>
        <label class="mb-1.5 block text-sm font-semibold">Status</label>
        <select name="status" class="{{ $in }}">
            @foreach ($status as $kode => $label)
                <option value="{{ $kode }}" {{ $isAdd && old('status', 'tersedia') === $kode ? 'selected' : '' }}>{{ $label }}</option>
            @endforeach
        </select>
    </div>
    <div class="sm:col-span-2">
        <label class="mb-1.5 block text-sm font-semibold">Keterangan</label>
        <input name="keterangan" value="{{ $isAdd ? old('keterangan') : '' }}" placeholder="Opsional" class="{{ $in }}">
    </div>
</div>