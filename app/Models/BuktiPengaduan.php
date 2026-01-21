<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class BuktiPengaduan extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'pengaduan_id',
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

    // Constants untuk jenis bukti
    const JENIS_FOTO = 'foto';
    const JENIS_VIDEO = 'video';
    const JENIS_DOKUMEN = 'dokumen';
    const JENIS_SCREENSHOT = 'screenshot';
    const JENIS_REKAMAN = 'rekaman';
    const JENIS_LAINNYA = 'lainnya';

    public static function getJenisBuktiOptions(): array
    {
        return [
            self::JENIS_FOTO => 'Foto',
            self::JENIS_VIDEO => 'Video',
            self::JENIS_DOKUMEN => 'Dokumen',
            self::JENIS_SCREENSHOT => 'Screenshot',
            self::JENIS_REKAMAN => 'Rekaman Suara',
            self::JENIS_LAINNYA => 'Lainnya',
        ];
    }

    public function getJenisBuktiLabelAttribute(): string
    {
        return self::getJenisBuktiOptions()[$this->jenis_bukti] ?? $this->jenis_bukti;
    }

    // Relationships
    public function pengaduan(): BelongsTo
    {
        return $this->belongsTo(Pengaduan::class);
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

    public function scopeByPengaduan($query, $pengaduanId)
    {
        return $query->where('pengaduan_id', $pengaduanId);
    }
}
