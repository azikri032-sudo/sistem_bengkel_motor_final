<?php

namespace App\Http\Controllers;

use App\Models\Pelanggan;
use App\Models\Kendaraan;
use App\Models\Mekanik;
use App\Models\TransaksiServis;

class DashboardController extends Controller
{
    public function index()
    {
        $totalPelanggan = Pelanggan::count();

        $totalKendaraan = Kendaraan::count();

        $totalMekanik = Mekanik::count();

        $totalTransaksi = TransaksiServis::count();

        $servisMenunggu = TransaksiServis::where('status', 'menunggu')->count();

        $servisDikerjakan = TransaksiServis::where('status', 'dikerjakan')->count();

        $servisSelesai = TransaksiServis::where('status', 'selesai')->count();

        $totalPendapatan = TransaksiServis::where(
            'status_pembayaran',
            'sudah_dibayar'
        )
        ->where('status', '!=', 'dibatalkan')
        ->sum('total_biaya');

        $transaksiTerbaru = TransaksiServis::with([
            'kendaraan.pelanggan',
            'mekanik',
            'jenisServis'
        ])->latest()->take(5)->get();

        return view('dashboard.index', compact(
            'totalPelanggan',
            'totalKendaraan',
            'totalMekanik',
            'totalTransaksi',
            'servisMenunggu',
            'servisDikerjakan',
            'servisSelesai',
            'totalPendapatan',
            'transaksiTerbaru'
        ));
    }
}
