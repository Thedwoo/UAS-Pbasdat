@extends('layouts.app')

@section('content')
<div class="card shadow-sm border-0">
    <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
        <div>
            <h5 class="mb-0 fw-bold text-dark">Detail Transaksi Penjualan — TRX-{{ $header->idpenjualan }}</h5>
            <small class="text-muted">Waktu: {{ $header->created_at }} | Kasir: {{ $header->kasir }} | Margin: {{ $header->margin_persen }}%</small>
        </div>
        <a href="{{ url('/penjualan') }}" class="btn btn-secondary btn-sm">Kembali</a>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered align-middle">
                <thead class="table-light">
                    <tr>
                        <th width="60" class="text-center">No</th>
                        <th>Nama Barang</th>
                        <th class="text-center">Satuan</th>
                        <th class="text-end">Harga Satuan (Rp)</th>
                        <th class="text-center">Jumlah</th>
                        <th class="text-end">Subtotal (Rp)</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($detail as $i => $d)
                    <tr>
                        <td class="text-center">{{ $i + 1 }}</td>
                        <td class="fw-semibold">{{ $d->nama_barang }}</td>
                        <td class="text-center">{{ $d->nama_satuan ?? '-' }}</td>
                        <td class="text-end">Rp {{ number_format($d->harga_satuan, 0, ',', '.') }}</td>
                        <td class="text-center">{{ $d->jumlah }}</td>
                        <td class="text-end fw-bold">Rp {{ number_format($d->subtotal, 0, ',', '.') }}</td>
                    </tr>
                    @endforeach
                </tbody>
                <tfoot class="table-light">
                    <tr>
                        <td colspan="5" class="text-end fw-bold">Subtotal (Sebelum PPN) :</td>
                        <td class="text-end fw-bold">Rp {{ number_format($header->subtotal_nilai, 0, ',', '.') }}</td>
                    </tr>
                    <tr>
                        <td colspan="5" class="text-end fw-bold">PPN (11%) :</td>
                        <td class="text-end fw-bold">Rp {{ number_format($header->ppn, 0, ',', '.') }}</td>
                    </tr>
                    <tr class="table-warning">
                        <td colspan="5" class="text-end fw-bold fs-6">Total Keseluruhan :</td>
                        <td class="text-end fw-bold fs-6 text-dark">Rp {{ number_format($header->total_nilai, 0, ',', '.') }}</td>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>
</div>
@endsection
