<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Casts\Attribute;

class Permit extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id', 'tanggal', 'jam_keluar', 'jam_kembali', 'keperluan',
        'status', 'alasan_mentor', 'alasan_hcs', 'kode_unik',
        'approved_mentor_at', 'approved_hcs_at', 'approved_by_mentor', 'approved_by_hcs'
    ];

    protected $casts = [
        'tanggal' => 'date',
        'jam_keluar' => 'datetime:H:i',
        'jam_kembali' => 'datetime:H:i',
        'approved_mentor_at' => 'datetime',
        'approved_hcs_at' => 'datetime',
    ];

    // === Relasi ===
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function mentorApprover()
    {
        return $this->belongsTo(User::class, 'approved_by_mentor');
    }

    public function hcsApprover()
    {
        return $this->belongsTo(User::class, 'approved_by_hcs');
    }

    // === Helper ===
    public function isFullyApproved(): bool
    {
        return $this->status === 'approved_hcs';
    }

    // Mutator untuk generate kode unik otomatis saat HCS approve
    public static function generateUniqueCode(): string
    {
        do {
            $code = 'LEN-' . strtoupper(substr(md5(uniqid()), 0, 10));
        } while (self::where('kode_unik', $code)->exists());

        return $code;
    }
}