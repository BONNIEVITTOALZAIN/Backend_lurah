<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Cache\RateLimiter;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class LoginThrottle
{
    protected RateLimiter $limiter;

    public function __construct(RateLimiter $limiter)
    {
        $this->limiter = $limiter;
    }

    public function handle(Request $request, Closure $next): Response
    {
        // Key unik per IP + username untuk mencegah brute force
        $key = 'login:' . $request->ip() . '|' . strtolower($request->input('username', ''));

        // Maksimal 5 percobaan dalam 1 menit
        if ($this->limiter->tooManyAttempts($key, 5)) {
            $seconds = $this->limiter->availableIn($key);

            return response()->json([
                'success' => false,
                'message' => "Terlalu banyak percobaan login. Coba lagi dalam {$seconds} detik.",
            ], 429);
        }

        $response = $next($request);

        // Jika login gagal (401), tambah counter
        if ($response->getStatusCode() === 401) {
            $this->limiter->hit($key, 60); // 60 detik decay
        } else {
            // Login sukses, reset counter
            $this->limiter->clear($key);
        }

        return $response;
    }
}
