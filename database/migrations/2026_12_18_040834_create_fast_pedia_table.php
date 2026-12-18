<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Membuat keempat tabel inti Fast Pedia:
     * 1. admin    - Akun pengelola sistem (tanpa kolom email)
     * 2. user     - Akun pembaca/pengguna (memiliki kolom email unik)
     * 3. kategori - Daftar master kategori buku
     * 4. buku     - Metadata buku, path file PDF, ukuran byte, dan relasi FK
     */
    public function up(): void
    {
        
        $createdTables = [];

        $driver = Schema::getConnection()->getDriverName();
        $isMysqlFamily = in_array($driver, ['mysql', 'mariadb'], true);

        try {
            // -----------------------------------------------------------------
            // 1. Tabel admin
            // Turunan PenggunaModel untuk pengelola sistem
            // -----------------------------------------------------------------
            if (! Schema::hasTable('admin')) {
                Schema::create('admin', function (Blueprint $table): void {
                    $table->engine = 'InnoDB';
                    $table->charset = 'utf8mb4';
                    $table->collation = 'utf8mb4_unicode_ci';

                    $table->id('id_admin');
                    $table->string('nama_lengkap', 100);
                    $table->string('username', 50)->unique('uq_admin_username');
                    $table->string('password_hash', 255)
                        ->comment('Menampung hash bcrypt/argon2 dari Laravel');
                    $table->timestamp('created_at')->nullable()->useCurrent();
                    $table->timestamp('updated_at')->nullable()->useCurrent()->useCurrentOnUpdate();
                });

                $createdTables[] = 'admin';
            }

            // -----------------------------------------------------------------
            // 2. Tabel user
            // Turunan PenggunaModel untuk pembaca/anggota terdaftar
            // -----------------------------------------------------------------
            if (! Schema::hasTable('user')) {
                Schema::create('user', function (Blueprint $table): void {
                    $table->engine = 'InnoDB';
                    $table->charset = 'utf8mb4';
                    $table->collation = 'utf8mb4_unicode_ci';

                    $table->id('id_user');
                    $table->string('nama_lengkap', 100);
                    $table->string('username', 50)->unique('uq_user_username');
                    $table->string('email', 100)->unique('uq_user_email');
                    $table->string('password_hash', 255)
                        ->comment('Menampung hash bcrypt/argon2 dari Laravel');
                    $table->timestamp('created_at')->nullable()->useCurrent();
                    $table->timestamp('updated_at')->nullable()->useCurrent()->useCurrentOnUpdate();
                });

                $createdTables[] = 'user';
            }

            // -----------------------------------------------------------------
            // 3. Tabel kategori
            // Master kategori untuk pengelompokan dan filter katalog buku
            // -----------------------------------------------------------------
            if (! Schema::hasTable('kategori')) {
                Schema::create('kategori', function (Blueprint $table): void {
                    $table->engine = 'InnoDB';
                    $table->charset = 'utf8mb4';
                    $table->collation = 'utf8mb4_unicode_ci';

                    $table->id('id_kategori');
                    $table->string('nama_kategori', 100)->unique('uq_kategori_nama');
                    $table->text('deskripsi')->nullable();
                    $table->timestamp('created_at')->nullable()->useCurrent();
                    $table->timestamp('updated_at')->nullable()->useCurrent()->useCurrentOnUpdate();
                });

                $createdTables[] = 'kategori';
            }

            // -----------------------------------------------------------------
            // 4. Tabel buku
            // Metadata buku, lokasi relatif PDF, ukuran byte, dan relasi FK:
            //   - id_kategori -> RESTRICT (cegah hapus kategori yang dipakai)
            //   - id_admin    -> SET NULL (buku aman jika akun admin dihapus)
            // -----------------------------------------------------------------
            if (! Schema::hasTable('buku')) {
                Schema::create('buku', function (Blueprint $table) use ($isMysqlFamily): void {
                    $table->engine = 'InnoDB';
                    $table->charset = 'utf8mb4';
                    $table->collation = 'utf8mb4_unicode_ci';

                    $table->id('id_buku');
                    $table->unsignedBigInteger('id_kategori');
                    $table->unsignedBigInteger('id_admin')->nullable();
                    $table->string('judul', 200);
                    $table->string('penulis', 150);
                    $table->string('penerbit', 150);
                    $table->unsignedSmallInteger('tahun_terbit')
                        ->comment('Format tahun 4 digit, mendukung tahun sebelum 1901');
                    $table->text('deskripsi')->nullable();
                    $table->string('file_dokumen', 255)
                        ->comment('Path relatif file PDF di storage Laravel');
                    $table->unsignedInteger('ukuran_file')
                        ->comment('Ukuran file PDF dalam satuan byte');
                    $table->timestamp('created_at')->nullable()->useCurrent();
                    $table->timestamp('updated_at')->nullable()->useCurrent()->useCurrentOnUpdate();

                    $table->index('id_kategori', 'idx_buku_kategori');
                    $table->index('id_admin', 'idx_buku_admin');
                    $table->index('judul', 'idx_buku_judul');
                    $table->index('penulis', 'idx_buku_penulis');
                    $table->index('tahun_terbit', 'idx_buku_tahun');

                    if ($isMysqlFamily) {
                        $table->fullText(
                            ['judul', 'penulis', 'penerbit', 'deskripsi'],
                            'ft_buku_pencarian'
                        );
                    }

                    $table->foreign('id_kategori', 'fk_buku_kategori')
                        ->references('id_kategori')
                        ->on('kategori')
                        ->onUpdate('cascade')
                        ->onDelete('restrict');

                    $table->foreign('id_admin', 'fk_buku_admin')
                        ->references('id_admin')
                        ->on('admin')
                        ->onUpdate('cascade')
                        ->onDelete('set null');
                });

                $createdTables[] = 'buku';
            }
        } catch (Throwable $exception) {

            foreach (array_reverse($createdTables) as $tableName) {
                Schema::dropIfExists($tableName);
            }

            throw $exception;
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('buku');
        Schema::dropIfExists('kategori');
        Schema::dropIfExists('user');
        Schema::dropIfExists('admin');
    }
};