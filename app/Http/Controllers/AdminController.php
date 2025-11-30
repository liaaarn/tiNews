<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\News;
use App\Models\Comment;
use App\Models\Admin;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB;

class AdminController extends Controller
{
    // TAMPILAN ADMIN NEWS PAGE (sama seperti news.blade.php tapi untuk admin)
    public function adminNewsView()
    {
        $news = News::with('user')
                    ->orderBy('postDate', 'desc')
                    ->get();

        // Chunk berita menjadi kelompok 9 (sesuai algoritma news.blade.php)
        // Section 1: 1 besar + 3 kecil = 4 berita
        // Section 2: 1 besar + 4 kecil = 5 berita
        // Total per chunk = 9 berita
        $newsChunks = $news->chunk(9);

        return view('admin.news', compact('newsChunks'));
    }

    // TAMPILAN MANAGEMENT NEWS (Dashboard)
    public function dashboardView()
    {
        $news = News::with('user')
                    ->orderBy('postDate', 'desc')
                    ->get();

        return view('admin.management.news', compact('news'));
    }

    // TAMPILAN MANAGEMENT USER
    public function usersView()
    {
        $users = User::withCount(['news', 'comments'])
                    ->orderBy('userID', 'desc')
                    ->get();

        return view('admin.management.user', compact('users'));
    }

    // TAMPILAN MANAGEMENT COMMENTS
    public function commentsView()
    {
        $comments = Comment::with(['user', 'news'])
                          ->orderBy('date', 'desc')
                          ->get();

        return view('admin.management.comments', compact('comments'));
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
}