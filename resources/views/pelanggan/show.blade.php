
@extends('layouts.app')

@section('title', 'Detail Pelanggan')

@section('isi_halaman')

<div class="container-fluid">

    <div class="card">
        <div class="card-header">
            <h3 class="card-title">Detail Data Pelanggan</h3>
        </div>

        <div class="card-body">

            <table class="table table-bordered">
                <tr>
                    <th width="200">Nama Pelanggan</th>
                    <td>{{ $pelanggan->nama_pelanggan }}</td>
                </tr>

                <tr>
                    <th>Nomor HP</th>
                    <td>{{ $pelanggan->no_hp }}</td>
                </tr>

                <tr>
                    <th>Alamat</th>
                    <td>{{ $pelanggan->alamat ?? '-' }}</td>
                </tr>

            </table>

            <a href="{{ route('pelanggan.index') }}" class="btn btn-secondary">
                Kembali
            </a>

            <a href="{{ route('pelanggan.edit', $pelanggan->id_pelanggan) }}"
               class="btn btn-warning">
                Edit Data
            </a>

        </div>
    </div>

</div>

@stop
