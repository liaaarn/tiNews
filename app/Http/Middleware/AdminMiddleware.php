<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Auth;

class AdminMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        try {
            // Cek jika user terautentikasi dan memiliki role admin
            if (!Auth::check() || Auth::user()->role !== 'admin') {
                // Jika request adalah AJAX, return JSON
                if ($request->expectsJson() || $request->ajax()) {
            return response()->json([
                'success' => false,
                        'message' => 'Unauthorized. Please login as admin first.'
            ], 401);
        }

                // Redirect ke halaman login dengan redirect parameter
                $redirectUrl = urlencode($request->fullUrl());
                return redirect()->route('login', ['redirect' => $redirectUrl]);
            }
        
            return $next($request);
        } catch (\Exception $e) {
            \Log::error('AdminMiddleware Error: ' . $e->getMessage());
            \Log::error($e->getTraceAsString());
            
            // Jika error, redirect ke login
            return redirect()->route('login');
        }
    }
}