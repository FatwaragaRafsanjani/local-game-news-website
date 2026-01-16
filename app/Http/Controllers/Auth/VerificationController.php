<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Foundation\Auth\VerifiesEmails;

// Controller untuk verifikasi email user
class VerificationController extends Controller
{
    // Trait bawaan Laravel untuk handle verifikasi email
    use VerifiesEmails;

    // Redirect setelah email berhasil diverifikasi
    protected $redirectTo = '/home';

    public function __construct()
    {
        // Hanya user yang sudah login bisa verifikasi email
        $this->middleware('auth');

        // Link verifikasi harus valid (signed URL)
        $this->middleware('signed')->only('verify');

        // Batasi percobaan verify/resend max 6 kali per menit
        $this->middleware('throttle:6,1')->only('verify', 'resend');
    }
}
