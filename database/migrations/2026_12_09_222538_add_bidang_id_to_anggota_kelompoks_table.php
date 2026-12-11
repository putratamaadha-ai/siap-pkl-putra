<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('anggota_kelompoks', function (Blueprint $table) {
            $table->foreignId('bidang_id')
                ->nullable()
                ->after('pendaftaran_id')
                ->constrained('bidangs')
                ->nullOnDelete();
        });

        DB::statement('
            UPDATE anggota_kelompoks ak
            JOIN pendaftarans p ON p.id = ak.pendaftaran_id
            SET ak.bidang_id = p.bidang_id
            WHERE ak.bidang_id IS NULL
        ');
    }

    public function down(): void
    {
        Schema::table('anggota_kelompoks', function (Blueprint $table) {
            $table->dropConstrainedForeignId('bidang_id');
        });
    }
};