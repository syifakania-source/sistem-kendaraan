<?php

namespace App\Http\Controllers\Pga;

use App\Http\Controllers\Controller;
use App\Support\KendaraanExcel;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use InvalidArgumentException;
use Throwable;

class KendaraanController extends Controller
{
    public function index(Request $request)
    {
        $semua  = KendaraanExcel::all();
        $q      = mb_strtolower(trim((string) $request->query('q')));
        $filter = (string) $request->query('status');

        $daftar = array_values(array_filter($semua, function ($r) use ($q, $filter) {
            if ($filter !== '' && $r['status'] !== $filter) {
                return false;
            }
            if ($q === '') {
                return true;
            }

            return str_contains(
                mb_strtolower(implode(' ', [$r['kode_unit'], $r['nama_kendaraan'], $r['plat_nomor'], $r['keterangan']])),
                $q
            );
        }));

        return view('pga.kendaraan', [
            'daftar'  => $daftar,
            'stats'   => KendaraanExcel::stats($semua),
            'status'  => KendaraanExcel::STATUS,
            'bbm'     => KendaraanExcel::BBM,
        ]);
    }

    public function store(Request $request)
    {
        $request->merge(['plat_nomor' => KendaraanExcel::normalizePlat((string) $request->plat_nomor)]);
        $data = $request->validate($this->rules());

        try {
            $row = KendaraanExcel::add($data);
        } catch (Throwable $e) {
            return $this->gagal($e);
        }

        return back()->with('success', "Kendaraan {$row['nama_kendaraan']} ({$row['plat_nomor']}) ditambahkan ke Excel.");
    }

    public function update(Request $request, string $kode)
    {
        $request->merge(['plat_nomor' => KendaraanExcel::normalizePlat((string) $request->plat_nomor)]);
        $data = $request->validate($this->rules($kode));

        try {
            $row = KendaraanExcel::update($kode, $data);
        } catch (Throwable $e) {
            return $this->gagal($e);
        }

        return back()->with('success', "Data {$row['kode_unit']} diperbarui di Excel.");
    }

    public function status(Request $request, string $kode)
    {
        $data = $request->validate(['status' => ['required', Rule::in(array_keys(KendaraanExcel::STATUS))]]);

        try {
            KendaraanExcel::setStatus($kode, $data['status']);
        } catch (Throwable $e) {
            return $this->gagal($e);
        }

        return back()->with('success', "Status {$kode} diubah menjadi " . KendaraanExcel::STATUS[$data['status']] . '.');
    }

    public function destroy(string $kode)
    {
        try {
            $row = KendaraanExcel::delete($kode);
        } catch (Throwable $e) {
            return $this->gagal($e);
        }

        return back()->with('success', "Kendaraan {$row['plat_nomor']} dihapus dari Excel.");
    }

    public function import(Request $request)
    {
        $request->validateWithBag('import', [
            'file' => ['required', 'file', 'mimes:xlsx', 'max:2048'],
            'mode' => ['required', Rule::in(['tambah', 'ganti'])],
        ], [
            'file.required' => 'Pilih file .xlsx terlebih dahulu.',
            'file.mimes'    => 'File harus berformat .xlsx.',
            'file.max'      => 'Ukuran file maksimal 2 MB.',
        ]);

        try {
            $hasil = KendaraanExcel::import($request->file('file')->getRealPath(), $request->mode);
        } catch (Throwable $e) {
            return $this->gagal($e);
        }

        return back()
            ->with('success', "Import selesai: {$hasil['added']} kendaraan " . ($request->mode === 'ganti' ? 'menggantikan data lama.' : 'ditambahkan.'))
            ->with('import_report', $hasil['skipped']);
    }

    public function download()
    {
        KendaraanExcel::ensureExists();

        return response()->download(KendaraanExcel::path(), KendaraanExcel::FILE);
    }

    private function rules(?string $ignoreKode = null): array
    {
        return [
            'nama_kendaraan' => ['required', 'string', 'max:100'],
            'plat_nomor'     => ['required', 'string', 'max:15', function ($attr, $value, $fail) use ($ignoreKode) {
                foreach (KendaraanExcel::all() as $r) {
                    if ($r['plat_nomor'] === $value && $r['kode_unit'] !== $ignoreKode) {
                        $fail('Plat nomor ini sudah terdaftar.');
                        return;
                    }
                }
            }],
            'kapasitas'  => ['required', 'integer', 'min:1', 'max:60'],
            'jenis_bbm'  => ['required', Rule::in(KendaraanExcel::BBM)],
            'status'     => ['required', Rule::in(array_keys(KendaraanExcel::STATUS))],
            'keterangan' => ['nullable', 'string', 'max:255'],
        ];
    }

    private function gagal(Throwable $e)
    {
        $pesanSendiri = $e instanceof InvalidArgumentException;

        if (! $pesanSendiri) {
            report($e);
        }

        return back()->withInput()->with('error', $pesanSendiri
            ? $e->getMessage()
            : 'Gagal menulis file Excel. Tutup file jika sedang dibuka di Excel, lalu coba lagi.');
    }
}