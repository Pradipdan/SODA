<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\PermissionController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
  return $request->user();
});

// User Management Routes
Route::prefix('users')->group(function () {
  Route::get('/', [UserController::class, 'index']);
  Route::post('/', [UserController::class, 'store']);
  Route::get('/{user}', [UserController::class, 'show']);
  Route::put('/{user}', [UserController::class, 'update']);
  Route::delete('/{user}', [UserController::class, 'destroy']);
  Route::post('/{user}/assign-roles', [UserController::class, 'assignRoles']);
  Route::post('/{user}/assign-permissions', [UserController::class, 'assignPermissions']);
});

// Role Management Routes
Route::prefix('roles')->group(function () {
  Route::get('/', [RoleController::class, 'index']);
  Route::post('/', [RoleController::class, 'store']);
  Route::get('/{role}', [RoleController::class, 'show']);
  Route::put('/{role}', [RoleController::class, 'update']);
  Route::delete('/{role}', [RoleController::class, 'destroy']);
  Route::post('/{role}/assign-permissions', [RoleController::class, 'assignPermissions']);
});

// Permission Management Routes
Route::prefix('permissions')->group(function () {
  Route::get('/', [PermissionController::class, 'index']);
  Route::post('/', [PermissionController::class, 'store']);
  Route::get('/{permission}', [PermissionController::class, 'show']);
  Route::put('/{permission}', [PermissionController::class, 'update']);
  Route::delete('/{permission}', [PermissionController::class, 'destroy']);
});
