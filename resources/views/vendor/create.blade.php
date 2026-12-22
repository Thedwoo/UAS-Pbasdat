@extends('layouts.app')

@section('content')
<div class="card shadow-sm border-0">
    <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
        <h5 class="mb-0 fw-bold text-dark">Tambah Data Vendor</h5>
        <a href="{{ url('/barang') }}" class="btn btn-secondary btn-sm">Kembali</a>
    </div>
    <div class="card-body">
        <!DOCTYPE html>
        <html>

        <head>
            <title>Tambah Vendor</title>
        </head>

        <body>
            <h2>Form Tambah Vendor</h2>

            <form action="{{ url('/vendor/store') }}" method="POST">
                @csrf

                <label>Nama Vendor:</label><br>
                <input type="text" name="nama_vendor" required>
                <br><br>

                <label>Badan Hukum:</label><br>
                <select name="badan_hukum" required>
                    <option value="2">PT</option>
                    <option value="1">CV</option>
                    <option value="3">Firma</option>
                    <option value="4">Perorangan</option>
                </select>
                <br><br>

                <label>Status:</label><br>
                <select name="status" required>
                    <option value="A">Aktif</option>
                    <option value="I">Inaktif</option>
                </select>
                <br><br>

                <button type="submit">Simpan Data</button>
                <a href="{{ url('/vendor') }}">Batal</a>
            </form>
        </body>

        </html>
    </div>
</div>
@endsection
