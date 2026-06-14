<?php

namespace App\Http\Controllers;

use App\Models\JadwalBus;
use App\Models\Pemesanan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PemesananController extends Controller
{
    // ────────────────────────────────────────────────────────────────
    // 1. PEMILIHAN KURSI
    //    GET /pemesanan/{jadwal}/kursi
    // ────────────────────────────────────────────────────────────────
    public function kursi(JadwalBus $jadwal)
    {
        // Kursi yang sudah terisi dari DB
        $kursiTerisi = $jadwal->kursiTerisi();

        // Layout kursi: 5 baris × 4 kolom (sama seperti Flutter)
        // 0 = kosong, 1 = terisi (dari DB), 2 = dipilih user (di-handle JS)
        $lowerSeats = [
            [1, 0, 0, 0],
            [0, 0, 0, 1],
            [0, 0, 0, 0],
            [1, 1, 0, 0],
            [0, 0, 0, 1],
        ];
        $upperSeats = [
            [0, 0, 0, 0],
            [1, 1, 1, 1],
            [0, 0, 0, 0],
            [0, 0, 0, 0],
            [0, 0, 1, 0],
        ];

        // Tandai kursi dari DB sebagai terisi juga
        foreach ($kursiTerisi as $kode) {
            // kode format: L-1A atau U-2C
            preg_match('/([LU])-(\d)([A-D])/', $kode, $m);
            if (count($m) === 4) {
                $deck = $m[1];
                $row  = (int)$m[2] - 1;
                $col  = ord($m[3]) - 65;
                if ($deck === 'L' && isset($lowerSeats[$row][$col])) {
                    $lowerSeats[$row][$col] = 1;
                } elseif ($deck === 'U' && isset($upperSeats[$row][$col])) {
                    $upperSeats[$row][$col] = 1;
                }
            }
        }

        return view('pemesanan.kursi', compact('jadwal', 'lowerSeats', 'upperSeats'));
    }

    // ────────────────────────────────────────────────────────────────
    // 2. PEMBAYARAN
    //    GET /pemesanan/{jadwal}/pembayaran
    //    Menerima: kursi_dipilih, nama, jenis_id, nomor_id dari query string
    // ────────────────────────────────────────────────────────────────
    public function pembayaran(Request $request, JadwalBus $jadwal)
    {
        $request->validate([
            'kursi_dipilih' => 'required',
            'nama'          => 'required|string',
            'jenis_id'      => 'required|string',
            'nomor_id'      => 'required|string',
        ]);

        $kursiDipilih = $request->kursi_dipilih; // comma-separated string
        $nama         = $request->nama;
        $jenisId      = $request->jenis_id;
        $nomorId      = $request->nomor_id;
        $jumlahKursi  = count(array_filter(explode(',', $kursiDipilih)));

        $metodeList = [
            'Transfer Bank' => ['BCA', 'Mandiri', 'BNI', 'BRI'],
            'QRIS'          => ['QRIS'],
            'Dompet Digital' => ['GoPay', 'OVO', 'Dana', 'ShopeePay'],
        ];

        return view('pemesanan.pembayaran', compact(
            'jadwal', 'kursiDipilih', 'nama', 'jenisId', 'nomorId',
            'jumlahKursi', 'metodeList'
        ));
    }

    // ────────────────────────────────────────────────────────────────
    // 3. KONFIRMASI
    //    POST /pemesanan/{jadwal}/konfirmasi
    // ────────────────────────────────────────────────────────────────
    public function konfirmasi(Request $request, JadwalBus $jadwal)
    {
        $request->validate([
            'kursi_dipilih'      => 'required',
            'nama'               => 'required|string',
            'jenis_id'           => 'required|string',
            'nomor_id'           => 'required|string',
            'metode_pembayaran'  => 'required|string',
        ]);

        $jumlahKursi = count(array_filter(explode(',', $request->kursi_dipilih)));
        $totalHarga  = $jadwal->harga * $jumlahKursi;

        return view('pemesanan.konfirmasi', [
            'jadwal'            => $jadwal,
            'kursiDipilih'      => $request->kursi_dipilih,
            'nama'              => $request->nama,
            'jenisId'           => $request->jenis_id,
            'nomorId'           => $request->nomor_id,
            'metodePembayaran'  => $request->metode_pembayaran,
            'totalHarga'        => $totalHarga,
        ]);
    }

    // ────────────────────────────────────────────────────────────────
    // 4. SIMPAN & SUKSES
    //    POST /pemesanan/{jadwal}/simpan
    // ────────────────────────────────────────────────────────────────
    public function simpan(Request $request, JadwalBus $jadwal)
    {
        $request->validate([
            'kursi_dipilih'     => 'required',
            'nama'              => 'required|string',
            'jenis_id'          => 'required|string',
            'nomor_id'          => 'required|string',
            'metode_pembayaran' => 'required|string',
        ]);

        $jumlahKursi = count(array_filter(explode(',', $request->kursi_dipilih)));
        $totalHarga  = $jadwal->harga * $jumlahKursi;

        $pemesanan = Pemesanan::create([
            'user_id'           => Auth::id(),
            'jadwal_id'         => $jadwal->id,
            'kode_booking'      => Pemesanan::generateKode(),
            'nama_penumpang'    => $request->nama,
            'jenis_id'          => $request->jenis_id,
            'nomor_id'          => $request->nomor_id,
            'kursi_dipilih'     => $request->kursi_dipilih,
            'metode_pembayaran' => $request->metode_pembayaran,
            'total_harga'       => $totalHarga,
            'status'            => 'confirmed',
        ]);

        return redirect()->route('pemesanan.sukses', $pemesanan->id);
    }

    // ────────────────────────────────────────────────────────────────
    // 5. HALAMAN SUKSES
    //    GET /pemesanan/sukses/{pemesanan}
    // ────────────────────────────────────────────────────────────────
    public function sukses(Pemesanan $pemesanan)
    {
        // Pastikan hanya pemilik yang bisa lihat
        abort_if($pemesanan->user_id !== Auth::id(), 403);

        return view('pemesanan.sukses', compact('pemesanan'));
    }
}
