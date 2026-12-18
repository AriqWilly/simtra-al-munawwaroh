<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('dashboard');
});

Route::get('/dashboard', function (Request $request) {
    $allowedRoles = ['admin', 'ustadz', 'wali_murid'];
    $role = $request->query('role', 'admin');

    if (! in_array($role, $allowedRoles, true)) {
        $role = 'admin';
    }

    return view('dashboard.preview', [
        'role' => $role,
    ]);
})->name('dashboard');
