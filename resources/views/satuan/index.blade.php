@extends('layouts.app')

@section('content')
<div class="card shadow-sm border-0">
    <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
        <h5 class="mb-0 fw-bold text-dark">Data Master Satuan</h5>
        <a href="{{ url('/satuan/create') }}" class="btn btn-primary btn-sm">+ Tambah Data</a>
    </div>
    <div class="card-body">
        <h2>Data Master Satuan</h2>
        @if(session('error')) <div style="color:red;">{{ session('error') }}</div> @endif
        @if(session('success')) <div style="color:green;">{{ session('success') }}</div> @endif
        <a href="{{ url('/satuan/create') }}">Tambah Satuan</a><br><br>
        <table border="1" cellpadding="5" cellspacing="0">
            <tr>
                <th>ID</th>
                <th>Nama Satuan</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr>
            @foreach($satuan as $s)
            <tr>
                <td>{{ $s->id_satuan }}</td>
                <td>{{ $s->nama }}</td>
                <td>{{ $s->status_satuan }}</td>
                <td>
                    <a href="{{ url('/satuan/edit/' . $s->id_satuan) }}">Edit</a>
                    <form action="{{ url('/satuan/destroy') }}" method="POST" style="display:inline;">
                        @csrf <input type="hidden" name="idsatuan" value="{{ $s->id_satuan }}">
                        <button type="submit" onclick="return confirm('Hapus?')">Hapus</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </table>
    </div>
</div>
@endsection
