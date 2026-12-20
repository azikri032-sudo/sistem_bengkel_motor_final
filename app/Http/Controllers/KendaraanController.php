<?php

namespace App\Http\Controllers;

use App\Models\Kendaraan;
use App\Models\Pelanggan;
use Illuminate\Http\Request;

class KendaraanController extends Controller
{
    public function index()
    {
        $kendaraan = Kendaraan::with('pelanggan')->latest()->get();
        return view('kendaraan.index', compact('kendaraan'));
    }

    public function create()
    {
        $pelanggan = Pelanggan::all();
        return view('kendaraan.create', compact('pelanggan'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'id_pelanggan' => 'required|exists:pelanggan,id_pelanggan',
            'nomor_polisi' => 'required|unique:kendaraan,nomor_polisi',
            'merk_motor' => 'required',
            'tipe_motor' => 'required',
            'tahun_motor' => 'nullable|digits:4',
        ]);

        Kendaraan::create($request->all());

        return redirect()->route('kendaraan.index')
            ->with('success', 'Data kendaraan berhasil ditambahkan.');
    }

    public function show($id)
    {
        $kendaraan = Kendaraan::with('pelanggan')->findOrFail($id);
        return view('kendaraan.show', compact('kendaraan'));
    }

    public function edit($id)
    {
        $kendaraan = Kendaraan::findOrFail($id);
        $pelanggan = Pelanggan::all();

        return view('kendaraan.edit', compact('kendaraan', 'pelanggan'));
    }

    public function update(Request $request, $id)
    {
        $kendaraan = Kendaraan::findOrFail($id);

        $request->validate([
            'id_pelanggan' => 'required|exists:pelanggan,id_pelanggan',
            'nomor_polisi' => 'required|unique:kendaraan,nomor_polisi,' . $id . ',id_kendaraan',
            'merk_motor' => 'required',
            'tipe_motor' => 'required',
            'tahun_motor' => 'nullable|digits:4',
        ]);

        $kendaraan->update($request->all());

        return redirect()->route('kendaraan.index')
            ->with('success', 'Data kendaraan berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $kendaraan = Kendaraan::findOrFail($id);
        $kendaraan->delete();

        return redirect()->route('kendaraan.index')
            ->with('success', 'Data kendaraan berhasil dihapus.');
    }
}