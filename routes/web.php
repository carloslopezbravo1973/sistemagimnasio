<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Auth::routes();

Route::get('/home', [App\Http\Controllers\AdminCotroller::class, 'index'])->name('admin.index.home')->middleware('auth');
Route::get('/admin', [App\Http\Controllers\AdminCotroller::class, 'index'])->name('admin.index')->middleware('auth');


//---- RUTAS PERFIL -----------

Route::get('/perfil', [App\Http\Controllers\UserController::class, 'perfil'])->name('admin.usuarios.perfil')->middleware('auth');
Route::post('/perfil/update', [App\Http\Controllers\UserController::class, 'perfil_update'])->name('admin.usuarios.perfil_update')->middleware('auth');


//---- RUTAS AJUSTES -----------

Route::get('/admin/ajustes', [App\Http\Controllers\AjusteController::class, 'index'])->name('admin.ajustes.index')->middleware('auth','can:Modulo Ajustes');
Route::post('/admin/ajustes/create', [App\Http\Controllers\AjusteController::class, 'store'])->name('admin.ajustes.store')->middleware('auth','can:Registrar Ajustes');


//------- RUTAS ROLES -------

Route::get('/admin/roles', [App\Http\Controllers\RoleController::class, 'index'])->name('admin.roles.index')->middleware('auth','can:Modulo Roles');
Route::get('/admin/roles/reporte', [App\Http\Controllers\RoleController::class, 'reporte'])->name('admin.roles.reporte')->middleware('auth','can:Reporte de Roles');
Route::get('/admin/roles/create', [App\Http\Controllers\RoleController::class, 'create'])->name('admin.roles.create')->middleware('auth','can:Crear Roles');
Route::post('/admin/roles/create', [App\Http\Controllers\RoleController::class, 'store'])->name('admin.roles.store')->middleware('auth','can:Registrar Roles');
Route::get('/admin/roles/{id}/edit', [App\Http\Controllers\RoleController::class, 'edit'])->name('admin.roles.edit')->middleware('auth','can:Editar Roles');
Route::put('/admin/roles/{id}', [App\Http\Controllers\RoleController::class, 'update'])->name('admin.roles.update')->middleware('auth','can:Actualizar Roles');
Route::get('/admin/roles/{id}/permisos', [App\Http\Controllers\RoleController::class, 'permisos'])->name('admin.roles.permisos')->middleware('auth','can:Permisos Roles');
Route::post('/admin/roles/asignar/{id}', [App\Http\Controllers\RoleController::class, 'update_permisos'])->name('admin.roles.update_permisos')->middleware('auth','can:Registrar Permisos Roles');
Route::delete('/admin/roles/{id}', [App\Http\Controllers\RoleController::class, 'destroy'])->name('admin.roles.destroy')->middleware('auth','can:Eliminar Roles');


//------- RUTAS USUARIOS -------

Route::get('/admin/usuarios', [App\Http\Controllers\UserController::class, 'index'])->name('admin.usuarios.index')->middleware('auth','can:Modulo Usuarios');
Route::get('/admin/usuarios/create', [App\Http\Controllers\UserController::class, 'create'])->name('admin.usuarios.create')->middleware('auth','can:Crear Usuarios');
Route::post('/admin/usuarios/create', [App\Http\Controllers\UserController::class, 'store'])->name('admin.usuarios.store')->middleware('auth','can:Registrar Usuarios');
Route::post('/admin/usuarios/{id}/restaurar', [App\Http\Controllers\UserController::class, 'restore'])->name('admin.usuarios.restore')->middleware('auth','can:Reataurar Usuarios');
Route::get('/admin/usuarios/show/{id}', [App\Http\Controllers\UserController::class, 'show'])->name('admin.usuarios.show')->middleware('auth','can:Ver Usuarios');
Route::get('/admin/usuarios/{id}/edit', [App\Http\Controllers\UserController::class, 'edit'])->name('admin.usuarios.edit')->middleware('auth','can:Editar Usuarios');
Route::put('/admin/usuarios/{id}', [App\Http\Controllers\UserController::class, 'update'])->name('admin.usuarios.update')->middleware('auth','can:Actualizar Usuarios');
Route::delete('/admin/usuarios/{id}', [App\Http\Controllers\UserController::class, 'destroy'])->name('admin.usuarios.destroy')->middleware('auth','can:Eliminar Usuarios');


