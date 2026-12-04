<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('peminjamen', function (Blueprint $table) {
            if (! Schema::hasColumn('peminjamen', 'kendaraan_kode')) {
                $table->string('kendaraan_kode', 20)->nullable();
            }
            if (! Schema::hasColumn('peminjamen', 'dikembalikan_at')) {
                $table->timestamp('dikembalikan_at')->nullable();
            }
            if (! Schema::hasColumn('peminjamen', 'catatan_kondisi')) {
                $table->text('catatan_kondisi')->nullable();
            }
            if (! Schema::hasColumn('peminjamen', 'dikembalikan_dicatat_oleh')) {
                $table->unsignedBigInteger('dikembalikan_dicatat_oleh')->nullable();
            }
        });
    }

    public function down(): void
    {
        Schema::table('peminjamen', function (Blueprint $table) {
            foreach (['dikembalikan_dicatat_oleh', 'catatan_kondisi', 'dikembalikan_at'] as $kolom) {
                if (Schema::hasColumn('peminjamen', $kolom)) {
                    $table->dropColumn($kolom);
                }
            }
        });
    }
};