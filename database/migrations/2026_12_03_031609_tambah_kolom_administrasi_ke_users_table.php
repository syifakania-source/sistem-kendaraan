<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            if (! Schema::hasColumn('users', 'nip')) {
                $table->string('nip', 30)->nullable()->unique();
            }
            if (! Schema::hasColumn('users', 'unit_kerja')) {
                $table->string('unit_kerja', 100)->nullable();
            }
            if (! Schema::hasColumn('users', 'atasan_id')) {
                $table->unsignedBigInteger('atasan_id')->nullable();
            }
            if (! Schema::hasColumn('users', 'is_active')) {
                $table->boolean('is_active')->default(true);
            }
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            foreach (['unit_kerja', 'atasan_id', 'is_active'] as $kolom) {
                if (Schema::hasColumn('users', $kolom)) {
                    $table->dropColumn($kolom);
                }
            }
        });
    }
};