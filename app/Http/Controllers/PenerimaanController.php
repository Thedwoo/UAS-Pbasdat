<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PenerimaanController extends Controller
{
    public function __construct()
    {
        if (!session()->has('iduser')) {
            redirect('/login')->send();
        }
    }

    public function index()
    {
        $penerimaan_summary = DB::select("SELECT * FROM view_penerimaan ORDER BY terakhir_diterima DESC");

        return view('penerimaan.index', compact('penerimaan_summary'));
    }

    public function create()
    {
        $pengadaan = DB::select("
            SELECT
                p.idpengadaan,
                v.nama_vendor,
                dp.idbarang,
                b.nama AS nama_barang,
                dp.harga_satuan,
                dp.jumlah AS jumlah_pesan,
                COALESCE((
                    SELECT SUM(dpr.jumlah_terima)
                    FROM detail_penerimaan dpr
                    JOIN penerimaan pen ON dpr.idpenerimaan = pen.idpenerimaan
                    WHERE pen.idpengadaan = p.idpengadaan
                      AND dpr.barang_idbarang = dp.idbarang
                ), 0) AS sudah_diterima,
                (dp.jumlah - COALESCE((
                    SELECT SUM(dpr.jumlah_terima)
                    FROM detail_penerimaan dpr
                    JOIN penerimaan pen ON dpr.idpenerimaan = pen.idpenerimaan
                    WHERE pen.idpengadaan = p.idpengadaan
                      AND dpr.barang_idbarang = dp.idbarang
                ), 0)) AS sisa_terima
            FROM pengadaan p
            JOIN vendor v ON p.vendor_idvendor = v.idvendor
            JOIN detail_pengadaan dp ON p.idpengadaan = dp.idpengadaan
            JOIN barang b ON dp.idbarang = b.idbarang
            WHERE p.status = 'P'
            HAVING sisa_terima > 0
            ORDER BY p.idpengadaan DESC
        ");

        return view('penerimaan.create', compact('pengadaan'));
    }

    public function store(Request $request)
    {
        $iduser = session('iduser');
        $idpengadaan = $request->input('idpengadaan');
        $idbarang = $request->input('idbarang');
        $jumlah_terima = (int) $request->input('jumlah_terima');
        $harga_terima = $request->input('harga_satuan_terima') ?? $request->input('harga_satuan');

        if (!$idpengadaan || !$idbarang || $jumlah_terima < 1) {
            return redirect()->back()->with('error', 'Data pengadaan, barang, dan jumlah terima wajib diisi.');
        }

        if (empty($harga_terima)) {
            $detailPo = DB::select(
                "SELECT harga_satuan FROM detail_pengadaan WHERE idpengadaan = ? AND idbarang = ? LIMIT 1",
                [$idpengadaan, $idbarang]
            );
            $harga_terima = $detailPo[0]->harga_satuan ?? 0;
        }

        try {
            DB::statement("CALL SP_Proses_Penerimaan(?, ?, ?, ?, ?)", [
                $iduser,
                $idpengadaan,
                $idbarang,
                $jumlah_terima,
                $harga_terima
            ]);

            return redirect('/penerimaan')->with('success', 'Penerimaan barang berhasil disimpan!');
        } catch (\Exception $e) {
            $pesan = $e->getMessage();
            if (preg_match('/1644\s+(.*?)\s+\(Connection:/s', $pesan, $match)) {
                $pesan = $match[1];
            }

            return redirect()->back()->with('error', 'Gagal memproses: ' . $pesan);
        }
    }

    public function show($idpengadaan)
    {
        $detail_penerimaan = DB::select("
            SELECT
                p.idpenerimaan,
                p.created_at,
                p.status,
                dp.jumlah_terima AS jumlah,
                dp.jumlah_terima,
                dp.harga_satuan_terima,
                dp.sub_total_terima,
                b.nama AS nama_barang,
                u.username AS petugas
            FROM penerimaan p
            JOIN detail_penerimaan dp ON p.idpenerimaan = dp.idpenerimaan
            JOIN barang b ON dp.barang_idbarang = b.idbarang
            LEFT JOIN user u ON p.iduser = u.iduser
            WHERE p.idpengadaan = ?
            ORDER BY p.created_at DESC
        ", [$idpengadaan]);

        $po_info = DB::select("
            SELECT po.idpengadaan, po.status, v.nama_vendor
            FROM pengadaan po
            LEFT JOIN vendor v ON po.vendor_idvendor = v.idvendor
            WHERE po.idpengadaan = ?
        ", [$idpengadaan]);

        $info = count($po_info) > 0 ? $po_info[0] : null;

        return view('penerimaan.show', compact('detail_penerimaan', 'info', 'idpengadaan'));
    }
}
