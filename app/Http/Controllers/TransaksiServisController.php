<?php

namespace App\Http\Controllers;

use App\Models\TransaksiServis;
use App\Models\Kendaraan;
use App\Models\Mekanik;
use App\Models\JenisServis;
use Illuminate\Http\Request;

class TransaksiServisController extends Controller
{
    // Menampilkan seluruh transaksi servis
    public function index()
    {
        $transaksiServis = TransaksiServis::with([
            'kendaraan.pelanggan',
            'mekanik',
            'jenisServis'
        ])->latest()->get();

        return view('transaksi-servis.index', compact('transaksiServis'));
    }

    // Menampilkan form tambah transaksi
    public function create()
    {
        $kendaraan = Kendaraan::with('pelanggan')->get();
        $mekanik = Mekanik::all();
        $jenisServis = JenisServis::all();

        return view('transaksi-servis.create', compact(
            'kendaraan',
            'mekanik',
            'jenisServis'
        ));
    }

    // Menyimpan transaksi baru
    public function store(Request $request)
    {
        $request->validate([
            'id_kendaraan' => 'required|exists:kendaraan,id_kendaraan',
            'id_mekanik' => 'required|exists:mekanik,id_mekanik',
            'id_jenis_servis' => 'required|exists:jenis_servis,id_jenis_servis',
            'tanggal_servis' => 'required|date',
            'keluhan' => 'nullable|string',
        ]);

        $jenisServis = JenisServis::findOrFail($request->id_jenis_servis);

        TransaksiServis::create([
            'id_kendaraan' => $request->id_kendaraan,
            'id_mekanik' => $request->id_mekanik,
            'id_jenis_servis' => $request->id_jenis_servis,
            'tanggal_servis' => $request->tanggal_servis,
            'keluhan' => $request->keluhan,
            'total_biaya' => $jenisServis->harga_servis,
            'status' => 'menunggu',
            'status_pembayaran' => 'sudah_dibayar',
            'tanggal_pembayaran' => now(),
        ]);

        return redirect()->route('transaksi-servis.index')
            ->with('success', 'Transaksi servis berhasil dicatat dan pembayaran telah diterima.');
    }

    // Menampilkan detail transaksi
    public function show($id)
    {
        $transaksiServis = TransaksiServis::with([
            'kendaraan.pelanggan',
            'mekanik',
            'jenisServis'
        ])->findOrFail($id);

        return view('transaksi-servis.show', compact('transaksiServis'));
    }

    // Menampilkan form edit transaksi
    public function edit($id)
    {
        $transaksiServis = TransaksiServis::with([
            'kendaraan.pelanggan',
            'mekanik',
            'jenisServis'
        ])->findOrFail($id);

        $kendaraan = Kendaraan::with('pelanggan')->get();
        $mekanik = Mekanik::all();
        $jenisServis = JenisServis::all();

        return view('transaksi-servis.edit', compact(
            'transaksiServis',
            'kendaraan',
            'mekanik',
            'jenisServis'
        ));
    }

    // Memperbarui transaksi
    public function update(Request $request, $id)
    {
        $transaksiServis = TransaksiServis::findOrFail($id);

        $request->validate([
            'id_kendaraan' => 'required|exists:kendaraan,id_kendaraan',
            'id_mekanik' => 'required|exists:mekanik,id_mekanik',
            'id_jenis_servis' => 'required|exists:jenis_servis,id_jenis_servis',
            'tanggal_servis' => 'required|date',
            'keluhan' => 'nullable|string',
            'status' => 'required|in:menunggu,dikerjakan,selesai,dibatalkan',
        ]);

        $jenisServis = JenisServis::findOrFail($request->id_jenis_servis);

        $transaksiServis->update([
            'id_kendaraan' => $request->id_kendaraan,
            'id_mekanik' => $request->id_mekanik,
            'id_jenis_servis' => $request->id_jenis_servis,
            'tanggal_servis' => $request->tanggal_servis,
            'keluhan' => $request->keluhan,
            'total_biaya' => $jenisServis->harga_servis,
            'status' => $request->status,
        ]);

        return redirect()->route('transaksi-servis.index')
            ->with('success', 'Transaksi servis berhasil diperbarui.');
    }

    // Menghapus transaksi
    public function destroy($id)
    {
        $transaksiServis = TransaksiServis::findOrFail($id);
        $transaksiServis->delete();

        return redirect()->route('transaksi-servis.index')
            ->with('success', 'Transaksi servis berhasil dihapus.');
    }
}
