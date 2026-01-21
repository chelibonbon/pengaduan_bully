<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class TindakLanjut extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'pengaduan_id',
        'kesiswaan_id',
        'jenis_tindakan',
        'deskripsi_tindakan',
        'tanggal_tindakan',
        'hasil_tindakan',
        'tanggal_selesai_tindakan',
        'created_by',
        'updated_by',
        'deleted_by',
    ];

    protected $casts = [
        'tanggal_tindakan' => 'date',
        'tanggal_selesai_tindakan' => 'date',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
        'deleted_at' => 'datetime',
    ];

    // Constants untuk jenis tindakan
    const JENIS_PEMANGGILAN_ORANG_TUA = 'pemanggilan_orang_tua';
    const JENIS_KONSELING = 'konseling';
    const JENIS_MEDIASI = 'mediasi';
    const JENIS_SKORSING = 'skorsing';
    const JENIS_LAPORAN_POLISI = 'laporan_polisi';
    const JENIS_LAINNYA = 'lainnya';

    public static function getJenisTindakanOptions(): array
    {
        return [
            self::JENIS_PEMANGGILAN_ORANG_TUA => 'Pemanggilan Orang Tua',
            self::JENIS_KONSELING => 'Konseling',
            self::JENIS_MEDIASI => 'Mediasi',
            self::JENIS_SKORSING => 'Skorsing',
            self::JENIS_LAPORAN_POLISI => 'Laporan Polisi',
            self::JENIS_LAINNYA => 'Lainnya',
        ];
    }

    public function getJenisTindakanLabelAttribute(): string
    {
        return self::getJenisTindakanOptions()[$this->jenis_tindakan] ?? $this->jenis_tindakan;
    }

    // Relationships
    public function pengaduan(): BelongsTo
    {
        return $this->belongsTo(Pengaduan::class);
    }

    public function kesiswaan(): BelongsTo
    {
        return $this->belongsTo(Guru::class, 'kesiswaan_id');
    }

    public function buktiTindakLanjuts(): HasMany
    {
        return $this->hasMany(BuktiTindakLanjut::class);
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
    public function scopeByJenisTindakan($query, $jenisTindakan)
    {
        return $query->where('jenis_tindakan', $jenisTindakan);
    }

    public function scopeByPengaduan($query, $pengaduanId)
    {
        return $query->where('pengaduan_id', $pengaduanId);
    }

    public function scopeByKesiswaan($query, $kesiswaanId)
    {
        return $query->where('kesiswaan_id', $kesiswaanId);
    }

    public function scopeSelesai($query)
    {
        return $query->whereNotNull('tanggal_selesai_tindakan');
    }

    public function scopeBerlangsung($query)
    {
        return $query->whereNull('tanggal_selesai_tindakan');
    }
}
