
@extends('layouts.app')

@section('title', 'Tambah Jenis Servis')

@section('isi_halaman')
<div class="container-fluid">
    <div class="card">
        <div class="card-header">
            <h5>Form Tambah Jenis Servis</h5>
        </div>

        <div class="card-body">
            <form action="{{ route('jenis-servis.store') }}" method="POST">
                @csrf

                <div class="form-group mb-3">
                    <label>Nama Servis</label>
                    <input type="text" name="nama_servis" class="form-control"
                           value="{{ old('nama_servis') }}" required>
                    @error('nama_servis')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <div class="form-group mb-3">
                    <label>Deskripsi</label>
                    <textarea name="deskripsi" class="form-control"
                              rows="3">{{ old('deskripsi') }}</textarea>
                </div>

                <div class="form-group mb-3">
                    <label>Harga Servis (Rp)</label>
                    <input type="number" name="harga_servis" class="form-control"
                           value="{{ old('harga_servis') }}" min="0" required>
                    @error('harga_servis')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <button type="submit" class="btn btn-primary">Simpan</button>
                <a href="{{ route('jenis-servis.index') }}" class="btn btn-secondary">
                    Kembali
                </a>
            </form>
        </div>
    </div>
</div>
@stop
