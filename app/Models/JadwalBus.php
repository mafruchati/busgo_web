<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class JadwalBus extends Model
{
    protected $table = 'jadwal_bus';

    protected $fillable = [
        'kota_asal', 'kota_tujuan', 'terminal',
        'jam_berangkat', 'jam_tiba', 'travel_time',
        'tanggal_label', 'harga', 'total_kursi',
    ];

    public function pemesanan()
    {
        return $this->hasMany(Pemesanan::class, 'jadwal_id');
    }

    /**
     * Kursi yang sudah dipesan pada jadwal ini.
     * Mengembalikan array flat semua kode kursi yg sudah diambil.
     */
    public function kursiTerisi(): array
    {
        $semua = [];
        foreach ($this->pemesanan()->where('status', '!=', 'cancelled')->get() as $p) {
            $kursi = explode(',', $p->kursi_dipilih);
            foreach ($kursi as $k) {
                $semua[] = trim($k);
            }
        }
        return $semua;
    }

    /**
     * Format harga → "Rp 150.000"
     */
    public function getHargaFormatAttribute(): string
    {
        return 'Rp ' . number_format($this->harga, 0, ',', '.');
    }

    /**
     * Rute lengkap → "Jakarta ➔ Solo"
     */
    public function getRuteAttribute(): string
    {
        return $this->kota_asal . ' ➔ ' . $this->kota_tujuan;
    }
}
