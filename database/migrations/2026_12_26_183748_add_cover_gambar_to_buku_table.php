<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('buku', function (Blueprint $table): void {
            $table->string('cover_gambar', 255)
                ->nullable()
                ->after('file_dokumen')
                ->comment('Path relatif gambar cover di disk public (opsional)');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('buku', function (Blueprint $table): void {
            $table->dropColumn('cover_gambar');
        });
    }
};
