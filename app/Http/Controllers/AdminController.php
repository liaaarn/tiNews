<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\News;
use App\Models\Comment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AdminController extends Controller
{
    // TAMPILAN ADMIN NEWS PAGE (sama seperti news.blade.php tapi untuk admin)
    public function adminNewsView()
    {
        try {
            // Ambil semua berita, terurut dari yang terbaru
            // Pastikan berita terbaru (berdasarkan postDate) muncul di bagian besar
            $news = News::with('user')
                        ->orderBy('postDate', 'desc')
                        ->orderBy('newsID', 'desc') // Secondary sort untuk memastikan konsistensi
                        ->get();

            // Chunk berita menjadi kelompok 9 (sesuai algoritma news.blade.php)
            // Section 1: 1 besar (index 0) + 3 kecil (index 1-3) = 4 berita
            // Section 2: 1 besar (index 4) + 4 kecil (index 5-8) = 5 berita
            // Total per chunk = 9 berita
            // Berita terbaru (index 0) akan muncul di bagian besar pertama
            $newsChunks = $news->chunk(9);

            return response(view('news', compact('newsChunks')))
                ->header('Cache-Control', 'no-cache, no-store, must-revalidate, max-age=0')
                ->header('Pragma', 'no-cache')
                ->header('Expires', '0');
        } catch (\Exception $e) {
            // Log error untuk debugging
            \Log::error('Admin News View Error: ' . $e->getMessage());
            \Log::error($e->getTraceAsString());
            
            // Return error response dengan message
            return response('Error loading admin news: ' . $e->getMessage(), 500)
                ->header('Content-Type', 'text/plain');
        }
    }

    // TAMPILAN MANAGEMENT NEWS (Dashboard) dengan Search, Filter, dan Sort
    public function dashboardView(Request $request)
    {
        $query = News::with('user');
        
        // Search functionality
        if ($request->has('search') && $request->search != '') {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('title', 'like', '%' . $search . '%')
                  ->orWhere('konten', 'like', '%' . $search . '%')
                  ->orWhere('newsID', 'like', '%' . $search . '%')
                  ->orWhereHas('user', function($userQuery) use ($search) {
                      $userQuery->where('userName', 'like', '%' . $search . '%');
                  });
            });
        }
        
        // Filter by status
        if ($request->has('status') && $request->status != '') {
            $query->where('status', $request->status);
        }
        
        // Filter by user role (admin atau user biasa)
        if ($request->has('author_type') && $request->author_type != '') {
            if ($request->author_type === 'admin') {
                // Jika mencari admin, kita perlu cek role dari user
                $query->whereHas('user', function($userQuery) {
                    $userQuery->where('role', 'admin');
                });
            } elseif ($request->author_type === 'user') {
                $query->whereHas('user', function($userQuery) {
                    $userQuery->where('role', 'user');
                });
            }
        }
        
        // Sort functionality
        $sortBy = $request->get('sort_by', 'postDate');
        $sortOrder = $request->get('sort_order', 'desc');
        
        $allowedSortFields = ['newsID', 'title', 'postDate', 'likes', 'share', 'status'];
        if (in_array($sortBy, $allowedSortFields)) {
            $query->orderBy($sortBy, $sortOrder);
        } else {
            $query->orderBy('postDate', 'desc');
        }
        
        $news = $query->get();

        return response(view('admin.management.news', compact('news')))
            ->header('Cache-Control', 'no-cache, no-store, must-revalidate, max-age=0')
            ->header('Pragma', 'no-cache')
            ->header('Expires', '0');
    }

    // TAMPILAN MANAGEMENT USER dengan Search, Filter, dan Sort
    public function usersView(Request $request)
    {
        $query = User::withCount(['news', 'comments']);
        
        // Search functionality
        if ($request->has('search') && $request->search != '') {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('userName', 'like', '%' . $search . '%')
                  ->orWhere('email', 'like', '%' . $search . '%')
                  ->orWhere('userID', 'like', '%' . $search . '%');
            });
        }
        
        // Filter by role
        if ($request->has('role') && $request->role != '') {
            $query->where('role', $request->role);
        }
        
        // Sort functionality
        $sortBy = $request->get('sort_by', 'userID');
        $sortOrder = $request->get('sort_order', 'desc');
        
        $allowedSortFields = ['userID', 'userName', 'email', 'birthDate', 'news_count', 'comments_count'];
        if (in_array($sortBy, $allowedSortFields)) {
            if ($sortBy === 'news_count' || $sortBy === 'comments_count') {
                // For counted fields, we need to use orderBy on the count
                $query->orderBy($sortBy, $sortOrder);
            } else {
                $query->orderBy($sortBy, $sortOrder);
            }
        } else {
            $query->orderBy('userID', 'desc');
        }
        
        $users = $query->get();
        
        return response(view('admin.management.user', compact('users')))
            ->header('Cache-Control', 'no-cache, no-store, must-revalidate, max-age=0')
            ->header('Pragma', 'no-cache')
            ->header('Expires', '0');
    }

    // TAMPILAN MANAGEMENT COMMENTS dengan Search, Filter, dan Sort
    public function commentsView(Request $request)
    {
        $query = Comment::with(['user', 'news']);
        
        // Search functionality
        if ($request->has('search') && $request->search != '') {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('content', 'like', '%' . $search . '%')
                  ->orWhere('commentID', 'like', '%' . $search . '%')
                  ->orWhere('newsID', 'like', '%' . $search . '%')
                  ->orWhere('userID', 'like', '%' . $search . '%')
                  ->orWhereHas('user', function($userQuery) use ($search) {
                      $userQuery->where('userName', 'like', '%' . $search . '%');
                  })
                  ->orWhereHas('news', function($newsQuery) use ($search) {
                      $newsQuery->where('title', 'like', '%' . $search . '%');
                  });
            });
        }
        
        // Filter by status
        if ($request->has('status') && $request->status != '') {
            $query->where('status', $request->status);
        }
        
        // Filter by news ID
        if ($request->has('news_id') && $request->news_id != '') {
            $query->where('newsID', $request->news_id);
        }
        
        // Filter by user role (admin atau user biasa)
        if ($request->has('user_role') && $request->user_role != '') {
            $query->whereHas('user', function($userQuery) use ($request) {
                $userQuery->where('role', $request->user_role);
            });
        }
        
        // Sort functionality
        $sortBy = $request->get('sort_by', 'date');
        $sortOrder = $request->get('sort_order', 'desc');
        
        $allowedSortFields = ['commentID', 'newsID', 'userID', 'date', 'status'];
        if (in_array($sortBy, $allowedSortFields)) {
            $query->orderBy($sortBy, $sortOrder);
        } else {
            $query->orderBy('date', 'desc');
        }
        
        $comments = $query->get();

        return response(view('admin.management.comments', compact('comments')))
            ->header('Cache-Control', 'no-cache, no-store, must-revalidate, max-age=0')
            ->header('Pragma', 'no-cache')
            ->header('Expires', '0');
    }

    // EDIT USER VIEW
    public function editUserView($id)
    {
        $user = User::findOrFail($id);
        return response(view('admin.management.editUser', compact('user')))
            ->header('Cache-Control', 'no-cache, no-store, must-revalidate, max-age=0')
            ->header('Pragma', 'no-cache')
            ->header('Expires', '0');
    }
    
    // UPDATE USER METHOD
    public function updateUser(Request $request, $id)
    {
        try {
            $user = User::findOrFail($id);
            
            $validator = Validator::make($request->all(), [
                'userName' => 'sometimes|string|max:30|unique:users,userName,' . $id . ',userID',
                'email' => 'sometimes|email|max:100|unique:users,email,' . $id . ',userID',
                'birthDate' => 'sometimes|nullable|date',
                'address' => 'sometimes|nullable|string|max:255',
                'photoProfile' => 'sometimes|nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
                'password' => 'sometimes|nullable|string|min:6|confirmed',
                'role' => 'sometimes|in:user,admin',
            ]);
            
            if ($validator->fails()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Validation error',
                    'errors' => $validator->errors()
                ], 422);
            }
            
            if ($request->has('userName')) {
                $user->userName = $request->userName;
            }
            if ($request->has('email')) {
                $user->email = $request->email;
            }
            if ($request->has('birthDate')) {
                $user->birthDate = $request->birthDate ?: null;
            }
            if ($request->has('address')) {
                $user->address = $request->address ?: null;
            }
            if ($request->has('role')) {
                $user->role = $request->role;
            }
            
            // Handle password update
            if ($request->filled('password')) {
                $user->password = Hash::make($request->password);
            }
            
            // Handle photo upload
            if ($request->hasFile('photoProfile')) {
                if ($user->photoProfile && file_exists(public_path('images/' . $user->photoProfile))) {
                    unlink(public_path('images/' . $user->photoProfile));
                }
                $photo = $request->file('photoProfile');
                $photoName = time() . '_' . $photo->getClientOriginalName();
                if (!file_exists(public_path('images'))) {
                    mkdir(public_path('images'), 0777, true);
                }
                $photo->move(public_path('images'), $photoName);
                $user->photoProfile = $photoName;
            }
            
            $user->save();
            
            return response()->json([
                'success' => true,
                'message' => 'User berhasil diupdate',
                'redirect' => route('admin.management.user')
            ]);
            
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal update user: ' . $e->getMessage()
            ], 500);
        }
    }

    // DELETE USER METHOD
    public function deleteUser($id)
    {
        try {
            DB::beginTransaction();

            $user = User::find($id);

            if (!$user) {
                return response()->json([
                    'success' => false,
                    'message' => 'User tidak ditemukan'
                ], 404);
            }

            // Hapus semua komentar user terlebih dahulu
            Comment::where('userID', $id)->delete();
            
            // Hapus semua berita user terlebih dahulu  
            News::where('userID', $id)->delete();
            
            // Hapus user
            $user->delete();

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'User berhasil dihapus'
            ]);

        } catch (\Exception $e) {
            DB::rollBack();
            
            return response()->json([
                'success' => false,
                'message' => 'Gagal menghapus user: ' . $e->getMessage()
            ], 500);
        }
    }

    // DELETE NEWS METHOD
    public function deleteNews($id)
    {
        try {
            $news = News::find($id);

            if (!$news) {
                return response()->json([
                    'success' => false,
                    'message' => 'News tidak ditemukan'
                ], 404);
            }

            $news->delete();

            return response()->json([
                'success' => true,
                'message' => 'News berhasil dihapus'
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal menghapus news: ' . $e->getMessage()
            ], 500);
        }
    }

    // UPDATE NEWS METHOD
    public function updateNews(Request $request, $id)
    {
        try {
            $news = News::find($id);

            if (!$news) {
                return response()->json([
                    'success' => false,
                    'message' => 'News tidak ditemukan'
                ], 404);
            }

            $validator = Validator::make($request->all(), [
                'title' => 'required|string|max:200',
                'konten' => 'required|string'
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Validasi gagal',
                    'errors' => $validator->errors()
                ], 400);
            }

            $news->update([
                'title' => $request->title,
                'konten' => $request->konten
            ]);

            return response()->json([
                'success' => true,
                'message' => 'News berhasil diupdate',
                'data' => $news
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal update news: ' . $e->getMessage()
            ], 500);
        }
    }

    // DELETE COMMENT METHOD
    public function deleteComment($id)
    {
        try {
            $comment = Comment::find($id);

            if (!$comment) {
                return response()->json([
                    'success' => false,
                    'message' => 'Comment tidak ditemukan'
                ], 404);
            }

            $comment->delete();

            return response()->json([
                'success' => true,
                'message' => 'Comment berhasil dihapus'
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal menghapus comment: ' . $e->getMessage()
            ], 500);
        }
    }

    // UPDATE COMMENT STATUS METHOD
    public function updateCommentStatus(Request $request, $id)
    {
        try {
            $comment = Comment::find($id);

            if (!$comment) {
                return response()->json([
                    'success' => false,
                    'message' => 'Comment tidak ditemukan'
                ], 404);
            }

            $validator = Validator::make($request->all(), [
                'status' => 'required|in:active,hidden'
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Status tidak valid',
                    'errors' => $validator->errors()
                ], 400);
            }

            $comment->update([
                'status' => $request->status
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Status comment berhasil diupdate',
                'data' => $comment
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal update status comment: ' . $e->getMessage()
            ], 500);
        }
    }

    // Get all users
    public function getUsers()
    {
        $users = User::withCount(['news', 'comments'])
                    ->orderBy('userID', 'desc')
                    ->get();

        return response()->json([
            'success' => true,
            'data' => $users
        ]);
    }

    // Get all comments with filtering
    public function getAllComments(Request $request)
    {
        $query = Comment::with(['user', 'news']);
        
        if ($request->has('status')) {
            $query->where('status', $request->status);
        }

        $comments = $query->orderBy('date', 'desc')->get();

        return response()->json([
            'success' => true,
            'data' => $comments
        ]);
    }

    // Get all news with management info
    public function getAllNews()
    {
        $news = News::with(['user', 'comments'])
                    ->withCount('comments')
                    ->orderBy('postDate', 'desc')
                    ->get();

        return response()->json([
            'success' => true,
            'data' => $news
        ]);
    }

    // Get admin dashboard stats
    public function dashboardStats()
    {
        $totalUsers = User::count();
        $totalNews = News::count();
        $totalComments = Comment::count();
        $recentNews = News::with('user')
                          ->orderBy('postDate', 'desc')
                          ->limit(5)
                          ->get();

        return response()->json([
            'success' => true,
            'data' => [
                'totalUsers' => $totalUsers,
                'totalNews' => $totalNews,
                'totalComments' => $totalComments,
                'recentNews' => $recentNews
            ]
        ]);
    }

    // APPROVE NEWS METHOD
    public function approveNews($id)
    {
        try {
            $news = News::find($id);

            if (!$news) {
                return response()->json([
                    'success' => false,
                    'message' => 'News tidak ditemukan'
                ], 404);
            }

            $news->update([
                'status' => 'approved'
            ]);

            return response()->json([
                'success' => true,
                'message' => 'News berhasil disetujui',
                'data' => $news
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal menyetujui news: ' . $e->getMessage()
            ], 500);
        }
    }

    // REJECT NEWS METHOD
    public function rejectNews($id)
    {
        try {
            $news = News::find($id);

            if (!$news) {
                return response()->json([
                    'success' => false,
                    'message' => 'News tidak ditemukan'
                ], 404);
            }

            $news->update([
                'status' => 'rejected'
            ]);

            return response()->json([
                'success' => true,
                'message' => 'News berhasil ditolak',
                'data' => $news
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal menolak news: ' . $e->getMessage()
            ], 500);
        }
    }

    // TAMPILAN ADMIN ACCOUNT
    public function accountView()
    {
        $user = Auth::user(); // Ambil admin yang login (sekarang admin juga di tabel Users dengan role='admin')
        
        // Ambil berita yang diunggah oleh admin
        $userNews = $user->news()->orderBy('postDate', 'desc')->get();
        
        return response(view('admin.account', compact('user', 'userNews')))
            ->header('Cache-Control', 'no-cache, no-store, must-revalidate, max-age=0')
            ->header('Pragma', 'no-cache')
            ->header('Expires', '0');
    }

    // TAMPILAN EDIT PROFILE ADMIN
    public function editProfileView()
    {
        $user = Auth::user();
        return response(view('admin.editProfile', compact('user')))
            ->header('Cache-Control', 'no-cache, no-store, must-revalidate, max-age=0')
            ->header('Pragma', 'no-cache')
            ->header('Expires', '0');
    }

    // UPDATE PROFILE ADMIN
    public function updateProfile(Request $request)
    {
        try {
            $user = Auth::user();
            
            $request->validate([
                'userName' => 'sometimes|string|max:30|unique:users,userName,' . $user->userID . ',userID',
                'email' => 'sometimes|email|max:100|unique:users,email,' . $user->userID . ',userID',
                'birthDate' => 'sometimes|date',
                'address' => 'sometimes|string|max:255',
                'photoProfile' => 'sometimes|image|mimes:jpeg,png,jpg,gif|max:2048',
                'password' => 'sometimes|string|min:6|nullable',
            ]);

            // Update fields yang ada di request
            if ($request->has('userName')) {
                $user->userName = $request->userName;
            }
            if ($request->has('email')) {
                $user->email = $request->email;
            }
            if ($request->has('birthDate')) {
                $user->birthDate = $request->birthDate;
            }
            if ($request->has('address')) {
                $user->address = $request->address;
            }
            
            // Handle password update (jika diisi)
            if ($request->has('password') && !empty($request->password)) {
                $user->password = Hash::make($request->password);
            }

            // Handle photo upload
            if ($request->hasFile('photoProfile')) {
                // Hapus foto lama jika ada
                if ($user->photoProfile && file_exists(public_path('images/' . $user->photoProfile))) {
                    unlink(public_path('images/' . $user->photoProfile));
                }
                
                $photo = $request->file('photoProfile');
                $photoName = time() . '_' . $photo->getClientOriginalName();
                
                // Pastikan folder images ada
                if (!file_exists(public_path('images'))) {
                    mkdir(public_path('images'), 0777, true);
                }
                
                $photo->move(public_path('images'), $photoName);
                $user->photoProfile = $photoName;
            }

            $user->save();

            return response()->json([
                'success' => true,
                'message' => 'Profile berhasil diupdate',
                'redirect' => '/admin/account'
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal update profile: ' . $e->getMessage()
            ], 500);
        }
    }
}