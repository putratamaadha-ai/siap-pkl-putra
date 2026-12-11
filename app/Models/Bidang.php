<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['nama_bidang', 'deskripsi', 'kuota', 'is_aktif'])]
class Bidang extends Model
{
    protected function casts(): array
    {
        return [
            'kuota' => 'integer',
            'is_aktif' => 'boolean',
        ];
    }

    public function pendaftarans(): HasMany
    {
        return $this->hasMany(Pendaftaran::class);
    }

    public function anggotaKelompoks(): HasMany
    {
        return $this->hasMany(AnggotaKelompok::class);
    }

    /**
     * Hitung total orang (ketua + anggota) yang menempati bidang ini
     * pada pendaftaran berstatus 'menunggu' atau 'diterima'.
     */
    public function slotTerpakai(?int $excludePendaftaranId = null, ?int $excludeAnggotaId = null): int
    {
        $ketuaQuery = Pendaftaran::where('bidang_id', $this->id)
            ->whereIn('status', ['menunggu', 'diterima']);

        if ($excludePendaftaranId !== null) {
            $ketuaQuery->where('id', '!=', $excludePendaftaranId);
        }

        $anggotaQuery = AnggotaKelompok::whereHas('pendaftaran', function ($q) use ($excludePendaftaranId) {
            $q->whereIn('status', ['menunggu', 'diterima']);
            if ($excludePendaftaranId !== null) {
                $q->where('id', '!=', $excludePendaftaranId);
            }
        })->where(function ($q) {
            $q->where('bidang_id', $this->id)
                ->orWhere(function ($sub) {
                    $sub->whereNull('bidang_id')
                        ->whereHas('pendaftaran', fn ($p) => $p->where('bidang_id', $this->id));
                });
        });

        if ($excludeAnggotaId !== null) {
            $anggotaQuery->where('id', '!=', $excludeAnggotaId);
        }

        return $ketuaQuery->count() + $anggotaQuery->count();
    }

    public function sisaKuota(?int $excludePendaftaranId = null, ?int $excludeAnggotaId = null): int
    {
        return max(0, (int) $this->kuota - $this->slotTerpakai($excludePendaftaranId, $excludeAnggotaId));
    }
}