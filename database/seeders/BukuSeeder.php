<?php

namespace Database\Seeders;

use App\Models\AdminModel;
use App\Models\BukuModel;
use App\Models\KategoriModel;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;

class BukuSeeder extends Seeder
{
    public function run(): void
    {
        $admin = AdminModel::query()->where('username', 'adminfast')->first();
        $categories = KategoriModel::query()->pluck('id_kategori', 'nama_kategori');

        $books = [
            [
                'kategori' => 'Informatika',
                'judul' => 'Algoritma dan Struktur Data Terapan',
                'penulis' => 'Hendra Pratama',
                'penerbit' => 'FAST Press',
                'tahun_terbit' => 2025,
                'deskripsi' => 'Pembahasan sistematis mengenai kompleksitas waktu, array, linked list, pohon biner, graf, serta penerapan struktur data pada pemecahan masalah komputasi.',
                'file_name' => 'seed-algoritma-dan-struktur-data.pdf',
            ],
            [
                'kategori' => 'Sistem Informasi',
                'judul' => 'Perancangan Basis Data Relasional',
                'penulis' => 'Dewi Kartika',
                'penerbit' => 'Pustaka Saintek',
                'tahun_terbit' => 2024,
                'deskripsi' => 'Panduan pemodelan ERD, normalisasi hingga bentuk normal ketiga, optimasi indeks, dan perancangan skema relasional di MySQL maupun MariaDB.',
                'file_name' => 'seed-perancangan-basis-data.pdf',
            ],
            [
                'kategori' => 'Matematika',
                'judul' => 'Aljabar Linear untuk Komputasi',
                'penulis' => 'Raka Mahendra',
                'penerbit' => 'FAST Press',
                'tahun_terbit' => 2024,
                'deskripsi' => 'Konsep ruang vektor, matriks, nilai eigen, serta dekomposisi matriks yang diterapkan langsung pada grafika komputer dan analisis data.',
                'file_name' => 'seed-aljabar-linear-komputasi.pdf',
            ],
            [
                'kategori' => 'Kecerdasan Buatan',
                'judul' => 'Dasar Pembelajaran Mesin dengan Python',
                'penulis' => 'Nadia Putri',
                'penerbit' => 'Media Teknik Nusantara',
                'tahun_terbit' => 2026,
                'deskripsi' => 'Pengantar prapemrosesan data, regresi, klasifikasi, evaluasi model, serta validasi silang untuk studi kasus Sains dan Teknologi.',
                'file_name' => 'seed-dasar-pembelajaran-mesin.pdf',
            ],
            [
                'kategori' => 'Rekayasa Perangkat Lunak',
                'judul' => 'Pemodelan UML dan Arsitektur MVC',
                'penulis' => 'Bagus Saputra',
                'penerbit' => 'Pustaka Saintek',
                'tahun_terbit' => 2025,
                'deskripsi' => 'Menjelaskan penyusunan use case, activity, sequence, dan class diagram yang selaras dengan implementasi aplikasi web berbasis pola MVC.',
                'file_name' => 'seed-pemodelan-uml-mvc.pdf',
            ],
            [
                'kategori' => 'Informatika',
                'judul' => 'Keamanan Aplikasi Web Modern',
                'penulis' => 'Arif Hidayat',
                'penerbit' => 'Media Teknik Nusantara',
                'tahun_terbit' => 2026,
                'deskripsi' => 'Membahas autentikasi berbasis sesi, hashing kata sandi, validasi berkas unggahan, pengendalian akses peran, dan perlindungan dari injeksi SQL serta XSS.',
                'file_name' => 'seed-keamanan-aplikasi-web.pdf',
            ],
        ];

        $disk = Storage::disk('local');

        foreach ($books as $item) {
            $idKategori = $categories->get($item['kategori']);

            if ($idKategori === null) {
                continue;
            }

            $path = 'buku/' . $item['file_name'];
            $pdfBytes = $this->buildPdfContent(
                $item['judul'],
                $item['penulis'],
                $item['penerbit'],
                $item['tahun_terbit']
            );

            if (! $disk->exists($path)) {
                $disk->put($path, $pdfBytes);
            }

            $size = (int) $disk->size($path);

            BukuModel::query()->updateOrCreate(
                ['judul' => $item['judul']],
                [
                    'id_kategori' => $idKategori,
                    'id_admin' => $admin?->id_admin,
                    'penulis' => $item['penulis'],
                    'penerbit' => $item['penerbit'],
                    'tahun_terbit' => $item['tahun_terbit'],
                    'deskripsi' => $item['deskripsi'],
                    'file_dokumen' => $path,
                    'ukuran_file' => $size,
                ]
            );
        }
    }

    private function buildPdfContent(string $judul, string $penulis, string $penerbit, int $tahun): string
    {
        $escape = static function (string $text): string {
            $ascii = iconv('UTF-8', 'ASCII//TRANSLIT//IGNORE', $text);
            $clean = $ascii !== false ? $ascii : $text;

            return str_replace(['\\', '(', ')'], ['\\\\', '\\(', '\\)'], $clean);
        };

        $titleLines = explode("\n", wordwrap($judul, 46, "\n"));
        $stream = "BT\n/F1 18 Tf\n56 760 Td\n";

        foreach ($titleLines as $index => $line) {
            if ($index > 0) {
                $stream .= "0 -24 Td\n";
            }

            $stream .= '(' . $escape($line) . ") Tj\n";
        }

        $stream .= "0 -30 Td\n"
            . "/F1 12 Tf\n"
            . '(' . $escape('Penulis: ' . $penulis) . ") Tj\n"
            . "0 -20 Td\n"
            . '(' . $escape('Penerbit: ' . $penerbit) . ") Tj\n"
            . "0 -20 Td\n"
            . '(' . $escape('Tahun terbit: ' . $tahun) . ") Tj\n"
            . "0 -36 Td\n"
            . "/F1 10 Tf\n"
            . "(Dokumen contoh untuk katalog digital FASTpedia.) Tj\n"
            . "ET\n";

        $objects = [
            1 => "1 0 obj\n<< /Type /Catalog /Pages 2 0 R >>\nendobj\n",
            2 => "2 0 obj\n<< /Type /Pages /Kids [3 0 R] /Count 1 >>\nendobj\n",
            3 => "3 0 obj\n<< /Type /Page /Parent 2 0 R /Resources << /Font << /F1 4 0 R >> >> /MediaBox [0 0 612 842] /Contents 5 0 R >>\nendobj\n",
            4 => "4 0 obj\n<< /Type /Font /Subtype /Type1 /BaseFont /Helvetica >>\nendobj\n",
            5 => "5 0 obj\n<< /Length " . strlen($stream) . " >>\nstream\n" . $stream . "endstream\nendobj\n",
        ];

        $pdf = "%PDF-1.4\n";
        $offsets = [];

        foreach ($objects as $number => $object) {
            $offsets[$number] = strlen($pdf);
            $pdf .= $object;
        }

        $xrefOffset = strlen($pdf);
        $pdf .= "xref\n0 6\n0000000000 65535 f \n";

        foreach ($offsets as $offset) {
            $pdf .= sprintf("%010d 00000 n \n", $offset);
        }

        $pdf .= "trailer\n<< /Size 6 /Root 1 0 R >>\nstartxref\n" . $xrefOffset . "\n%%EOF";

        return $pdf;
    }
}