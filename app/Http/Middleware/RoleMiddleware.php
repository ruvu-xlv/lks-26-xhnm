<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Tymon\JWTAuth\Facades\JWTAuth;

class RoleMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next, ...$roles): Response
    {
        try {
            // Parse token JWT
            $token = JWTAuth::parseToken();
            $payload = $token->getPayload();

            // Ambil role_slug dari custom claims JWT
            $userRole = $payload->get('role_slug');

            // Cek apakah role user termasuk yang diizinkan
            if (!in_array($userRole, $roles)) {
                return response()->json([
                    'success' => false,
                    'message' => 'Forbidden: You don\'t have access to this resource',
                    'required_roles' => $roles,
                    'your_role' => $userRole
                ], 403);
            }

            // Lanjut ke request berikutnya
            return $next($request);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Invalid or expired token'
            ], 401);
        }

        return $next($request);
    }
}
