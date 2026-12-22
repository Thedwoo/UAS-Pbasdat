@extends('layouts.app')

@section('content')
<div class="card shadow-sm border-0">
    <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
        <h5 class="mb-0 fw-bold text-dark">Tambah Data Barang</h5>
        <a href="{{ url('/barang') }}" class="btn btn-secondary btn-sm">Kembali</a>
    </div>
    <div class="card-body">
        @if(session('error'))
            <div class="alert alert-danger">{{ session('error') }}</div>
        @endif

        <form action="{{ url('/barang/store') }}" method="POST">
            @csrf

            <div class="mb-3">
                <label class="form-label fw-bold">Jenis Barang (1 Karakter):</label>
                <input type="text"
                       name="jenis"
                       class="form-control"
                       maxlength="1"
                       style="text-transform: uppercase;"
                       value="{{ old('jenis') }}"
                       placeholder="Contoh: B"
                       required>
            </div>

            <div class="mb-3">
                <label class="form-label fw-bold">Nama Barang:</label>
                <input type="text"
                       name="nama"
                       class="form-control"
                       value="{{ old('nama') }}"
                       required>
            </div>

            <div class="mb-3">
                <label class="form-label fw-bold">Satuan:</label>
                <select name="idsatuan" class="form-select" required>
                    <option value="">-- Pilih Satuan --</option>
                    @foreach($satuan as $s)
                        <option value="{{ $s->idsatuan }}" {{ old('idsatuan') == $s->idsatuan ? 'selected' : '' }}>
                            {{ $s->nama_satuan }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="mb-3">
                <label class="form-label fw-bold">Harga Barang (Angka):</label>
                <input type="number"
                       name="harga"
                       class="form-control"
                       min="1"
                       value="{{ old('harga') }}"
                       required>
            </div>

            <div class="mb-3">
                <label class="form-label fw-bold">Status:</label>
                <select name="status" class="form-select" required>
                    <option value="1" {{ old('status', '1') == '1' ? 'selected' : '' }}>Aktif</option>
                    <option value="0" {{ old('status') === '0' ? 'selected' : '' }}>Inaktif</option>
                </select>
            </div>

            <button type="submit" class="btn btn-primary">Simpan</button>
            <a href="{{ url('/barang') }}" class="btn btn-outline-secondary">Batal</a>
        </form>
    </div>
</div>
@endsection
