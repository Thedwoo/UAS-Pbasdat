@extends('layouts.app')

@section('content')
<div class="card shadow-sm border-0">
    <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
        <div>
            <h5 class="mb-0 fw-bold text-dark">Data Margin Penjualan</h5>
            <small class="text-muted">Hanya satu margin penjualan yang dapat berstatus Aktif pada satu waktu.</small>
        </div>
        <a href="{{ url('/margin/create') }}" class="btn btn-primary btn-sm">+ Tambah Margin</a>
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
                        <th>Persentase Margin</th>
                        <th>Status</th>
                        <th>Nama Pengguna</th>
                        <th>Tanggal Dibuat</th>
                        <th>Terakhir Diubah</th>
                        <th width="160">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($margin as $m)
                    <tr>
                        <td>{{ $m->id_margin }}</td>
                        <td class="fw-bold text-primary">{{ $m->presentase }}%</td>
                        <td>
                            @if(strtolower($m->status) === 'aktif')
                                <span class="badge bg-success">Aktif</span>
                            @else
                                <span class="badge bg-secondary">Inaktif</span>
                            @endif
                        </td>
                        <td>{{ $m->nama_pengguna ?? '-' }}</td>
                        <td>{{ $m->tanggal_dibuat }}</td>
                        <td>{{ $m->terakhir_diubah ?? $m->terakhir_update ?? '-' }}</td>
                        <td>
                            <a href="{{ url('/margin/edit/' . $m->id_margin) }}" class="btn btn-warning btn-sm">Edit</a>
                            <form action="{{ url('/margin/delete') }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus data margin ini?')">
                                @csrf
                                <input type="hidden" name="idmargin_penjualan" value="{{ $m->id_margin }}">
                                <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="text-center text-muted py-3">Belum ada data margin penjualan.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
