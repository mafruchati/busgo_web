<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('jadwal_bus', function (Blueprint $table) {
            $table->id();
            $table->string('kota_asal');
            $table->string('kota_tujuan');
            $table->string('terminal');
            $table->string('jam_berangkat');    // e.g. "14:00"
            $table->string('jam_tiba');         // e.g. "14:30"
            $table->string('travel_time');      // e.g. "30 min"
            $table->string('tanggal_label');    // e.g. "25 Mar, 12:30 PM"
            $table->integer('harga');           // dalam rupiah, e.g. 150000
            $table->integer('total_kursi')->default(40);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('jadwal_bus');
    }
};
