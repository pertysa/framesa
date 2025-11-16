<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Tambah kolom kategori_id ke tabel galleries
     */
    public function up(): void
    {
        Schema::table('galleries', function (Blueprint $table) {
            // Pastikan belum ada kolom kategori_id sebelumnya
            if (!Schema::hasColumn('galleries', 'kategori_id')) {
                $table->foreignId('kategori_id')
                      ->nullable()
                      ->constrained('kategoris')
                      ->onDelete('cascade');
            }
        });
    }

    /**
     * Rollback perubahan
     */
    public function down(): void
    {
        Schema::table('galleries', function (Blueprint $table) {
            if (Schema::hasColumn('galleries', 'kategori_id')) {
                $table->dropForeign(['kategori_id']);
                $table->dropColumn('kategori_id');
            }
        });
    }
};