//------- RUTAS CLIENTES -------

Route::get('/admin/clientes', [App\Http\Controllers\ClienteController::class, 'index'])->name('admin.clientes.index')->middleware('auth','can:Modulo Clientes');
Route::get('/admin/clientes/reporte', [App\Http\Controllers\ClienteController::class, 'reporte'])->name('admin.clientes.reporte')->middleware('auth','can:Reporte Clientes');
Route::get('/admin/clientes/create', [App\Http\Controllers\ClienteController::class, 'create'])->name('admin.clientes.create')->middleware('auth','can:Crear Clientes');
Route::post('/admin/clientes/create', [App\Http\Controllers\ClienteController::class, 'store'])->name('admin.clientes.store')->middleware('auth','can:Registrar Clientes');
Route::get('/admin/clientes/{id}/edit', [App\Http\Controllers\ClienteController::class, 'edit'])->name('admin.clientes.edit')->middleware('auth','can:Editar Clientes');
Route::put('/admin/clientes/{id}', [App\Http\Controllers\ClienteController::class, 'update'])->name('admin.clientes.update')->middleware('auth','can:Actualizar Clientes');
Route::delete('/admin/clientes/{id}', [App\Http\Controllers\ClienteController::class, 'destroy'])->name('admin.clientes.destroy')->middleware('auth','can:Eliminar Clientes');
Route::get('/admin/clientes/{id}', [App\Http\Controllers\ClienteController::class, 'imprimir_factura'])->name('admin.clientes.imprimir_factura')->middleware('auth','can:Credencial Clientes');


//------- RUTAS TARIFAS -------

Route::get('/admin/tarifas', [App\Http\Controllers\TarifaController::class, 'index'])->name('admin.tarifas.index')->middleware('auth','can:Modulo Tarifas');
Route::get('/admin/tarifas/reporte', [App\Http\Controllers\TarifaController::class, 'reporte'])->name('admin.tarifas.reporte')->middleware('auth','can:Reporte Tarifas');
Route::get('/admin/tarifas/create', [App\Http\Controllers\TarifaController::class, 'create'])->name('admin.tarifas.create')->middleware('auth','can:Crear Tarifas');
Route::post('/admin/tarifas/create', [App\Http\Controllers\TarifaController::class, 'store'])->name('admin.tarifas.store')->middleware('auth','can:Registrar Tarifas');
Route::get('/admin/tarifas/{id}/edit', [App\Http\Controllers\TarifaController::class, 'edit'])->name('admin.tarifas.edit')->middleware('auth','can:Editar Tarifas');
Route::put('/admin/tarifas/{id}', [App\Http\Controllers\TarifaController::class, 'update'])->name('admin.tarifas.update')->middleware('auth','can:Actualizar Tarifas');
Route::delete('/admin/tarifas/{id}', [App\Http\Controllers\TarifaController::class, 'destroy'])->name('admin.tarifas.destroy')->middleware('auth','can:Eliminar Tarifas');


//------- RUTAS PROMOCIONES -------

Route::get('/admin/promociones', [App\Http\Controllers\PromocionController::class, 'index'])->name('admin.promociones.index')->middleware('auth','can:Modulo Promociones');
Route::get('/admin/promociones/create', [App\Http\Controllers\PromocionController::class, 'create'])->name('admin.promociones.create')->middleware('auth','can:Crear Promociones');
Route::post('/admin/promociones/create', [App\Http\Controllers\PromocionController::class, 'store'])->name('admin.promociones.store')->middleware('auth','can:Registrar Promociones');
Route::get('/admin/promociones/{id}/edit', [App\Http\Controllers\PromocionController::class, 'edit'])->name('admin.promociones.edit')->middleware('auth','can:Editar Promociones');
Route::put('/admin/promociones/{id}', [App\Http\Controllers\PromocionController::class, 'update'])->name('admin.promociones.update')->middleware('auth','can:Actualizar Promociones');
Route::delete('/admin/promociones/{id}', [App\Http\Controllers\PromocionController::class, 'destroy'])->name('admin.promociones.destroy')->middleware('auth','can:Eliminar Promociones');


