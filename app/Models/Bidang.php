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
}