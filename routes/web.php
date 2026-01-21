<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\WishlistController;
use App\Http\Controllers\ChatController;
use App\Http\Controllers\TransactionController;
use App\Http\Controllers\ReviewController;
use App\Http\Controllers\Admin\DonationProofController;
use App\Models\User;
use App\Notifications\InfoDonasi;
use Illuminate\Support\Facades\Notification;
use Illuminate\Http\Request; 


Route::get('/', function () {
    return redirect()->route('login');
});

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [ProductController::class, 'index'])->name('dashboard'); 
    Route::get('/profile', [ProfileController::class, 'dashboard'])->name('profile.dashboard');
    Route::get('/profile/edit', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    Route::post('/profile/product/{id}/mark-as-sold', [ProfileController::class, 'markAsSold'])->name('profile.product.sold');
    Route::get('/kategori', [ProductController::class, 'showKategori'])->name('kategori');
    Route::post('/products/store', [ProductController::class, 'store'])->name('products.store');
    Route::get('/products/category/{category}', [ProductController::class, 'getByCategory'])->name('products.category');
    Route::get('/category/{categoryName}', [ProductController::class, 'category'])->name('product.category');
    Route::get('/barang-donasi', [ProductController::class, 'donasi'])->name('donasi.index');
    Route::get('/search', [ProductController::class, 'search'])->name('products.search');
    Route::get('/api/search', [ProductController::class, 'search']);
    Route::get('/wishlist/ids', [WishlistController::class, 'getWishlistedIds']);
    Route::post('/wishlist/toggle/{product}', [WishlistController::class, 'toggle']);
    Route::get('/chats', [ChatController::class, 'home'])->name('chat.home');
    Route::get('/chat/{receiverId}', [ChatController::class, 'show'])->name('chat.show');
    Route::get('/messages/{receiverId}', [ChatController::class, 'fetchMessages']);
    Route::post('/messages', [ChatController::class, 'sendMessage']);

    Route::middleware(['admin'])->prefix('admin')->group(function () {
        Route::get('/verify', [AdminController::class, 'index'])->name('admin.index');
        Route::patch('/approve/{id}', [AdminController::class, 'approve'])->name('admin.approve');
        Route::patch('/reject/{id}', [AdminController::class, 'reject'])->name('admin.reject');
        Route::post('/donation-proof/store', [DonationProofController::class, 'store'])->name('admin.donation_proof.store');
        Route::delete('/donation-proof/{id}', [DonationProofController::class, 'destroy'])->name('admin.donation_proof.destroy');
        Route::post('/transactions/{id}/verify-return', [TransactionController::class, 'verifyReturnByAdmin'])->name('transactions.verify-return');
    });

    Route::post('/transaction/{id}/return', [TransactionController::class, 'requestReturn'])->name('transaction.return');
    Route::post('/transactions/{id}/confirm-return', [TransactionController::class, 'confirmReturn'])->name('transactions.confirm-return');
    Route::patch('/transactions/{id}/reject-return', [TransactionController::class, 'rejectReturn'])->name('transactions.reject-return');
    Route::post('/transactions/deal', [TransactionController::class, 'store'])->name('transactions.deal');
    Route::post('/review/store', [ReviewController::class, 'store'])->name('review.store');
    
    Route::get('/review/store', function() {
        return redirect()->route('profile.dashboard');
    });

    Route::post('/admin/kirim-info-donasi', function (Request $request) {
        $data = [
            'title'   => $request->title,
            'pesan'   => $request->pesan,
            'lokasi'  => $request->lokasi,
            'tanggal' => $request->tanggal,
            'jam'     => $request->jam,
        ];

        $donors = User::whereHas('products', function($query) {
            $query->where('type', 'donation');
        })->get();

        Notification::send($donors, new InfoDonasi($data));

        return back()->with('success', 'Notifikasi berhasil dikirim!');
    })->name('admin.blast.donasi');

    Route::get('/admin/kirim-info-donasi', function() {
        return redirect()->route('admin.index'); 
    });
    
    Route::get('/notifikasi/baca/{id}', function ($id) {
        $notif = auth()->user()->unreadNotifications->where('id', $id)->first();
        if ($notif) {
            $notif->markAsRead();
        }
        return back();
    })->name('notif.read');
});

require __DIR__.'/auth.php';