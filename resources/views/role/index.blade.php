@extends('layouts.app')

@section('content')
<div class="card shadow-sm border-0">
    <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
        <h5 class="mb-0 fw-bold text-dark">Data Master Role</h5>
        <a href="{{ url('/role/create') }}" class="btn btn-primary btn-sm">+ Tambah Data</a>
    </div>
    <div class="card-body">
        <h2>Data Master Role</h2>
        @if(session('error')) <div style="color:red;">{{ session('error') }}</div> @endif
        @if(session('success')) <div style="color:green;">{{ session('success') }}</div> @endif
        <a href="{{ url('/role/create') }}">Tambah Role</a><br><br>
        <table border="1" cellpadding="5" cellspacing="0">
            <tr>
                <th>ID Peran</th>
                <th>Nama Peran</th>
                <th>Aksi</th>
            </tr>
            @foreach($role as $r)
            <tr>
                <td>{{ $r->idperan }}</td>
                <td>{{ $r->Namaperan }}</td>
                <td>
                    <a href="{{ url('/role/edit/' . $r->idperan) }}">Edit</a>
                    <form action="{{ url('/role/destroy') }}" method="POST" style="display:inline;">
                        @csrf <input type="hidden" name="idrole" value="{{ $r->idperan }}">
                        <button type="submit" onclick="return confirm('Hapus?')">Hapus</button>
                    </form>
                </td>
            </tr>
            @endforeach
    </div>
</div>
@endsection
