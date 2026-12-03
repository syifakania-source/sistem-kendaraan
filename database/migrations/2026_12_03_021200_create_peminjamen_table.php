<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('peminjamen', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();

            $table->string('jenis', 20); // kendaraan | driver | keduanya
            $table->string('nama', 120);
            $table->string('nip', 30);
            $table->string('unit_kerja', 100);
            $table->string('telepon', 30);
            $table->string('email', 120);

            $table->dateTime('waktu_berangkat');
            $table->dateTime('waktu_kembali');
            $table->string('kendaraan', 120)->nullable();
            $table->string('driver', 120)->nullable();
            $table->string('lokasi', 150);
            $table->string('keperluan', 500);

            $table->string('status', 20)->default('menunggu'); // menunggu | disetujui | ditolak
            $table->text('catatan_pga')->nullable();
            $table->foreignId('diproses_oleh')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('diproses_at')->nullable();

            $table->timestamps();
            $table->index(['status', 'created_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('peminjamen');
    }
};