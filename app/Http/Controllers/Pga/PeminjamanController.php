<?php

namespace App\Http\Controllers\Pga;

use App\Http\Controllers\Controller;
use App\Models\Peminjaman;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PeminjamanController extends Controller
{
    public function index(Request $request)
    {
        $status = $request->query('status', 'menunggu');

        $peminjamans = Peminjaman::query()
            ->when($status !== 'semua', fn ($q) => $q->where('status', $status))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        $hitung = Peminjaman::selectRaw('status, count(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');

        return view('pga.peminjaman.index', compact('peminjamans', 'status', 'hitung'));
    }

    public function show(Peminjaman $peminjaman)
    {
        $peminjaman->load('pemroses');

        return view('pga.peminjaman.show', compact('peminjaman'));
    }

    public function setujui(Request $request, Peminjaman $peminjaman)
    {
        $request->validate(['catatan_pga' => 'nullable|string|max:500']);

        return DB::transaction(function () use ($request, $peminjaman) {
            $p = Peminjaman::lockForUpdate()->findOrFail($peminjaman->id);

            if ($p->status !== 'menunggu') {
                return back()->with('error', 'Pengajuan ini sudah diproses.');
            }

            if ($p->adaBentrok()) {
                return back()->with('error', 'Kendaraan atau driver bentrok dengan peminjaman lain yang sudah disetujui.');
            }

            $p->update([
                'status'        => 'disetujui',
                'catatan_pga'   => $request->catatan_pga,
                'diproses_oleh' => $request->user()->id,
                'diproses_at'   => now(),
            ]);

            return redirect()->route('pga.peminjaman.index')
                ->with('success', "Pengajuan {$p->kode} disetujui.");
        });
    }

    public function tolak(Request $request, Peminjaman $peminjaman)
    {
        $request->validate(['catatan_pga' => 'required|string|max:500']);

        if ($peminjaman->status !== 'menunggu') {
            return back()->with('error', 'Pengajuan ini sudah diproses.');
        }

        $peminjaman->update([
            'status'        => 'ditolak',
            'catatan_pga'   => $request->catatan_pga,
            'diproses_oleh' => $request->user()->id,
            'diproses_at'   => now(),
        ]);

        return redirect()->route('pga.peminjaman.index')
            ->with('success', "Pengajuan {$peminjaman->kode} ditolak.");
    }
}