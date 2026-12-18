<?php

use App\Http\Controllers\Auth\LoginController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('login');
});

Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login'])->name('login.submit');
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

Route::get('/dashboard', function (Request $request) {
    $allowedRoles = ['admin', 'ustadz', 'wali_murid'];
    $sessionUser = $request->session()->get('demo_user');
    $role = $request->query('role', $sessionUser['role'] ?? 'admin');

    if (! in_array($role, $allowedRoles, true)) {
        $role = 'admin';
    }

    return view('dashboard.preview', [
        'role' => $role,
        'userName' => $sessionUser['name'] ?? null,
    ]);
})->name('dashboard');
