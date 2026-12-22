@extends('layouts.app')

@section('content')
<div class="card shadow-sm border-0">
    <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
        <h5 class="mb-0 fw-bold text-dark">Tambah Data pengadaan</h5>
        <a href="{{ url('/barang') }}" class="btn btn-secondary btn-sm">Kembali</a>
    </div>

        @if(session('error'))
            <div class="alert alert-danger">{{ session('error') }}</div>
        @endif

        <form action="{{ url('/pengadaan/store') }}" method="POST">
            @csrf

            <div class="row mb-4">
                <div class="col-md-6">
                    <label class="form-label fw-bold">Pilih Vendor</label>
                    <select name="idvendor" id="select-vendor" class="form-control form-select" onchange="filterBarangByVendor()" required>
                        <option value="">-- Pilih Vendor --</option>
                        @foreach($vendor as $v)
                            <option value="{{ $v->idvendor }}">{{ $v->nama_vendor }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-bold">Pengguna</label>
                    <input type="text" class="form-control bg-light" value="{{ session('username') }}" readonly>
                </div>
            </div>

            <hr>
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h6 class="fw-bold text-secondary mb-0">Daftar Barang yang Dipesan</h6>
                <button type="button" class="btn btn-success btn-sm" onclick="tambahBaris()">+ Tambah Barang</button>
            </div>

            <!-- overflow: visible agar menu dropdown tidak terpotong batas tabel -->
            <div class="table-responsive" style="overflow: visible;">
                <table class="table table-bordered align-middle">
                    <thead class="table-light text-center">
                        <tr>
                            <th>Barang (Ketik / Pilih)</th>
                            <th width="150px">Jumlah</th>
                            <th width="200px">Harga Satuan (Rp)</th>
                            <th width="200px">Subtotal (Rp)</th>
                            <th width="60px">Aksi</th>
                        </tr>
                    </thead>
                    <tbody id="tbody-barang">
                        <tr>
                            <td>
                                <div class="position-relative barang-dropdown-wrapper">
                                    <input type="text" class="form-control form-select input-barang-nama" placeholder="Ketik atau klik untuk pilih barang..." autocomplete="off" onfocus="bukaDropdown(this)" onclick="bukaDropdown(this)" oninput="cariBarang(this)" required>
                                    <input type="hidden" name="items[0][idbarang]" class="input-barang-id">
                                    <div class="dropdown-menu w-100 shadow-sm barang-menu" style="max-height: 220px; overflow-y: auto;"></div>
                                </div>
                            </td>
                            <td>
                                <input type="number" name="items[0][jumlah]" class="form-control input-qty text-center" min="1" value="1" oninput="hitungBaris(this)" required>
                            </td>
                            <td>
                                <input type="number" class="form-control input-harga bg-light text-end" readonly>
                            </td>
                            <td>
                                <input type="number" class="form-control input-subtotal bg-light fw-bold text-end" readonly>
                            </td>
                            <td class="text-center"></td>
                        </tr>
                    </tbody>
                    <tfoot>
                        <tr>
                            <th colspan="3" class="text-end align-middle">Subtotal (Sebelum PPN) :</th>
                            <th>
                                <input type="number" id="total-subtotal" class="form-control bg-light text-end" readonly>
                            </th>
                            <th></th>
                        </tr>
                        <tr>
                            <th colspan="3" class="text-end align-middle">PPN (11%) :</th>
                            <th>
                                <input type="number" id="total-ppn" class="form-control bg-light text-end" readonly>
                            </th>
                            <th></th>
                        </tr>
                        <tr>
                            <th colspan="3" class="text-end align-middle">Total Keseluruhan (Termasuk PPN) :</th>
                            <th>
                                <input type="number" id="grand-total" class="form-control bg-warning bg-opacity-25 fw-bold text-end text-dark" readonly>
                            </th>
                            <th></th>
                        </tr>
                    </tfoot>
                </table>
            </div>

            <div class="mt-4 text-end">
                <a href="{{ url('/pengadaan') }}" class="btn btn-secondary me-2">Batal</a>
                <button type="submit" class="btn btn-primary px-4"><i class="fas fa-save me-2"></i> Simpan Transaksi PO</button>
            </div>
        </form>
    </div>
</div>

<script type="application/json" id="data-barang">{!! json_encode($barang ?? []) !!}</script>

<script>
    const semuaBarang = JSON.parse(document.getElementById('data-barang').textContent);
    let itemIndex = 1;

    // Tutup dropdown jika user klik di luar area input barang
    document.addEventListener('click', function (e) {
        if (!e.target.closest('.barang-dropdown-wrapper')) {
            document.querySelectorAll('.barang-menu.show').forEach(menu => menu.classList.remove('show'));
        }
    });

    function renderIsiDropdown(wrapper, keyword = '') {
        const idvendor = document.getElementById('select-vendor').value;
        const menu = wrapper.querySelector('.barang-menu');
        const kataKunci = keyword.trim().toLowerCase();

        const hasil = semuaBarang.filter(b => {
            const cocokVendor = !idvendor || String(b.idvendor) === String(idvendor);
            const cocokNama = !kataKunci || b.nama.toLowerCase().includes(kataKunci);
            return cocokVendor && cocokNama;
        });

        if (hasil.length === 0) {
            menu.innerHTML = `<span class="dropdown-item-text text-muted fst-italic">-- Tidak ada barang tersedia --</span>`;
        } else {
            menu.innerHTML = hasil.map(b => `
                <button type="button" class="dropdown-item d-flex justify-content-between align-items-center" onmousedown="event.preventDefault(); pilihItemDropdown(this, ${b.idbarang})">
                    <span>${b.nama}</span>
                    <small class="text-muted">Rp ${Number(b.harga).toLocaleString('id-ID')}</small>
                </button>
            `).join('');
        }

        menu.classList.add('show');
    }

    function bukaDropdown(input) {
        document.querySelectorAll('.barang-menu.show').forEach(m => m.classList.remove('show'));
        const wrapper = input.closest('.barang-dropdown-wrapper');
        renderIsiDropdown(wrapper, '');
    }

    function cariBarang(input) {
        const wrapper = input.closest('.barang-dropdown-wrapper');
        const tr = wrapper.closest('tr');
        const idvendor = document.getElementById('select-vendor').value;
        const keyword = input.value.trim().toLowerCase();

        const cocokPersis = semuaBarang.find(b =>
            b.nama.toLowerCase() === keyword && (!idvendor || String(b.idvendor) === String(idvendor))
        );

        if (cocokPersis) {
            input.setCustomValidity('');
            tr.querySelector('.input-barang-id').value = cocokPersis.idbarang;
            tr.querySelector('.input-harga').value = cocokPersis.harga;
            if (!idvendor && cocokPersis.idvendor) {
                document.getElementById('select-vendor').value = cocokPersis.idvendor;
            }
        } else {
            input.setCustomValidity('Pilih nama barang yang tersedia di daftar dropdown.');
            tr.querySelector('.input-barang-id').value = '';
            tr.querySelector('.input-harga').value = '';
        }

        hitungBaris(input);
        renderIsiDropdown(wrapper, input.value);
    }

    function pilihItemDropdown(btn, idbarang) {
        const wrapper = btn.closest('.barang-dropdown-wrapper');
        const tr = wrapper.closest('tr');
        const selectVendor = document.getElementById('select-vendor');
        const barang = semuaBarang.find(b => String(b.idbarang) === String(idbarang));

        if (!barang) return;

        const inputNama = wrapper.querySelector('.input-barang-nama');
        inputNama.value = barang.nama;
        inputNama.setCustomValidity('');

        tr.querySelector('.input-barang-id').value = barang.idbarang;
        tr.querySelector('.input-harga').value = barang.harga;

        if (!selectVendor.value && barang.idvendor) {
            selectVendor.value = barang.idvendor;
        }

        wrapper.querySelector('.barang-menu').classList.remove('show');
        hitungBaris(inputNama);
    }

    function filterBarangByVendor() {
        const idvendor = document.getElementById('select-vendor').value;

        document.querySelectorAll('#tbody-barang tr').forEach(tr => {
            const currentId = tr.querySelector('.input-barang-id').value;
            const barang = semuaBarang.find(b => String(b.idbarang) === String(currentId));

            if (idvendor && barang && String(barang.idvendor) !== String(idvendor)) {
                tr.querySelector('.input-barang-nama').value = '';
                tr.querySelector('.input-barang-id').value = '';
                tr.querySelector('.input-harga').value = '';
                tr.querySelector('.input-subtotal').value = '';
            }
        });

        hitungGrandTotal();
    }

    function tambahBaris() {
        const tbody = document.getElementById('tbody-barang');
        const row = `
        <tr>
            <td>
                <div class="position-relative barang-dropdown-wrapper">
                    <input type="text" class="form-control form-select input-barang-nama" placeholder="Ketik atau klik untuk pilih barang..." autocomplete="off" onfocus="bukaDropdown(this)" onclick="bukaDropdown(this)" oninput="cariBarang(this)" required>
                    <input type="hidden" name="items[${itemIndex}][idbarang]" class="input-barang-id">
                    <div class="dropdown-menu w-100 shadow-sm barang-menu" style="max-height: 220px; overflow-y: auto;"></div>
                </div>
            </td>
            <td>
                <input type="number" name="items[${itemIndex}][jumlah]" class="form-control input-qty text-center" min="1" value="1" oninput="hitungBaris(this)" required>
            </td>
            <td>
                <input type="number" class="form-control input-harga bg-light text-end" readonly>
            </td>
            <td>
                <input type="number" class="form-control input-subtotal bg-light fw-bold text-end" readonly>
            </td>
            <td class="text-center">
                <button type="button" class="btn btn-danger btn-sm" onclick="hapusBaris(this)"><i class="fas fa-trash"></i></button>
            </td>
        </tr>`;

        tbody.insertAdjacentHTML('beforeend', row);
        itemIndex++;
    }

    function hapusBaris(button) {
        button.closest('tr').remove();
        hitungGrandTotal();
    }

    function hitungBaris(element) {
        const tr = element.closest('tr');
        const qty = parseFloat(tr.querySelector('.input-qty').value) || 0;
        const harga = parseFloat(tr.querySelector('.input-harga').value) || 0;

        tr.querySelector('.input-subtotal').value = harga > 0 ? (harga * qty) : '';
        hitungGrandTotal();
    }

    function hitungGrandTotal() {
        let subtotal = 0;
        document.querySelectorAll('.input-subtotal').forEach(function(input) {
            if (input.value) {
                subtotal += parseFloat(input.value);
            }
        });

        const ppn = Math.round(subtotal * 0.11);
        const grandTotal = subtotal + ppn;

        document.getElementById('total-subtotal').value = subtotal > 0 ? subtotal : '';
        document.getElementById('total-ppn').value = subtotal > 0 ? ppn : '';
        document.getElementById('grand-total').value = subtotal > 0 ? grandTotal : '';
    }
</script>
@endsection
