@extends('layouts.app')

@section('content')
<div class="card shadow-sm border-0">
    <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
        <h5 class="mb-0 fw-bold text-dark">Rangkuman Penerimaan Barang</h5>
        <a href="{{ url('/penerimaan/create') }}" class="btn btn-primary btn-sm">+ Catat Penerimaan</a>
    </div>
    <div class="card-body">

        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <div class="table-responsive">
            <table class="table table-hover align-middle text-center">
                <thead class="table-light">
                    <tr>
                        <th>ID Pengadaan (PO)</th>
                        <th>Vendor</th>
                        <th>Terakhir Diterima</th>
                        <th>Total Aktivitas Terima</th>
                        <th>Petugas Terakhir</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($penerimaan_summary as $ps)
                    <tr>
                        <td class="fw-bold">PO-{{ $ps->idpengadaan }}</td>
                        <td>{{ $ps->nama_vendor }}</td>
                        <td>{{ $ps->terakhir_diterima }}</td>
                        <td><span class="badge bg-info text-dark">{{ $ps->total_kali_terima }} Kali</span></td>
                        <td>{{ $ps->petugas_terakhir }}</td>
                        <td>
                            <a href="{{ url('/penerimaan/' . $ps->idpengadaan) }}" class="btn btn-sm btn-outline-primary">
                                <i class="fas fa-search me-1"></i> Detail
                            </a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="text-center text-muted py-4">Belum ada data penerimaan.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
