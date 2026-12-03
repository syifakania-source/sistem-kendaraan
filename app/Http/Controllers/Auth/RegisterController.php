<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;

class RegisterController extends Controller
{
    public function show()
    {
        return view('auth.register');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name'     => ['required', 'string', 'max:100'],
            'email'    => ['required', 'email', 'max:150', 'unique:users,email'],
            'nip'      => ['required', 'string', 'max:30', 'unique:users,nip'],
            'no_wa'    => ['required', 'string', 'regex:/^(\+62|62|0)8[0-9\-\s]{7,16}$/'],
            'divisi'   => ['required', 'string', 'max:100'],
            'password' => ['required', 'confirmed', Password::min(8)],
        ], [
            'email.unique' => 'Email ini sudah terdaftar.',
            'nip.unique'   => 'NIP / NIK ini sudah terdaftar.',
            'no_wa.regex'  => 'Nomor telepon tidak valid. Contoh: 081234567890.',
        ]);

        // Peran default karyawan (tidak dipilih pendaftar) dan akun NONAKTIF
        // sampai diverifikasi & diaktifkan oleh Admin PGA.
        User::create([
            'name'      => $data['name'],
            'email'     => $data['email'],
            'nip'       => $data['nip'],
            'no_wa'     => preg_replace('/[\s\-]/', '', $data['no_wa']),
            'divisi'    => $data['divisi'],
            'role'      => 'karyawan',
            'is_active' => false,
            'password'  => Hash::make($data['password']),
        ]);

        return redirect()->route('login')
            ->with('status', 'Pendaftaran terkirim. Akun Anda akan aktif setelah diverifikasi oleh Admin PGA.');
    }
}