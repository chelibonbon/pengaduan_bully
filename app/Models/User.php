<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'phone',
        'password',
        'role',
        'siswa_id',
        'guru_id',
        'is_active',
        'created_by',
        'updated_by',
        'deleted_by',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
        'is_active' => 'boolean',
    ];

    // Constants untuk role
    const ROLE_ADMIN = 'admin';
    const ROLE_GURU = 'guru';
    const ROLE_SISWA = 'siswa';

    public static function getRoleOptions(): array
    {
        return [
            self::ROLE_ADMIN => 'Admin',
            self::ROLE_GURU => 'Guru',
            self::ROLE_SISWA => 'Siswa',
        ];
    }

    public function getRoleLabelAttribute(): string
    {
        return self::getRoleOptions()[$this->role] ?? $this->role;
    }

    // Methods untuk checking role
    public function isAdmin(): bool
    {
        return $this->role === self::ROLE_ADMIN;
    }

    public function isGuru(): bool
    {
        return $this->role === self::ROLE_GURU;
    }

    public function isSiswa(): bool
    {
        return $this->role === self::ROLE_SISWA;
    }

    // Method untuk checking permissions
    public function canViewPengaduan(): bool
    {
        return $this->isAdmin() || $this->isGuru();
    }

    public function canCreatePengaduan(): bool
    {
        return $this->isSiswa();
    }

    public function canApprovePengaduan(): bool
    {
        return $this->isGuru();
    }

    public function canHandlePengaduan(): bool
    {
        return $this->isAdmin();
    }

    // Audit relationships (optional)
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

    // Relationship with Siswa
    public function siswa()
    {
        return $this->belongsTo(Siswa::class, 'siswa_id');
    }

    // Relationship with Guru
    public function guru()
    {
        return $this->belongsTo(Guru::class, 'guru_id');
    }

    // Legacy relationships (untuk backward compatibility)
    public function guruLegacy()
    {
        return $this->hasOne(Guru::class, 'email', 'email');
    }

    public function siswaLegacy()
    {
        return $this->hasOne(Siswa::class, 'nis', 'phone');
    }

    // Scopes
    public function scopeByRole($query, $role)
    {
        return $query->where('role', $role);
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeInactive($query)
    {
        return $query->where('is_active', false);
    }
}
