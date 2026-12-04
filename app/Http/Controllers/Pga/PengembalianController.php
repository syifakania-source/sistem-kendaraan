<?php

namespace App\Http\Controllers\Pga;

use App\Http\Controllers\Controller;
use App\Models\Peminjaman;
use App\Support\KendaraanExcel;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use InvalidArgumentException;
use Throwable;

class PengembalianController extends Controller
{
    public function index(Request $request)
    {
        $q      = trim((string) $request->query('q'));
        $filter = $request->query('jadwal');
        $filter = in_array($filter, ['terlambat', 'jatuh_tempo', 'sesuai_jadwal'], true) ? $filter : null;

        // Semua yang di-ACC dan belum dikembalikan (query yang sama dengan dashboard).
        // Urut waktu_kembali: Terlambat paling atas, lalu hari ini, lalu yang masih lama.
        $semua = Peminjaman::belumDikembalikan()->orderBy('waktu_kembali')->get();

        $hitung = [
            'semua'         => $semua->count(),
            'terlambat'     => $semua->where('status_jadwal', 'terlambat')->count(),
            'jatuh_tempo'   => $semua->where('status_jadwal', 'jatuh_tempo')->count(),
            'sesuai_jadwal' => $semua->where('status_jadwal', 'sesuai_jadwal')->count(),
        ];

        $aktif = $semua
            ->when($q !== '', function ($c) use ($q) {
                $kata = Str::lower($q);

                return $c->filter(fn ($p) => Str::contains(
                    Str::lower(implode(' ', [$p->kode, $p->nama, $p->nip, $p->kendaraan, $p->lokasi])),
                    $kata
                ));
            })
            ->when($filter, fn ($c) => $c->where('status_jadwal', $filter))
            ->values();

        return view('pga.pengembalian', [
            'aktif'             => $aktif,
            'hitung'            => $hitung,
            'filter'            => $filter,
            'totalBelumKembali' => $hitung['semua'],
            'riwayat'           => Peminjaman::where('status', 'selesai')->latest('dikembalikan_at')->take(10)->get(),
            'totalSelesai'      => Peminjaman::where('status', 'selesai')->count(),
            'q'                 => $q,
        ]);
    }

    public function store(Request $request, Peminjaman $peminjaman)
    {
        $data = $request->validate([
            'dikembalikan_at' => [
                'required', 'date',
                'after_or_equal:' . $peminjaman->waktu_berangkat->format('Y-m-d H:i:s'),
                'before_or_equal:' . now()->addMinutes(5)->format('Y-m-d H:i:s'),
            ],
            'catatan_kondisi' => ['nullable', 'string', 'max:500'],
        ], [
            'dikembalikan_at.after_or_equal'  => 'Waktu kembali tidak boleh lebih awal dari waktu berangkat.',
            'dikembalikan_at.before_or_equal' => 'Waktu kembali tidak boleh di masa depan.',
        ]);

        try {
            DB::transaction(function () use ($peminjaman, $data) {
                $p = Peminjaman::lockForUpdate()->findOrFail($peminjaman->id);

                if ($p->status !== 'disetujui') {
                    throw new InvalidArgumentException('Peminjaman ini sudah dikembalikan atau belum disetujui.');
                }

                $p->update([
                    'status'                    => 'selesai',
                    'dikembalikan_at'           => Carbon::parse($data['dikembalikan_at']),
                    'catatan_kondisi'           => $data['catatan_kondisi'] ?? null,
                    'dikembalikan_dicatat_oleh' => Auth::id(),
                ]);

                // Kembalikan ketersediaan kendaraan (unit yang sedang perawatan tidak diubah)
                if ($p->kendaraan_kode) {
                    $k = KendaraanExcel::cariByKode($p->kendaraan_kode);
                    if ($k && in_array($k['status'], ['dipinjam', 'terlambat'], true)) {
                        KendaraanExcel::setStatus($p->kendaraan_kode, 'tersedia');
                    }
                }
            });
        } catch (InvalidArgumentException $e) {
            return back()->with('error', $e->getMessage());
        } catch (Throwable $e) {
            report($e);

            return back()->withInput()->with('error', 'Gagal mencatat pengembalian. Jika file Excel kendaraan sedang dibuka, tutup dulu lalu coba lagi.');
        }

        return back()->with('success', "Pengembalian {$peminjaman->kode} dicatat. Kendaraan kembali berstatus Tersedia.");
    }
}