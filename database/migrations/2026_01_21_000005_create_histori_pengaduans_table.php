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
        Schema::create('histori_pengaduans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pengaduan_id')->constrained('pengaduans')->onDelete('cascade');
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->enum('aksi', [
                'pengaduan_dibuat',
                'disetujui_wali_kelas',
                'ditolak_wali_kelas',
                'ditindak_kesiswaan',
                'tindakan_ditambahkan',
                'bukti_ditambahkan',
                'status_diubah',
                'kasus_selesai'
            ]);
            $table->text('deskripsi');
            $table->json('data_lama')->nullable(); // untuk tracking perubahan
            $table->json('data_baru')->nullable(); // untuk tracking perubahan
            
            $table->unsignedBigInteger('created_by')->nullable();
            $table->unsignedBigInteger('updated_by')->nullable();
            $table->unsignedBigInteger('deleted_by')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Batalkan migrasi.
     */
    public function down(): void
    {
        Schema::dropIfExists('histori_pengaduans');
    }
};
