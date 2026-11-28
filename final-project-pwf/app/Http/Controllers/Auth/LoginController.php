<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Foundation\Auth\AuthenticatesUsers;
use Illuminate\Http\Request;

class LoginController extends Controller
{
    use AuthenticatesUsers;

    protected $redirectTo = '/books';

    public function __construct()
    {
        $this->middleware('guest')->except('logout');
    }

    protected function authenticated(Request $request, $user)
    {
        if ($user->role === 'admin') {
            return redirect('/books')->with('success', 'Login sebagai Admin berhasil.');
        }

        if ($user->role === 'petugas') {
            return redirect('/books')->with('success', 'Login sebagai Petugas berhasil.');
        }

        auth()->logout();

        return redirect('/login')->withErrors([
            'email' => 'Role akun tidak dikenali.',
        ]);
    }
}