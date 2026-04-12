<?php

use App\Http\Controllers\HomeController;
use App\Http\Controllers\ReunionController;
use App\Http\Controllers\EntryController;
use App\Http\Controllers\MemoryController;
use App\Http\Controllers\HelplineController;
use App\Http\Controllers\RegistrationController;
use App\Http\Controllers\FrameController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Artisan;

// Public pages
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/reunion-2026', [ReunionController::class, 'index'])->name('reunion');
Route::get('/entries', [EntryController::class, 'index'])->name('entries');
Route::get('/memories', [MemoryController::class, 'index'])->name('memories');
Route::post('/memories', [MemoryController::class, 'store'])->name('memories.store');
Route::get('/helpline', [HelplineController::class, 'index'])->name('helpline');
Route::get('/photo-frame', [FrameController::class, 'index'])->name('frame');

// Registration routes
Route::get('/register', [RegistrationController::class, 'create'])->name('register.form');
Route::post('/register', [RegistrationController::class, 'store'])->name('register.store');
Route::get('/register/success/{reg_no}', [RegistrationController::class, 'success'])->name('register.success');
Route::get('/register/status/{reg_no}', [RegistrationController::class, 'status'])->name('register.status');
Route::get('/register/card/{reg_no}', [RegistrationController::class, 'card'])->name('register.card');

// Login Redirect for ease
Route::get('/login', function () {
    return redirect('/admin/login');
})->name('login');

// link
Route::get('/storage-link', function () {
    Artisan::call('storage:link');
    return "Storage link created!";
});