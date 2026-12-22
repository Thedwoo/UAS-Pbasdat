@extends('layouts.app')

@section('content')
<div class="card shadow-sm border-0">
    <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
        <h5 class="mb-0 fw-bold text-dark">Data Master Barang</h5>
        <a href="{{ url('/barang/create') }}" class="btn btn-primary btn-sm">+ Tambah Data</a>
    </div>
    <div class="card-body">
        <h2>Edit User</h2>
<form action="{{ url('/user/update') }}" method="POST">
    @csrf <input type="hidden" name="iduser" value="{{ $u->iduser }}">
    <label>Username:</label><br>
    <input type="text" name="username" value="{{ $u->username }}" required><br><br>

    <label>Password:</label><br>
    <input type="text" name="password" value="{{ $u->password }}" required><br><br>

    <label>Role:</label><br>
    <select name="idrole" required>
        @foreach($role as $r)
            <option value="{{ $r->idrole }}" {{ $u->idrole == $r->idrole ? 'selected' : '' }}>
                {{ $r->nama_role }}
            </option>
        @endforeach
    </select><br><br>

    <button type="submit">Update</button>
    <a href="{{ url('/user') }}">Batal</a>
</form>
    </div>
</div>
@endsection
