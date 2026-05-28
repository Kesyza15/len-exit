<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name', 'email', 'password', 'role', 'nomor_absensi', 'mentor_id', 'instansi'
    ];

    protected $hidden = ['password', 'remember_token'];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    // === Relasi ===
    public function mentor()
    {
        return $this->belongsTo(User::class, 'mentor_id');
    }

    public function mentees()
    {
        return $this->hasMany(User::class, 'mentor_id');
    }

    public function permits()
    {
        return $this->hasMany(Permit::class);
    }

    // === Helper methods ===
    public function hasPendingPermit(): bool
    {
        return $this->permits()
            ->whereIn('status', ['pending', 'approved_mentor'])
            ->exists();
    }

    public function isMentorOf(User $peserta): bool
    {
        return $this->role === 'mentor' && $peserta->mentor_id === $this->id;
    }

    /**
     * Get dashboard route based on user role
     */
    public function getDashboardRoute(): string
    {
        return match($this->role) {
            'peserta' => route('peserta.dashboard'),
            'mentor'  => route('mentor.dashboard'),
            'hcs'     => route('hcs.dashboard'),
            'satpam'  => route('satpam.dashboard'),
            default   => '/dashboard',
        };
    }
}