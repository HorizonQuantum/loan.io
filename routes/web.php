<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ItemController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\BorrowingController;
use App\Http\Controllers\ReturnController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\ActivityLogController;
use App\Http\Controllers\SettingController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;

Route::get('/', function () {
    if (auth()->check()) {
        return redirect()->route('dashboard');
    }
    return view('welcome');
});

Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    Route::get('/change-password', [ProfileController::class, 'changePassword'])->name('change-password');
    Route::post('/change-password', [ProfileController::class, 'updatePassword'])->name('update-password');

    // ==============================
    // ADMIN ONLY ROUTES (Check manual di setiap controller)
    // ==============================
    Route::prefix('admin')->group(function () {
        // MANAJEMEN USER
        Route::resource('users', UserController::class)->middleware('auth');
        
        // MANAJEMEN KATEGORI
        Route::resource('categories', CategoryController::class)->middleware('auth');
        
        // MANAJEMEN ALAT (FULL CRUD)
        Route::resource('items', ItemController::class)->middleware('auth');
        
        // LAPORAN
        Route::prefix('reports')->group(function () {
            Route::get('/', [ReportController::class, 'index'])->name('reports.index')->middleware('auth');
            Route::get('/daily', [ReportController::class, 'daily'])->name('reports.daily')->middleware('auth');
            Route::get('/monthly', [ReportController::class, 'monthly'])->name('reports.monthly')->middleware('auth');
            Route::get('/yearly', [ReportController::class, 'yearly'])->name('reports.yearly')->middleware('auth');
            Route::post('/generate', [ReportController::class, 'generate'])->name('reports.generate')->middleware('auth');
            Route::get('/export/{type}', [ReportController::class, 'export'])->name('reports.export')->middleware('auth');
        });
        
        // LOG AKTIVITAS
        Route::get('/activity-logs', [ActivityLogController::class, 'index'])->name('activity-logs.index')->middleware('auth');
        Route::get('/activity-logs/{activity_log}', [ActivityLogController::class, 'show'])->name('activity-logs.show')->middleware('auth');
        
        // PENGATURAN SISTEM
        Route::get('/settings', [SettingController::class, 'index'])->name('settings.index')->middleware('auth');
        Route::post('/settings', [SettingController::class, 'update'])->name('settings.update')->middleware('auth');
    });

    // ==============================
    // ADMIN + PETUGAS ROUTES
    // ==============================
    Route::prefix('staff')->group(function () {
        // PEMINJAMAN (Lihat semua)
        Route::get('/borrowings', [BorrowingController::class, 'index'])->name('borrowings.index')->middleware('auth');
        Route::get('/borrowings/{borrowing}', [BorrowingController::class, 'show'])->name('borrowings.show')->middleware('auth');
        
        // APPROVE/REJECT PEMINJAMAN
        Route::post('/borrowings/{borrowing}/approve', [BorrowingController::class, 'approve'])->name('borrowings.approve')->middleware('auth');
        Route::post('/borrowings/{borrowing}/reject', [BorrowingController::class, 'reject'])->name('borrowings.reject')->middleware('auth');
        Route::post('/borrowings/{borrowing}/cancel', [BorrowingController::class, 'cancel'])->name('borrowings.cancel')->middleware('auth');
        
        // PENCATATAN PENGEMBALIAN
        Route::get('/returns/create', [ReturnController::class, 'create'])->name('returns.create')->middleware('auth');
        Route::post('/returns', [ReturnController::class, 'store'])->name('returns.store')->middleware('auth');
        Route::get('/returns/{return}', [ReturnController::class, 'show'])->name('returns.show')->middleware('auth');
        
        // LAPORAN (TERBATAS)
        Route::get('/reports/borrowings', [ReportController::class, 'borrowings'])->name('reports.borrowings')->middleware('auth');
        Route::get('/reports/returns', [ReportController::class, 'returns'])->name('reports.returns')->middleware('auth');
        Route::get('/reports/items', [ReportController::class, 'items'])->name('reports.items')->middleware('auth');
    });

    // ==============================
    // PETUGAS ONLY ROUTES
    // ==============================
    Route::prefix('officer')->group(function () {
        // PEMINJAMAN PENDING
        Route::get('/borrowings/pending', [BorrowingController::class, 'pending'])->name('borrowings.pending')->middleware('auth');
        
        // PEMINJAMAN APPROVED
        Route::get('/borrowings/approved', [BorrowingController::class, 'approved'])->name('borrowings.approved')->middleware('auth');
        
        // UPDATE STOK ALAT
        Route::get('/items/{item}/edit-stock', [ItemController::class, 'editStock'])->name('items.edit-stock')->middleware('auth');
        Route::post('/items/{item}/update-stock', [ItemController::class, 'updateStock'])->name('items.update-stock')->middleware('auth');
        
        // ALAT YANG SEDANG DIPINJAM
        Route::get('/items/borrowed', [ItemController::class, 'borrowed'])->name('items.borrowed')->middleware('auth');
    });

    // ==============================
    // PEMINJAM ONLY ROUTES
    // ==============================
    Route::prefix('borrower')->group(function () {
        // DAFTAR ALAT TERSEDIA
        Route::get('/items-available', [ItemController::class, 'available'])->name('items.available')->middleware('auth');
        
        // AJUKAN PEMINJAMAN
        Route::get('/borrowings/create', [BorrowingController::class, 'create'])->name('borrowings.create')->middleware('auth');
        Route::post('/borrowings', [BorrowingController::class, 'store'])->name('borrowings.store')->middleware('auth');
        
        // RIWAYAT PEMINJAMAN SAYA
        Route::get('/my-borrowings', [BorrowingController::class, 'myBorrowings'])->name('borrowings.my')->middleware('auth');
        
        // DETAIL PEMINJAMAN SAYA
        Route::get('/my-borrowings/{borrowing}', [BorrowingController::class, 'myBorrowingDetail'])->name('borrowings.my-detail')->middleware('auth');
        
        // AJUKAN PENGEMBALIAN (Self-Service)
        Route::get('/my-borrowings/{borrowing}/return', [BorrowingController::class, 'requestReturn'])->name('borrowings.request-return')->middleware('auth');
        Route::post('/my-borrowings/{borrowing}/submit-return', [BorrowingController::class, 'submitReturn'])->name('borrowings.submit-return')->middleware('auth');
        
        // BATALKAN PEMINJAMAN YANG MASIH PENDING
        Route::post('/my-borrowings/{borrowing}/cancel', [BorrowingController::class, 'cancelMyBorrowing'])->name('borrowings.cancel-my')->middleware('auth');
    });

    // ==============================
    // SHARED ROUTES (Semua Role)
    // ==============================
    // LIHAT DETAIL ALAT
    Route::get('/items/{item}', [ItemController::class, 'show'])->name('items.show');
    
    // CART/PEMILIHAN ALAT (untuk peminjaman)
    Route::post('/cart/add', [ItemController::class, 'addToCart'])->name('cart.add');
    Route::post('/cart/remove', [ItemController::class, 'removeFromCart'])->name('cart.remove');
    Route::get('/cart', [ItemController::class, 'viewCart'])->name('cart.view');
    Route::post('/cart/clear', [ItemController::class, 'clearCart'])->name('cart.clear');
    
    // NOTIFIKASI
    Route::get('/notifications', [DashboardController::class, 'notifications'])->name('notifications');
    Route::post('/notifications/mark-as-read', [DashboardController::class, 'markAsRead'])->name('notifications.mark-as-read');
    
    // LIHAT DETAIL PEMINJAMAN (berdasarkan hak akses)
    Route::get('/borrowings/{borrowing}/view', function ($borrowing) {
        $user = Auth::user();
        $borrowing = \App\Models\Borrowing::findOrFail($borrowing);
        
        // Admin & petugas bisa lihat semua
        if (in_array($user->role, ['admin', 'officer'])) {
            return redirect()->route('borrowings.show', $borrowing);
        }
        
        // Peminjam hanya bisa lihat miliknya sendiri
        if ($user->role == 'borrower' && $borrowing->user_id == $user->id) {
            return redirect()->route('borrowings.my-detail', $borrowing);
        }
        
        abort(403, 'Akses ditolak.');
    })->name('borrowings.view');
});

require __DIR__.'/auth.php';