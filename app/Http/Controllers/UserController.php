<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class UserController extends Controller
{
    // 1. Menampilkan daftar pengguna
    public function index()
    {
        // Blokir jika bukan admin
        if (auth()->user()->role !== 'admin') {
            abort(403, 'Akses Ditolak! Hanya Admin yang boleh mengakses halaman ini.');
        }

        $users = User::all();
        return view('users.index', compact('users'));
    }

    // 2. Mengubah Role (Admin <-> User)
    public function updateRole($id)
    {
        if (auth()->user()->role !== 'admin') {
            abort(403);
        }

        $user = User::findOrFail($id);
        
        // Mencegah admin mengubah status dirinya sendiri agar tidak terkunci
        if ($user->id === auth()->user()->id) {
            return back()->with('error', 'Anda tidak bisa mengubah role akun Anda sendiri.');
        }

        // Balikkan status: Jika admin jadi user, jika user jadi admin
        $user->role = $user->role === 'admin' ? 'user' : 'admin';
        $user->save();

        return back()->with('success', 'Hak akses berhasil diperbarui!');
    }

    // 3. Menghapus Pengguna
    public function destroy($id)
    {
        if (auth()->user()->role !== 'admin') {
            abort(403);
        }

        $user = User::findOrFail($id);

        if ($user->id === auth()->user()->id) {
            return back()->with('error', 'Anda tidak bisa menghapus akun Anda sendiri.');
        }

        $user->delete();
        return back()->with('success', 'Akun berhasil dihapus!');
    }
}
