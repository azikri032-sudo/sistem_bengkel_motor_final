
@extends('layouts.app')

@section('title', 'Kinerja Mekanik')

@section('isi_halaman')

<style>
    .badge-servis {
        background-color: #198754 !important;
        color: #ffffff !important;
        padding: 7px 12px;
        border-radius: 5px;
        font-weight: 600;
        font-size: 13px;
    }

    @media print {
        @page {
            size: A4 portrait;
            margin: 15mm;
        }

        body {
            background: white !important;
            color: black !important;
        }

        .main-sidebar,
        .main-header,
        .content-header,
        .area-filter,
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

        .badge-servis {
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
            padding: 9px !important;
        }
    }
</style>

<div class="container-fluid">

    {{-- Judul dan Tombol Cetak --}}
    <div class="d-flex justify-content-between align-items-center mb-3 tombol-cetak">
        <h4>Kinerja Mekanik</h4>

        <button onclick="window.print()" class="btn btn-danger">
            <i class="fas fa-file-pdf"></i> Cetak PDF
        </button>
    </div>

    {{-- Judul Laporan --}}
    <div class="text-center mb-4">
        <h2><strong>BENGKELKU</strong></h2>
        <h5>LAPORAN KINERJA MEKANIK</h5>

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

    {{-- Filter --}}
    <div class="card area-filter">
        <div class="card-header">
            <h5>Filter Kinerja Mekanik</h5>
        </div>

        <div class="card-body">
            <form action="{{ route('laporan.mekanik') }}" method="GET">
                <div class="row">

                    <div class="col-md-4 mb-3">
                        <label>Tanggal Awal</label>
                        <input type="date" name="tanggal_awal"
                               class="form-control"
                               value="{{ request('tanggal_awal') }}">
                    </div>

                    <div class="col-md-4 mb-3">
                        <label>Tanggal Akhir</label>
                        <input type="date" name="tanggal_akhir"
                               class="form-control"
                               value="{{ request('tanggal_akhir') }}">
                    </div>

                    <div class="col-md-4 mb-3 d-flex align-items-end">
                        <button type="submit" class="btn btn-primary mr-2">
                            <i class="fas fa-search"></i> Tampilkan
                        </button>

                        <a href="{{ route('laporan.mekanik') }}"
                           class="btn btn-secondary">
                            Reset
                        </a>
                    </div>

                </div>
            </form>
        </div>
    </div>

    {{-- Rekap Kinerja --}}
    <div class="card">
        <div class="card-header">
            <h5>Rekap Kinerja Mekanik</h5>
        </div>

        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-striped">
                    <thead class="text-center">
                        <tr>
                            <th>No</th>
                            <th>Nama Mekanik</th>
                            <th>Nomor HP</th>
                            <th>Jumlah Servis Selesai</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($kinerjaMekanik as $data)
                            <tr>
                                <td class="text-center">{{ $loop->iteration }}</td>
                                <td>{{ $data->nama_mekanik }}</td>
                                <td>{{ $data->no_hp }}</td>

                                <td class="text-center">
                                    <span class="badge-servis">
                                        <i class="fas fa-check-circle"></i>
                                        {{ $data->jumlah_servis }} Servis
                                    </span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="text-center">
                                    Belum ada data mekanik.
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
