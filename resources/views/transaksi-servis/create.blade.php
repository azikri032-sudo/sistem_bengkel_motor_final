
@extends('layouts.app')

@section('title', 'Tambah Transaksi Servis')

@section('isi_halaman')
<div class="container-fluid">
    <div class="card">
        <div class="card-header">
            <h5>Form Transaksi Servis</h5>
        </div>

        <div class="card-body">
            <form action="{{ route('transaksi-servis.store') }}" method="POST">
                @csrf

                <div class="form-group mb-3">
                    <label>Tanggal Servis</label>
                    <input type="date" name="tanggal_servis" class="form-control"
                           value="{{ old('tanggal_servis', date('Y-m-d')) }}" required>
                </div>

                <div class="form-group mb-3">
                    <label>Kendaraan</label>
                    <select name="id_kendaraan" class="form-control" required>
                        <option value="">-- Pilih Kendaraan --</option>
                        @foreach($kendaraan as $data)
                            <option value="{{ $data->id_kendaraan }}"
                                {{ old('id_kendaraan') == $data->id_kendaraan ? 'selected' : '' }}>
                                {{ $data->nomor_polisi }} -
                                {{ $data->merk_motor }} {{ $data->tipe_motor }} -
                                {{ $data->pelanggan->nama_pelanggan }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="form-group mb-3">
                    <label>Mekanik</label>
                    <select name="id_mekanik" class="form-control" required>
                        <option value="">-- Pilih Mekanik --</option>
                        @foreach($mekanik as $data)
                            <option value="{{ $data->id_mekanik }}"
                                {{ old('id_mekanik') == $data->id_mekanik ? 'selected' : '' }}>
                                {{ $data->nama_mekanik }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="form-group mb-3">
                    <label>Jenis Servis</label>
                    <select name="id_jenis_servis" id="jenis_servis"
                            class="form-control" required>
                        <option value="">-- Pilih Jenis Servis --</option>
                        @foreach($jenisServis as $data)
                            <option value="{{ $data->id_jenis_servis }}"
                                    data-harga="{{ $data->harga_servis }}"
                                {{ old('id_jenis_servis') == $data->id_jenis_servis ? 'selected' : '' }}>
                                {{ $data->nama_servis }} -
                                Rp {{ number_format($data->harga_servis, 0, ',', '.') }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="form-group mb-3">
                    <label>Keluhan</label>
                    <textarea name="keluhan" class="form-control"
                              rows="3">{{ old('keluhan') }}</textarea>
                </div>

                <div class="form-group mb-3">
                    <label>Total Biaya (Rp)</label>
                    <input type="text" id="total_biaya" class="form-control"
                           value="0" readonly>
                </div>

                <div class="form-group mb-3">
                    <label>Status Pembayaran</label>
                    <input type="text" class="form-control"
                           value="Sudah Dibayar (Pembayaran Langsung)" readonly>
                    <small class="text-muted">
                        Pembayaran dicatat langsung ketika transaksi dibuat.
                    </small>
                </div>

                <button type="submit" class="btn btn-primary">
                    Simpan Transaksi
                </button>

                <a href="{{ route('transaksi-servis.index') }}"
                   class="btn btn-secondary">Kembali</a>
            </form>
        </div>
    </div>
</div>

<script>
    const jenisServis = document.getElementById('jenis_servis');
    const totalBiaya = document.getElementById('total_biaya');

    function tampilkanHarga() {
        const pilihan = jenisServis.options[jenisServis.selectedIndex];
        const harga = pilihan.getAttribute('data-harga') || 0;

        totalBiaya.value = new Intl.NumberFormat('id-ID').format(harga);
    }

    jenisServis.addEventListener('change', tampilkanHarga);
    tampilkanHarga();
</script>
@stop
