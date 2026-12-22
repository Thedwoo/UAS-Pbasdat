<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class UserController extends Controller
{
    public function index() {
        $user = DB::select("SELECT * FROM view_Pengguna");
        return view('user.index', compact('user'));
    }
    public function create() {
        $role = DB::select("SELECT * FROM role");
        return view('user.create', compact('role'));
    }
    public function store(Request $request) {
        DB::insert("INSERT INTO user (username, password, idrole) VALUES (?, ?, ?)", [
            $request->input('username'), $request->input('password'), $request->input('idrole')
        ]);
        return redirect('/user')->with('success', 'User ditambahkan.');
    }
    public function edit($id) {
        $user = DB::select("SELECT * FROM user WHERE iduser = ?", [$id]);
        $role = DB::select("SELECT * FROM role");
        return view('user.edit', ['u' => $user[0], 'role' => $role]);
    }
    public function update(Request $request) {
        DB::update("UPDATE user SET username = ?, password = ?, idrole = ? WHERE iduser = ?", [
            $request->input('username'), $request->input('password'), $request->input('idrole'), $request->input('iduser')
        ]);
        return redirect('/user')->with('success', 'User diperbarui.');
    }
    public function destroy(Request $request) {
        try {
            DB::delete("DELETE FROM user WHERE iduser = ?", [$request->input('iduser')]);
            return redirect('/user')->with('success', 'User dihapus.');
        } catch (\Exception $e) {
            return redirect('/user')->with('error', 'Gagal! User punya riwayat.');
        }
    }
}
