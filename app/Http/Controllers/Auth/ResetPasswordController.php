<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Foundation\Auth\ResetsPasswords;

// Controller untuk reset password user
class ResetPasswordController extends Controller
{
    // Trait bawaan Laravel untuk handle reset password
    use ResetsPasswords;

    // Redirect setelah password berhasil direset
    protected $redirectTo = '/home';
}
