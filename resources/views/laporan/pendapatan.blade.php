
@extends('layouts.app')

@section('title', 'Laporan Pendapatan')

@section('isi_halaman')

<style>
    .badge-pembayaran {
        background-color: #198754 !important;
        color: #ffffff !important;
        padding: 7px 10px;
        border-radius: 5px;
        font-size: 12px;
        font-weight: 600;
    }

    @media print {
        @page {
            size: A4 landscape;
            margin: 15mm;
        }

        body {
            background: white !important;
            color: black !important;
        }

        .main-sidebar,
        .main-header,
        .content-header,
        .card-filter,
        .tombol-cetak,
        .main-footer {
            display: none !important;
        }

        .content-wrapper {
            margin-left: 0 !important;
            padding: 0 !important;
            background: white !important;
        }

        .card {
            border: none !important;
            box-shadow: none !important;
        }

        .card-header {
            border-bottom: 1px solid #000 !important;
        }

        .badge-pembayaran {
            background: #198754 !important;
            color: white !important;
            -webkit-print-color-adjust: exact;
            print-color-adjust: exact;
        }

        table {
            width: 100% !important;
            border-collapse: collapse !important;
        }

        th, td {
            border: 1px solid #333 !important;
            padding: 8px !important;
        }
    }
</style>

<div class="container-fluid">

    <div class="d-flex justify-content-between align-items-center mb-3 tombol-cetak">
        <h4>Laporan Pendapatan</h4>

        <button onclick="window.print()" class="btn btn-danger">
            <i class="fas fa-file-pdf"></i> Cetak PDF
        </button>
    </div>

    <div class="text-center mb-4">
        <h2><strong>BENGKELKU</strong></h2>
        <h5>LAPORAN PENDAPATAN BENGKEL MOTOR</h5>

        @if(request('tanggal_awal') || request('tanggal_akhir'))
            <p>
                Periode:
                {{ request('tanggal_awal') ?: 'Awal' }}
                sampai
                {{ request('tanggal_akhir') ?: 'Sekarang' }}
            </p>
        @else
            <p>Seluruh Periode</p>
        @endif
    </div>

    <div class="card card-filter">
        <div class="card-header">
            <h5>Filter Laporan Pendapatan</h5>
        </div>

        <div class="card-body">
            <form action="{{ route('laporan.pendapatan') }}" method="GET">
                <div class="row">
                    <div class="col-md-4 mb-3">
                        <label>Tanggal Awal Pembayaran</label>
                        <input type="date" name="tanggal_awal"
                               class="form-control"
                               value="{{ request('tanggal_awal') }}">
                    </div>

                    <div class="col-md-4 mb-3">
                        <label>Tanggal Akhir Pembayaran</label>
                        <input type="date" name="tanggal_akhir"
                               class="form-control"
                               value="{{ request('tanggal_akhir') }}">
                    </div>

                    <div class="col-md-4 mb-3 d-flex align-items-end">
                        <button type="submit" class="btn btn-primary mr-2">
                            <i class="fas fa-search"></i> Tampilkan
                        </button>

                        <a href="{{ route('laporan.pendapatan') }}"
                           class="btn btn-secondary">
                            Reset
                        </a>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <div class="card">
        <div class="card-body">
            <h6 class="text-muted">Total Pendapatan</h6>

            <h3 class="text-success">
                Rp {{ number_format($totalPendapatan, 0, ',', '.') }}
            </h3>
        </div>
    </div>

    <div class="card">
        <div class="card-header">
            <h5>Rincian Pendapatan</h5>
        </div>

        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-striped">
                    <thead class="text-center">
                        <tr>
                            <th>No</th>
                            <th>Tanggal Pembayaran</th>
                            <th>Nomor Polisi</th>
                            <th>Jenis Servis</th>
                            <th>Total Biaya</th>
                            <th>Status Pembayaran</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($transaksiServis as $data)
                            <tr>
                                <td class="text-center">{{ $loop->iteration }}</td>
                                <td>{{ $data->tanggal_pembayaran }}</td>
                                <td>{{ $data->kendaraan->nomor_polisi }}</td>
                                <td>{{ $data->jenisServis->nama_servis }}</td>

                                <td>
                                    Rp {{ number_format($data->total_biaya, 0, ',', '.') }}
                                </td>

                                <td class="text-center">
                                    <span class="badge-pembayaran">
                                        Sudah Dibayar
                                    </span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center">
                                    Belum ada data pendapatan.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="text-right mt-4">
        <p>Dicetak pada: {{ now()->format('d-m-Y H:i') }}</p>
    </div>

</div>

@stop
