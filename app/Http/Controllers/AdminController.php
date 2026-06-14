<?php

namespace App\Http\Controllers;

use App\Models\JadwalBus;
use App\Models\Pemesanan;

class AdminController extends Controller
{
    // Halaman Admin: tabel Ekspedisi + Riwayat Penumpang
    public function index()
    {
        // Data ekspedisi (jadwal bus) + hitung kursi terisi
        $ekspedisi = JadwalBus::orderBy('jam_berangkat')->get()->map(function ($j) {
            $kursiTerisi = $j->pemesanan()->where('status', 'confirmed')->count();
            $j->kursi_terisi   = $kursiTerisi;
            $j->kursi_tersedia = $j->total_kursi - $kursiTerisi;
            return $j;
        });

        // Data riwayat penumpang (semua pemesanan)
        $penumpang = Pemesanan::with('jadwal', 'user')
            ->orderByDesc('created_at')
            ->get();

        return view('admin.index', compact('ekspedisi', 'penumpang'));
    }
}
