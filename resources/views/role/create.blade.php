@extends('layouts.app')

@section('content')
<div class="card shadow-sm border-0">
    <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
        <h5 class="mb-0 fw-bold text-dark">Tambah Data Role</h5>
        <a href="{{ url('/barang') }}" class="btn btn-secondary btn-sm">Kembali</a>
    </div>
    <div class="card-body">
        <h2>Tambah Role</h2>
        <form action="{{ url('/role/store') }}" method="POST">
            @csrf
            <label>Nama Role:</label><br>
            <input type="text" name="nama_role" required><br><br>
            <button type="submit">Simpan</button>
            <a href="{{ url('/role') }}">Batal</a>
        </form>
    </div>
</div>
@endsection
