<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pemesanan', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->foreignId('jadwal_id')->constrained('jadwal_bus')->onDelete('cascade');
            $table->string('kode_booking')->unique(); // e.g. BG-123456
            $table->string('nama_penumpang');
            $table->string('jenis_id');              // NIK/KTP, SIM, Paspor
            $table->string('nomor_id');
            $table->string('kursi_dipilih');         // e.g. "L-1A, L-2B" (JSON string)
            $table->string('metode_pembayaran')->nullable();
            $table->integer('total_harga');
            $table->enum('status', ['pending', 'confirmed', 'cancelled'])->default('pending');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pemesanan');
    }
};
