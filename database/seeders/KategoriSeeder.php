<?php

namespace Database\Seeders;

use App\Models\KategoriModel;
use Illuminate\Database\Seeder;

class KategoriSeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            [
                'nama_kategori' => 'Informatika',
                'deskripsi' => 'Buku teks dan referensi algoritma, struktur data, pemrograman, serta sistem operasi.',
            ],
            [
                'nama_kategori' => 'Sistem Informasi',
                'deskripsi' => 'Referensi basis data, analisis dan perancangan sistem, serta tata kelola TI.',
            ],
            [
                'nama_kategori' => 'Matematika',
                'deskripsi' => 'Materi kalkulus, aljabar linear, statistika, dan matematika diskrit untuk sains dan teknik.',
            ],
            [
                'nama_kategori' => 'Kecerdasan Buatan',
                'deskripsi' => 'Pengantar pembelajaran mesin, pengolahan citra, dan sistem cerdas berbasis data.',
            ],
            [
                'nama_kategori' => 'Rekayasa Perangkat Lunak',
                'deskripsi' => 'Metodologi pengembangan perangkat lunak, pengujian sistem, dan arsitektur aplikasi.',
            ],
        ];

        foreach ($categories as $category) {
            KategoriModel::query()->firstOrCreate(
                ['nama_kategori' => $category['nama_kategori']],
                $category
            );
        }
    }
}