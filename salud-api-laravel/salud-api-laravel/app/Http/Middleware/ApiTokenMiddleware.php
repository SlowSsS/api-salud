<?php

namespace App\Http\Middleware;

use App\Models\ApiToken;
use App\Traits\ApiResponse;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class ApiTokenMiddleware
{
    use ApiResponse;

    public function handle(Request $request, Closure $next): Response
    {
        try {
            // Acepta el token en Authorization: Bearer <token>, cabecera X-API-Token, query (?token=...) o body
            $token = $request->bearerToken()
                ?? $request->header('X-API-Token')
                ?? $request->query('token')
                ?? $request->input('token');

            if (!$token) {
                return $this->errorResponse(
                    'Token de autenticación no proporcionado.',
                    401
                );
            }

            $tokenRecord = ApiToken::with('user')
                ->where('token', $token)
                ->first();

            if (!$tokenRecord || !$tokenRecord->user) {
                return $this->errorResponse(
                    'Token de autenticación inválido.',
                    401
                );
            }

            if ($tokenRecord->expires_at && $tokenRecord->expires_at->isPast()) {
                $tokenRecord->delete();

                return $this->errorResponse(
                    'El token de autenticación ha expirado.',
                    401
                );
            }

            // Resolvemos el usuario para la petición actual sin utilizar sesiones
            $request->setUserResolver(fn () => $tokenRecord->user);
            $request->attributes->set('current_token', $tokenRecord);

            return $next($request);
        } catch (\Throwable $e) {
            return $this->errorResponse(
                'Error interno al validar el token.',
                500,
                $e->getMessage()
            );
        }
    }
}
