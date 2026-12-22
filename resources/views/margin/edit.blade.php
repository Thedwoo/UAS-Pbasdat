@extends('layouts.app')

@section('content')
<div class="card shadow-sm border-0">
    <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
        <h5 class="mb-0 fw-bold text-dark">Edit Margin Penjualan</h5>
        <a href="{{ url('/margin') }}" class="btn btn-secondary btn-sm">Kembali</a>
    </div>
    <div class="card-body">
        @if(session('error'))
            <div class="alert alert-danger">{{ session('error') }}</div>
        @endif

        <form action="{{ url('/margin/update') }}" method="POST">
            @csrf
            <input type="hidden" name="idmargin_penjualan" value="{{ $m->idmargin_penjualan }}">

            <div class="mb-3">
                <label class="form-label fw-bold">Persentase Margin (%):</label>
                <div class="input-group">
                    <input type="number"
                           name="persen"
                           class="form-control"
                           step="0.01"
                           min="0"
                           max="100"
                           value="{{ old('persen', $m->persen) }}"
                           required>
                    <span class="input-group-text">%</span>
                </div>
            </div>

            <div class="mb-3">
                <label class="form-label fw-bold">Status:</label>
                <select name="status" class="form-select" required>
                    <option value="1" {{ old('status', $m->status) == 1 ? 'selected' : '' }}>Aktif</option>
                    <option value="0" {{ old('status', $m->status) == 0 ? 'selected' : '' }}>Inaktif</option>
                </select>
                <small class="form-text text-muted">
                    Jika diubah ke <strong>Aktif</strong>, margin lain yang sebelumnya aktif akan otomatis dinonaktifkan.
                </small>
            </div>

            <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
            <a href="{{ url('/margin') }}" class="btn btn-outline-secondary">Batal</a>
        </form>
    </div>
</div>
@endsection