//------- RUTAS SUSCRIPCIONES -------

Route::get('/admin/suscripciones', [App\Http\Controllers\SuscripcionController::class, 'index'])->name('admin.suscripciones.index')->middleware('auth','can:Modulo Suscripciones');
Route::get('/admin/suscripciones/create', [App\Http\Controllers\SuscripcionController::class, 'create'])->name('admin.suscripciones.create')->middleware('auth','can:Crear Suscripciones');
Route::post('/admin/suscripciones/create', [App\Http\Controllers\SuscripcionController::class, 'store'])->name('admin.suscripciones.store')->middleware('auth','can:Registrar Suscripciones');
Route::get('/admin/suscripciones/{id}/edit', [App\Http\Controllers\SuscripcionController::class, 'edit'])->name('admin.suscripciones.edit')->middleware('auth','can:Editar Suscripciones');
Route::put('/admin/suscripciones/{id}', [App\Http\Controllers\SuscripcionController::class, 'update'])->name('admin.suscripciones.update')->middleware('auth','can:Actualizar Suscripciones');
Route::delete('/admin/suscripciones/{id}', [App\Http\Controllers\SuscripcionController::class, 'destroy'])->name('admin.suscripciones.destroy')->middleware('auth','can:Eliminar Suscripciones');
Route::get('/admin/suscripciones/buscar_grado/{id}', [App\Http\Controllers\SuscripcionController::class, 'buscar_grado'])->name('admin.suscripciones.buscar_grado')->middleware('auth','can:Suscripciones Buscar Tarifa');

Route::get('/admin/suscripciones/buscar_promocion/{id}', [App\Http\Controllers\SuscripcionController::class, 'buscar_promocion'])->name('admin.suscripciones.buscar_promocion')->middleware('auth','can:Suscripciones Buscar Promocion');


//------- RUTAS ASISTENCIAS -------

Route::get('/admin/asistencias', [App\Http\Controllers\AsistenciaController::class, 'index'])->name('admin.asistencias.index')->middleware('auth','can:Modulo Asistencias');

//Route::get('/admin/asistencias/suscripcion/{id}', [App\Http\Controllers\AsistenciaController::class, 'buscar_suscripciones'])->name('admin.asistencias.buscar_suscripciones')->middleware('auth');
//Route::post('/admin/asistencias/create', [App\Http\Controllers\AsistenciaController::class, 'store'])->name('admin.asistencias.store')->middleware('auth');
//Route::post('/admin/asistencias/registrar/{id}', [App\Http\Controllers\AsistenciaController::class, 'registrar'])->name('admin.asistencias.registrar')->middleware('auth');
//Route::post('/admin/asistencias/registro', [App\Http\Controllers\AsistenciaController::class, 'registro'])->name('admin.asistencias.registro')->middleware('auth');
//Route::put('/admin/asistencias/{id}', [App\Http\Controllers\AsistenciaController::class, 'update'])->name('admin.asistencias.update')->middleware('auth');

Route::post('/admin/asistencias/validar', [App\Http\Controllers\AsistenciaController::class, 'validar'])->name('admin.asistencias.validar')->middleware('auth','can:Registrar Asistencias');



//---- RUTAS BACKUPS -----------

Route::get('/admin/backups', [App\Http\Controllers\BackupController::class, 'index'])->name('admin.backups.index')->middleware('auth','can:Modulo Backups');
Route::post('/admin/backups/create', [App\Http\Controllers\BackupController::class, 'store'])->name('admin.backups.store')->middleware('auth','can:Crear Backups');
Route::get('/admin/backups/{file}/descargar', [App\Http\Controllers\BackupController::class, 'descargar'])->name('admin.backups.descargar')->middleware('auth','can:Descargar Backups');
Route::post('/admin/backups/{file}/delete', [App\Http\Controllers\BackupController::class, 'destroy'])->name('admin.backups.delete')->middleware('auth','can:Eliminar Backups');


