<?php
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ResidentController;
use Illuminate\Support\Facades\Route;

// ========================
// AUTH
// ========================

// Login & Logout
Route::get('/', [AuthController::class, 'login'])->name('login'); // kasih name('login')
Route::post('/login', [AuthController::class, 'authenticate'])->name('login.process');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Register
Route::get('/register', [AuthController::class, 'registerView'])->name('register.form');
Route::post('/register', [AuthController::class, 'register'])->name('register');

// ========================
// DASHBOARD
// ========================
Route::get('/dashboard', function () {
    return view('pages.dashboard');
})->middleware(['auth', 'role:Admin,User'])->name('dashboard');

// ========================
// RESIDENT CRUD
// ========================
Route::middleware(['auth', 'role:Admin'])->group(function () {
    Route::resource('residents', ResidentController::class);
});


// ========================
// RESIDENT CRUD
// ========================
Route::get('/resident', [ResidentController::class, 'index'])->middleware('role:Admin');
Route::get('/resident/create', [ResidentController::class, 'create'])->middleware('role:Admin');
Route::post('/resident', [ResidentController::class, 'store'])->middleware('role:Admin');
Route::get('/resident/{id}/edit', [ResidentController::class, 'edit'])->middleware('role:Admin');
Route::put('/resident/{id}', [ResidentController::class, 'update'])->middleware('role:Admin');
Route::delete('/resident/{id}', [ResidentController::class, 'destroy'])->middleware('role:Admin');
