<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class BarangController extends Controller
{
    public function __construct()
    {
        if (!session()->has('iduser')) {
            redirect('/login')->send();
        }
    }

    public function index()
    {
        $barang = DB::select("
            SELECT b.*, s.nama_satuan
            FROM barang b
            LEFT JOIN satuan s ON b.idsatuan = s.idsatuan
            ORDER BY b.idbarang DESC
        ");
        return view('barang.index', compact('barang'));
    }

    public function create()
    {
        $satuan = DB::select("SELECT * FROM satuan WHERE status = 1 ORDER BY nama_satuan ASC");
        return view('barang.create', compact('satuan'));
    }

    public function store(Request $request)
    {
        try {
            DB::insert("
                INSERT INTO barang (jenis, nama, idsatuan, status, harga)
                VALUES (?, ?, ?, ?, ?)
            ", [
                strtoupper($request->input('jenis')),
                $request->input('nama'),
                $request->input('idsatuan'),
                $request->input('status'),
                $request->input('harga')
            ]);

            return redirect('/barang')->with('success', 'Data barang berhasil ditambahkan.');
        } catch (\Exception $e) {
            return redirect()->back()->withInput()->with('error', 'Gagal menambah barang: ' . $e->getMessage());
        }
    }

    public function edit($id)
    {
        $barang = DB::select("SELECT * FROM barang WHERE idbarang = ? LIMIT 1", [$id]);
        if (count($barang) === 0) {
            return redirect('/barang')->with('error', 'Data barang tidak ditemukan.');
        }

        $satuan = DB::select("SELECT * FROM satuan WHERE status = 1 ORDER BY nama_satuan ASC");
        return view('barang.edit', [
            'b' => $barang[0],
            'satuan' => $satuan
        ]);
    }

    public function update(Request $request)
    {
        try {
            DB::update("
                UPDATE barang
                SET jenis = ?, nama = ?, idsatuan = ?, status = ?, harga = ?
                WHERE idbarang = ?
            ", [
                strtoupper($request->input('jenis')),
                $request->input('nama'),
                $request->input('idsatuan'),
                $request->input('status'),
                $request->input('harga'),
                $request->input('idbarang')
            ]);

            return redirect('/barang')->with('success', 'Data barang berhasil diperbarui.');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Gagal memperbarui barang: ' . $e->getMessage());
        }
    }

    public function destroy(Request $request)
    {
        try {
            DB::delete("DELETE FROM barang WHERE idbarang = ?", [
                $request->input('idbarang')
            ]);
            return redirect('/barang')->with('success', 'Data barang berhasil dihapus.');
        } catch (\Exception $e) {
            return redirect('/barang')->with('error', 'Gagal menghapus! Barang sudah tercatat dalam transaksi.');
        }
    }
}
