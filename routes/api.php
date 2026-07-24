<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Models\Item;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

// Rute REST API untuk mengambil semua data barang
Route::get('/barang', function () {
    // Ambil semua barang beserta relasi kategorinya
    $items = Item::with('category')->get();

    // Kembalikan data dalam format JSON standar API
    return response()->json([
        'success' => true,
        'message' => 'Berhasil mengambil daftar barang',
        'data' => $items
    ], 200);
});

// Rute REST API untuk Login
Route::post('/login', function (Request $request) {
    // 1. Validasi input
    $request->validate([
        'email' => 'required|email',
        'password' => 'required',
    ]);

    // 2. Cari user berdasarkan email
    $user = User::where('email', $request->email)->first();

    // 3. Cek apakah user ada dan passwordnya cocok
    if (! $user || ! Hash::check($request->password, $user->password)) {
        return response()->json([
            'success' => false,
            'message' => 'Email atau password salah.'
        ], 401);
    }

    // 4. Jika benar, buatkan Token Sanctum
    $token = $user->createToken('kunci_rahasia_api')->plainTextToken;

    // 5. Kembalikan data dan token
    return response()->json([
        'success' => true,
        'message' => 'Login berhasil!',
        'user' => $user,
        'token' => $token
    ], 200);
});