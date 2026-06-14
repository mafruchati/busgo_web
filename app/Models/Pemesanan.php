<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pemesanan extends Model
{
    protected $table = 'pemesanan';

    protected $fillable = [
        'user_id', 'jadwal_id', 'kode_booking',
        'nama_penumpang', 'jenis_id', 'nomor_id',
        'kursi_dipilih', 'metode_pembayaran',
        'total_harga', 'status',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function jadwal()
    {
        return $this->belongsTo(JadwalBus::class, 'jadwal_id');
    }

    /**
     * Kursi dipilih sebagai array
     */
    public function getKursiArrayAttribute(): array
    {
        return array_map('trim', explode(',', $this->kursi_dipilih));
    }

    /**
     * Format harga → "Rp 150.000"
     */
    public function getHargaFormatAttribute(): string
    {
        return 'Rp ' . number_format($this->total_harga, 0, ',', '.');
    }

    /**
     * Generate kode booking unik
     */
    public static function generateKode(): string
    {
        return 'BG-' . strtoupper(substr(uniqid(), -6));
    }
}
