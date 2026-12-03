<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Pga\KendaraanController;
use App\Support\ArmadaStats;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

// Halaman awal (landing page untuk tamu, dashboard sesuai role untuk yang sudah login)
Route::get('/', fn () => Auth::check()
    ? redirect()->route('beranda')
    : view('landing', ['stats' => ArmadaStats::ringkasan()]))->name('landing');

// ---------- Tamu ----------
Route::middleware('guest')->group(function () {
    // Atasan & PGA
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.process');

    // Peminjam (tujuan QR Code): Cukup NIP
    Route::get('/masuk', [AuthController::class, 'showMasuk'])->name('masuk');
    Route::post('/masuk', [AuthController::class, 'masuk'])->name('masuk.process');

    // Pendaftaran akun pegawai (peran otomatis: karyawan)
    Route::get('/daftar', [RegisterController::class, 'show'])->name('register');
    Route::post('/daftar', [RegisterController::class, 'store'])->name('register.process');
});

// ---------- Sudah login ----------
Route::middleware('auth')->group(function () {

    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // Pintu masuk umum: lempar ke dashboard sesuai role
    Route::get('/beranda', function () {
        /** @var \App\Models\User $user */
        $user = Auth::user();

        return redirect()->route($user->dashboardRoute());
    })->name('beranda');

    // =====================================================
    // KARYAWAN (Peminjam)
    // =====================================================
    Route::middleware('role:karyawan')
        ->prefix('karyawan')->name('karyawan.')->group(function () {

            Route::get('/dashboard', fn () => view('karyawan.dashboard'))->name('dashboard');

            Route::get('/peminjaman', fn () => view('karyawan.peminjaman-create'))
                ->name('peminjaman');

            Route::get('/peminjaman/ajukan', fn () => view('karyawan.peminjaman-create'))
                ->name('peminjaman.create');

            Route::post('/peminjaman/ajukan', function (Request $request) {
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

                // TODO: simpan pengajuan ke database & cek bentrok jadwal

                $jenisInfo = match ($data['jenis']) {
                    'driver'   => ['icon' => 'bi-person-badge',   'label' => 'Driver saja'],
                    'keduanya' => ['icon' => 'bi-car-front-fill', 'label' => 'Kendaraan dan driver'],
                    default    => ['icon' => 'bi-car-front',      'label' => 'Kendaraan saja'],
                };

                $unitLabel = $data['jenis'] === 'driver'
                    ? 'Kendaraan operasional'
                    : ($data['kendaraan'] ?? '-');

                $driverLabel = $data['jenis'] === 'kendaraan'
                    ? 'Tanpa driver'
                    : 'Driver: ' . ($data['driver'] ?? '-');

                $tglBerangkat = Carbon::parse($data['waktu_berangkat'])->locale('id');
                $tglKembali   = Carbon::parse($data['waktu_kembali'])->locale('id');

                $riwayatSession = session('pengajuan_saya', []);
                array_unshift($riwayatSession, [
                    'kode'        => 'PMJ-' . now()->format('Y') . '-' . random_int(1050, 9999),
                    'jenis_icon'  => $jenisInfo['icon'],
                    'jenis_label' => $jenisInfo['label'],
                    'pemohon'     => $data['nama'],
                    'nip_pemohon' => $data['nip'],
                    'divisi'      => 'Divisi ' . $data['unit_kerja'],
                    'unit'        => $unitLabel,
                    'driver'      => $driverLabel,
                    'berangkat'   => $tglBerangkat->translatedFormat('d M Y • H:i'),
                    'kembali'     => 'Kembali ' . $tglKembali->translatedFormat('d M Y • H:i'),
                    'tujuan'      => $data['lokasi'],
                    'keperluan'   => $data['keperluan'],
                    'status'      => 'Menunggu Atasan',
                    'kategori'    => 'menunggu',
                    'dot'         => 'bg-amber-500',
                    'warna'       => 'bg-amber-50 text-amber-800 border-amber-200',
                ]);
                session(['pengajuan_saya' => $riwayatSession]);

                return redirect()
                    ->route('karyawan.peminjaman.create')
                    ->with('tab', 'list')
                    ->with('success', 'Pengajuan peminjaman berhasil dikirim dan masuk ke Daftar & Persetujuan.');
            })->name('peminjaman.store');

            Route::get('/pengembalian', fn () => view('karyawan.pengembalian'))
                ->name('pengembalian');

            Route::post('/pengembalian', function (Request $request) {
                $data = $request->validate([
                    'peminjaman'      => 'required|string|max:60',
                    'tanggal_kembali' => 'required|date',
                    'kondisi'         => 'required|in:baik,lecet,rusak',
                    'catatan'         => 'nullable|string|max:255',
                ]);

                // TODO: simpan ke Database

                $labelKondisi = match ($data['kondisi']) {
                    'lecet' => 'Lecet Ringan',
                    'rusak' => 'Perlu Perbaikan',
                    default => 'Baik',
                };

                $warnaKondisi = match ($data['kondisi']) {
                    'lecet' => 'bg-amber-50 text-amber-800 border-amber-200',
                    'rusak' => 'bg-rose-50 text-rose-700 border-rose-200',
                    default => 'bg-emerald-50 text-emerald-700 border-emerald-200',
                };

                $kembaliSession = session('pengembalian_saya', []);
                array_unshift($kembaliSession, [
                    'kode'    => $data['peminjaman'],
                    'unit'    => 'Unit terdaftar pada ' . $data['peminjaman'],
                    'kondisi' => $labelKondisi,
                    'warna'   => $warnaKondisi,
                    'waktu'   => Carbon::parse($data['tanggal_kembali'])->locale('id')->translatedFormat('d M Y, H:i'),
                    'catatan' => $data['catatan'] ?? '',
                ]);
                session(['pengembalian_saya' => $kembaliSession]);

                return redirect()->route('karyawan.pengembalian')
                    ->with('success', 'Pengembalian berhasil diajukan.');
            })->name('pengembalian.store');
        });

    // =====================================================
    // ATASAN (Approval tahap 1 / TTD digital)
    // =====================================================
    Route::middleware('role:atasan')
        ->prefix('atasan')->name('atasan.')->group(function () {

            Route::get('/dashboard', fn () => view('atasan.dashboard'))->name('dashboard');

            Route::get('/persetujuan', fn () => view('placeholder', ['title' => 'Persetujuan Tahap 1']))
                ->name('persetujuan');

            Route::get('/riwayat', fn () => view('placeholder', ['title' => 'Riwayat Persetujuan']))
                ->name('riwayat');

            Route::get('/tanda-tangan', fn () => view('placeholder', ['title' => 'Tanda Tangan Digital']))
                ->name('ttd');
        });

    // =====================================================
    // PGA (Approval tahap 2, alokasi unit & driver, monitoring)
    // =====================================================
    Route::middleware('role:pga')
        ->prefix('pga')->name('pga.')->group(function () {

            Route::get('/dashboard', fn () => view('pga.dashboard', [
                'stats' => ArmadaStats::ringkasan(),
            ]))->name('dashboard');

            Route::get('/persetujuan', fn () => view('placeholder', ['title' => 'Persetujuan Tahap 2']))
                ->name('persetujuan');

            // ----- Kendaraan & pemantauan armada (data dari Excel) -----
            Route::get('/kendaraan', [KendaraanController::class, 'index'])->name('kendaraan');
            Route::get('/monitoring', [KendaraanController::class, 'index'])->name('monitoring');
            Route::get('/kendaraan/download', [KendaraanController::class, 'download'])->name('kendaraan.download');
            Route::post('/kendaraan', [KendaraanController::class, 'store'])->name('kendaraan.store');
            Route::post('/kendaraan/import', [KendaraanController::class, 'import'])->name('kendaraan.import');
            Route::put('/kendaraan/{kode}', [KendaraanController::class, 'update'])
                ->name('kendaraan.update')->where('kode', '[A-Za-z0-9_\-]+');
            Route::patch('/kendaraan/{kode}/status', [KendaraanController::class, 'status'])
                ->name('kendaraan.status')->where('kode', '[A-Za-z0-9_\-]+');
            Route::delete('/kendaraan/{kode}', [KendaraanController::class, 'destroy'])
                ->name('kendaraan.destroy')->where('kode', '[A-Za-z0-9_\-]+');

            Route::get('/driver', fn () => view('placeholder', ['title' => 'Data Driver']))
                ->name('driver');

            Route::get('/laporan', fn () => view('placeholder', ['title' => 'Laporan']))
                ->name('laporan');
        });
});