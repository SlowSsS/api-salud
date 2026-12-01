<?php

namespace App\Http\Middleware;

use App\Traits\ApiResponse;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    use ApiResponse;

    public function handle(Request $request, Closure $next, string $role): Response
    {
        try {
            $user = $request->user();

            if (!$user) {
                return $this->errorResponse(
                    'Usuario no autenticado.',
                    401
                );
            }

            if ($user->role !== $role) {
                return $this->errorResponse(
                    "Acceso denegado. Esta ruta requiere rol de {$role}.",
                    403
                );
            }

            return $next($request);
        } catch (\Throwable $e) {
            return $this->errorResponse(
                'Error interno al verificar el rol del usuario.',
                500,
                $e->getMessage()
            );
        }
    }
}
