<?php

namespace App\Support;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class ArmadaStats
{
    /**
     * Satu sumber angka armada, dipakai landing page dan dashboard PGA
     * supaya jumlahnya selalu sama.
     */
    public static function ringkasan(): array
    {
        $total = $tersedia = $dipinjam = $perawatan = null;

        try {
            // Sesuaikan nama tabel & nilai kolom status dengan database Anda
            if (Schema::hasTable('kendaraan')) {
                $total     = DB::table('kendaraan')->count();
                $tersedia  = DB::table('kendaraan')->where('status', 'tersedia')->count();
                $dipinjam  = DB::table('kendaraan')->where('status', 'dipinjam')->count();
                $perawatan = DB::table('kendaraan')->where('status', 'perawatan')->count();
            }
        } catch (\Throwable $e) {
            // abaikan, pakai data cadangan di bawah
        }

        // Data cadangan bila tabel belum ada / kosong
        if (! $total) {
            [$total, $tersedia, $dipinjam, $perawatan] = [128, 94, 21, 13];
        }

        return [
            ['value' => $total,     'label' => 'Total kendaraan'],
            ['value' => $tersedia,  'label' => 'Kendaraan tersedia'],
            ['value' => $dipinjam,  'label' => 'Sedang dipinjam'],
            ['value' => $perawatan, 'label' => 'Dalam perawatan'],
        ];
    }
}