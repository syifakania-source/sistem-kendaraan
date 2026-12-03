<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $users = [
            ['name' => 'Budi Santoso',  'email' => 'budi@ciomas.com',  'nip' => '100001', 'role' => User::ROLE_KARYAWAN],
            ['name' => 'Siti Rahayu',   'email' => 'siti@ciomas.com',  'nip' => '200001', 'role' => User::ROLE_ATASAN],
            ['name' => 'Admin PGA',     'email' => 'pga@ciomas.com',   'nip' => '300001', 'role' => User::ROLE_PGA],
        ];

        foreach ($users as $data) {
            User::updateOrCreate(
                ['email' => $data['email']],
                $data + [
                    'no_wa' => '081234567890',
                    'divisi' => $data['role'] === User::ROLE_PGA
                        ? 'PGA'
                        : ($data['role'] === User::ROLE_ATASAN ? 'Produksi' : 'Produksi'),
                    'is_active' => true,
                    'password' => Hash::make('password123'),
                ]
            );
        }
    }
}