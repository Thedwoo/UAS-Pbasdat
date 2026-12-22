<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function showLoginForm()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $username = $request->input('username');
        $password = $request->input('password');

        $users = DB::select("SELECT * FROM user WHERE username = ?", [$username]);

        if (count($users) > 0) {
            $user = $users[0];

            if (Hash::check($password, $user->password) || $password === $user->password) {

                session([
                    'iduser' => $user->iduser,
                    'username' => $user->username,
                    'role_idrole' => $user->role_idrole ?? null
                ]);

                return redirect('/pengadaan')->with('success', 'Selamat datang, ' . $user->username . '!');
            }
        }

        return back()->with('error', 'Username atau password salah!');
    }

    public function logout()
    {
        session()->flush();
        return redirect('/login')->with('success', 'Berhasil logout.');
    }
}
