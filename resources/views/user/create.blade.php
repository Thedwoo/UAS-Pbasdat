@extends('layouts.app')

@section('content')
<div class="card shadow-sm border-0">
    <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
        <h5 class="mb-0 fw-bold text-dark">Tambah Data User</h5>
        <a href="{{ url('/barang') }}" class="btn btn-secondary btn-sm">Kembali</a>
    </div>
    <div class="card-body">
        <h2>Tambah User</h2>
        <form action="{{ url('/user/store') }}" method="POST">
            @csrf
            <label>Username:</label><br>
            <input type="text" name="username" required><br><br>

            <label>Password:</label><br>
            <input type="password" name="password" required><br><br>

            <label>Role:</label><br>
            <select name="idrole" required>
                <!-- Menampilkan data dari tabel Role -->
                @foreach($role as $r)
                <option value="{{ $r->idrole }}">{{ $r->nama_role }}</option>
                @endforeach
            </select><br><br>

            <button type="submit">Simpan</button>
            <a href="{{ url('/user') }}">Batal</a>
        </form>
    </div>
</div>
@endsection
