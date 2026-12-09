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
        Schema::create('pesanan', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pelanggan_id')->constrained('pelanggan')->onDelete('cascade');
            $table->foreignId('layanan_jasa_id')->constrained('layanan_jasa')->onDelete('cascade');
            $table->foreignId('mitra_id')->constrained('mitra_profiles')->onDelete('cascade');
            $table->foreignId('kategori_id')->constrained('kategori')->onDelete('cascade');
            $table->string('alamat');
            $table->decimal('harga', 10, 2);
            $table->enum('status', ['pending','diterima', 'proses', 'selesai', 'dibatalkan'])->default('pending');
            $table->date('tanggal_pengerjaan');
            $table->time('jam_kedatangan');
            $table->string('catatan');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pesanan');
    }
};
