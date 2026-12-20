 @extends('layouts.app')

@section('title', 'Dashboard')

@section('isi_halaman')

<div class="container-fluid">

    {{-- Sambutan --}}
    <div class="card mb-4 border-0 shadow-sm">
        <div class="card-body p-4">
            <h4 class="font-weight-bold mb-2" style="color: #173b2a;">
                Selamat Datang di BENGKELKU!
            </h4>
            <p class="text-muted mb-0">
                Sistem Informasi Manajemen Bengkel Motor.
                Pantau aktivitas, transaksi, dan kinerja bengkel melalui dashboard ini.
            </p>
        </div>
    </div>

    {{-- Statistik Master Data --}}
    <h5 class="font-weight-bold mb-3" style="color: #173b2a;">
        <i class="fas fa-database mr-2"></i> Ringkasan Data
    </h5>

    <div class="row">

        <div class="col-lg-3 col-md-6">
            <div class="small-box bg-info shadow-sm">
                <div class="inner">
                    <h3>{{ $totalPelanggan }}</h3>
                    <p>Total Pelanggan</p>
                </div>
                <div class="icon">
                    <i class="fas fa-users"></i>
                </div>
                <a href="{{ route('pelanggan.index') }}" class="small-box-footer">
                    Lihat Data <i class="fas fa-arrow-circle-right"></i>
                </a>
            </div>
        </div>

        <div class="col-lg-3 col-md-6">
            <div class="small-box bg-success shadow-sm">
                <div class="inner">
                    <h3>{{ $totalKendaraan }}</h3>
                    <p>Total Kendaraan</p>
                </div>
                <div class="icon">
                    <i class="fas fa-motorcycle"></i>
                </div>
                <a href="{{ route('kendaraan.index') }}" class="small-box-footer">
                    Lihat Data <i class="fas fa-arrow-circle-right"></i>
                </a>
            </div>
        </div>

        <div class="col-lg-3 col-md-6">
            <div class="small-box bg-warning shadow-sm">
                <div class="inner">
                    <h3>{{ $totalMekanik }}</h3>
                    <p>Total Mekanik</p>
                </div>
                <div class="icon">
                    <i class="fas fa-tools"></i>
                </div>
                <a href="{{ route('mekanik.index') }}" class="small-box-footer">
                    Lihat Data <i class="fas fa-arrow-circle-right"></i>
                </a>
            </div>
        </div>

        <div class="col-lg-3 col-md-6">
            <div class="small-box bg-danger shadow-sm">
                <div class="inner">
                    <h3>{{ $totalTransaksi }}</h3>
                    <p>Total Transaksi</p>
                </div>
                <div class="icon">
                    <i class="fas fa-file-invoice"></i>
                </div>
                <a href="{{ route('transaksi-servis.index') }}" class="small-box-footer">
                    Lihat Data <i class="fas fa-arrow-circle-right"></i>
                </a>
            </div>
        </div>

    </div>

    {{-- Statistik Servis --}}
    <h5 class="font-weight-bold mb-3 mt-2" style="color: #173b2a;">
        <i class="fas fa-chart-pie mr-2"></i> Ringkasan Aktivitas Servis
    </h5>

    <div class="row">

        <div class="col-lg-3 col-md-6">
            <div class="info-box shadow-sm">
                <span class="info-box-icon bg-warning">
                    <i class="fas fa-clock"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">Servis Menunggu</span>
                    <span class="info-box-number">{{ $servisMenunggu }}</span>
                </div>
            </div>
        </div>

        <div class="col-lg-3 col-md-6">
            <div class="info-box shadow-sm">
                <span class="info-box-icon bg-info">
                    <i class="fas fa-cog"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">Sedang Dikerjakan</span>
                    <span class="info-box-number">{{ $servisDikerjakan }}</span>
                </div>
            </div>
        </div>

        <div class="col-lg-3 col-md-6">
            <div class="info-box shadow-sm">
                <span class="info-box-icon bg-success">
                    <i class="fas fa-check-circle"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">Servis Selesai</span>
                    <span class="info-box-number">{{ $servisSelesai }}</span>
                </div>
            </div>
        </div>

        <div class="col-lg-3 col-md-6">
            <div class="info-box shadow-sm">
                <span class="info-box-icon bg-primary">
                    <i class="fas fa-money-bill-wave"></i>
                </span>
                <div class="info-box-content">
                    <span class="info-box-text">Total Pendapatan</span>
                    <span class="info-box-number" style="font-size: 18px;">
                        Rp {{ number_format($totalPendapatan, 0, ',', '.') }}
                    </span>
                </div>
            </div>
        </div>

    </div>

    {{-- Transaksi Terbaru --}}
    <div class="card border-0 shadow-sm mt-2">

        <div class="card-header bg-white py-3">
            <h5 class="mb-0 font-weight-bold" style="color: #173b2a;">
                <i class="fas fa-history mr-2"></i> Transaksi Servis Terbaru
            </h5>
        </div>

        <div class="card-body">

            <div class="table-responsive">
                <table class="table table-bordered table-hover text-nowrap">
                    <thead style="background-color: #eaf3ed; color: #173b2a;">
                        <tr>
                            <th width="50">No</th>
                            <th>Tanggal</th>
                            <th>Pelanggan</th>
                            <th>Nomor Polisi</th>
                            <th>Jenis Servis</th>
                            <th>Mekanik</th>
                            <th>Status</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($transaksiTerbaru as $data)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ \Carbon\Carbon::parse($data->tanggal_servis)->format('d-m-Y') }}</td>
                                <td>{{ $data->kendaraan->pelanggan->nama_pelanggan ?? '-' }}</td>
                                <td>{{ $data->kendaraan->nomor_polisi ?? '-' }}</td>
                                <td>{{ $data->jenisServis->nama_servis ?? '-' }}</td>
                                <td>{{ $data->mekanik->nama_mekanik ?? '-' }}</td>
                                <td>
                                    @if($data->status == 'menunggu')
                                        <span class="badge badge-warning">Menunggu</span>
                                    @elseif($data->status == 'dikerjakan')
                                        <span class="badge badge-info">Dikerjakan</span>
                                    @elseif($data->status == 'selesai')
                                        <span class="badge badge-success">Selesai</span>
                                    @elseif($data->status == 'dibatalkan')
                                        <span class="badge badge-danger">Dibatalkan</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center text-muted py-4">
                                    <i class="fas fa-inbox fa-2x mb-2 d-block"></i>
                                    Belum ada transaksi servis.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>

                </table>
            </div>

            <a href="{{ route('transaksi-servis.index') }}" class="btn btn-success mt-2">
                <i class="fas fa-list mr-1"></i> Lihat Semua Transaksi
            </a>

        </div>
    </div>

</div>

@stop