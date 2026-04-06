<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CekRole
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next, ...$roles): Response
    {
        $user = $request->user();

        // Jika belum login
        if (!$user) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized (login dulu)'
            ], 401);
        }

        $userRoleName = $user->role->name ?? null;

        // Jika role user tidak sesuai salah satu dari role yang diizinkan
        if (!in_array($userRoleName, $roles)) {
            return response()->json([
                'success' => false,
                'message' => 'Akses ditolak, role tidak diizinkan'
            ], 403);
        }

        return $next($request);
    }
}
