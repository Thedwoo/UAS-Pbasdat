@extends('layouts.app')

@section('content')
<div class="card shadow-sm border-0">
    <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
        <h5 class="mb-0 fw-bold text-dark">Data Master Barang</h5>
        <a href="{{ url('/barang/create') }}" class="btn btn-primary btn-sm">+ Tambah Data</a>
    </div>
    <div class="card-body">
        <!DOCTYPE html>
        <html>

        <head>
            <title>Edit Vendor</title>
        </head>

        <body>
            <h2>Form Edit Vendor</h2>

            <form action="{{ url('/vendor/update') }}" method="POST">
                @csrf

                <!-- Pemanggilan kolom menggunakan nama asli dari tabel vendor -->
                <input type="hidden" name="id_vendor" value="{{ $v->idvendor }}">

                <label>Nama Vendor:</label><br>
                <input type="text" name="nama_vendor" value="{{ $v->nama_vendor }}" required>
                <br><br>

                <label>Badan Hukum:</label><br>
                <select name="badan_hukum" required>
                    <option value="2" {{ $v->badan_hukum == '2' ? 'selected' : '' }}>PT</option>
                    <option value="1" {{ $v->badan_hukum == '1' ? 'selected' : '' }}>CV</option>
                    <option value="3" {{ $v->badan_hukum == '3' ? 'selected' : '' }}>Firma</option>
                    <option value="4" {{ $v->badan_hukum == '4' ? 'selected' : '' }}>Perorangan</option>
                </select>
                <br><br>

                <label>Status:</label><br>
                <select name="status" required>
                    <option value="A" {{ $v->status == 'A' ? 'selected' : '' }}>Aktif</option>
                    <option value="I" {{ $v->status == 'I' ? 'selected' : '' }}>Inaktif</option>
                </select>
                <br><br>

                <button type="submit">Update Perubahan</button>
                <a href="{{ url('/vendor') }}">Batal</a>
            </form>
        </body>

        </html>
    </div>
</div>
@endsection
