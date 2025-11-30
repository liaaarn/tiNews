<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class AuthController extends Controller
{
    // TAMPILAN REGISTER
    public function showRegister()
    {
        return view('user.create');
    }

    public function showLogin(Request $request)
    {
        // Jika sudah login, redirect berdasarkan role
        if (Auth::check()) {
            $user = Auth::user();
            if ($user->role === 'admin') {
                return redirect('/admin/news');
            }
            return redirect('/news');
        }
        
        return response(view('login'))
            ->header('Cache-Control', 'no-cache, no-store, must-revalidate, max-age=0')
            ->header('Pragma', 'no-cache')
            ->header('Expires', '0');
    }


    // User Register
    public function userRegister(Request $request)
{
    $request->validate([
        'userName' => 'required|string|max:30|unique:users',
        'password' => 'required|string|min:6',
        'email' => 'required|email|max:100|unique:users',
    ]);

    $user = User::create([
        'userName' => $request->userName,
        'password' => Hash::make($request->password), // wajib hash
        'email' => $request->email, 
    ]);

    Auth::login($user);

    return response()->json([
        'success' => true,
        'message' => 'User berhasil dibuat dan login!',
        'redirect' => url('/login')
    ]);
}


    // Unified Login - untuk user biasa dan admin
   public function login(Request $request)
{
    try {
        $request->validate([
            'username' => 'required',
            'password' => 'required',
        ]);

        $user = User::where('userName', $request->username)->first();

        if (!$user) {
            return response()->json(['success' => false, 'message' => 'Username tidak ditemukan'], 401);
        }

        // Handle password - bisa sudah di-hash atau masih plain text
        $passwordMatch = false;
        
        // Cek jika password di DB sudah di-hash
        if (preg_match('/^\$2[ayb]\$.{56}$/', $user->password)) {
            // Password sudah di-hash, gunakan Hash::check
            $passwordMatch = Hash::check($request->password, $user->password);
        } else {
            // Password masih plain text, bandingkan langsung
            $passwordMatch = ($user->password === $request->password);
            
            // Jika match dan masih plain text, hash password dan simpan
            if ($passwordMatch) {
                $user->password = Hash::make($request->password);
                $user->save();
            }
        }

        if (!$passwordMatch) {
            return response()->json(['success' => false, 'message' => 'Password salah'], 401);
        }

        $remember = $request->has('remember') || $request->input('remember') === true || $request->input('remember') === 'true';
        
        // Login menggunakan session (web guard) - untuk semua user (user biasa dan admin)
        Auth::login($user, $remember);

        // Regenerate session ID untuk keamanan
        $request->session()->regenerate();
        
        // Set cookie jika remember me dicentang
        if ($remember) {
            $cookie = cookie('remember_token', $user->userID, 60 * 24 * 30); // 30 hari
            cookie()->queue($cookie);
        }

        // Redirect berdasarkan role user
        $defaultRedirect = ($user->role === 'admin') ? '/admin/news' : '/news';
        $redirectUrl = $defaultRedirect;
        
        // Check query parameter
        if ($request->has('redirect')) {
            $queryRedirect = $request->query('redirect');
            
            if (!empty($queryRedirect)) {
                // Decode jika di-encode
                $decoded = urldecode($queryRedirect);
                
                // Jika URL lengkap, ambil path-nya saja
                if (filter_var($decoded, FILTER_VALIDATE_URL)) {
                    $parsedUrl = parse_url($decoded);
                    $decoded = isset($parsedUrl['path']) ? $parsedUrl['path'] : $defaultRedirect;
                }
                
                // Validasi path
                if (!empty($decoded) && strpos($decoded, '/') === 0 && strpos($decoded, '/login') !== 0) {
                    // Jika admin, hanya allow admin routes
                    if ($user->role === 'admin') {
                        if (strpos($decoded, '/admin') === 0) {
                            $redirectUrl = $decoded;
                        }
                    } else {
                        // User biasa, hanya allow non-admin routes
                        if (strpos($decoded, '/admin') !== 0) {
                            $redirectUrl = $decoded;
                        }
                    }
                }
            }
        }

        return response()->json(['success' => true, 'redirect' => $redirectUrl]);
        
    } catch (\Throwable $e) {
        return response()->json([
            'success' => false,
            'message' => 'Internal Server Error: '.$e->getMessage()
        ], 500);
    }
}



    // Unified Logout - untuk semua user (user biasa dan admin)
    public function logout(Request $request)
    {
        try {
            // Log user info before logout (for debugging)
            $userInfo = Auth::check() ? Auth::user()->userName : 'Not authenticated';
            \Log::info('Logout attempt for user: ' . $userInfo);
            
            // Hapus semua data session manual terlebih dahulu
            if ($request->hasSession()) {
                $request->session()->forget('user_id');
                $request->session()->forget('username');
                $request->session()->forget('user');
                
                // Logout dari semua guards yang mungkin digunakan
                if (Auth::check()) {
                    Auth::logout();
                }
                
                // Logout dari web guard secara eksplisit
                try {
                    Auth::guard('web')->logout();
                } catch (\Exception $e) {
                    \Log::warning('Error during web guard logout: ' . $e->getMessage());
                }
                
                // Flush semua session data
                $request->session()->flush();
                
                // Invalidate session (hapus session ID dan semua data)
                $request->session()->invalidate();
                
                // Regenerate CSRF token setelah invalidate
                $request->session()->regenerateToken();
            } else {
                // Jika tidak ada session, tetap coba logout
                if (Auth::check()) {
                    Auth::logout();
                }
                try {
                    Auth::guard('web')->logout();
                } catch (\Exception $e) {
                    // Ignore
                }
            }
            
            // Hapus semua cookies terkait authentication
            $rememberCookie = cookie()->forget('remember_token');
            
            // Hapus session cookie dengan berbagai kemungkinan nama
            $sessionCookieName = config('session.cookie', 'laravel_session');
            $sessionCookie = cookie()->forget($sessionCookieName);
            
            // Hapus cookie lain yang mungkin digunakan
            $cookieDomain = config('session.domain');
            $cookiePath = config('session.path', '/');
            $sessionCookieSecure = config('session.secure', false);
            
            // Buat cookie dengan expired date di masa lalu untuk memastikan dihapus
            $expiredCookie = cookie(
                $sessionCookieName,
                null,
                -2628000, // -1 bulan
                $cookiePath,
                $cookieDomain,
                $sessionCookieSecure,
                true, // httpOnly
                false, // raw
                'none' // sameSite
            );
            
            // Redirect ke halaman login
            $redirectUrl = '/login';

            return response()->json([
                'success' => true,
                'message' => 'Logout berhasil',
                'redirect' => $redirectUrl
            ])
            ->withCookie($rememberCookie)
            ->withCookie($sessionCookie)
            ->withCookie($expiredCookie)
            ->header('Cache-Control', 'no-cache, no-store, must-revalidate')
            ->header('Pragma', 'no-cache')
            ->header('Expires', '0');
            
        } catch (\Exception $e) {
            // Log error untuk debugging
            \Log::error('Logout error: ' . $e->getMessage());
            \Log::error('Stack trace: ' . $e->getTraceAsString());
            
            // Jika terjadi error, tetap lakukan cleanup dasar
            try {
                if (Auth::check()) {
                    Auth::logout();
                }
                Auth::guard('web')->logout();
            } catch (\Exception $e2) {
                // Ignore errors during cleanup
            }
            
            try {
                if ($request->hasSession()) {
                    $request->session()->flush();
                    $request->session()->invalidate();
                    $request->session()->regenerateToken();
                }
            } catch (\Exception $e3) {
                // Ignore session errors
            }
            
            // Tetap return success untuk memastikan user bisa logout
            return response()->json([
                'success' => true,
                'message' => 'Logout berhasil',
                'redirect' => '/login'
            ])
            ->header('Cache-Control', 'no-cache, no-store, must-revalidate')
            ->header('Pragma', 'no-cache')
            ->header('Expires', '0');
        }
    }

    // Get Current User
    public function userProfile(Request $request)
    {
        return response()->json([
            'success' => true,
            'user' => $request->user()
        ]);
    }
}