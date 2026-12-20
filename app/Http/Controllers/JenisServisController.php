<?php

namespace App\Http\Controllers;

use App\Models\JenisServis;
use Illuminate\Http\Request;

class JenisServisController extends Controller
{
    public function index()
    {
        $jenisServis = JenisServis::latest()->get();
        return view('jenis-servis.index', compact('jenisServis'));
    }

    public function create()
    {
        return view('jenis-servis.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_servis' => 'required',
            'deskripsi' => 'nullable',
            'harga_servis' => 'required|numeric|min:0',
        ]);

        JenisServis::create($request->all());

        return redirect()->route('jenis-servis.index')
            ->with('success', 'Jenis servis berhasil ditambahkan.');
    }

    public function show($id)
    {
        $jenisServis = JenisServis::findOrFail($id);
        return view('jenis-servis.show', compact('jenisServis'));
    }

    public function edit($id)
    {
        $jenisServis = JenisServis::findOrFail($id);
        return view('jenis-servis.edit', compact('jenisServis'));
    }

    public function update(Request $request, $id)
    {
        $jenisServis = JenisServis::findOrFail($id);

        $request->validate([
            'nama_servis' => 'required',
            'deskripsi' => 'nullable',
            'harga_servis' => 'required|numeric|min:0',
        ]);

        $jenisServis->update($request->all());

        return redirect()->route('jenis-servis.index')
            ->with('success', 'Jenis servis berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $jenisServis = JenisServis::findOrFail($id);
        $jenisServis->delete();

        return redirect()->route('jenis-servis.index')
            ->with('success', 'Jenis servis berhasil dihapus.');
    }
}