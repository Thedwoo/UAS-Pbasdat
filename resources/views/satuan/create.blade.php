@extends('layouts.app')

@section('content')
<div class="card shadow-sm border-0">
    <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
        <h5 class="mb-0 fw-bold text-dark">Data Master Satuan</h5>
        <a href="{{ url('/barang/create') }}" class="btn btn-primary btn-sm">+ Tambah Data</a>
    </div>
    <div class="card-body">
        <h2>Tambah Satuan</h2>
        <form action="{{ url('/satuan/store') }}" method="POST">
            @csrf
            <label>Nama Satuan:</label><br>
            <input type="text" name="nama_satuan" required><br><br>
            <label>Status:</label><br>
            <select name="status" required>
                <option value="1">Aktif</option>
                <option value="0">Inaktif</option>
            </select><br><br>
            <button type="submit">Simpan</button>
            <a href="{{ url('/satuan') }}">Batal</a>
        </form>
    </div>
</div>
@endsection
