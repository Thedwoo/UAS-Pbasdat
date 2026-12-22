@extends('layouts.app')

@section('content')
<div class="card shadow-sm border-0">
    <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
        <h5 class="mb-0 fw-bold text-dark">Data Master User</h5>
        <a href="{{ url('/user/create') }}" class="btn btn-primary btn-sm">+ Tambah Data</a>
    </div>
    <div class="card-body">
        <h2>Data Master User</h2>
        @if(session('error')) <div style="color:red;">{{ session('error') }}</div> @endif
        @if(session('success')) <div style="color:green;">{{ session('success') }}</div> @endif
        <a href="{{ url('/user/create') }}">Tambah User</a><br><br>
        <table border="1" cellpadding="5" cellspacing="0">
            <tr>
                <th>ID</th>
                <th>Username</th>
                <th>Peran (Role)</th>
                <th>Aksi</th>
            </tr>
            @foreach($user as $u)
            <tr>
                <td>{{ $u->idpengguna }}</td>
                <td>{{ $u->nama }}</td>
                <td>{{ $u->peran }}</td>
                <td>
                    <a href="{{ url('/user/edit/' . $u->idpengguna) }}">Edit</a>
                    <form action="{{ url('/user/destroy') }}" method="POST" style="display:inline;">
                        @csrf <input type="hidden" name="iduser" value="{{ $u->idpengguna }}">
                        <button type="submit" onclick="return confirm('Hapus?')">Hapus</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </table>
    </div>
</div>
@endsection
