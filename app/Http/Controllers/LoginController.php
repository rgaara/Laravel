<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class LoginController extends Controller
{
    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'username' => 'required',
            'password' => 'required'
        ]);

        $user = DB::table('users')
            ->where('username', $request->username)
            ->first();

        if ($user && Hash::check($request->password, $user->password)) {
            session([
                'user_id' => $user->id,
                'nama' => $user->nama,
                'role' => $user->role
            ]);

            return redirect('/mahasiswa');
        }

        return back()
            ->withInput($request->only('username'))
            ->with('error', 'Username atau password salah!');
    }

    public function logout(Request $request)
    {
        $request->session()->flush();

        $request->session()->regenerateToken();

        return redirect('/login');
    }
}
