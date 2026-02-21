<?php
use App\Http\Controllers\auth\AuthenticationController;
use App\Http\Controllers\auth\RolPermissionController;
use App\Http\Controllers\auth\UserController;
use App\Http\Controllers\MarcaController;
use App\Http\Controllers\CategoriaController;
use App\Http\Controllers\ProveedorController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;


Route::prefix('auth')->group(function () {
    Route::post('/login', [AuthenticationController::class, 'login']);
    Route::post('/logout',[AuthenticationController::class,'logout'])->middleware('rolePermission:Super Admin,Admin');
    Route::post('/refresh',[AuthenticationController::class,'refresh'])->middleware('rolePermission:Super Admin,Admin');
    Route::post('/validate-token',[AuthenticationController::class,'validatedToken']);
});

Route::middleware('auth:api')->prefix('users')->group(function () {
    Route::get('/', [UserController::class, 'index'])->middleware('rolePermission:Super Admin');
    Route::post('/', [UserController::class, 'createUser'])->middleware('rolePermission:Super Admin');
    Route::post('/agregar-permisos/{userId}',[UserController::class,'AgregarPermisoUsuario'])->middleware('rolePermission:Super Admin');
    Route::post('/asignar-rol/{userId}',[UserController::class,'AsignarRolUsuario'])->middleware('rolePermission:Super Admin');
    Route::post('/revocar-rol/{userId}',[UserController::class,'RevocarRolUsuario'])->middleware('rolePermission:Super Admin');
    Route::post('/revocar-permisos/{userId}',[UserController::class,'RevocarPermisoUsuario'])->middleware('rolePermission:Super Admin');
});

Route::middleware('auth:api')->prefix('rol-permisos')->group(function () {
    Route::get('/lista-permisos',[RolPermissionController::class,'ListPermission'])->middleware('rolePermission:Super Admin');
    Route::get('/lista-roles',[RolPermissionController::class,'ListRole'])->middleware('rolePermission:Super Admin');
    Route::post('create-permission',[RolPermissionController::class,'createPermission'])->middleware('rolePermission:Super Admin');
    Route::post('/create-rol',[RolPermissionController::class,'createRol'])->middleware('rolePermission:Super Admin');
    Route::delete('/eliminar-rol/{id}',[RolPermissionController::class,'eliminarRol'])->middleware('rolePermission:Super Admin');
    Route::delete('/eliminar-permiso',[RolPermissionController::class,'eliminarPermisos'])->middleware('rolePermission:Super Admin');
});

// ===============================
// CRUD Marcas
// ===============================
Route::middleware('auth:api')->prefix('marcas')->group(function () {
    Route::get('/', [MarcaController::class, 'index']);
    Route::post('/', [MarcaController::class, 'store']);
    Route::get('/{marca}', [MarcaController::class, 'show']);
    Route::put('/{marca}', [MarcaController::class, 'update']);
    Route::delete('/{marca}', [MarcaController::class, 'destroy']);
});

// ===============================
// CRUD Categorías
// ===============================
Route::middleware('auth:api')->prefix('categorias')->group(function () {
    Route::get('/', [CategoriaController::class, 'index']);
    Route::post('/', [CategoriaController::class, 'store']);
    Route::get('/{categoria}', [CategoriaController::class, 'show']);
    Route::put('/{categoria}', [CategoriaController::class, 'update']);
    Route::delete('/{categoria}', [CategoriaController::class, 'destroy']);
});

// ===============================
// CRUD Proveedores
// ===============================
Route::middleware('auth:api')->prefix('proveedores')->group(function () {
    Route::get('/', [ProveedorController::class, 'index']);
    Route::post('/', [ProveedorController::class, 'store']);
    Route::get('/{proveedor}', [ProveedorController::class, 'show']);
    Route::put('/{proveedor}', [ProveedorController::class, 'update']);
    Route::delete('/{proveedor}', [ProveedorController::class, 'destroy']);
});