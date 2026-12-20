
@extends('layouts.app')

@section('title', 'Edit Pelanggan')

@section('isi_halaman')

<div class="container-fluid">

    <div class="card">
        <div class="card-header">
            <h3 class="card-title">Edit Data Pelanggan</h3>
        </div>

        <form action="{{ route('pelanggan.update', $pelanggan->id_pelanggan) }}"
              method="POST">
            @csrf
            @method('PUT')

            <div class="card-body">

                <div class="form-group">
                    <label>Nama Pelanggan</label>
                    <input type="text" name="nama_pelanggan"
                           class="form-control @error('nama_pelanggan') is-invalid @enderror"
                           value="{{ old('nama_pelanggan', $pelanggan->nama_pelanggan) }}">

                    @error('nama_pelanggan')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label>Nomor HP</label>
                    <input type="text" name="no_hp"
                           class="form-control @error('no_hp') is-invalid @enderror"
                           value="{{ old('no_hp', $pelanggan->no_hp) }}">

                    @error('no_hp')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label>Alamat</label>
                    <textarea name="alamat" rows="3"
                              class="form-control">{{ old('alamat', $pelanggan->alamat) }}</textarea>
                </div>

            </div>

            <div class="card-footer">
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save"></i> Update
                </button>

                <a href="{{ route('pelanggan.index') }}" class="btn btn-secondary">
                    Kembali
                </a>
            </div>
        </form>
    </div>

</div>

@stop
