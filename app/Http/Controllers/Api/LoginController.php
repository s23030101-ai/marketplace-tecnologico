<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

use OpenApi\Attributes as OA;

#[OA\Post(
    path: "/api/login",
    summary: "Iniciar sesión institucional y obtener Bearer Token",
    tags: ["Autenticación"],
    requestBody: new OA\RequestBody(
        required: true,
        content: new OA\JsonContent(
            required: ["email", "password"],
            properties: [
                new OA\Property(property: "email", type: "string", format: "email", example: "admin@itsch.edu.mx"),
                new OA\Property(property: "password", type: "string", format: "password", example: "password123")
            ]
        )
    ),
    responses: [
        new OA\Response(response: 200, description: "Login exitoso y generación de token Sanctum"),
        new OA\Response(response: 401, description: "Credenciales incorrectas"),
        new OA\Response(response: 422, description: "Error de validación de campos")
    ]
)]


class LoginController extends Controller
{
    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        $user = User::where('email', $request->email)->first();

        if (!$user || !Hash::check($request->password, $user->password)) {
            return response()->json([
                'message' => 'Credenciales incorrectas'
            ], 401);
        }

        $token = $user->createToken('auth_token')->plainTextToken;

        return response()->json([
            'user' => $user->name,
            'control_number' => $user->control_number,
            'roles' => $user->getRoleNames(),
            'access_token' => $token,
            'token_type' => 'Bearer',
        ], 200);
    }

    public function logout(Request $request)
    {
        $request->user()->currentAccessToken()->delete();

        return response()->json([
            'message' => 'Sesión cerrada correctamente'
        ], 200);
    }
}