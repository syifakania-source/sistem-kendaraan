<?php
// app/Http/Controllers/Pga/PenggunaController.php

namespace App\Http\Controllers\Pga;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class PenggunaController extends Controller
{
    public const PERAN = [
        'karyawan' => 'Peminjam',
        'atasan'   => 'Atasan',
        'pga'      => 'Admin PGA',
    ];

    public function index(Request $request)
    {
        $q      = trim((string) $request->query('q'));
        $peran  = (string) $request->query('peran');
        $status = (string) $request->query('status');

        $pengguna = User::query()
            ->when($q !== '', function ($x) use ($q) {
                $like = "%{$q}%";
                $x->where(fn ($w) => $w
                    ->where('name', 'like', $like)
                    ->orWhere('email', 'like', $like)
                    ->orWhere('nip', 'like', $like)
                    ->orWhere('unit_kerja', 'like', $like));
            })
            ->when(array_key_exists($peran, self::PERAN), fn ($x) => $x->where('role', $peran))
            ->when($status === 'aktif', fn ($x) => $x->where('is_active', true))
            ->when($status === 'nonaktif', fn ($x) => $x->where('is_active', false))
            ->orderBy('name')
            ->paginate(10)
            ->withQueryString();

        $stats = [
            'total'    => User::count(),
            'aktif'    => User::where('is_active', true)->count(),
            'nonaktif' => User::where('is_active', false)->count(),
            'pga'      => User::where('role', 'pga')->count(),
        ];

        return view('pga.pengguna', [
            'pengguna'   => $pengguna,
            'stats'      => $stats,
            'peranList'  => self::PERAN,
            'atasanList' => User::where('role', 'atasan')->where('is_active', true)->orderBy('name')->get(['id', 'name']),
            'namaAtasan' => User::pluck('name', 'id'),
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name'       => ['required', 'string', 'max:120'],
            'email'      => ['required', 'email', 'max:120', 'unique:users,email'],
            'nip'        => ['required_if:role,karyawan', 'nullable', 'string', 'max:30', 'unique:users,nip'],
            'unit_kerja' => ['nullable', 'string', 'max:100'],
            'atasan_id'  => ['nullable', 'exists:users,id'],
            'role'       => ['required', Rule::in(array_keys(self::PERAN))],
            'password'   => ['nullable', 'string', 'min:8', 'max:60'],
        ]);

        $password = $data['password'] ?: Str::password(10, symbols: false);

        User::forceCreate([
            'name'       => $data['name'],
            'email'      => $data['email'],
            'nip'        => $data['nip'] ?? null,
            'unit_kerja' => $data['unit_kerja'] ?? null,
            'atasan_id'  => $data['atasan_id'] ?? null,
            'role'       => $data['role'],
            'password'   => Hash::make($password),
            'is_active'  => true,
        ]);

        return back()
            ->with('success', "Akun {$data['name']} ditambahkan.")
            ->with('password_baru', ['nama' => $data['name'], 'password' => $password]);
    }

    public function update(Request $request, User $user)
    {
        $data = $request->validate([
            'name'       => ['required', 'string', 'max:120'],
            'email'      => ['required', 'email', 'max:120', Rule::unique('users', 'email')->ignore($user->id)],
            'nip'        => ['required_if:role,karyawan', 'nullable', 'string', 'max:30', Rule::unique('users', 'nip')->ignore($user->id)],
            'unit_kerja' => ['nullable', 'string', 'max:100'],
            'atasan_id'  => ['nullable', 'exists:users,id', Rule::notIn([$user->id])],
            'role'       => ['required', Rule::in(array_keys(self::PERAN))],
            'password'   => ['nullable', 'string', 'min:8', 'max:60'],
        ]);

        if ($data['role'] !== $user->role) {
            if ($user->id === $request->user()->id) {
                return back()->withInput()->with('error', 'Anda tidak dapat mengubah peran akun Anda sendiri.');
            }
            if ($this->pgaAktifTerakhir($user)) {
                return back()->withInput()->with('error', 'Tidak bisa mengubah peran: ini satu-satunya Admin PGA aktif.');
            }
        }

        $isi = [
            'name'       => $data['name'],
            'email'      => $data['email'],
            'nip'        => $data['nip'] ?? null,
            'unit_kerja' => $data['unit_kerja'] ?? null,
            'atasan_id'  => $data['atasan_id'] ?? null,
            'role'       => $data['role'],
        ];

        if (! empty($data['password'])) {
            $isi['password'] = Hash::make($data['password']);
        }

        $user->forceFill($isi)->save();

        return back()->with('success', "Data {$user->name} diperbarui. Perubahan peran berlaku pada proses masuk berikutnya.");
    }

    public function status(Request $request, User $user)
    {
        if ($user->id === $request->user()->id) {
            return back()->with('error', 'Anda tidak dapat menonaktifkan akun Anda sendiri.');
        }

        if ($user->is_active && $this->pgaAktifTerakhir($user)) {
            return back()->with('error', 'Tidak bisa dinonaktifkan: ini satu-satunya Admin PGA aktif.');
        }

        $user->forceFill(['is_active' => ! $user->is_active])->save();

        return back()->with('success', $user->name . ($user->is_active ? ' diaktifkan kembali.' : ' dinonaktifkan.'));
    }

    public function resetPassword(User $user)
    {
        $password = Str::password(10, symbols: false);

        $user->forceFill(['password' => Hash::make($password)])->save();

        return back()
            ->with('success', "Kata sandi {$user->name} direset.")
            ->with('password_baru', ['nama' => $user->name, 'password' => $password]);
    }

    /** True jika $user adalah satu-satunya Admin PGA yang aktif. */
    private function pgaAktifTerakhir(User $user): bool
    {
        return $user->role === 'pga'
            && $user->is_active
            && User::where('role', 'pga')->where('is_active', true)->where('id', '!=', $user->id)->doesntExist();
    }
}