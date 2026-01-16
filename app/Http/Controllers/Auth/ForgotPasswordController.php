<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Foundation\Auth\SendsPasswordResetEmails;

// Controller untuk kirim email reset password
class ForgotPasswordController extends Controller
{
    // Gunakan trait bawaan Laravel untuk mengirim link reset password ke email user
    use SendsPasswordResetEmails;
}
