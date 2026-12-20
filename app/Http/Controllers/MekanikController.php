<?php

namespace App\Http\Controllers;

use App\Models\Mekanik;
use Illuminate\Http\Request;

class MekanikController extends Controller
{
    public function index()
    {
        $mekanik = Mekanik::latest()->get();
        return view('mekanik.index', compact('mekanik'));
    }

    public function create()
    {
        return view('mekanik.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_mekanik' => 'required',
            'no_hp' => 'required|max:20',
            'alamat' => 'nullable',
        ]);

        Mekanik::create($request->all());

        return redirect()->route('mekanik.index')
            ->with('success', 'Data mekanik berhasil ditambahkan.');
    }

    public function show($id)
    {
        $mekanik = Mekanik::findOrFail($id);
        return view('mekanik.show', compact('mekanik'));
    }

    public function edit($id)
    {
        $mekanik = Mekanik::findOrFail($id);
        return view('mekanik.edit', compact('mekanik'));
    }

    public function update(Request $request, $id)
    {
        $mekanik = Mekanik::findOrFail($id);

        $request->validate([
            'nama_mekanik' => 'required',
            'no_hp' => 'required|max:20',
            'alamat' => 'nullable',
        ]);

        $mekanik->update($request->all());

        return redirect()->route('mekanik.index')
            ->with('success', 'Data mekanik berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $mekanik = Mekanik::findOrFail($id);
        $mekanik->delete();

        return redirect()->route('mekanik.index')
            ->with('success', 'Data mekanik berhasil dihapus.');
    }
}