<?php
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\OrdenSoporteController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => redirect()->route('ordenes-soporte.index'));
Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', fn () => redirect()->route('ordenes-soporte.index'))->name('dashboard');
    Route::resource('ordenes-soporte', OrdenSoporteController::class)
        ->parameters(['ordenes-soporte' => 'orden'])
        ->names('ordenes-soporte');
    Route::middleware('can:manage-users')->prefix('admin')->name('admin.')->group(function () {
        Route::resource('users', UserController::class)->except(['show']);
    });
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});
require __DIR__.'/auth.php';
