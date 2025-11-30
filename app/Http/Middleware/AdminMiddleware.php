<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use App\Models\Admin;

class AdminMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        // Cek jika user terautentikasi
        if (!auth()->check()) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized. Please login first.'
            ], 401);
        }

        $user = auth()->user();
        
        // Cek jika user adalah admin
        if ($this->isAdmin($user)) {
            return $next($request);
        }

        return response()->json([
            'success' => false,
            'message' => 'Forbidden. Admin access required.'
        ], 403);
    }

    private function isAdmin($user)
    {
        // Cek di tabel admin berdasarkan email atau username
        return Admin::where('username', $user->email)
                    ->orWhere('username', $user->userName)
                    ->exists();
    }
}