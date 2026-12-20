
@extends('layouts.app')

@section('title', 'Edit Mekanik')

@section('isi_halaman')
<div class="container-fluid">
    <div class="card">
        <div class="card-header">
            <h5>Form Edit Mekanik</h5>
        </div>

        <div class="card-body">
            <form action="{{ route('mekanik.update', $mekanik->id_mekanik) }}"
                  method="POST">
                @csrf
                @method('PUT')

                <div class="form-group mb-3">
                    <label>Nama Mekanik</label>
                    <input type="text" name="nama_mekanik"
                           class="form-control"
                           value="{{ old('nama_mekanik', $mekanik->nama_mekanik) }}"
                           required>
                </div>

                <div class="form-group mb-3">
                    <label>Nomor HP</label>
                    <input type="text" name="no_hp"
                           class="form-control"
                           value="{{ old('no_hp', $mekanik->no_hp) }}"
                           required>
                </div>

                <div class="form-group mb-3">
                    <label>Alamat</label>
                    <textarea name="alamat" class="form-control"
                              rows="3">{{ old('alamat', $mekanik->alamat) }}</textarea>
                </div>

                <button type="submit" class="btn btn-primary">
                    Update
                </button>

                <a href="{{ route('mekanik.index') }}" class="btn btn-secondary">
                    Kembali
                </a>
            </form>
        </div>
    </div>
</div>
@stop
