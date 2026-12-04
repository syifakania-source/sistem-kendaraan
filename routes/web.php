<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Peminjam\PengajuanController;
use App\Http\Controllers\Pga\KendaraanController;
use App\Http\Controllers\Pga\PeminjamanController;
use App\Http\Controllers\Pga\PengembalianController;
use App\Http\Controllers\Pga\PenggunaController;
use App\Http\Controllers\ProfilController;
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

    // Profil sendiri (nama, email, foto) - berlaku untuk semua peran
    Route::put('/profil', [ProfilController::class, 'update'])->name('profil.update');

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

            // Form + daftar pengajuan (data dari database)
            Route::get('/peminjaman', [PengajuanController::class, 'create'])->name('peminjaman');
            Route::get('/peminjaman/ajukan', [PengajuanController::class, 'create'])->name('peminjaman.create');
            Route::post('/peminjaman/ajukan', [PengajuanController::class, 'store'])->name('peminjaman.store');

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
    // PGA (Approval, kendaraan, pengembalian, administrasi)
    // =====================================================
    Route::middleware('role:pga')
        ->prefix('pga')->name('pga.')->group(function () {

            Route::get('/dashboard', fn () => view('pga.dashboard', [
                'stats' => ArmadaStats::ringkasan(),
            ]))->name('dashboard');

            // ----- Peminjaman & Persetujuan -----
            Route::get('/persetujuan', fn () => redirect()->route('pga.peminjaman.index'))->name('persetujuan');

            Route::get('/peminjaman', [PeminjamanController::class, 'index'])->name('peminjaman.index');
            Route::get('/peminjaman/{peminjaman}', [PeminjamanController::class, 'show'])->name('peminjaman.show');
            Route::post('/peminjaman/{peminjaman}/setujui', [PeminjamanController::class, 'setujui'])->name('peminjaman.setujui');
            Route::post('/peminjaman/{peminjaman}/tolak', [PeminjamanController::class, 'tolak'])->name('peminjaman.tolak');

            // ----- Kendaraan (data dari Excel) -----
            Route::get('/kendaraan', [KendaraanController::class, 'index'])->name('kendaraan');
            Route::get('/kendaraan/download', [KendaraanController::class, 'download'])->name('kendaraan.download');
            Route::post('/kendaraan', [KendaraanController::class, 'store'])->name('kendaraan.store');
            Route::post('/kendaraan/import', [KendaraanController::class, 'import'])->name('kendaraan.import');
            Route::put('/kendaraan/{kode}', [KendaraanController::class, 'update'])
                ->name('kendaraan.update')->where('kode', '[A-Za-z0-9_\-]+');
            Route::patch('/kendaraan/{kode}/status', [KendaraanController::class, 'status'])
                ->name('kendaraan.status')->where('kode', '[A-Za-z0-9_\-]+');
            Route::delete('/kendaraan/{kode}', [KendaraanController::class, 'destroy'])
                ->name('kendaraan.destroy')->where('kode', '[A-Za-z0-9_\-]+');

            // ----- Pengembalian (konfirmasi kendaraan kembali) -----
            Route::get('/pengembalian', [PengembalianController::class, 'index'])->name('pengembalian');
            Route::post('/pengembalian/{peminjaman}', [PengembalianController::class, 'store'])->name('pengembalian.store');

            Route::get('/laporan', fn () => view('placeholder', ['title' => 'Laporan']))
                ->name('laporan');

            // ----- Administrasi: Pengguna & Peran -----
            Route::get('/pengguna', [PenggunaController::class, 'index'])->name('pengguna');
            Route::post('/pengguna', [PenggunaController::class, 'store'])->name('pengguna.store');
            Route::put('/pengguna/{user}', [PenggunaController::class, 'update'])->name('pengguna.update');
            Route::patch('/pengguna/{user}/status', [PenggunaController::class, 'status'])->name('pengguna.status');
            Route::post('/pengguna/{user}/reset-password', [PenggunaController::class, 'resetPassword'])->name('pengguna.reset');
        });
});