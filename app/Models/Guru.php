<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Guru extends Model
{
    use HasFactory;

    protected $table = 'guru';

    protected $fillable = [
        'nama',
        'nip',
        'email',
        'rombel_id',
        'is_kesiswaan',
        'created_by',
        'updated_by',
        'deleted_by',
    ];

    protected $casts = [
        'is_kesiswaan' => 'boolean',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    // Relationships
    public function waliRombels()
    {
        return $this->hasMany(Rombel::class, 'wali_guru_id');
    }

    public function rombel()
    {
        return $this->belongsTo(Rombel::class, 'rombel_id');
    }

    public function pengaduans()
    {
        return $this->hasMany(Pengaduan::class, 'wali_kelas_id');
    }

    public function tindakLanjuts()
    {
        return $this->hasMany(TindakLanjut::class, 'kesiswaan_id');
    }

    // Audit relationships
    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function updater()
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    public function deleter()
    {
        return $this->belongsTo(User::class, 'deleted_by');
    }

    // Relationship with User (linked by email)
    public function user()
    {
        return $this->hasOne(User::class, 'guru_id');
    }

    // Scopes
    public function scopeWaliKelas($query)
    {
        return $query->whereHas('waliRombels');
    }

    public function scopeKesiswaan($query)
    {
        return $query->where('is_kesiswaan', true);
    }
}
