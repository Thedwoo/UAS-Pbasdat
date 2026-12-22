<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PengadaanController extends Controller
{
    public function __construct()
    {
        if (!session()->has('iduser')) {
            redirect('/login')->send();
        }
    }

    public function index()
    {
        $pengadaan = DB::select("
           select*from view_pengadaan
        ");

        return view('pengadaan.index', compact('pengadaan'));
    }

    public function create()
    {
        $vendor = DB::select("SELECT * FROM vendor WHERE status = '1'");
        $barang = DB::select("SELECT * FROM barang WHERE status = 1");

        return view('pengadaan.create', compact('vendor', 'barang'));
    }

    public function store(Request $request)
    {
        $iduser = session('iduser');
        $idvendor = $request->input('idvendor');
        $items = $request->input('items');

        if (!$items || count($items) == 0) {
            return redirect()->back()->with('error', 'Minimal harus ada 1 barang yang dipesan!');
        }

        try {
            DB::transaction(function () use ($iduser, $idvendor, $items) {
                $subtotal_nilai = 0;
                $final_items = [];

                foreach ($items as $item) {
                    $dataBarang = DB::select(
                        "SELECT harga FROM barang WHERE idbarang = ? AND idvendor = ?",
                        [$item['idbarang'], $idvendor]
                    );

                    if (count($dataBarang) === 0) {
                        throw new \Exception("Barang yang dipilih tidak sesuai dengan vendor.");
                    }

                    $harga_asli = $dataBarang[0]->harga;
                    $sub_total_item = $item['jumlah'] * $harga_asli;
                    $subtotal_nilai += $sub_total_item;

                    $final_items[] = [
                        'idbarang' => $item['idbarang'],
                        'jumlah' => $item['jumlah'],
                        'harga_satuan' => $harga_asli,
                        'sub_total' => $sub_total_item
                    ];
                }

                $ppn = round($subtotal_nilai * 0.11);
                $total_nilai = $subtotal_nilai + $ppn;

                DB::statement("
                    INSERT INTO pengadaan (timestamp, user_iduser, vendor_idvendor, status, subtotal_nilai, ppn, total_nilai)
                    VALUES (NOW(), ?, ?, 'P', ?, ?, ?)
                ", [$iduser, $idvendor, $subtotal_nilai, $ppn, $total_nilai]);

                $idpengadaan = DB::getPdo()->lastInsertId();

                foreach ($final_items as $final) {
                    DB::statement("
                        INSERT INTO detail_pengadaan (harga_satuan, jumlah, sub_total, idbarang, idpengadaan)
                        VALUES (?, ?, ?, ?, ?)
                    ", [
                        $final['harga_satuan'],
                        $final['jumlah'],
                        $final['sub_total'],
                        $final['idbarang'],
                        $idpengadaan
                    ]);
                }
            });

            return redirect('/pengadaan')->with('success', 'Transaksi Pengadaan Berhasil Disimpan!');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Gagal memproses transaksi: ' . $e->getMessage());
        }
    }
}
