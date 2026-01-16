<?php

namespace App\Http\Controllers\Back;

use App\Http\Controllers\Controller;
use App\Http\Requests\UserRequest;
use App\Http\Requests\UserUpdateRequest;
use App\Models\User;
use Illuminate\Http\Request;

// Controller untuk manajemen User (CRUD + Approve/Unapprove)
class UserController extends Controller
{
    /**
     * Menampilkan daftar user.
     * - Admin (role = 1) bisa melihat semua user
     * - Selain admin hanya bisa melihat data dirinya sendiri
     */
    public function index()
    {
        if (auth()->user()->role == 1) {
            $users = User::get(); // semua user
        } else {
            $users = User::whereId(auth()->user()->id)->get(); // hanya dirinya sendiri
        }

        return view('back.user.index', [
            'users' => $users
        ]);
    }

    /**
     * Menyimpan user baru ke database.
     * - Password otomatis di-hash
     * - Status is_approved default = 0 (belum disetujui admin)
     */
    public function store(UserRequest $request)
    {
        $data = $request->validated();
        $data['password'] = bcrypt($data['password']);
        $data['is_approved'] = 0;

        User::create($data);

        return back()->with('success', 'User has been created');
    }

    /**
     * Update data user.
     * - Jika password diisi, maka password ikut di-update
     * - Jika password kosong, hanya name & email yang di-update
     */
    public function update(UserUpdateRequest $request, $id)
    {
        $data = $request->validated();

        if (!empty($data['password'])) {
            $data['password'] = bcrypt($data['password']);
            User::find($id)->update($data);
        } else {
            User::find($id)->update([
                'name'  => $request->name,
                'email' => $request->email
            ]);
        }

        return back()->with('success', 'User has been updated');
    }

    /**
     * Hapus user berdasarkan ID.
     */
    public function destroy(string $id)
    {
        User::find($id)->delete();
        return back()->with('success', 'User has been deleted');
    }

    /**
     * Approve user (set is_approved = 1).
     */
    public function approve($id)
    {
        $user = User::findOrFail($id);
        $user->is_approved = 1;
        $user->save();

        return back()->with('success', 'User has been approved');
    }

    /**
     * Unapprove user (set is_approved = 0).
     */
    public function unapprove($id)
    {
        $user = User::findOrFail($id);
        $user->is_approved = 0;
        $user->save();

        return back()->with('success', 'User has been unapproved');
    }
}
