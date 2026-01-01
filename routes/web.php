<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;

// Redirección inicial
Route::get('/', function () {
    return redirect()->route('login.form');
});

// Rutas públicas (usuarios no autenticados)
Route::group(['middleware' => 'guest'], function () {
    Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login.form');
    Route::post('/login', [LoginController::class, 'login'])->name('login');
    Route::post('/register', [RegisterController::class, 'register'])->name('register');
});

// Logout (solo usuarios autenticados)
Route::post('/logout', [LoginController::class, 'logout'])->name('logout')->middleware('auth');

// Rutas protegidas del dashboard
Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', fn() => view('auth.dashboard'))->name('dashboard');

    
// Pedidos
Route::prefix('pedidos')->group(function () {
    Route::get('/registrar', fn() => view('auth.pedidos.registrar'))
        ->name('pedidos.registrar');

    Route::get('/listado', fn() => view('auth.pedidos.listado'))
        ->name('pedidos.listado');

    Route::get('/antiguos', fn() => view('auth.pedidos.antiguos'))
        ->name('pedidos.antiguos');
});
    // Cuadre Caja
    Route::get('/cuadre-caja', fn() => view('auth.cuadre_caja'))->name('cuadre.caja');

    // Clientes 
    Route::get('/clientes', fn() => view('auth.clientes'))->name('clientes');

    // Promociones 
    Route::get('/promociones/agregar', fn() => view('auth.dashboard.promociones.agregar'))->name('agregar');

    // Reportes 
    Route::get('/reportes/ordenes', fn() => view('auth.dashboard.reportes.ordenes'))->name('reportes.ordenes');
    Route::get('/reportes/gastos', fn() => view('auth.dashboard.reportes.gastos'))->name('reportes.gastos');
    Route::get('/reportes/general', fn() => view('auth.dashboard.reportes.general'))->name('reportes.general');
    Route::get('/reportes/servicios', fn() => view('auth.dashboard.reportes.servicios'))->name('reportes.servicios');
    Route::get('/reportes/cuadre-caja', fn() => view('auth.dashboard.reportes.cuadre-caja'))->name('reportes.cuadre-caja');
    Route::get('/reportes/ordenes-mensuales', fn() => view('auth.dashboard.reportes.ordenes-mensuales'))->name('reportes.ordenes-mensuales');
    Route::get('/reportes/almacen', fn() => view('auth.dashboard.reportes.almacen'))->name('reportes.almacen');
    Route::get('/reportes/anulados', fn() => view('auth.dashboard.reportes.anulados'))->name('reportes.anulados');
    Route::get('/reportes/registroyentregas', fn() => view('auth.dashboard.reportes.registroyentregas'))->name('reportes.registroyentregas');
    Route::get('/reportes/pagos', fn() => view('auth.dashboard.reportes.pagos'))->name('reportes.pagos');
    Route::get('/reportes/descuentosdirecto', fn() => view('auth.dashboard.reportes.descuentosdirecto'))->name('reportes.descuentosdirecto');

    // Ajustes 
    Route::get('/ajustes/usuarios', fn() => view('auth.dashboard.ajustes.usuarios'))->name('ajustes.usuarios');
    Route::get('/ajustes/negocio', fn() => view('auth.dashboard.ajustes.negocio'))->name('ajustes.negocio');
    Route::get('/ajustes/personal', fn() => view('auth.dashboard.ajustes.personal'))->name('ajustes.personal');
    Route::get('/ajustes/roles-personal', fn() => view('auth.dashboard.ajustes.roles-personal'))->name('ajustes.roles-personal');
    Route::get('/ajustes/servicios', fn() => view('auth.dashboard.ajustes.servicios'))->name('ajustes.servicios');
    Route::get('/ajustes/categorias', fn() => view('auth.dashboard.ajustes.categorias'))->name('ajustes.categorias');
    Route::get('/ajustes/tipo-gastos', fn() => view('auth.dashboard.ajustes.tipo-gastos'))->name('ajustes.tipo-gastos');
    Route::get('/ajustes/puntos', fn() => view('auth.dashboard.ajustes.puntos'))->name('ajustes.puntos');
    Route::get('/ajustes/cargo-extra', fn() => view('auth.dashboard.ajustes.cargo-extra'))->name('ajustes.cargo-extra');
    Route::get('/ajustes/metas', fn() => view('auth.dashboard.ajustes.metas'))->name('ajustes-metas');

});