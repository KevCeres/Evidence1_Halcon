<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\OrderController; 
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard', [
        'total' => \App\Models\Order::where('is_deleted', false)
                                    ->where('status', '!=', 'Delivered')
                                    ->count(),
        'process' => \App\Models\Order::where('status', 'In Process')
                                      ->where('is_deleted', false)
                                      ->count(),
        'delivered' => \App\Models\Order::where('status', 'Delivered')
                                        ->where('is_deleted', false)
                                        ->count(),
    ]);
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    Route::resource('orders', OrderController::class);
    Route::post('/orders/{order}/evidence', [App\Http\Controllers\EvidenceController::class, 'store'])->name('evidence.store');
});

require __DIR__.'/auth.php';