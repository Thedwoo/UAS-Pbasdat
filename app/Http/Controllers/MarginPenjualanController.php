<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class MarginPenjualanController extends Controller
{
    public function __construct()
    {
        if (!session()->has('iduser')) {
            redirect('/login')->send();
        }
    }

    public function index()
    {
        $margin = DB::select("SELECT * FROM view_margin_penjualan");
    return view('margin.index', compact('margin'));
    }

    public function create()
    {
        return view('margin.create');
    }

    public function store(Request $request)
    {
        try {
            DB::statement("CALL SP_Tambah_Margin_Penjualan(?, ?, ?)", [
                $request->input('persen'),
                $request->input('status'),
                session('iduser')
            ]);

            return redirect('/margin')->with('success', 'Margin penjualan berhasil ditambahkan.');
        } catch (\Exception $e) {
            return redirect()->back()->withInput()->with('error', 'Gagal menambah margin: ' . $e->getMessage());
        }
    }

    public function edit($id)
    {
        $margin = DB::select("SELECT * FROM margin_penjualan WHERE idmargin_penjualan = ? LIMIT 1", [$id]);
        if (count($margin) === 0) {
            return redirect('/margin')->with('error', 'Data margin tidak ditemukan.');
        }

        return view('margin.edit', ['m' => $margin[0]]);
    }

    public function update(Request $request)
    {
        try {
            DB::statement("CALL SP_Edit_Margin_Penjualan(?, ?, ?, ?)", [
                $request->input('idmargin_penjualan'),
                $request->input('persen'),
                $request->input('status'),
                session('iduser')
            ]);

            return redirect('/margin')->with('success', 'Margin penjualan berhasil diperbarui.');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Gagal memperbarui margin: ' . $e->getMessage());
        }
    }

    public function destroy(Request $request)
    {
        try {
            DB::delete("DELETE FROM margin_penjualan WHERE idmargin_penjualan = ?", [
                $request->input('idmargin_penjualan')
            ]);
            return redirect('/margin')->with('success', 'Margin penjualan dihapus.');
        } catch (\Exception $e) {
            return redirect('/margin')->with('error', 'Gagal! Margin terikat transaksi penjualan.');
        }
    }
}
