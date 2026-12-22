<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class RoleController extends Controller
{
    public function index() {
        $role = DB::select("SELECT * FROM view_role");
        return view('role.index', compact('role'));
    }
    public function create() {
        return view('role.create');
    }
    public function store(Request $request) {
        DB::insert("INSERT INTO role (nama_role) VALUES (?)", [$request->input('nama_role')]);
        return redirect('/role')->with('success', 'Data role berhasil ditambahkan.');
    }
    public function edit($id) {
        $role = DB::select("SELECT * FROM role WHERE idrole = ?", [$id]);
        return view('role.edit', ['r' => $role[0]]);
    }
    public function update(Request $request) {
        DB::update("UPDATE role SET nama_role = ? WHERE idrole = ?", [
            $request->input('nama_role'), $request->input('idrole')
        ]);
        return redirect('/role')->with('success', 'Data role diperbarui.');
    }
    public function destroy(Request $request) {
        try {
            DB::delete("DELETE FROM role WHERE idrole = ?", [$request->input('idrole')]);
            return redirect('/role')->with('success', 'Data dihapus.');
        } catch (\Illuminate\Database\QueryException $e) {
            return redirect('/role')->with('error', 'Gagal! Role sedang digunakan.');
        }
    }
}
