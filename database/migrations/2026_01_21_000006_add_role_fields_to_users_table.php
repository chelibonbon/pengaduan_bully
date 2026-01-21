<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    /**
     * Jalankan migrasi.
     */
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            // Tambahkan kolom role baru
            $table->enum('role', ['admin', 'guru', 'siswa'])->default('siswa')->after('password');
            $table->foreignId('siswa_id')->nullable()->after('role')->constrained('siswa')->onDelete('set null');
            $table->foreignId('guru_id')->nullable()->after('siswa_id')->constrained('guru')->onDelete('set null');
            $table->boolean('is_active')->default(true)->after('guru_id');
        });
    }

    /**
     * Batalkan migrasi.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropForeign(['siswa_id']);
            $table->dropForeign(['guru_id']);
            $table->dropColumn(['role', 'siswa_id', 'guru_id', 'is_active']);
        });
    }
};
