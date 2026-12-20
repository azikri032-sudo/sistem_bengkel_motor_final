
@extends('layouts.app')

@section('title', 'Detail Transaksi Servis')

@section('isi_halaman')
<div class="container-fluid">
    <div class="card">
        <div class="card-header">
            <h5>Detail Transaksi Servis</h5>
        </div>

        <div class="card-body">
            <table class="table table-bordered">
                <tr>
                    <th width="220">ID Transaksi</th>
                    <td>{{ $transaksiServis->id_transaksi }}</td>
                </tr>
                <tr>
                    <th>Tanggal Servis</th>
                    <td>{{ $transaksiServis->tanggal_servis }}</td>
                </tr>
                <tr>
                    <th>Pelanggan</th>
                    <td>{{ $transaksiServis->kendaraan->pelanggan->nama_pelanggan }}</td>
                </tr>
                <tr>
                    <th>Nomor HP</th>
                    <td>{{ $transaksiServis->kendaraan->pelanggan->no_hp }}</td>
                </tr>
                <tr>
                    <th>Nomor Polisi</th>
                    <td>{{ $transaksiServis->kendaraan->nomor_polisi }}</td>
                </tr>
                <tr>
                    <th>Motor</th>
                    <td>{{ $transaksiServis->kendaraan->merk_motor }}
                        {{ $transaksiServis->kendaraan->tipe_motor }}</td>
                </tr>
                <tr>
                    <th>Mekanik</th>
                    <td>{{ $transaksiServis->mekanik->nama_mekanik }}</td>
                </tr>
                <tr>
                    <th>Jenis Servis</th>
                    <td>{{ $transaksiServis->jenisServis->nama_servis }}</td>
                </tr>
                <tr>
                    <th>Keluhan</th>
                    <td>{{ $transaksiServis->keluhan ?? '-' }}</td>
                </tr>
                <tr>
                    <th>Total Biaya</th>
                    <td>Rp {{ number_format($transaksiServis->total_biaya, 0, ',', '.') }}</td>
                </tr>
                <tr>
                    <th>Status Servis</th>
                    <td>{{ ucfirst($transaksiServis->status) }}</td>
                </tr>
                <tr>
                    <th>Status Pembayaran</th>
                    <td>Sudah Dibayar</td>
                </tr>
                <tr>
                    <th>Tanggal Pembayaran</th>
                    <td>{{ $transaksiServis->tanggal_pembayaran }}</td>
                </tr>
            </table>

            <a href="{{ route('transaksi-servis.index') }}"
               class="btn btn-secondary">Kembali</a>

            <a href="{{ route('transaksi-servis.edit', $transaksiServis->id_transaksi) }}"
               class="btn btn-warning">Edit</a>
        </div>
    </div>
</div>
@stop
