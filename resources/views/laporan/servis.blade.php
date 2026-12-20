
@extends('layouts.app')

@section('title', 'Laporan Servis')

@section('isi_halaman')

<style>
    .badge-status {
        display: inline-block;
        padding: 6px 10px;
        border-radius: 5px;
        font-weight: 600;
        color: white !important;
    }

    .status-menunggu { background: #ffc107; color: #212529 !important; }
    .status-dikerjakan { background: #0dcaf0; color: #212529 !important; }
    .status-selesai { background: #198754; }
    .status-dibatalkan { background: #dc3545; }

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
        .area-filter,
        .area-cetak,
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

        .badge-status {
            -webkit-print-color-adjust: exact;
            print-color-adjust: exact;
        }

        table {
            width: 100% !important;
            border-collapse: collapse !important;
        }

        th, td {
            border: 1px solid #333 !important;
            padding: 7px !important;
        }
    }
</style>

<div class="container-fluid">

    {{-- Tombol Cetak --}}
    <div class="card area-cetak">
        <div class="card-body">
            <div class="row align-items-end">

                <div class="col-md-4 mb-2">
                    <label>Pilih Pelanggan untuk Dicetak</label>

                    <select id="pilihPelanggan" class="form-control">
                        <option value="">-- Pilih Pelanggan --</option>

                        @foreach($transaksiServis->unique('kendaraan.id_pelanggan') as $data)
                            <option value="{{ $data->kendaraan->id_pelanggan }}">
                                {{ $data->kendaraan->pelanggan->nama_pelanggan }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-8 mb-2">
                    <button type="button"
                            onclick="cetakSemua()"
                            class="btn btn-danger mr-2">
                        <i class="fas fa-file-pdf"></i> Cetak Semua
                    </button>

                    <button type="button"
                            onclick="cetakPelanggan()"
                            class="btn btn-success">
                        <i class="fas fa-user"></i> Cetak Per Pelanggan
                    </button>
                </div>

            </div>
        </div>
    </div>

    {{-- Filter --}}
    <div class="card area-filter">
        <div class="card-header">
            <h5>Filter Laporan Servis</h5>
        </div>

        <div class="card-body">
            <form action="{{ route('laporan.servis') }}" method="GET">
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

                        <a href="{{ route('laporan.servis') }}"
                           class="btn btn-secondary">
                            Reset
                        </a>
                    </div>

                </div>
            </form>
        </div>
    </div>

    {{-- Judul Laporan --}}
    <div class="text-center mb-4">
        <h2><strong>BENGKELKU</strong></h2>
        <h5>LAPORAN SERVIS BENGKEL MOTOR</h5>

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

        <h5 id="judulPelanggan"></h5>
    </div>

    {{-- Tabel Laporan --}}
    <div class="card">
        <div class="card-header">
            <h5>Data Laporan Servis</h5>
        </div>

        <div class="card-body">
            <div class="table-responsive">

                <table class="table table-bordered table-striped">
                    <thead class="text-center">
                        <tr>
                            <th>No</th>
                            <th>Tanggal</th>
                            <th>Nomor Polisi</th>
                            <th>Pelanggan</th>
                            <th>Jenis Servis</th>
                            <th>Mekanik</th>
                            <th>Total Biaya</th>
                            <th>Status</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($transaksiServis as $data)
                            <tr data-pelanggan="{{ $data->kendaraan->id_pelanggan }}">
                                <td class="text-center">{{ $loop->iteration }}</td>
                                <td>{{ $data->tanggal_servis }}</td>
                                <td>{{ $data->kendaraan->nomor_polisi }}</td>
                                <td>{{ $data->kendaraan->pelanggan->nama_pelanggan }}</td>
                                <td>{{ $data->jenisServis->nama_servis }}</td>
                                <td>{{ $data->mekanik->nama_mekanik }}</td>

                                <td>
                                    Rp {{ number_format($data->total_biaya, 0, ',', '.') }}
                                </td>

                                <td class="text-center">
                                    <span class="badge-status status-{{ $data->status }}">
                                        {{ ucfirst($data->status) }}
                                    </span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="text-center">
                                    Tidak ada data servis pada periode ini.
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

<script>
    function cetakSemua() {
        document.getElementById('judulPelanggan').innerText = '';

        document.querySelectorAll('tbody tr[data-pelanggan]').forEach(row => {
            row.style.display = '';
        });

        window.print();
    }

    function cetakPelanggan() {
        const pilihan = document.getElementById('pilihPelanggan');
        const idPelanggan = pilihan.value;

        if (!idPelanggan) {
            alert('Silakan pilih pelanggan terlebih dahulu.');
            return;
        }

        const namaPelanggan = pilihan.options[pilihan.selectedIndex].text;

        document.getElementById('judulPelanggan').innerText =
            'RIWAYAT SERVIS PELANGGAN: ' + namaPelanggan;

        let jumlahData = 0;

        document.querySelectorAll('tbody tr[data-pelanggan]').forEach(row => {
            if (row.dataset.pelanggan === idPelanggan) {
                row.style.display = '';
                jumlahData++;
            } else {
                row.style.display = 'none';
            }
        });

        if (jumlahData === 0) {
            alert('Tidak ada data servis untuk pelanggan ini.');
            document.querySelectorAll('tbody tr[data-pelanggan]').forEach(row => {
                row.style.display = '';
            });
            return;
        }

        window.print();

        // Mengembalikan semua data setelah jendela cetak ditutup.
        window.onafterprint = function () {
            document.querySelectorAll('tbody tr[data-pelanggan]').forEach(row => {
                row.style.display = '';
            });

            document.getElementById('judulPelanggan').innerText = '';
        };
    }

    window.onafterprint = function () {
        document.querySelectorAll('tbody tr[data-pelanggan]').forEach(row => {
            row.style.display = '';
        });
    };
</script>

@stop
