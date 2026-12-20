
@extends('layouts.app')

@section('title', 'Edit Jenis Servis')

@section('isi_halaman')
<div class="container-fluid">
    <div class="card">
        <div class="card-header">
            <h5>Form Edit Jenis Servis</h5>
        </div>

        <div class="card-body">
            <form action="{{ route('jenis-servis.update', $jenisServis->id_jenis_servis) }}"
                  method="POST">
                @csrf
                @method('PUT')

                <div class="form-group mb-3">
                    <label>Nama Servis</label>
                    <input type="text" name="nama_servis" class="form-control"
                           value="{{ old('nama_servis', $jenisServis->nama_servis) }}"
                           required>
                </div>

                <div class="form-group mb-3">
                    <label>Deskripsi</label>
                    <textarea name="deskripsi" class="form-control"
                              rows="3">{{ old('deskripsi', $jenisServis->deskripsi) }}</textarea>
                </div>

                <div class="form-group mb-3">
                    <label>Harga Servis (Rp)</label>
                    <input type="number" name="harga_servis" class="form-control"
                           value="{{ old('harga_servis', $jenisServis->harga_servis) }}"
                           min="0" required>
                </div>

                <button type="submit" class="btn btn-primary">Update</button>
                <a href="{{ route('jenis-servis.index') }}" class="btn btn-secondary">
                    Kembali
                </a>
            </form>
        </div>
    </div>
</div>
@stop