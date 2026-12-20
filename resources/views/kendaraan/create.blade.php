
@extends('layouts.app')

@section('title', 'Tambah Kendaraan')

@section('isi_halaman')

<div class="container-fluid">

    <div class="card">
        <div class="card-header">
            <h3 class="card-title">Tambah Data Kendaraan</h3>
        </div>

        <form action="{{ route('kendaraan.store') }}" method="POST">
            @csrf

            <div class="card-body">

                <div class="form-group">
                    <label>Nama Pelanggan</label>
                    <select name="id_pelanggan" class="form-control">
                        <option value="">-- Pilih Pelanggan --</option>
                        @foreach($pelanggan as $data)
                            <option value="{{ $data->id_pelanggan }}"
                                {{ old('id_pelanggan') == $data->id_pelanggan ? 'selected' : '' }}>
                                {{ $data->nama_pelanggan }}
                            </option>
                        @endforeach
                    </select>
                    @error('id_pelanggan')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <div class="form-group">
                    <label>Nomor Polisi</label>
                    <input type="text" name="nomor_polisi"
                           class="form-control"
                           value="{{ old('nomor_polisi') }}"
                           placeholder="Contoh: BA 1234 XX">
                    @error('nomor_polisi')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <div class="form-group">
                    <label>Merk Motor</label>
                    <input type="text" name="merk_motor"
                           class="form-control"
                           value="{{ old('merk_motor') }}"
                           placeholder="Contoh: Honda">
                    @error('merk_motor')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <div class="form-group">
                    <label>Tipe Motor</label>
                    <input type="text" name="tipe_motor"
                           class="form-control"
                           value="{{ old('tipe_motor') }}"
                           placeholder="Contoh: Beat">
                    @error('tipe_motor')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <div class="form-group">
                    <label>Tahun Motor</label>
                    <input type="number" name="tahun_motor"
                           class="form-control"
                           value="{{ old('tahun_motor') }}"
                           placeholder="Contoh: 2022">
                    @error('tahun_motor')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

            </div>

            <div class="card-footer">
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save"></i> Simpan
                </button>

                <a href="{{ route('kendaraan.index') }}" class="btn btn-secondary">
                    Kembali
                </a>
            </div>
        </form>
    </div>

</div>

@stop
