@extends('layouts.app')

@section('content')
<div class="card shadow-sm border-0">
    <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
        <h5 class="mb-0 fw-bold text-dark">Data Master Vendor</h5>
        <a href="{{ url('/vendor/create') }}" class="btn btn-primary btn-sm">+ Tambah Data</a>
    </div>
    <div class="card-body">
        <!DOCTYPE html>
        <html>

        <head>
            <title>Data Vendor</title>
        </head>

        <body>
            <h2>Data Master Vendor</h2>

            <!-- Pesan Sukses / Error -->
            @if(session('error'))
            <div style="color: red; padding: 10px; border: 1px solid red; background: #ffe6e6; margin-bottom: 15px;">
                <b>{{ session('error') }}</b>
            </div>
            @endif

            @if(session('success'))
            <div style="color: green; padding: 10px; border: 1px solid green; background: #e6ffe6; margin-bottom: 15px;">
                <b>{{ session('success') }}</b>
            </div>
            @endif

            <!-- Tombol Tambah -->
            <a href="{{ url('/vendor/create') }}">Tambah Vendor Baru</a>
            <br><br>

            <table border="1" cellpadding="5" cellspacing="0">
                <thead>
                    <tr>
                        <th>ID Vendor</th>
                        <th>Nama Vendor</th>
                        <th>Badan Hukum</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($vendor as $v)
                    <tr>
                        <!-- Pemanggilan kolom berdasarkan alias dari view_vendor -->
                        <td>{{ $v->vendor_id }}</td>
                        <td>{{ $v->nama }}</td>
                        <td>{{ $v->badanhukum }}</td>
                        <td>{{ $v->status }}</td>
                        <td>
                            <!-- Link form edit -->
                            <a href="{{ url('/vendor/edit/' . $v->vendor_id) }}">Edit</a>

                            <!--  menghapus data -->
                            <form action="{{ url('/vendor/destroy') }}" method="POST" style="display:inline;">
                                @csrf
                                <input type="hidden" name="id_vendor" value="{{ $v->vendor_id }}">
                                <button type="submit" onclick="return confirm('Apakah Anda yakin ingin menghapus data ini?')">Hapus</button>
                            </form>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </body>

        </html>
    </div>
</div>
@endsection
