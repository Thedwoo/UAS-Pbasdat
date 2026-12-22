@extends('layouts.app')

@section('content')
<div class="card shadow-sm border-0">
    <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
        <h5 class="mb-0 fw-bold text-dark">Daftar Transaksi Penjualan</h5>
        <a href="{{ url('/penjualan/create') }}" class="btn btn-primary btn-sm">+ Tambah Penjualan</a>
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
                        <th>Waktu Transaksi</th>
                        <th>Kasir</th>
                        <th>Margin</th>
                        <th>Rincian Barang</th>
                        <th class="text-end">Total Nilai</th>
                        <th width="110" class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($penjualan as $p)
                    <tr>
                        <td class="fw-bold">TRX-{{ $p->idpenjualan }}</td>
                        <td>{{ $p->created_at }}</td>
                        <td>{{ $p->kasir }}</td>
                        <td>{{ $p->margin_persen }}%</td>
                        <td>{{ $p->rincian_barang ?? '-' }}</td>
                        <td class="text-end fw-bold text-success">Rp {{ number_format($p->total_nilai, 0, ',', '.') }}</td>
                        <td class="text-center">
                            <a href="{{ url('/penjualan/' . $p->idpenjualan) }}" class="btn btn-outline-primary btn-sm">
                                <i class="fas fa-search me-1"></i> Detail
                            </a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="text-center text-muted py-4">Belum ada transaksi penjualan.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
