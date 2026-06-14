<?php

namespace App\Http\Controllers;

use App\Models\JadwalBus;
use Illuminate\Http\Request;

class BerandaController extends Controller
{
    // ── Halaman Beranda: tampilkan semua jadwal, bisa di-filter via search ──
    public function index(Request $request)
    {
        $search = $request->get('search', '');

        $jadwal = JadwalBus::query()
            ->when($search, function ($q) use ($search) {
                $q->where(function ($q2) use ($search) {
                    $q2->where('kota_asal', 'like', "%{$search}%")
                       ->orWhere('kota_tujuan', 'like', "%{$search}%");
                });
            })
            ->get();

        return view('beranda.index', compact('jadwal', 'search'));
    }
}
