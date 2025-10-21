<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function index()
    {
        return view('login-form');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'username' => 'required',
            'password' => 'required',
        ]);

        if (Auth::attempt(['name' => $credentials['username'], 'password' => $credentials['password']])) {
            $request->session()->regenerate();
            return redirect('/home')->with('success', 'Login berhasil!');
        }

        return back()->with('error', 'Username atau Password salah!');
    }

    public function showRegisterForm()
    {
        return view('register-form');
    }

    public function register(Request $request)
    {
        $request->validate([
            'nama' => ['required', 'string', 'not_regex:/[0-9]/'],
            'alamat' => ['required', 'string', 'max:300'],
            'tanggal_lahir' => ['required', 'date'],
            'username' => ['required', 'string', 'unique:users,name'],
            'password' => [
                'required',
                'string',
                'regex:/[A-Z]/',
                'regex:/[0-9]/',
                'confirmed'
            ],
        ]);

        User::create([
            'name' => $request->username,
            'email' => $request->username . '@example.com',
            'password' => Hash::make($request->password),
        ]);

        return redirect()->route('auth.index')
            ->with('success', 'Registrasi berhasil! Silahkan Login');
    }
}