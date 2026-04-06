<?php

namespace Database\Seeders;

use App\Models\Jabatan;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\Role;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // Ambil semua role
        $roleMap = Role::pluck('id', 'name');
        $jabatanMap = Jabatan::pluck('id', 'nama_jabatan');

        $users = [
            [
                'name' => 'Bapak 1',
                'username' => 'ketua01',
                'role' => 'Ketua',
                'jabatan' => 'Ketua',
                'password' => 'password'
            ],
            [
                'name' => 'bonnievitto',
                'username' => 'adminsurat01',
                'role' => 'Admin',
                'jabatan' => 'Staf Administrasi',
                'password' => 'password'
            ],
        ];

        foreach ($users as $user) {
            User::updateOrCreate(
                ['username' => $user['username']],
                [
                    'name' => $user['name'],
                    'password' => Hash::make($user['password']),
                    'role_id' => $roleMap[$user['role']],
                    'jabatan_id' => $user['jabatan'] ? $jabatanMap[$user['jabatan']] : null,
                ]
            );
        }
    }
}
