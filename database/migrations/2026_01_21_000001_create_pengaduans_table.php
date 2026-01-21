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
        Schema::create('pengaduans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('siswa_id')->constrained('siswa')->onDelete('cascade');
            $table->foreignId('wali_kelas_id')->nullable()->constrained('guru')->onDelete('set null');
            $table->string('judul', 255);
            $table->text('deskripsi');
            $table->date('tanggal_kejadian');
            $table->time('waktu_kejadian')->nullable();
            $table->string('tempat_kejadian', 255);
            $table->string('pelapor', 255)->nullable(); // nama pelapor jika anonim
            $table->boolean('is_anonim')->default(false);
            
            // Status pengaduan
            $table->enum('status', [
                'menunggu_persetujuan_wali_kelas',
                'tidak_disetujui_wali_kelas', 
                'disetujui_wali_kelas',
                'ditindak_kesiswaan',
                'kasus_selesai'
            ])->default('menunggu_persetujuan_wali_kelas');
            
            $table->text('alasan_penolakan')->nullable();
            $table->text('tindakan_kesiswaan')->nullable();
            $table->text('keterangan_penyelesaian')->nullable();
            $table->date('tanggal_selesai')->nullable();
            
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
        Schema::dropIfExists('pengaduans');
    }
};
