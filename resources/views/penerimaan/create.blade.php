@extends('layouts.app')

@section('content')
<div class="card shadow-sm border-0">
    <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
        <h5 class="mb-0 fw-bold text-dark">Tambah Data Penerimaan</h5>
        <a href="{{ url('/barang') }}" class="btn btn-secondary btn-sm">Kembali</a>
    </div>
    <div class="card-body">

        @if(session('error'))
            <div class="alert alert-danger">{{ session('error') }}</div>
        @endif

        <form action="{{ url('/penerimaan/store') }}" method="POST">
            @csrf

            <div class="row mb-3">
                <div class="col-md-6">
                    <label class="form-label fw-bold">Pilih Barang dari PO (Pengadaan)</label>
                    <select name="idbarang" class="form-control select-pengadaan" onchange="autoFillPenerimaan(this)" required>
                        <option value="" data-idpo="" data-harga="">-- Pilih Barang yang Dipesan --</option>
                        @foreach($pengadaan as $p)
                            <option value="{{ $p->idbarang }}" data-idpo="{{ $p->idpengadaan }}" data-harga="{{ $p->harga_satuan }}">
                                PO-{{ $p->idpengadaan }} | {{ $p->nama_barang }} (Pesan: {{ $p->jumlah_pesan }})
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-6">
                    <label class="form-label fw-bold">ID Pengadaan (Otomatis)</label>
                    <input type="text" name="idpengadaan" id="input-idpengadaan" class="form-control bg-light" readonly required>
                </div>
            </div>

            <div class="row mb-4">
                <div class="col-md-6">
                    <label class="form-label fw-bold">Jumlah Diterima</label>
                    <input type="number" name="jumlah_terima" class="form-control" min="1" required>
                </div>

                <div class="col-md-6">
                    <label class="form-label fw-bold">Harga Satuan Terima (Otomatis)</label>
                    <input type="number" name="harga_satuan_terima" id="input-hargaterima" class="form-control bg-light" readonly required>
                </div>
            </div>

            <div class="text-end">
                <a href="{{ url('/penerimaan') }}" class="btn btn-secondary me-2">Batal</a>
                <button type="submit" class="btn btn-primary px-4"><i class="fas fa-check me-2"></i> Proses Penerimaan</button>
            </div>
        </form>
    </div>
</div>

<script>
    function autoFillPenerimaan(selectElement) {
        const selectedOption = selectElement.options[selectElement.selectedIndex];
        document.getElementById('input-idpengadaan').value = selectedOption.getAttribute('data-idpo') || '';
        document.getElementById('input-hargaterima').value = selectedOption.getAttribute('data-harga') || '';
    }
</script>
@endsection
