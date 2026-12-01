<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\ApiToken;
use App\Models\User;
use App\Traits\ApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{
    use ApiResponse;

    public function register(Request $request): JsonResponse
    {
        try {
            $validated = $request->validate([
                'name' => 'required|string|max:255',
                'email' => 'required|email|unique:users,email',
                'password' => 'required|string|min:6',
                'role' => 'sometimes|in:paciente,medico',
                'weight' => 'nullable|numeric|min:1|max:500',
                'height' => 'nullable|numeric|min:30|max:260',
                'allergies' => 'nullable|string',
            ]);

            $user = User::create([
                'name' => $validated['name'],
                'email' => $validated['email'],
                'password' => Hash::make($validated['password']),
                'role' => $validated['role'] ?? 'paciente',
                'weight' => $validated['weight'] ?? null,
                'height' => $validated['height'] ?? null,
                'allergies' => $validated['allergies'] ?? null,
            ]);

            return $this->successResponse(
                $user,
                'Usuario registrado correctamente.',
                201
            );
        } catch (ValidationException $e) {
            return $this->errorResponse('Error de validación.', 422, $e->errors());
        } catch (\Throwable $e) {
            return $this->errorResponse('Error al registrar el usuario.', 500, $e->getMessage());
        }
    }

    public function login(Request $request): JsonResponse
    {
        try {
            $validated = $request->validate([
                'email' => 'required|email',
                'password' => 'required|string',
            ]);

            $user = User::where('email', $validated['email'])->first();

            if (!$user || !Hash::check($validated['password'], $user->password)) {
                return $this->errorResponse('Credenciales incorrectas.', 401);
            }

            $tokenRecord = ApiToken::create([
                'user_id' => $user->id,
                'token' => Str::random(64),
                'expires_at' => now()->addDays(7),
            ]);

            return $this->successResponse([
                'token' => $tokenRecord->token,
                'token_type' => 'Bearer',
                'expires_at' => $tokenRecord->expires_at,
                'user' => $user,
            ], 'Inicio de sesión exitoso.');
        } catch (ValidationException $e) {
            return $this->errorResponse('Error de validación.', 422, $e->errors());
        } catch (\Throwable $e) {
            return $this->errorResponse('Error al iniciar sesión.', 500, $e->getMessage());
        }
    }

    public function logout(Request $request): JsonResponse
    {
        try {
            $tokenRecord = $request->attributes->get('current_token');
            if ($tokenRecord) {
                $tokenRecord->delete();
            }

            return $this->successResponse(null, 'Sesión cerrada y token revocado correctamente.');
        } catch (\Throwable $e) {
            return $this->errorResponse('Error al cerrar sesión.', 500, $e->getMessage());
        }
    }
}
