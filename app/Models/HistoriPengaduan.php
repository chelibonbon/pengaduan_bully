<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class HistoriPengaduan extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'pengaduan_id',
        'user_id',
        'aksi',
        'deskripsi',
        'data_lama',
        'data_baru',
        'created_by',
        'updated_by',
        'deleted_by',
    ];

    protected $casts = [
        'data_lama' => 'array',
        'data_baru' => 'array',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
        'deleted_at' => 'datetime',
    ];

    // Constants untuk aksi
    const AKSI_PENGADUAN_DIBUAT = 'pengaduan_dibuat';
    const AKSI_DISETUJUI_WALI_KELAS = 'disetujui_wali_kelas';
    const AKSI_DITOLAK_WALI_KELAS = 'ditolak_wali_kelas';
    const AKSI_DITINDAK_KESISWAAN = 'ditindak_kesiswaan';
    const AKSI_TINDAKAN_DITAMBAHKAN = 'tindakan_ditambahkan';
    const AKSI_TINDAKAN_DIUBAH = 'tindakan_diubah';
    const AKSI_TINDAKAN_DIHAPUS = 'tindakan_dihapus';
    const AKSI_BUKTI_DITAMBAHKAN = 'bukti_ditambahkan';
    const AKSI_BUKTI_DIHAPUS = 'bukti_dihapus';
    const AKSI_STATUS_DIUBAH = 'status_diubah';
    const AKSI_KASUS_SELESAI = 'kasus_selesai';

    public static function getAksiOptions(): array
    {
        return [
            self::AKSI_PENGADUAN_DIBUAT => 'Pengaduan Dibuat',
            self::AKSI_DISETUJUI_WALI_KELAS => 'Disetujui Wali Kelas',
            self::AKSI_DITOLAK_WALI_KELAS => 'Ditolak Wali Kelas',
            self::AKSI_DITINDAK_KESISWAAN => 'Ditindak Kesiswaan',
            self::AKSI_TINDAKAN_DITAMBAHKAN => 'Tindakan Ditambahkan',
            self::AKSI_TINDAKAN_DIUBAH => 'Tindakan Diubah',
            self::AKSI_TINDAKAN_DIHAPUS => 'Tindakan Dihapus',
            self::AKSI_BUKTI_DITAMBAHKAN => 'Bukti Ditambahkan',
            self::AKSI_BUKTI_DIHAPUS => 'Bukti Dihapus',
            self::AKSI_STATUS_DIUBAH => 'Status Diubah',
            self::AKSI_KASUS_SELESAI => 'Kasus Selesai',
        ];
    }

    public function getAksiLabelAttribute(): string
    {
        return self::getAksiOptions()[$this->aksi] ?? $this->aksi;
    }

    // Relationships
    public function pengaduan(): BelongsTo
    {
        return $this->belongsTo(Pengaduan::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function updater(): BelongsTo
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    public function deleter(): BelongsTo
    {
        return $this->belongsTo(User::class, 'deleted_by');
    }

    // Scopes
    public function scopeByAksi($query, $aksi)
    {
        return $query->where('aksi', $aksi);
    }

    public function scopeByPengaduan($query, $pengaduanId)
    {
        return $query->where('pengaduan_id', $pengaduanId);
    }

    public function scopeByUser($query, $userId)
    {
        return $query->where('user_id', $userId);
    }

    public function scopeTanggal($query, $tanggal)
    {
        return $query->whereDate('created_at', $tanggal);
    }

    public function scopeBulan($query, $tahun, $bulan)
    {
        return $query->whereYear('created_at', $tahun)
                    ->whereMonth('created_at', $bulan);
    }

    public function scopeTahun($query, $tahun)
    {
        return $query->whereYear('created_at', $tahun);
    }
}
