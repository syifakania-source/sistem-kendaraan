<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            if (! Schema::hasColumn('users', 'no_wa')) {
                $table->string('no_wa', 30)->nullable()->after('nip');
            }

            if (! Schema::hasColumn('users', 'divisi')) {
                $table->string('divisi', 100)->nullable()->after('no_wa');
            }

            if (! Schema::hasColumn('users', 'is_active')) {
                $table->boolean('is_active')->default(true)->after('role');
            }
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            if (Schema::hasColumn('users', 'is_active')) {
                $table->dropColumn('is_active');
            }

            if (Schema::hasColumn('users', 'divisi')) {
                $table->dropColumn('divisi');
            }

            if (Schema::hasColumn('users', 'no_wa')) {
                $table->dropColumn('no_wa');
            }
        });
    }
};