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
        Schema::create('tindak_lanjuts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pengaduan_id')->constrained('pengaduans')->onDelete('cascade');
            $table->foreignId('kesiswaan_id')->constrained('guru')->onDelete('cascade');
            $table->enum('jenis_tindakan', [
                'pemanggilan_orang_tua',
                'konseling',
                'mediasi',
                'skorsing',
                'laporan_polisi',
                'lainnya'
            ]);
            $table->text('deskripsi_tindakan');
            $table->date('tanggal_tindakan');
            $table->text('hasil_tindakan')->nullable();
            $table->date('tanggal_selesai_tindakan')->nullable();
            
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
        Schema::dropIfExists('tindak_lanjuts');
    }
};
