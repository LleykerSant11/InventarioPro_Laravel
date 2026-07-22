<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\AdminController;

Route::get('/', fn() => redirect()->route('login'));

Route::get('/admin/login',  [AdminController::class, 'loginForm'])->name('login');
Route::post('/admin/login', [AdminController::class, 'login'])->name('admin.login.post');
Route::post('/logout',      [AdminController::class, 'logout'])->name('logout');

Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard',      [AdminController::class, 'dashboard'])->name('dashboard');
    Route::get('/users',          [AdminController::class, 'users'])->name('users');
    Route::post('/users',         [AdminController::class, 'usersStore'])->name('users.store');
    Route::put('/users/{id}',     [AdminController::class, 'usersUpdate'])->name('users.update');
    Route::delete('/users/{id}',  [AdminController::class, 'usersDestroy'])->name('users.destroy');

    Route::get('/productos',               [AdminController::class, 'productos'])->name('productos');
    Route::post('/productos',              [AdminController::class, 'productosStore'])->name('productos.store');
    Route::put('/productos/{id}',          [AdminController::class, 'productosUpdate'])->name('productos.update');
    Route::delete('/productos/{id}',       [AdminController::class, 'productosDestroy'])->name('productos.destroy');
    Route::post('/productos/{id}/imagen',  [AdminController::class, 'productoImagen'])->name('productos.imagen');
    Route::delete('/productos/{id}/imagen',[AdminController::class, 'productoImagenDelete'])->name('productos.imagen.delete');

    Route::get('/categorias',      [AdminController::class, 'categorias'])->name('categorias');
    Route::post('/categorias',     [AdminController::class, 'categoriasStore'])->name('categorias.store');
    Route::put('/categorias/{id}', [AdminController::class, 'categoriasUpdate'])->name('categorias.update');
    Route::delete('/categorias/{id}',[AdminController::class, 'categoriasDestroy'])->name('categorias.destroy');

    Route::get('/proveedores',       [AdminController::class, 'proveedores'])->name('proveedores');
    Route::post('/proveedores',      [AdminController::class, 'proveedoresStore'])->name('proveedores.store');
    Route::put('/proveedores/{id}',  [AdminController::class, 'proveedoresUpdate'])->name('proveedores.update');
    Route::delete('/proveedores/{id}',[AdminController::class, 'proveedoresDestroy'])->name('proveedores.destroy');

    Route::get('/clientes',        [AdminController::class, 'clientes'])->name('clientes');
    Route::post('/clientes',       [AdminController::class, 'clientesStore'])->name('clientes.store');
    Route::put('/clientes/{id}',   [AdminController::class, 'clientesUpdate'])->name('clientes.update');
    Route::delete('/clientes/{id}',[AdminController::class, 'clientesDestroy'])->name('clientes.destroy');

    Route::get('/almacenes',        [AdminController::class, 'almacenes'])->name('almacenes');
    Route::post('/almacenes',       [AdminController::class, 'almacenesStore'])->name('almacenes.store');
    Route::put('/almacenes/{id}',   [AdminController::class, 'almacenesUpdate'])->name('almacenes.update');
    Route::delete('/almacenes/{id}',[AdminController::class, 'almacenesDestroy'])->name('almacenes.destroy');

    Route::get('/lotes',        [AdminController::class, 'lotes'])->name('lotes');
    Route::post('/lotes',       [AdminController::class, 'lotesStore'])->name('lotes.store');
    Route::put('/lotes/{id}',   [AdminController::class, 'lotesUpdate'])->name('lotes.update');
    Route::delete('/lotes/{id}',[AdminController::class, 'lotesDestroy'])->name('lotes.destroy');

    Route::get('/ventas',         [AdminController::class, 'ventas'])->name('ventas');
    Route::get('/ventas/{id}',    [AdminController::class, 'ventaShow'])->name('ventas.show');
    Route::get('/compras',        [AdminController::class, 'compras'])->name('compras');
    Route::get('/compras/{id}',   [AdminController::class, 'compraShow'])->name('compras.show');

    Route::get('/cajas',              [AdminController::class, 'cajas'])->name('cajas');
    Route::get('/cajas/turno',        [AdminController::class, 'cajaTurno'])->name('cajas.turno');
    Route::post('/cajas/abrir',       [AdminController::class, 'cajaAbrir'])->name('cajas.abrir');
    Route::post('/cajas/cerrar',      [AdminController::class, 'cajaCerrar'])->name('cajas.cerrar');

    Route::get('/kardex',          [AdminController::class, 'kardex'])->name('kardex');
    Route::post('/kardex',         [AdminController::class, 'kardexStore'])->name('kardex.store');
    Route::delete('/kardex/{id}',  [AdminController::class, 'kardexDestroy'])->name('kardex.destroy');

    Route::get('/reports',        [AdminController::class, 'reports'])->name('reports');
    Route::get('/configuracion',  [AdminController::class, 'configuracion'])->name('configuracion');
    Route::post('/configuracion', [AdminController::class, 'configuracionSave'])->name('configuracion.save');
});
