<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PenjualanController extends Controller
{
    public function __construct()
    {
        if (!session()->has('iduser')) {
            redirect('/login')->send();
        }
    }

    public function index()
    {
        $penjualan = DB::select("SELECT * FROM view_penjualan ORDER BY idpenjualan DESC");
        return view('penjualan.index', compact('penjualan'));
    }

    public function create()
    {
        $marginData = DB::select("
            SELECT idmargin_penjualan, persen
            FROM margin_penjualan
            WHERE status = 1
            ORDER BY idmargin_penjualan DESC
            LIMIT 1
        ");

        if (count($marginData) === 0) {
            return redirect('/penjualan')->with('error', 'Tidak dapat membuka kasir: Belum ada Margin Penjualan yang berstatus Aktif.');
        }

        $marginPersen = $marginData[0]->persen;

        $barang = DB::select("
            SELECT
                b.idbarang,
                b.nama,
                Hitung_Harga_Jual(b.harga, Get_Margin_Aktif()) AS harga_jual,
                Get_Stok_Akhir(b.idbarang) AS stok_tersedia,
                s.nama_satuan
            FROM barang b
            LEFT JOIN satuan s ON b.idsatuan = s.idsatuan
            WHERE b.status = 1
            ORDER BY b.nama ASC
        ");

        return view('penjualan.create', compact('barang', 'marginPersen'));
    }

   public function store(Request $request)
    {
        $items = $request->input('items', []);

        // Gabungkan kuantitas jika kasir memilih barang yang sama di dua baris berbeda
        $keranjang = [];
        foreach ($items as $item) {
            if (empty($item['idbarang']) || empty($item['jumlah']) || (int) $item['jumlah'] <= 0) {
                continue;
            }
            $idb = (int) $item['idbarang'];
            $keranjang[$idb] = ($keranjang[$idb] ?? 0) + (int) $item['jumlah'];
        }

        if (count($keranjang) === 0) {
            return redirect()->back()->with('error', 'Minimal pilih 1 barang dengan jumlah valid.');
        }

        try {
            DB::transaction(function () use ($keranjang) {

                DB::statement("CALL SP_Buat_Header_Penjualan(?, @new_idpenjualan)", [
                    session('iduser')
                ]);

                $res = DB::select("SELECT @new_idpenjualan AS id");
                $idPenjualan = (int) ($res[0]->id ?? 0);

                if ($idPenjualan <= 0) {
                    throw new \Exception('Belum ada Margin Penjualan yang berstatus Aktif!');
                }

                foreach ($keranjang as $idbarang => $jumlah) {
                    DB::statement("CALL SP_Tambah_Detail_Penjualan(?, ?, ?, @status_ok)", [
                        $idPenjualan,
                        $idbarang,
                        $jumlah
                    ]);

                    $cek = DB::select("SELECT @status_ok AS ok");
                    if ((int) ($cek[0]->ok ?? 0) !== 1) {
                        $info = DB::select("
                            SELECT nama, Get_Stok_Akhir(idbarang) AS stok
                            FROM barang
                            WHERE idbarang = ?
                            LIMIT 1
                        ", [$idbarang]);

                        $namaBarang = $info[0]->nama ?? 'Barang';
                        $sisaStok = $info[0]->stok ?? 0;

                        throw new \Exception("Stok \"{$namaBarang}\" tidak mencukupi! Sisa stok: {$sisaStok}, diminta: {$jumlah}.");
                    }
                }
            });

            return redirect('/penjualan')->with('success', 'Transaksi penjualan berhasil disimpan dan stok otomatis terpotong!');
        } catch (\Exception $e) {
            return redirect()->back()->withInput()->with('error', $e->getMessage());
        }
    }
    public function show($id)
    {
        $headerData = DB::select("SELECT * FROM view_penjualan WHERE idpenjualan = ? LIMIT 1", [$id]);
        if (count($headerData) === 0) {
            return redirect('/penjualan')->with('error', 'Data transaksi penjualan tidak ditemukan.');
        }

        $header = $headerData[0];

        $detail = DB::select("
            SELECT
                dp.*,
                b.nama AS nama_barang,
                s.nama_satuan
            FROM detail_penjualan dp
            JOIN barang b ON dp.idbarang = b.idbarang
            LEFT JOIN satuan s ON b.idsatuan = s.idsatuan
            WHERE dp.penjualan_idpenjualan = ?
            ORDER BY dp.iddetail_penjualan ASC
        ", [$id]);

        return view('penjualan.show', compact('header', 'detail'));
    }
}
