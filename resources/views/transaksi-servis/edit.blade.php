
@extends('layouts.app')

@section('title', 'Edit Transaksi Servis')

@section('isi_halaman')
<div class="container-fluid">
    <div class="card">
        <div class="card-header">
            <h5>Form Edit Transaksi Servis</h5>
        </div>

        <div class="card-body">
            <form action="{{ route('transaksi-servis.update', $transaksiServis->id_transaksi) }}"
                  method="POST">
                @csrf
                @method('PUT')

                <div class="form-group mb-3">
                    <label>Tanggal Servis</label>
                    <input type="date" name="tanggal_servis" class="form-control"
                           value="{{ old('tanggal_servis', $transaksiServis->tanggal_servis) }}"
                           required>
                </div>

                <div class="form-group mb-3">
                    <label>Kendaraan</label>
                    <select name="id_kendaraan" class="form-control" required>
                        @foreach($kendaraan as $data)
                            <option value="{{ $data->id_kendaraan }}"
                                {{ old('id_kendaraan', $transaksiServis->id_kendaraan) == $data->id_kendaraan ? 'selected' : '' }}>
                                {{ $data->nomor_polisi }} -
                                {{ $data->merk_motor }} {{ $data->tipe_motor }} -
                                {{ $data->pelanggan->nama_pelanggan }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="form-group mb-3">
                    <label>Mekanik</label>
                    <select name="id_mekanik" class="form-control" required>
                        @foreach($mekanik as $data)
                            <option value="{{ $data->id_mekanik }}"
                                {{ old('id_mekanik', $transaksiServis->id_mekanik) == $data->id_mekanik ? 'selected' : '' }}>
                                {{ $data->nama_mekanik }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="form-group mb-3">
                    <label>Jenis Servis</label>
                    <select name="id_jenis_servis" class="form-control" required>
                        @foreach($jenisServis as $data)
                            <option value="{{ $data->id_jenis_servis }}"
                                {{ old('id_jenis_servis', $transaksiServis->id_jenis_servis) == $data->id_jenis_servis ? 'selected' : '' }}>
                                {{ $data->nama_servis }} -
                                Rp {{ number_format($data->harga_servis, 0, ',', '.') }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="form-group mb-3">
                    <label>Keluhan</label>
                    <textarea name="keluhan" class="form-control"
                              rows="3">{{ old('keluhan', $transaksiServis->keluhan) }}</textarea>
                </div>

                <div class="form-group mb-3">
                    <label>Status Servis</label>
                    <select name="status" class="form-control" required>
                        <option value="menunggu" {{ $transaksiServis->status == 'menunggu' ? 'selected' : '' }}>Menunggu</option>
                        <option value="dikerjakan" {{ $transaksiServis->status == 'dikerjakan' ? 'selected' : '' }}>Dikerjakan</option>
                        <option value="selesai" {{ $transaksiServis->status == 'selesai' ? 'selected' : '' }}>Selesai</option>
                        <option value="dibatalkan" {{ $transaksiServis->status == 'dibatalkan' ? 'selected' : '' }}>Dibatalkan</option>
                    </select>
                </div>

                <div class="form-group mb-3">
                    <label>Status Pembayaran</label>
                    <input type="text" class="form-control"
                           value="Sudah Dibayar" readonly>
                </div>

                <button type="submit" class="btn btn-primary">Update</button>

                <a href="{{ route('transaksi-servis.index') }}"
                   class="btn btn-secondary">Kembali</a>
            </form>
        </div>
    </div>
</div>
@stop
