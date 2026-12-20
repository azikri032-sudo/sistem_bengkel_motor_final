
@extends('layouts.app')

@section('title', 'Tambah Mekanik')

@section('isi_halaman')
<div class="container-fluid">
    <div class="card">
        <div class="card-header">
            <h5>Form Tambah Mekanik</h5>
        </div>

        <div class="card-body">
            <form action="{{ route('mekanik.store') }}" method="POST">
                @csrf

                <div class="form-group mb-3">
                    <label>Nama Mekanik</label>
                    <input type="text" name="nama_mekanik"
                           class="form-control"
                           value="{{ old('nama_mekanik') }}" required>
                    @error('nama_mekanik')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <div class="form-group mb-3">
                    <label>Nomor HP</label>
                    <input type="text" name="no_hp"
                           class="form-control"
                           value="{{ old('no_hp') }}" required>
                    @error('no_hp')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <div class="form-group mb-3">
                    <label>Alamat</label>
                    <textarea name="alamat" class="form-control"
                              rows="3">{{ old('alamat') }}</textarea>
                    @error('alamat')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <button type="submit" class="btn btn-primary">
                    Simpan
                </button>

                <a href="{{ route('mekanik.index') }}" class="btn btn-secondary">
                    Kembali
                </a>
            </form>
        </div>
    </div>
</div>
@stop
