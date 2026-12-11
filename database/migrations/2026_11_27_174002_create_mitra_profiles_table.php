<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('mitra_profiles', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->enum('status_langganan', ['gratis', 'pro', 'bisnis'])->default('gratis');
            $table->enum('status', ['pending', 'approved', 'rejected', 'blokir'])->default('pending');
            $table->string('nama_mitra');
            $table->string('nama_usaha');
            $table->string('no_telp');
            $table->string('alamat')->nullable();
            $table->string('NIK')->unique();
            $table->string('foto_ktp');
            $table->string('deskripsi')->nullable();
            $table->string('jam_operasional_buka')->nullable();
            $table->string('jam_operasional_tutup')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('mitra_profiles');
    }
};
