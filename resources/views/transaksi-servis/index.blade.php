
@extends('layouts.app')

@section('title', 'Transaksi Servis')

@section('isi_halaman')
<div class="container-fluid">
    <div class="card">
        <div class="card-header">
            <a href="{{ route('transaksi-servis.create') }}" class="btn btn-primary">
                <i class="fas fa-plus mr-1"></i> Tambah Transaksi
            </a>
        </div>

        <div class="card-body">
            @if(session('success'))
                <div class="alert alert-success">
                    <i class="fas fa-check-circle mr-1"></i>
                    {{ session('success') }}
                </div>
            @endif

            <div class="table-responsive">
                <table class="table table-bordered table-striped table-hover">
                    <thead class="text-center">
                        <tr>
                            <th>No</th>
                            <th>Tanggal Servis</th>
                            <th>Nomor Polisi</th>
                            <th>Pelanggan</th>
                            <th>Mekanik</th>
                            <th>Jenis Servis</th>
                            <th>Total Biaya</th>
                            <th>Status Servis</th>
                            <th>Pembayaran</th>
                            <th width="220">Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($transaksiServis as $data)
                            <tr>
                                <td class="text-center">{{ $loop->iteration }}</td>
                                <td>{{ $data->tanggal_servis }}</td>
                                <td>{{ $data->kendaraan->nomor_polisi }}</td>
                                <td>{{ $data->kendaraan->pelanggan->nama_pelanggan }}</td>
                                <td>{{ $data->mekanik->nama_mekanik }}</td>
                                <td>{{ $data->jenisServis->nama_servis }}</td>

                                <td class="text-nowrap">
                                    Rp {{ number_format($data->total_biaya, 0, ',', '.') }}
                                </td>

                                <td class="text-center">
                                    @if($data->status == 'menunggu')
                                        <span class="badge bg-warning text-dark">Menunggu</span>
                                    @elseif($data->status == 'dikerjakan')
                                        <span class="badge bg-info text-dark">Dikerjakan</span>
                                    @elseif($data->status == 'selesai')
                                        <span class="badge bg-success">Selesai</span>
                                    @else
                                        <span class="badge bg-danger">Dibatalkan</span>
                                    @endif
                                </td>

                                <td class="text-center">
                                    <span class="badge bg-success">
                                        <i class="fas fa-check-circle mr-1"></i>
                                        Sudah Dibayar
                                    </span>
                                </td>

                                <td class="text-center text-nowrap">
                                    <a href="{{ route('transaksi-servis.show', $data->id_transaksi) }}"
                                       class="btn btn-info btn-sm mb-1">
                                        <i class="fas fa-eye"></i> Detail
                                    </a>

                                    <a href="{{ route('transaksi-servis.edit', $data->id_transaksi) }}"
                                       class="btn btn-warning btn-sm mb-1">
                                        <i class="fas fa-edit"></i> Edit
                                    </a>

                                    <form action="{{ route('transaksi-servis.destroy', $data->id_transaksi) }}"
                                          method="POST"
                                          class="d-inline"
                                          onsubmit="return confirm('Yakin ingin menghapus transaksi ini?')">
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
                                <td colspan="10" class="text-center">
                                    Belum ada transaksi servis.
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
