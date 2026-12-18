<?php

namespace Database\Seeders;

use App\Models\UserModel;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $users = [
            [
                'nama_lengkap' => 'Budi Santoso',
                'username' => 'budi_santoso',
                'email' => 'budi.santoso@fast.ac.id',
                'password_hash' => Hash::make('password123'),
            ],
            [
                'nama_lengkap' => 'Sari Wijaya',
                'username' => 'sari_wijaya',
                'email' => 'sari.wijaya@fast.ac.id',
                'password_hash' => Hash::make('password123'),
            ],
        ];

        foreach ($users as $user) {
            UserModel::query()->firstOrCreate(
                ['username' => $user['username']],
                $user
            );
        }
    }
}