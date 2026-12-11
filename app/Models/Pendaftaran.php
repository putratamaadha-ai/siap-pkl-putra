<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable([
    'user_id',
    'bidang_id',
    'asal_sekolah_kampus',
    'jurusan',
    'no_hp',
    'tanggal_mulai',
    'tanggal_selesai',
    'status',
    'catatan_admin',
])]
class Pendaftaran extends Model
{
    protected function casts(): array
    {
        return [
            'tanggal_mulai' => 'date',
            'tanggal_selesai' => 'date',
        ];
    }

    public function getDurasiHariAttribute(): ?int
    {
        if (! $this->tanggal_mulai || ! $this->tanggal_selesai) {
            return null;
        }

        $start = $this->tanggal_mulai->copy()->startOfDay();
        $end = $this->tanggal_selesai->copy()->startOfDay();

        if ($end->lt($start)) {
            return 0;
        }

        return (int) $start->diffInDays($end) + 1;
    }

    public function getDurasiTextAttribute(): ?string
    {
        $totalHari = $this->durasi_hari;
        if ($totalHari === null) {
            return null;
        }

        if ($totalHari <= 0) {
            return '0 hari';
        }

        $start = $this->tanggal_mulai->copy()->startOfDay();
        $endInclusive = $this->tanggal_selesai->copy()->startOfDay()->addDay();
        $interval = $start->diff($endInclusive);

        $parts = [];
        if ($interval->y > 0) {
            $parts[] = $interval->y . ' tahun';
        }
        if ($interval->m > 0) {
            $parts[] = $interval->m . ' bulan';
        }
        if ($interval->d > 0) {
            $parts[] = $interval->d . ' hari';
        }

        $ringkasan = count($parts) > 0 ? implode(' ', $parts) : $totalHari . ' hari';

        return count($parts) > 0 && ($interval->y > 0 || $interval->m > 0)
            ? "{$ringkasan} ({$totalHari} hari)"
            : "{$totalHari} hari";
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function bidang(): BelongsTo
    {
        return $this->belongsTo(Bidang::class);
    }

    public function anggotaKelompoks(): HasMany
    {
        return $this->hasMany(AnggotaKelompok::class);
    }

    public function berkasPendaftarans(): HasMany
    {
        return $this->hasMany(BerkasPendaftaran::class);
    }
}