<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\PanelController;
use App\Http\Controllers\ProductoController;
use App\Http\Controllers\UsuarioController;
use App\Http\Controllers\VentaController;
use App\Http\Controllers\ReporteController;

// Página de bienvenida
Route::get('/', function () {
    return view('welcome');
});

// Página principal
Route::get('/inicio', function () {
    return view('inicio');
})->name('inicio');

// Inicio de sesión
Route::get('/login', [LoginController::class, 'mostrar'])->name('login');
Route::post('/login', [LoginController::class, 'ingresar'])->name('login.ingresar');

// Rutas protegidas
Route::middleware('auth')->group(function () {

    // Paneles
    Route::get('/admin', [PanelController::class, 'administrador'])
        ->name('admin.panel');

    Route::get('/vendedor', [PanelController::class, 'vendedor'])
        ->name('vendedor.panel');

    // Cerrar sesión
    Route::post('/logout', [LoginController::class, 'salir'])
        ->name('logout');

    // RUTAS DEL ADMINISTRADOR
    Route::middleware('admin')->group(function () {

        // PRODUCTOS
        Route::get('/admin/productos', [ProductoController::class, 'index'])->name('productos.index');
        Route::get('/admin/productos/crear', [ProductoController::class, 'crear'])->name('productos.crear');
        Route::post('/admin/productos', [ProductoController::class, 'guardar'])->name('productos.guardar');
        Route::get('/admin/productos/{id}/editar', [ProductoController::class, 'editar'])->name('productos.editar');
        Route::put('/admin/productos/{id}', [ProductoController::class, 'actualizar'])->name('productos.actualizar');
        Route::delete('/admin/productos/{id}', [ProductoController::class, 'eliminar'])->name('productos.eliminar');

        // USUARIOS
        Route::get('/admin/usuarios', [UsuarioController::class, 'index'])->name('usuarios.index');
        Route::get('/admin/usuarios/crear', [UsuarioController::class, 'crear'])->name('usuarios.crear');
        Route::post('/admin/usuarios', [UsuarioController::class, 'guardar'])->name('usuarios.guardar');
        Route::get('/admin/usuarios/{id}/editar', [UsuarioController::class, 'editar'])->name('usuarios.editar');
        Route::put('/admin/usuarios/{id}', [UsuarioController::class, 'actualizar'])->name('usuarios.actualizar');
        Route::delete('/admin/usuarios/{id}', [UsuarioController::class, 'eliminar'])->name('usuarios.eliminar');

        // REPORTES
        Route::get('/admin/reportes', [ReporteController::class, 'index'])
            ->name('reportes.index');
    });

    // RUTAS DEL VENDEDOR
    Route::middleware('vendedor')->group(function () {

        // VENTAS
        Route::get('/vendedor/ventas', [VentaController::class, 'index'])
            ->name('ventas.index');

        Route::get('/vendedor/ventas/crear', [VentaController::class, 'crear'])
            ->name('ventas.crear');

        Route::post('/vendedor/ventas', [VentaController::class, 'guardar'])
            ->name('ventas.guardar');

        Route::get('/vendedor/ventas/{id}/comprobante', [VentaController::class, 'comprobante'])
            ->name('ventas.comprobante');
    });

});