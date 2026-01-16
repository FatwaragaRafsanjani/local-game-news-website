<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Providers\RouteServiceProvider;
use Illuminate\Foundation\Auth\AuthenticatesUsers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

// Controller untuk proses login user
class LoginController extends Controller
{
    // Trait bawaan Laravel untuk handle login & logout
    use AuthenticatesUsers;

    // Redirect setelah login berhasil
    protected $redirectTo = RouteServiceProvider::HOME;

    public function __construct()
    {
        // Hanya user guest (belum login) yang bisa akses login
        // Kecuali logout, itu hanya untuk user yang sudah login
        $this->middleware('guest')->except('logout');
        $this->middleware('auth')->only('logout');
    }

    // Cek status user setelah login
    protected function authenticated(Request $request, $user)
    {
        // Jika user belum disetujui admin, otomatis logout
        if (!$user->is_approved) {
            Auth::logout();
            return redirect('/login')->with('error', 'Akun Anda belum disetujui oleh admin.');
        }
    }
}
