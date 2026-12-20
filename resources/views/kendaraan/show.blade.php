
@extends('layouts.app')

@section('title', 'Detail Kendaraan')

@section('isi_halaman')

<div class="container-fluid">

    <div class="card">
        <div class="card-header">
            <h3 class="card-title">Detail Data Kendaraan</h3>
        </div>

        <div class="card-body">

            <table class="table table-bordered">
                <tr>
                    <th width="200">Nama Pelanggan</th>
                    <td>{{ $kendaraan->pelanggan->nama_pelanggan }}</td>
                </tr>

                <tr>
                    <th>Nomor Polisi</th>
                    <td>{{ $kendaraan->nomor_polisi }}</td>
                </tr>

                <tr>
                    <th>Merk Motor</th>
                    <td>{{ $kendaraan->merk_motor }}</td>
                </tr>

                <tr>
                    <th>Tipe Motor</th>
                    <td>{{ $kendaraan->tipe_motor }}</td>
                </tr>

                <tr>
                    <th>Tahun Motor</th>
                    <td>{{ $kendaraan->tahun_motor ?? '-' }}</td>
                </tr>
            </table>

            <a href="{{ route('kendaraan.index') }}" class="btn btn-secondary">
                Kembali
            </a>

            <a href="{{ route('kendaraan.edit', $kendaraan->id_kendaraan) }}"
               class="btn btn-warning">
                Edit Data
            </a>

        </div>
    </div>

</div>

@stop
