<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Foundation\Auth\RegistersUsers;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

// Controller untuk registrasi user baru
class RegisterController extends Controller
{
    // Trait bawaan Laravel untuk handle proses registrasi
    use RegistersUsers;

    // Redirect setelah registrasi berhasil
    protected $redirectTo = '/home';

    public function __construct()
    {
        // Hanya bisa diakses oleh guest (user yang belum login)
        $this->middleware('guest');
    }

    // Validasi input registrasi
    protected function validator(array $data)
    {
        return Validator::make($data, [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);
    }

    // Simpan user baru ke database
    protected function create(array $data)
    {
        return User::create([
            'name'       => $data['name'],
            'email'      => $data['email'],
            'password'   => Hash::make($data['password']),
            'is_approved' => false, // default: belum disetujui admin
        ]);
    }
}
