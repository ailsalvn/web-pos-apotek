<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\CashierController;
use App\Http\Controllers\TransactionController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\ManagerController;
use Illuminate\Support\Facades\Auth;

// Auth Routes
Route::get('/', function () {
    return view('auth.Login.login');
})->name('login');

Route::post('/login', function (Illuminate\Http\Request $request) {
    $credentials = $request->only('email', 'password');
    if (Auth::attempt($credentials)) {
        $request->session()->regenerate();

        $user = Auth::user();

        if (!$user->isActive()) {
            Auth::logout();
            return back()->withErrors(['email' => 'Akun Anda tidak aktif.']);
        }

        if ($user->isAdmin()) {
            return redirect()->route('admin');
        }

        if ($user->isManager()) {
            return redirect()->route('manager.dashboard');
        }

        return redirect()->route('cashier.index');
    }
    return back()->withErrors(['email' => 'Email atau password salah.']);
});

Route::post('/logout', function (Illuminate\Http\Request $request) {
    Auth::logout();
    $request->session()->invalidate();
    $request->session()->regenerateToken();
    return redirect('/');
});

// Admin Routes
Route::middleware(['auth', 'admin'])->group(function () {
    Route::get('/admin', [DashboardController::class, 'index'])->name('admin');
    Route::resource('users', UserController::class);

    Route::get('/products/low-stock', [ProductController::class, 'lowStock'])->name('products.low-stock');
    Route::get('/products/expiring', [ProductController::class, 'expiringSoon'])->name('products.expiring');
    Route::get('/products/{product}/barcode', [ProductController::class, 'barcode'])->name('products.barcode');
    Route::get('/products/{product}/print-barcode', [ProductController::class, 'printBarcode'])->name('products.print-barcode');
    Route::get('/products/{product}/barcode-svg', [ProductController::class, 'barcodeSvg'])->name('products.barcode-svg');
    Route::resource('products', ProductController::class);

    Route::resource('categories', CategoryController::class);
});

// Shared Routes (admin, kasir, dan manager bisa akses sesuai kebutuhan)
Route::middleware(['auth'])->group(function () {

    // Kasir / POS
    Route::prefix('cashier')->name('cashier.')->group(function () {
        Route::get('/', [CashierController::class, 'index'])->name('index');
        Route::get('/search', [CashierController::class, 'searchProduct'])->name('search');
        Route::post('/cart/add', [CashierController::class, 'addToCart'])->name('cart.add');
        Route::post('/cart/update', [CashierController::class, 'updateCartQuantity'])->name('cart.update');
        Route::post('/cart/remove', [CashierController::class, 'removeFromCart'])->name('cart.remove');
        Route::post('/payment', [CashierController::class, 'processPayment'])->name('payment');
    });

    // Transaksi
    Route::prefix('transactions')->name('transactions.')->group(function () {
        Route::get('/', [TransactionController::class, 'index'])->name('index');
        Route::get('/{transaction}', [TransactionController::class, 'show'])->name('show');
        Route::get('/{transaction}/print', [TransactionController::class, 'printInvoice'])->name('print');
    });

    // Laporan — semua role login bisa akses (admin & manager)
    Route::prefix('reports')->name('reports.')->group(function () {
        Route::get('/sales',        [ReportController::class, 'sales'])->name('sales');
        Route::get('/inventory',    [ReportController::class, 'inventory'])->name('inventory');
        Route::get('/top-products', [ReportController::class, 'topProducts'])->name('top-products');
        Route::get('/profit',       [ReportController::class, 'profit'])->name('profit');
        Route::get('/export/{type}/pdf',   [ReportController::class, 'exportPdf'])->name('export-pdf');
        Route::get('/export/{type}/excel', [ReportController::class, 'exportExcel'])->name('export-excel');
    });
});

// Kasir Routes
Route::middleware(['auth', 'kasir'])->group(function () {
    Route::get('/kasir/dashboard', [CashierController::class, 'dashboard'])->name('kasir.dashboard');
});

// Manager Routes
Route::middleware(['auth', 'manager'])->group(function () {
    Route::get('/manager/dashboard', [ManagerController::class, 'dashboard'])->name('manager.dashboard');
});

// Reset password
Route::patch('/users/{user}/reset-password', [UserController::class, 'resetPassword'])->name('users.reset-password');