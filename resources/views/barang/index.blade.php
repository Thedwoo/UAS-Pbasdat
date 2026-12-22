@extends('layouts.app')

@section('content')
<div class="card shadow-sm border-0">
    <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
        <h5 class="mb-0 fw-bold text-dark">Data Master Barang</h5>
        <a href="{{ url('/barang/create') }}" class="btn btn-primary btn-sm">+ Tambah Barang</a>
    </div>
    <div class="card-body">
        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif
        @if(session('error'))
            <div class="alert alert-danger">{{ session('error') }}</div>
        @endif

        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th>ID</th>
                        <th>Jenis</th>
                        <th>Nama Barang</th>
                        <th>Satuan</th>
                        <th class="text-end">Harga Dasar</th>
                        <th>Status</th>
                        <th width="160">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($barang as $b)
                    <tr>
                        <td>{{ $b->idbarang }}</td>
                        <td><span class="badge bg-info text-dark">{{ $b->jenis }}</span></td>
                        <td class="fw-semibold">{{ $b->nama }}</td>
                        <td>{{ $b->nama_satuan ?? '-' }}</td>
                        <td class="text-end">Rp {{ number_format($b->harga, 0, ',', '.') }}</td>
                        <td>
                            @if($b->status == 1)
                                <span class="badge bg-success">Aktif</span>
                            @else
                                <span class="badge bg-secondary">Inaktif</span>
                            @endif
                        </td>
                        <td>
                            <a href="{{ url('/barang/edit/' . $b->idbarang) }}" class="btn btn-warning btn-sm">Edit</a>
                            <form action="{{ url('/barang/delete') }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus barang ini?')">
                                @csrf
                                <input type="hidden" name="idbarang" value="{{ $b->idbarang }}">
                                <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="text-center text-muted py-3">Belum ada data barang.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
