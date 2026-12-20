
@extends('layouts.app')

@section('title', 'Data Pelanggan')

@section('isi_halaman')

<div class="container-fluid">

    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h3 class="card-title">Data Pelanggan</h3>

            <a href="{{ route('pelanggan.create') }}" class="btn btn-primary">
                <i class="fas fa-plus"></i> Tambah Pelanggan
            </a>
        </div>

        <div class="card-body">

            @if(session('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
            @endif

            <div class="table-responsive">
                <table class="table table-bordered table-striped table-hover">
                    <thead class="text-center">
                        <tr>
                            <th width="60">No</th>
                            <th>Nama Pelanggan</th>
                            <th>No. HP</th>
                            <th>Alamat</th>
                            <th width="260">Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($pelanggan as $data)
                        <tr>
                            <td class="text-center">{{ $loop->iteration }}</td>
                            <td>{{ $data->nama_pelanggan }}</td>
                            <td>{{ $data->no_hp }}</td>
                            <td>{{ $data->alamat ?? '-' }}</td>

                            <td class="text-center text-nowrap">

                                <a href="{{ route('pelanggan.show', $data->id_pelanggan) }}"
                                   class="btn btn-info btn-sm mb-1">
                                    <i class="fas fa-eye"></i> Detail
                                </a>

                                <a href="{{ route('pelanggan.edit', $data->id_pelanggan) }}"
                                   class="btn btn-warning btn-sm mb-1">
                                    <i class="fas fa-edit"></i> Edit
                                </a>

                                <form action="{{ route('pelanggan.destroy', $data->id_pelanggan) }}"
                                      method="POST"
                                      class="d-inline"
                                      onsubmit="return confirm('Yakin ingin menghapus data pelanggan ini?')">
                                    @csrf
                                    @method('DELETE')

                                    <button type="submit" class="btn btn-danger btn-sm mb-1">
                                        <i class="fas fa-trash"></i> Hapus
                                    </button>
                                </form>

                            </td>
                        </tr>

                        @empty
                        <tr>
                            <td colspan="5" class="text-center">
                                Belum ada data pelanggan.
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
