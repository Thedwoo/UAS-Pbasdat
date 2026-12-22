@extends('layouts.app')

@section('content')
<div class="card shadow-sm border-0">
    <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
        <h5 class="mb-0 fw-bold text-dark">Data Master Barang</h5>
        <a href="{{ url('/barang/create') }}" class="btn btn-primary btn-sm">+ Tambah Data</a>
    </div>
    <div class="card-body">
        <h2>Edit Satuan</h2>
        <form action="{{ url('/satuan/update') }}" method="POST">
            @csrf <input type="hidden" name="idsatuan" value="{{ $s->idsatuan }}">
            <label>Nama Satuan:</label><br>
            <input type="text" name="nama_satuan" value="{{ $s->nama_satuan }}" required><br><br>
            <label>Status:</label><br>
            <select name="status" required>
                <option value="1" {{ $s->status == 1 ? 'selected' : '' }}>Aktif</option>
                <option value="0" {{ $s->status == 0 ? 'selected' : '' }}>Inaktif</option>
            </select><br><br>
            <button type="submit">Update</button>
            <a href="{{ url('/satuan') }}">Batal</a>
        </form>
    </div>
</div>
@endsection
