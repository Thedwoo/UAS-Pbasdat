<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class VendorController extends Controller
{
    public function index()
    {
        $vendor = DB::select("SELECT * FROM view_vendor");
        return view('vendor.index', compact('vendor'));
    }

    public function create()
    {
        return view('vendor.create');
    }

    public function store(Request $request)
    {
        DB::insert("INSERT INTO vendor (nama_vendor, badan_hukum, status, created_at) VALUES (?, ?, ?, NOW())", [
            $request->input('nama_vendor'),
            $request->input('badan_hukum'),
            $request->input('status')
        ]);
        return redirect('/vendor')->with('success', 'Data vendor berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $vendor = DB::select("SELECT * FROM vendor WHERE idvendor = ?", [$id]);
        return view('vendor.edit', ['v' => $vendor[0]]);
    }

    public function update(Request $request)
    {
        DB::update("UPDATE vendor SET nama_vendor = ?, badan_hukum = ?, status = ?, updated_at = NOW() WHERE idvendor = ?", [
            $request->input('nama_vendor'),
            $request->input('badan_hukum'),
            $request->input('status'),
            $request->input('id_vendor')
        ]);
        return redirect('/vendor')->with('success', 'Data vendor berhasil diperbarui.');
    }

    public function destroy(Request $request)
    {
        try {
            DB::delete("DELETE FROM vendor WHERE idvendor = ?", [
                $request->input('id_vendor')
            ]);
            return redirect('/vendor')->with('success', 'Data vendor berhasil dihapus.');

        } catch (\Illuminate\Database\QueryException $e) {
            return redirect('/vendor')->with('error', 'Gagal! Vendor ini masih memiliki riwayat transaksi pengadaan.');
        }
    }
}
