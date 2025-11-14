<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ViviendaController;
use App\Http\Controllers\CitasController;
use Illuminate\Http\Request;



Route::post('/incognito-check', function(Request $request){
    $inc = $request->input('incognito') ? true : false;
    session(['is_incognito' => $inc]);
    return response()->json(['ok' => true]);
});

Route::get('/citas', [CitasController::class, 'index'])->name('citas.index');
Route::get('/dashboard/citas/create', [CitasController::class, 'create'])->name('citas.create');
Route::post('/dashboard/citas', [CitasController::class, 'store'])->name('citas.store');
Route::get('/dashboard/citas/{id}/edit', [CitasController::class, 'edit'])->name('citas.edit');
Route::put('/dashboard/citas/{id}', [CitasController::class, 'update'])->name('citas.update');
Route::delete('/dashboard/citas/{id}', [CitasController::class, 'destroy'])->name('citas.destroy');

Route::get('/viviendas', [ViviendaController::class, 'index'])->name('viviendas.index');
Route::get('/dashboard/viviendas/create', [ViviendaController::class, 'create'])->name('viviendas.create');
Route::post('/dashboard/viviendas', [ViviendaController::class, 'store'])->name('viviendas.store');
Route::get('/dashboard/viviendas/{id}/edit', [ViviendaController::class, 'edit'])->name('viviendas.edit');
Route::put('/dashboard/viviendas/{id}', [ViviendaController::class, 'update'])->name('viviendas.update');
Route::delete('/dashboard/viviendas/{id}', [ViviendaController::class, 'destroy'])->name('viviendas.destroy');

Route::get('/formularios', [UserController::class, 'create'])->name('formularios');
Route::post('/users', [UserController::class, 'store'])->name('users.store');
Route::post('/users', [UserController::class, 'store'])->name('users.store');

Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.submit');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// dashboards según rol
Route::get('/usuario/dashboard', function () {
    return "Bienvenido al panel de Usuario";
})->name('usuario.dashboard')->middleware('auth');

Route::get('/vendedor/dashboard', function () {
    return "Bienvenido al panel de Vendedor";
})->name('vendedor.dashboard')->middleware('auth');



// Página principal
Route::get('/', function () {
    return view('home');
})->name('home');

// Página "Nosotros"
Route::get('/about', function () {
    return view('about');
})->name('about');

// Dashboard
Route::get('/dashboard', function () {
    return view('dashboard');
})->name('dashboard');

// -------------------- Detalle Apartamentos --------------------
Route::get('/apartamento1', function () {
    return view('viviendas.apartamento1');
})->name('apartamento1');

Route::get('/apartamento2', function () {
    return view('viviendas.apartamento2');
})->name('apartamento2');

Route::get('/apartamento3', function () {
    return view('viviendas.apartamento3');
})->name('apartamento3');

Route::get('/apartamento4', function () {
    return view('viviendas.apartamento4');
})->name('apartamento4');

Route::get('/apartamento5', function () {
    return view('viviendas.apartamento5');
})->name('apartamento5');

Route::get('/apartamento6', function () {
    return view('viviendas.apartamento6');
})->name('apartamento6');

Route::get('/apartamento7', function () {
    return view('viviendas.apartamento7');
})->name('apartamento7');

Route::get('/apartamento8', function () {
    return view('viviendas.apartamento8');
})->name('apartamento8');