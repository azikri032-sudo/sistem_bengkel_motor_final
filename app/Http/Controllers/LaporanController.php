<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\TransaksiServis;
use App\Models\Mekanik;

class LaporanController extends Controller
{
    // Laporan servis berdasarkan periode
    public function servis(Request $request)
    {
        $query = TransaksiServis::with([
            'kendaraan.pelanggan',
            'mekanik',
            'jenisServis'
        ]);

        if ($request->tanggal_awal) {
            $query->whereDate('tanggal_servis', '>=', $request->tanggal_awal);
        }

        if ($request->tanggal_akhir) {
            $query->whereDate('tanggal_servis', '<=', $request->tanggal_akhir);
        }

        $transaksiServis = $query->latest()->get();

        return view('laporan.servis', compact('transaksiServis'));
    }

    // Laporan pendapatan
    public function pendapatan(Request $request)
    {
        $query = TransaksiServis::where('status_pembayaran', 'sudah_dibayar')
            ->where('status', '!=', 'dibatalkan');

        if ($request->tanggal_awal) {
            $query->whereDate('tanggal_pembayaran', '>=', $request->tanggal_awal);
        }

        if ($request->tanggal_akhir) {
            $query->whereDate('tanggal_pembayaran', '<=', $request->tanggal_akhir);
        }

        $transaksiServis = $query->latest()->get();

        $totalPendapatan = $query->sum('total_biaya');

        return view('laporan.pendapatan', compact(
            'transaksiServis',
            'totalPendapatan'
        ));
    }

    // Laporan kinerja mekanik
    public function mekanik(Request $request)
    {
        $query = TransaksiServis::where('status', 'selesai');

        if ($request->tanggal_awal) {
            $query->whereDate('tanggal_servis', '>=', $request->tanggal_awal);
        }

        if ($request->tanggal_akhir) {
            $query->whereDate('tanggal_servis', '<=', $request->tanggal_akhir);
        }

        $transaksiServis = $query->with(['mekanik', 'jenisServis'])->get();

        $kinerjaMekanik = Mekanik::withCount([
            'transaksiServis as jumlah_servis' => function ($q) use ($request) {
                $q->where('status', 'selesai');

                if ($request->tanggal_awal) {
                    $q->whereDate('tanggal_servis', '>=', $request->tanggal_awal);
                }

                if ($request->tanggal_akhir) {
                    $q->whereDate('tanggal_servis', '<=', $request->tanggal_akhir);
                }
            }
        ])->get();

        return view('laporan.mekanik', compact(
            'transaksiServis',
            'kinerjaMekanik'
        ));
    }
}
