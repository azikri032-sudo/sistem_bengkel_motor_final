
@extends('layouts.app')

@section('title', 'Jenis Servis')

@section('isi_halaman')
<div class="container-fluid">
    <div class="card">
        <div class="card-header">
            <a href="{{ route('jenis-servis.create') }}" class="btn btn-primary">
                <i class="fas fa-plus"></i> Tambah Jenis Servis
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
                            <th>Nama Servis</th>
                            <th>Deskripsi</th>
                            <th>Harga Servis</th>
                            <th width="220">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($jenisServis as $data)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $data->nama_servis }}</td>
                                <td>{{ $data->deskripsi ?? '-' }}</td>
                                <td>Rp {{ number_format($data->harga_servis, 0, ',', '.') }}</td>
                                <td>
                                    <a href="{{ route('jenis-servis.show', $data->id_jenis_servis) }}"
                                       class="btn btn-info btn-sm">Detail</a>

                                    <a href="{{ route('jenis-servis.edit', $data->id_jenis_servis) }}"
                                       class="btn btn-warning btn-sm">Edit</a>

                                    <form action="{{ route('jenis-servis.destroy', $data->id_jenis_servis) }}"
                                          method="POST" class="d-inline"
                                          onsubmit="return confirm('Yakin ingin menghapus jenis servis ini?')">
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
                                    Belum ada data jenis servis.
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
