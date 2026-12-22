<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SatuanController extends Controller
{
    public function index() {
        $satuan = DB::select("SELECT * FROM view_satuan");
        return view('satuan.index', compact('satuan'));
    }
    public function create() {
        return view('satuan.create');
    }
    public function store(Request $request) {
        DB::insert("INSERT INTO satuan (nama_satuan, status) VALUES (?, ?)", [
            $request->input('nama_satuan'), $request->input('status')
        ]);
        return redirect('/satuan')->with('success', 'Data ditambahkan.');
    }
    public function edit($id) {
        $satuan = DB::select("SELECT * FROM satuan WHERE idsatuan = ?", [$id]);
        return view('satuan.edit', ['s' => $satuan[0]]);
    }
    public function update(Request $request) {
        DB::update("UPDATE satuan SET nama_satuan = ?, status = ? WHERE idsatuan = ?", [
            $request->input('nama_satuan'), $request->input('status'), $request->input('idsatuan')
        ]);
        return redirect('/satuan')->with('success', 'Data diperbarui.');
    }
    public function destroy(Request $request) {
        try {
            DB::delete("DELETE FROM satuan WHERE idsatuan = ?", [$request->input('idsatuan')]);
            return redirect('/satuan')->with('success', 'Data dihapus.');
        } catch (\Exception $e) {
            return redirect('/satuan')->with('error', 'Gagal! Satuan sedang dipakai.');
        }
    }
}
