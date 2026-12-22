@extends('layouts.app')

@section('content')
<div class="card shadow-sm border-0">
    <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
        <h5 class="mb-0 fw-bold text-dark">Data Transaksi Pengadaan (Purchase Order)</h5>
        <a href="{{ url('/pengadaan/create') }}" class="btn btn-primary btn-sm">+ Buat Pengadaan Baru</a>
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
                        <th>ID Pengadaan</th>
                        <th>Tanggal</th>
                        <th>Vendor</th>
                        <th>Subtotal</th>
                        <th>PPN (11%)</th>
                        <th>Total Nilai</th>
                        <th>Status</th>
                        <th>Petugas</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($pengadaan as $p)
                    <tr>
                        <td>{{ $p->idpengadaan ?? '-' }}</td>
                        <td>{{ $p->timestamp ?? '-' }}</td>
                        <td>{{ $p->nama_vendor ?? '-' }}</td>
                        <td>Rp {{ number_format($p->subtotal_nilai ?? 0, 0, ',', '.') }}</td>
                        <td>Rp {{ number_format($p->ppn ?? 0, 0, ',', '.') }}</td>
                        <td class="fw-bold">Rp {{ number_format($p->total_nilai ?? 0, 0, ',', '.') }}</td>
                        <td>
                            @if(isset($p->status) && $p->status == 'P')
                                <span class="badge bg-warning text-dark">Pending</span>
                            @elseif(isset($p->status) && $p->status == 'S')
                                <span class="badge bg-success">Selesai</span>
                            @else
                                <span class="badge bg-secondary">-</span>
                            @endif
                        </td>
                        <td>{{ $p->username ?? '-' }}</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8" class="text-center text-muted py-4">Belum ada data transaksi pengadaan.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
