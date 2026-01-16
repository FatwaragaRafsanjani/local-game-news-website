<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Foundation\Auth\ConfirmsPasswords;

// Controller untuk konfirmasi password pengguna
class ConfirmPasswordController extends Controller
{
    // Gunakan trait bawaan Laravel untuk konfirmasi password
    use ConfirmsPasswords;

    // Redirect setelah berhasil login/konfirmasi
    protected $redirectTo = '/home';

    // Konstruktor: hanya bisa diakses jika user sudah login (middleware auth)
    public function __construct()
    {
        $this->middleware('auth');
    }
}
