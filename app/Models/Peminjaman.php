<?php

namespace App\Models;

use Carbon\CarbonInterface;
use Illuminate\Database\Eloquent\Model;

class Peminjaman extends Model
{
    protected $table = 'peminjamen';

    protected $guarded = [];

    protected $casts = [
        'waktu_berangkat' => 'datetime',
        'waktu_kembali'   => 'datetime',
        'diproses_at'     => 'datetime',
        'dikembalikan_at' => 'datetime',
    ];

    public function user()    { return $this->belongsTo(User::class, 'user_id'); }
    public function pemroses() { return $this->belongsTo(User::class, 'diproses_oleh'); }

    public function scopeMenunggu($q)  { return $q->where('status', 'menunggu'); }
    public function scopeDisetujui($q) { return $q->where('status', 'disetujui'); }

    /**
     * SUMBER TUNGGAL "belum dikembalikan": sudah di-ACC PGA dan belum
     * dikonfirmasi kembali. Langsung masuk daftar Pengembalian begitu di-ACC.
     * Dipakai oleh dashboard, badge, dan halaman Pengembalian.
     */
    public function scopeBelumDikembalikan($q)
    {
        return $q->disetujui()->whereNull('dikembalikan_at');
    }

    // Kode tampilan, mis. PMJ-2026-0007
    public function getKodeAttribute(): string
    {
        return 'PMJ-' . $this->created_at->format('Y') . '-' . str_pad($this->id, 4, '0', STR_PAD_LEFT);
    }

    /** terlambat | jatuh_tempo | sesuai_jadwal (dibaca dari waktu_kembali vs sekarang) */
    public function getStatusJadwalAttribute(): string
    {
        if ($this->waktu_kembali->isPast()) {
            return 'terlambat';
        }

        return $this->waktu_kembali->isToday() ? 'jatuh_tempo' : 'sesuai_jadwal';
    }

    public function getSudahBerangkatAttribute(): bool
    {
        return $this->waktu_berangkat->lte(now());
    }

    /** Label, warna, dan keterangan selisih waktu untuk tampilan. */
    public function getJadwalMetaAttribute(): array
    {
        $selisih = $this->waktu_kembali->copy()->locale('id')->diffForHumans([
            'parts'  => 2,
            'join'   => ' ',
            'syntax' => CarbonInterface::DIFF_ABSOLUTE,
        ]);

        return match ($this->status_jadwal) {
            'terlambat'   => ['label' => 'Terlambat',            'keterangan' => "Lewat {$selisih}", 'warna' => 'bg-red-100 text-red-700',         'icon' => 'bi-exclamation-triangle-fill'],
            'jatuh_tempo' => ['label' => 'Jatuh tempo hari ini', 'keterangan' => "Sisa {$selisih}",  'warna' => 'bg-amber-100 text-amber-700',     'icon' => 'bi-alarm-fill'],
            default       => ['label' => 'Sesuai jadwal',        'keterangan' => "Sisa {$selisih}",  'warna' => 'bg-emerald-100 text-emerald-700', 'icon' => 'bi-check-circle-fill'],
        };
    }

    /**
     * Bentrok = kendaraan ATAU driver yang sama sudah disetujui
     * pada rentang waktu yang beririsan.
     */
    public function scopeBentrok($q, ?string $kendaraan, ?string $driver, $mulai, $selesai, $exceptId = null)
    {
        if (! $kendaraan && ! $driver) {
            return $q->whereRaw('1 = 0');
        }

        return $q->disetujui()
            ->where('waktu_berangkat', '<', $selesai)
            ->where('waktu_kembali', '>', $mulai)
            ->when($exceptId, fn ($q) => $q->where('id', '!=', $exceptId))
            ->where(function ($q) use ($kendaraan, $driver) {
                if ($kendaraan) {
                    $q->orWhere('kendaraan', $kendaraan);
                }
                if ($driver) {
                    $q->orWhere('driver', $driver);
                }
            });
    }

    public function adaBentrok(): bool
    {
        return static::bentrok(
            $this->jenis !== 'driver' ? $this->kendaraan : null,
            $this->jenis !== 'kendaraan' ? $this->driver : null,
            $this->waktu_berangkat,
            $this->waktu_kembali,
            $this->id
        )->exists();
    }

    /**
     * Bentuk array yang sama dengan data session 'pengajuan_saya' sebelumnya,
     * supaya view karyawan.peminjaman-create tidak perlu diubah.
     */
    public function toRiwayat(): array
    {
        $jenis = match ($this->jenis) {
            'driver'   => ['icon' => 'bi-person-badge',   'label' => 'Driver saja'],
            'keduanya' => ['icon' => 'bi-car-front-fill', 'label' => 'Kendaraan dan driver'],
            default    => ['icon' => 'bi-car-front',      'label' => 'Kendaraan saja'],
        };

        $status = match ($this->status) {
            'disetujui' => ['label' => 'Disetujui PGA', 'kategori' => 'disetujui', 'dot' => 'bg-emerald-500', 'warna' => 'bg-emerald-50 text-emerald-700 border-emerald-200'],
            'ditolak'   => ['label' => 'Ditolak PGA',   'kategori' => 'ditolak',   'dot' => 'bg-rose-500',    'warna' => 'bg-rose-50 text-rose-700 border-rose-200'],
            'selesai'   => ['label' => 'Dikembalikan',  'kategori' => 'selesai',   'dot' => 'bg-sky-500',     'warna' => 'bg-sky-50 text-sky-700 border-sky-200'],
            default     => ['label' => 'Menunggu PGA',  'kategori' => 'menunggu',  'dot' => 'bg-amber-500',   'warna' => 'bg-amber-50 text-amber-800 border-amber-200'],
        };

        return [
            'kode'        => $this->kode,
            'jenis_icon'  => $jenis['icon'],
            'jenis_label' => $jenis['label'],
            'pemohon'     => $this->nama,
            'nip_pemohon' => $this->nip,
            'divisi'      => 'Divisi ' . $this->unit_kerja,
            'unit'        => $this->jenis === 'driver' ? 'Kendaraan operasional' : ($this->kendaraan ?? '-'),
            'driver'      => $this->jenis === 'kendaraan' ? 'Tanpa driver' : 'Driver: ' . ($this->driver ?? '-'),
            'berangkat'   => $this->waktu_berangkat->copy()->locale('id')->translatedFormat('d M Y • H:i'),
            'kembali'     => 'Kembali ' . $this->waktu_kembali->copy()->locale('id')->translatedFormat('d M Y • H:i'),
            'tujuan'      => $this->lokasi,
            'keperluan'   => $this->keperluan,
            'status'      => $status['label'],
            'kategori'    => $status['kategori'],
            'dot'         => $status['dot'],
            'warna'       => $status['warna'],
            'catatan'     => $this->catatan_pga,
        ];
    }
}