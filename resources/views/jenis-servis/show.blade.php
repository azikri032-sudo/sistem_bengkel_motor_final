
@extends('layouts.app')

@section('title', 'Detail Jenis Servis')

@section('isi_halaman')
<div class="container-fluid">
    <div class="card">
        <div class="card-header">
            <h5>Detail Jenis Servis</h5>
        </div>

        <div class="card-body">
            <table class="table table-bordered">
                <tr>
                    <th width="200">Nama Servis</th>
                    <td>{{ $jenisServis->nama_servis }}</td>
                </tr>
                <tr>
                    <th>Deskripsi</th>
                    <td>{{ $jenisServis->deskripsi ?? '-' }}</td>
                </tr>
                <tr>
                    <th>Harga Servis</th>
                    <td>Rp {{ number_format($jenisServis->harga_servis, 0, ',', '.') }}</td>
                </tr>
            </table>

            <a href="{{ route('jenis-servis.index') }}" class="btn btn-secondary">
                Kembali
            </a>

            <a href="{{ route('jenis-servis.edit', $jenisServis->id_jenis_servis) }}"
               class="btn btn-warning">
                Edit
            </a>
        </div>
    </div>
</div>
@stop