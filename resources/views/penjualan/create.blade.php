@extends('layouts.app')

@section('content')
<style>
    .item-dropdown-list {
        position: absolute;
        top: 100%;
        left: 0;
        right: 0;
        z-index: 1050;
        background: #ffffff;
        border: 1px solid #cbd5e1;
        border-radius: 0.375rem;
        margin-top: 2px;
        padding: 4px 0;
        list-style: none;
        max-height: 220px;
        overflow-y: auto;
        box-shadow: 0 6px 16px rgba(0, 0, 0, 0.12);
        display: none;
    }
    .item-dropdown-list li button {
        width: 100%;
        text-align: left;
        background: none;
        border: none;
        padding: 8px 12px;
        font-size: 0.9rem;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }
    .item-dropdown-list li button:hover {
        background-color: #eff6ff;
        color: #1d4ed8;
    }
</style>

<div class="card shadow-sm border-0">
    <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
        <div>
            <h5 class="mb-0 fw-bold text-dark">Buat Transaksi Penjualan (Kasir)</h5>
            <small class="text-muted">Margin Penjualan Aktif: <strong class="text-primary">{{ $marginPersen }}%</strong></small>
        </div>
        <a href="{{ url('/penjualan') }}" class="btn btn-secondary btn-sm">Kembali</a>
    </div>
    <div class="card-body">
        @if(session('error'))
            <div class="alert alert-danger fw-semibold">{{ session('error') }}</div>
        @endif

        <form id="form-penjualan" action="{{ url('/penjualan/store') }}" method="POST">
            @csrf

            <div class="d-flex justify-content-between align-items-center mb-2">
                <span class="fw-bold text-secondary">Rincian Barang</span>
                <button type="button" id="btn-tambah-baris" class="btn btn-success btn-sm">+ Tambah Barang</button>
            </div>

            <div class="table-responsive" style="overflow: visible;">
                <table class="table table-bordered align-middle">
                    <thead class="table-light text-center">
                        <tr>
                            <th style="width: 42%;">Barang (Ketik / Pilih)</th>
                            <th style="width: 14%;">Jumlah</th>
                            <th style="width: 18%;">Harga Satuan (Rp)</th>
                            <th style="width: 18%;">Subtotal (Rp)</th>
                            <th style="width: 8%;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody id="tbody-item"></tbody>
                    <tfoot class="table-light">
                        <tr>
                            <td colspan="3" class="text-end fw-bold">Subtotal (Sebelum PPN) :</td>
                            <td><input type="text" id="display_subtotal" class="form-control text-end fw-bold bg-white" value="0" readonly></td>
                            <td></td>
                        </tr>
                        <tr>
                            <td colspan="3" class="text-end fw-bold">PPN (11%) :</td>
                            <td><input type="text" id="display_ppn" class="form-control text-end fw-bold bg-white" value="0" readonly></td>
                            <td></td>
                        </tr>
                        <tr>
                            <td colspan="3" class="text-end fw-bold">Total Keseluruhan (Termasuk PPN) :</td>
                            <td><input type="text" id="display_total" class="form-control text-end fw-bold bg-warning-subtle" value="0" readonly></td>
                            <td></td>
                        </tr>
                    </tfoot>
                </table>
            </div>

            <div class="text-end mt-3">
                <button type="submit" class="btn btn-primary px-4 fw-bold">Simpan Transaksi Penjualan</button>
            </div>
        </form>
    </div>
</div>

