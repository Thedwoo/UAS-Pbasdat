@extends('layouts.app')

@section('content')
<div class="card shadow-sm border-0">
    <div class="card-header bg-light py-3 d-flex justify-content-between align-items-center">
        <h5 class="mb-0 fw-bold text-dark">
            Detail Penerimaan - PO-{{ $idpengadaan }}
            @if($info) <span class="badge bg-secondary ms-2">{{ $info->nama_vendor }}</span> @endif
        </h5>
        <a href="{{ url('/penerimaan') }}" class="btn btn-secondary btn-sm">Kembali</a>
    </div>
    <div class="card-body">

        <div class="table-responsive">
            <table class="table table-bordered table-hover align-middle">
                <thead class="table-dark">
                    <tr>
                        <th>ID Penerimaan</th>
                        <th>Waktu Terima</th>
                        <th>Nama Barang</th>
                        <th>Jumlah Masuk</th>
                        <th>Petugas Penerima</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($detail_penerimaan as $dp)
                    <tr>
                        <td>RCV-{{ $dp->idpenerimaan }}</td>
                        <td>{{ $dp->created_at }}</td>
                        <td class="fw-bold text-primary">{{ $dp->nama_barang }}</td>
                        <td>{{ $dp->jumlah_terima }} Unit</td>
                        <td>{{ $dp->petugas }}</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="text-center text-muted py-4">Tidak ada detail barang untuk PO ini.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

    </div>
</div>
@endsection
