
@extends('layouts.app')

@section('title', 'Detail Mekanik')

@section('isi_halaman')
<div class="container-fluid">
    <div class="card">
        <div class="card-header">
            <h5>Detail Data Mekanik</h5>
        </div>

        <div class="card-body">
            <table class="table table-bordered">
                <tr>
                    <th width="200">Nama Mekanik</th>
                    <td>{{ $mekanik->nama_mekanik }}</td>
                </tr>
                <tr>
                    <th>Nomor HP</th>
                    <td>{{ $mekanik->no_hp }}</td>
                </tr>
                <tr>
                    <th>Alamat</th>
                    <td>{{ $mekanik->alamat ?? '-' }}</td>
                </tr>
            </table>

            <a href="{{ route('mekanik.index') }}" class="btn btn-secondary">
                Kembali
            </a>

            <a href="{{ route('mekanik.edit', $mekanik->id_mekanik) }}"
               class="btn btn-warning">
                Edit
            </a>
        </div>
    </div>
</div>
@stop