<script type="application/json" id="data-barang-jual">@json($barang)</script>
<script>
    const daftarBarang = JSON.parse(document.getElementById('data-barang-jual').textContent || '[]');
    const tbody = document.getElementById('tbody-item');
    let rowIndex = 0;

    function formatAngka(num) {
        return Math.round(num).toLocaleString('id-ID');
    }

    function hitungTotalKeseluruhan() {
        let subtotal = 0;
        document.querySelectorAll('.input-subtotal-raw').forEach(el => {
            subtotal += parseInt(el.value || 0, 10);
        });
        const ppn = Math.round(subtotal * 0.11);
        document.getElementById('display_subtotal').value = formatAngka(subtotal);
        document.getElementById('display_ppn').value = formatAngka(ppn);
        document.getElementById('display_total').value = formatAngka(subtotal + ppn);
    }

    function hitungBaris(tr) {
        const qty = parseInt(tr.querySelector('.input-jumlah').value || 0, 10);
        const harga = parseInt(tr.querySelector('.input-harga-raw').value || 0, 10);
        const sub = qty * harga;
        tr.querySelector('.input-subtotal-raw').value = sub;
        tr.querySelector('.input-subtotal-view').value = formatAngka(sub);
        hitungTotalKeseluruhan();
    }

    function tambahBaris() {
        const idx = rowIndex++;
        const tr = document.createElement('tr');
        tr.innerHTML = `
            <td class="position-relative item-wrapper">
                <input type="hidden" name="items[${idx}][idbarang]" class="input-idbarang">
                <input type="text" class="form-control input-cari-barang" placeholder="Klik atau ketik nama barang..." autocomplete="off" required>
                <ul class="item-dropdown-list"></ul>
            </td>
            <td>
                <input type="number" name="items[${idx}][jumlah]" class="form-control text-center input-jumlah" value="1" min="1" required>
            </td>
            <td>
                <input type="hidden" class="input-harga-raw" value="0">
                <input type="text" class="form-control text-end bg-light input-harga-view" value="0" readonly>
            </td>
            <td>
                <input type="hidden" class="input-subtotal-raw" value="0">
                <input type="text" class="form-control text-end fw-bold bg-light input-subtotal-view" value="0" readonly>
            </td>
            <td class="text-center">
                ${idx > 0 ? '<button type="button" class="btn btn-danger btn-sm btn-hapus-baris"><i class="fas fa-trash"></i></button>' : ''}
            </td>
        `;

        const inputCari = tr.querySelector('.input-cari-barang');
        const inputId = tr.querySelector('.input-idbarang');
        const dropdown = tr.querySelector('.item-dropdown-list');
        const inputQty = tr.querySelector('.input-jumlah');
        const inputHargaRaw = tr.querySelector('.input-harga-raw');
        const inputHargaView = tr.querySelector('.input-harga-view');

        function renderDropdown(keyword = '') {
            dropdown.innerHTML = '';
            const kw = keyword.trim().toLowerCase();
            const hasil = daftarBarang.filter(b => b.nama.toLowerCase().includes(kw));

            if (hasil.length === 0) {
                dropdown.innerHTML = '<li class="px-3 py-2 text-muted small">Barang tidak ditemukan</li>';
            } else {
                hasil.forEach(b => {
                    const li = document.createElement('li');
                    const btn = document.createElement('button');
                    btn.type = 'button';
                    const badgeStok = b.stok_tersedia > 0
                        ? `<span class="badge bg-success">Stok: ${b.stok_tersedia}</span>`
                        : `<span class="badge bg-danger">Stok: 0</span>`;

                    btn.innerHTML = `<span>${b.nama}</span> ${badgeStok}`;
                    btn.addEventListener('click', () => {
                        inputCari.value = `${b.nama} (Stok: ${b.stok_tersedia})`;
                        inputId.value = b.idbarang;
                        inputHargaRaw.value = b.harga_jual;
                        inputHargaView.value = formatAngka(b.harga_jual);
                        dropdown.style.display = 'none';
                        hitungBaris(tr);
                    });
                    li.appendChild(btn);
                    dropdown.appendChild(li);
                });
            }
            dropdown.style.display = 'block';
        }

        inputCari.addEventListener('focus', () => renderDropdown(inputCari.value));
        inputCari.addEventListener('input', () => {
            inputId.value = '';
            inputHargaRaw.value = 0;
            inputHargaView.value = '0';
            hitungBaris(tr);
            renderDropdown(inputCari.value);
        });
        inputQty.addEventListener('input', () => hitungBaris(tr));

        const btnHapus = tr.querySelector('.btn-hapus-baris');
        if (btnHapus) {
            btnHapus.addEventListener('click', () => {
                tr.remove();
                hitungTotalKeseluruhan();
            });
        }

        tbody.appendChild(tr);
    }

    document.addEventListener('click', (e) => {
        document.querySelectorAll('.item-wrapper').forEach(wrapper => {
            if (!wrapper.contains(e.target)) {
                wrapper.querySelector('.item-dropdown-list').style.display = 'none';
            }
        });
    });

    document.getElementById('btn-tambah-baris').addEventListener('click', tambahBaris);

    document.getElementById('form-penjualan').addEventListener('submit', (e) => {
        const ids = Array.from(document.querySelectorAll('.input-idbarang'));
        if (ids.some(el => !el.value)) {
            e.preventDefault();
            alert('Pastikan setiap baris barang sudah dipilih dari daftar dropdown!');
        }
    });

    tambahBaris();
</script>
@endsection
