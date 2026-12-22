@extends('layouts.app')

@section('content')
<div class="card shadow-sm border-0">
    <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
        <h5 class="mb-0 fw-bold text-dark">Data Master Barang</h5>
        <a href="{{ url('/barang/create') }}" class="btn btn-primary btn-sm">+ Tambah Data</a>
    </div>
    <div class="card-body">
        @endsection<h2>Edit Role</h2>
        <form action="{{ url('/role/update') }}" method="POST">
            @csrf
            <input type="hidden" name="idrole" value="{{ $r->idrole }}">
            <label>Nama Role:</label><br>
            <input type="text" name="nama_role" value="{{ $r->nama_role }}" required><br><br>
            <button type="submit">Update</button>
            <a href="{{ url('/role') }}">Batal</a>
        </form>
    </div>
</div>
