<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\CategoriaController;
use App\Http\Controllers\Api\ProductoController;
use App\Http\Controllers\Api\VerificationController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use App\Models\User;


Route::get('/verify-student/{qrToken}', [VerificationController::class, 'verifyStudent']);
Route::apiResource('categorias', CategoriaController::class);
Route::apiResource('productos', ProductoController::class);
Route::get('/verify-student/{qrToken}', [VerificationController::class, 'verifyStudent']);

Route::put('/productos', [ProductoController::class, 'update']);

Route::middleware('auth:sanctum')->group(function () {
    // Solo el rol 'admin' puede crear, editar o eliminar categorías
    Route::post('/categorias', [CategoriaController::class, 'store'])->middleware('role:admin');
    Route::put('/categorias/{categoria}', [CategoriaController::class, 'update'])->middleware('role:admin');
    Route::delete('/categorias/{categoria}', [CategoriaController::class, 'destroy'])->middleware('role:admin');

    // Solo usuarios con permiso 'crear productos' pueden registrar productos
    Route::post('/productos', [ProductoController::class, 'store'])->middleware('permission:crear productos');
});

     Route::post('/login', function (Request $request) {
    $request->validate([
        'email' => 'required|email',
        'password' => 'required',
    ]);

    $user = User::where('email', $request->email)->first();

    if (!$user || !Hash::check($request->password, $user->password)) {
        return response()->json(['message' => 'Credenciales incorrectas'], 401);
    }

    // Generar el token de acceso
    $token = $user->createToken('auth_token')->plainTextToken;

    return response()->json([
        'user' => $user->name,
        'roles' => $user->getRoleNames(),
        'access_token' => $token,
        'token_type' => 'Bearer',
    ]);
});