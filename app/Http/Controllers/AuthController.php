<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AuthController extends Controller
{
    // Daftar user hardcode
    private $users = [
        'admin' => '12345',
        'user1' => 'password1',
    ];

    // Tampilkan halaman login
    public function showLogin()
    {
        return view('Login');
    }

    // Proses login
    public function login(Request $request)
    {
        // Validasi sederhana
        $request->validate([
            'username' => 'required',
            'password' => 'required',
        ]);

        $username = $request->username;
        $password = $request->password;

        // Cek apakah username ada dan password cocok
        if(isset($this->users[$username]) && $this->users[$username] === $password){
            // Redirect ke dashboard dengan mengirim username
            return redirect()->route('dashboard', ['username' => $username]);
        } else {
            // Redirect kembali ke login dengan pesan error
            return redirect()->route('login.form')->with('error', 'Username atau password salah!');
        }
    }

    // Tampilkan dashboard
    public function dashboard(Request $request)
    {
        $username = $request->username;
        return view('Dashboard', compact('username'));
    }
}