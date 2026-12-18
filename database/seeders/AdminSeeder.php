<?php

namespace Database\Seeders;

use App\Models\AdminModel;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        $admins = [
            [
                'nama_lengkap' => 'Admin FASTpedia',
                'username' => 'adminfast',
                'password_hash' => Hash::make('admin12345'),
            ],
            [
                'nama_lengkap' => 'Pustakawan FAST',
                'username' => 'pustakawan',
                'password_hash' => Hash::make('pustaka12345'),
            ],
        ];

        foreach ($admins as $admin) {
            AdminModel::query()->firstOrCreate(
                ['username' => $admin['username']],
                $admin
            );
        }
    }
}