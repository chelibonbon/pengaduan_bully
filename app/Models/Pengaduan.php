<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Pengaduan extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'siswa_id',
        'wali_kelas_id',
        'judul',
        'deskripsi',
        'tanggal_kejadian',
        'waktu_kejadian',
        'tempat_kejadian',
        'pelapor',
        'is_anonim',
        'status',
        'alasan_penolakan',
        'tindakan_kesiswaan',
        'keterangan_penyelesaian',
        'tanggal_selesai',
        'created_by',
        'updated_by',
        'deleted_by',
    ];

    protected $casts = [
        'tanggal_kejadian' => 'date',
        'waktu_kejadian' => 'time',
        'tanggal_selesai' => 'date',
        'is_anonim' => 'boolean',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
        'deleted_at' => 'datetime',
    ];

    // Constants untuk status
    const STATUS_MENUNGGU_PERSETUJUAN_WALI_KELAS = 'menunggu_persetujuan_wali_kelas';
    const STATUS_TIDAK_DISETUJUI_WALI_KELAS = 'tidak_disetujui_wali_kelas';
    const STATUS_DISETUJUI_WALI_KELAS = 'disetujui_wali_kelas';
    const STATUS_DITINDAK_KESISWAAN = 'ditindak_kesiswaan';
    const STATUS_KASUS_SELESAI = 'kasus_selesai';

    public static function getStatusOptions(): array
    {
        return [
            self::STATUS_MENUNGGU_PERSETUJUAN_WALI_KELAS => 'Menunggu Persetujuan Wali Kelas',
            self::STATUS_TIDAK_DISETUJUI_WALI_KELAS => 'Tidak Disetujui Wali Kelas',
            self::STATUS_DISETUJUI_WALI_KELAS => 'Disetujui Wali Kelas',
            self::STATUS_DITINDAK_KESISWAAN => 'Ditindak Kesiswaan',
            self::STATUS_KASUS_SELESAI => 'Kasus Selesai',
        ];
    }

    public function getStatusLabelAttribute(): string
    {
        return self::getStatusOptions()[$this->status] ?? $this->status;
    }

    // Relationships
    public function siswa(): BelongsTo
    {
        return $this->belongsTo(Siswa::class);
    }

    public function waliKelas(): BelongsTo
    {
        return $this->belongsTo(Guru::class, 'wali_kelas_id');
    }

    public function buktiPengaduans(): HasMany
    {
        return $this->hasMany(BuktiPengaduan::class);
    }

    public function tindakLanjuts(): HasMany
    {
        return $this->hasMany(TindakLanjut::class);
    }

    public function historiPengaduans(): HasMany
    {
        return $this->hasMany(HistoriPengaduan::class);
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
    public function scopeByStatus($query, $status)
    {
        return $query->where('status', $status);
    }

    public function scopeBySiswa($query, $siswaId)
    {
        return $query->where('siswa_id', $siswaId);
    }

    public function scopeByWaliKelas($query, $waliKelasId)
    {
        return $query->where('wali_kelas_id', $waliKelasId);
    }

    public function scopeAnonim($query, $isAnonim = true)
    {
        return $query->where('is_anonim', $isAnonim);
    }

    public function scopeActive($query)
    {
        return $query->whereIn('status', [
            self::STATUS_MENUNGGU_PERSETUJUAN_WALI_KELAS,
            self::STATUS_DISETUJUI_WALI_KELAS,
            self::STATUS_DITINDAK_KESISWAAN,
        ]);
    }

    public function scopeSelesai($query)
    {
        return $query->where('status', self::STATUS_KASUS_SELESAI);
    }

    public function scopeDitolak($query)
    {
        return $query->where('status', self::STATUS_TIDAK_DISETUJUI_WALI_KELAS);
    }
}
