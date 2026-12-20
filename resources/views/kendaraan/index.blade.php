
@extends('layouts.app')

@section('title', 'Data Kendaraan')

@section('isi_halaman')

<div class="container-fluid">

    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h3 class="card-title">Data Kendaraan</h3>

            <a href="{{ route('kendaraan.create') }}" class="btn btn-primary">
                <i class="fas fa-plus"></i> Tambah Kendaraan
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
                            <th>Pelanggan</th>
                            <th>Nomor Polisi</th>
                            <th>Merk Motor</th>
                            <th>Tipe Motor</th>
                            <th>Tahun</th>
                            <th width="260">Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($kendaraan as $data)
                        <tr>
                            <td class="text-center">{{ $loop->iteration }}</td>
                            <td>{{ $data->pelanggan->nama_pelanggan }}</td>
                            <td>{{ $data->nomor_polisi }}</td>
                            <td>{{ $data->merk_motor }}</td>
                            <td>{{ $data->tipe_motor }}</td>
                            <td>{{ $data->tahun_motor ?? '-' }}</td>

                            <td class="text-center text-nowrap">

                                <a href="{{ route('kendaraan.show', $data->id_kendaraan) }}"
                                   class="btn btn-info btn-sm mb-1">
                                    <i class="fas fa-eye"></i> Detail
                                </a>

                                <a href="{{ route('kendaraan.edit', $data->id_kendaraan) }}"
                                   class="btn btn-warning btn-sm mb-1">
                                    <i class="fas fa-edit"></i> Edit
                                </a>

                                <form action="{{ route('kendaraan.destroy', $data->id_kendaraan) }}"
                                      method="POST"
                                      class="d-inline"
                                      onsubmit="return confirm('Yakin ingin menghapus data kendaraan ini?')">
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
                            <td colspan="7" class="text-center">
                                Belum ada data kendaraan.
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
