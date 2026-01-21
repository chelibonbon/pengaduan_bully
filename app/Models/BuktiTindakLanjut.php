<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class BuktiTindakLanjut extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'tindak_lanjut_id',
        'jenis_bukti',
        'file_path',
        'file_name',
        'mime_type',
        'file_size',
        'keterangan',
        'created_by',
        'updated_by',
        'deleted_by',
    ];

    protected $casts = [
        'file_size' => 'integer',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
        'deleted_at' => 'datetime',
    ];

    // Constants untuk jenis bukti tindak lanjut
    const JENIS_SURAT_PEMANGGILAN = 'surat_pemanggilan';
    const JENIS_FOTO_KONSELING = 'foto_konseling';
    const JENIS_BERITA_ACARA = 'berita_acara';
    const JENIS_SURAT_PERNYATAAN = 'surat_pernyataan';
    const JENIS_DOKUMEN_LAIN = 'dokumen_lain';

    public static function getJenisBuktiOptions(): array
    {
        return [
            self::JENIS_SURAT_PEMANGGILAN => 'Surat Pemanggilan',
            self::JENIS_FOTO_KONSELING => 'Foto Konseling',
            self::JENIS_BERITA_ACARA => 'Berita Acara',
            self::JENIS_SURAT_PERNYATAAN => 'Surat Pernyataan',
            self::JENIS_DOKUMEN_LAIN => 'Dokumen Lain',
        ];
    }

    public function getJenisBuktiLabelAttribute(): string
    {
        return self::getJenisBuktiOptions()[$this->jenis_bukti] ?? $this->jenis_bukti;
    }

    // Relationships
    public function tindakLanjut(): BelongsTo
    {
        return $this->belongsTo(TindakLanjut::class);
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

    // Accessors
    public function getFileUrlAttribute(): string
    {
        return asset('storage/' . $this->file_path);
    }

    public function getFormattedFileSizeAttribute(): string
    {
        $bytes = $this->file_size;
        $units = ['B', 'KB', 'MB', 'GB'];
        
        for ($i = 0; $bytes > 1024 && $i < count($units) - 1; $i++) {
            $bytes /= 1024;
        }
        
        return round($bytes, 2) . ' ' . $units[$i];
    }

    // Scopes
    public function scopeByJenisBukti($query, $jenisBukti)
    {
        return $query->where('jenis_bukti', $jenisBukti);
    }

    public function scopeByTindakLanjut($query, $tindakLanjutId)
    {
        return $query->where('tindak_lanjut_id', $tindakLanjutId);
    }
}
