<?php
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ItemController;
use App\Http\Controllers\CategoryController;
use App\Models\Item;
use App\Http\Controllers\UserController;
use App\Http\Controllers\TransactionController;
use App\Models\Transaction;
use Carbon\Carbon;

Route::middleware(['auth', 'verified'])->group(function () {
    // Rute Transaksi (Bisa diakses Admin & User biasa)
    Route::get('/transactions', [TransactionController::class, 'index'])->name('transactions.index');
    Route::post('/transactions', [TransactionController::class, 'store'])->name('transactions.store');

    Route::get('/users', [UserController::class, 'index'])->name('users.index');
    Route::patch('/users/{id}/role', [UserController::class, 'updateRole'])->name('users.updateRole');
    Route::delete('/users/{id}', [UserController::class, 'destroy'])->name('users.destroy');

    Route::resource('items', ItemController::class);
    Route::get('/export/pdf', [App\Http\Controllers\ExportController::class, 'exportPdf'])->name('export.pdf');

    // Rute Kelola Kategori
    Route::get('/categories', [CategoryController::class, 'index'])->name('categories.index');
    Route::post('/categories', [CategoryController::class, 'store'])->name('categories.store');
    Route::delete('/categories/{id}', [CategoryController::class, 'destroy'])->name('categories.destroy');
});

Route::get('/dashboard', function () {
    // 1. Menghitung transaksi hari ini
    $transaksiHariIni = Transaction::whereDate('created_at', Carbon::today())->count();
    
    // 2. Menghitung total jenis barang
    $totalBarang = Item::count();

    // 3. Menghitung jumlah barang yang stoknya menipis (misalnya di bawah 10)
    $stokMenipis = Item::where('stock', '<', 10)->count();

    // 4. Kirim SEMUA variabel tersebut ke tampilan dashboard
    return view('dashboard', compact('transaksiHariIni', 'totalBarang', 'stokMenipis'));})->middleware(['auth', 'verified'])->name('dashboard');

    Route::middleware(['role:user'])->group(function () {
        Route::get('/kasir', function () {
            return view('kasir.index');
        })->name('kasir.index');
    });


Route::get('/', function () {
    return redirect()->route('login');
});

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';