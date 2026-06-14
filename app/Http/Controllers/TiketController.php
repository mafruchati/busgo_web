<?php

namespace App\Http\Controllers;

use App\Models\Pemesanan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TiketController extends Controller
{
    // Halaman riwayat tiket user yang login
    public function index()
    {
        $tiket = Pemesanan::with('jadwal')
            ->where('user_id', Auth::id())
            ->where('status', 'confirmed')
            ->latest()
            ->get();

        return view('tiket.index', compact('tiket'));
    }
}
