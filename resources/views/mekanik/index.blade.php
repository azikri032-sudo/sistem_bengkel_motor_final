
@extends('layouts.app')

@section('title', 'Data Mekanik')

@section('isi_halaman')
<div class="container-fluid">
    <div class="card">
        <div class="card-header">
            <a href="{{ route('mekanik.create') }}" class="btn btn-primary">
                <i class="fas fa-plus"></i> Tambah Mekanik
            </a>
        </div>

        <div class="card-body">
            @if(session('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
            @endif

            <div class="table-responsive">
                <table class="table table-bordered table-striped">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nama Mekanik</th>
                            <th>No. HP</th>
                            <th>Alamat</th>
                            <th width="220">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($mekanik as $data)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $data->nama_mekanik }}</td>
                                <td>{{ $data->no_hp }}</td>
                                <td>{{ $data->alamat ?? '-' }}</td>
                                <td>
                                    <a href="{{ route('mekanik.show', $data->id_mekanik) }}"
                                       class="btn btn-info btn-sm">
                                        Detail
                                    </a>

                                    <a href="{{ route('mekanik.edit', $data->id_mekanik) }}"
                                       class="btn btn-warning btn-sm">
                                        Edit
                                    </a>

                                    <form action="{{ route('mekanik.destroy', $data->id_mekanik) }}"
                                          method="POST" class="d-inline"
                                          onsubmit="return confirm('Yakin ingin menghapus data ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm">
                                            Hapus
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center">
                                    Belum ada data mekanik.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@stop
