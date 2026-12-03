<?php

namespace App\Http\Controllers\Peminjam;

use App\Http\Controllers\Controller;
use App\Models\Peminjaman;
use Illuminate\Http\Request;

class PengajuanController extends Controller
{
    public function create(Request $request)
    {
        // Riwayat milik user ini, dikirim lewat session "sekali pakai"
        // agar view yang sudah ada tetap bisa membacanya apa adanya.
        $riwayat = Peminjaman::where('user_id', $request->user()->id)
            ->latest()
            ->get()
            ->map(fn (Peminjaman $p) => $p->toRiwayat())
            ->all();

        session()->now('pengajuan_saya', $riwayat);

        return view('karyawan.peminjaman-create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'jenis'            => 'required|in:kendaraan,driver,keduanya',
            'nama'             => 'required|string|max:120',
            'nip'              => 'required|string|max:30',
            'unit_kerja'       => 'required|string|max:100',
            'telepon'          => 'required|string|max:30',
            'email'            => 'required|email|max:120',
            'waktu_berangkat'  => 'required|date',
            'waktu_kembali'    => 'required|date|after:waktu_berangkat',
            'kendaraan'        => 'required_if:jenis,kendaraan,keduanya|nullable|string|max:120',
            'driver'           => 'required_if:jenis,driver,keduanya|nullable|string|max:120',
            'lokasi'           => 'required|string|max:150',
            'keperluan'        => 'required|string|max:500',
            'persetujuan_data' => 'accepted',
        ]);

        unset($data['persetujuan_data']);

        // Bersihkan field yang tidak relevan dengan jenis pengajuan
        if ($data['jenis'] === 'driver')    { $data['kendaraan'] = null; }
        if ($data['jenis'] === 'kendaraan') { $data['driver'] = null; }

        $bentrok = Peminjaman::bentrok(
            $data['kendaraan'] ?? null,
            $data['driver'] ?? null,
            $data['waktu_berangkat'],
            $data['waktu_kembali']
        )->exists();

        if ($bentrok) {
            return back()->withInput()->withErrors([
                'waktu_berangkat' => 'Kendaraan atau driver tersebut sudah dipesan pada jadwal itu. Pilih jadwal atau unit lain.',
            ]);
        }

        Peminjaman::create($data + [
            'user_id' => $request->user()->id,
            'status'  => 'menunggu',
        ]);

        return redirect()
            ->route('karyawan.peminjaman.create')
            ->with('tab', 'list')
            ->with('success', 'Pengajuan peminjaman berhasil dikirim dan langsung masuk ke antrean Admin PGA.');
    }
}