<?php

namespace App\Http\Controllers;

use App\Models\News;
use App\Models\User;
use App\Models\Comment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;


class NewsController extends Controller
{
    // ==================== VIEW METHODS ====================

    /**
     * TAMPILAN UTAMA NEWS (Public) - Menampilkan berita terbaru
     */
    public function indexView(Request $request)
    {
        try {
            // Jika ada parameter logout, pastikan session benar-benar dihapus
            if ($request->has('logout')) {
                Auth::logout();
                $request->session()->invalidate();
                $request->session()->regenerateToken();
            }
            
            // Ambil semua berita yang sudah approved/published, terurut dari yang terbaru
            // Pastikan berita terbaru (berdasarkan postDate) muncul di bagian besar
            $allNews = News::with('user')
                          ->where(function($query) {
                              $query->where('status', 'approved')
                                    ->orWhere('status', 'published')
                                    ->orWhereNull('status'); // Untuk backward compatibility dengan data lama
                          })
                          ->orderBy('postDate', 'desc')
                          ->orderBy('newsID', 'desc') // Secondary sort untuk memastikan konsistensi
                          ->get();

            // Kelompokkan berita menjadi chunks of 9
            // Berita terbaru (index 0) akan muncul di bagian besar
            $newsChunks = $allNews->chunk(9);

            // Gunakan view news (public) karena sudah menggunakan navigation dinamis
            // Navigation akan otomatis menyesuaikan berdasarkan auth status
            return response(view('news', compact('newsChunks')))
                ->header('Cache-Control', 'no-cache, no-store, must-revalidate, max-age=0')
                ->header('Pragma', 'no-cache')
                ->header('Expires', '0');

        } catch (\Exception $e) {
            // Fallback jika ada error
            $newsChunks = collect();
            return view('news', compact('newsChunks'));
        }
    }

    /**
     * TAMPILAN DETAIL NEWS - Menampilkan satu berita lengkap
     * Hanya menampilkan berita yang sudah approved/published untuk user biasa
     */
    public function showView($id)
    {
        $news = News::with(['user', 'comments' => function($query) {
            $query->where('status', 'active')->with('user');
        }])
        ->where(function($query) {
            $query->where('status', 'approved')
                  ->orWhere('status', 'published')
                  ->orWhereNull('status'); // Untuk backward compatibility dengan data lama
        })
        ->findOrFail($id);

        return view('readMore', compact('news'));
    }

    // Admin Read More View - SIMPLE
    public function adminShowView($id)
    {
        $news = News::with(['user', 'comments' => function($query) {
            $query->where('status', 'active')->with('user');
        }])
        ->findOrFail($id);

        return view('admin.readMore', compact('news'));
    }

    // Admin Like Function - SIMPLE TOGGLE
    public function adminLike($id)
    {
        try {
            $news = News::findOrFail($id);
            
            // SIMPLE: langsung increment, nanti kita perbaiki toggle
            $news->increment('likes');
            
            return response()->json([
                'success' => true,
                'likes' => $news->likes + 1
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }

    // Admin Share Function - SIMPLE
    public function adminShare($id)
    {
        try {
            $news = News::findOrFail($id);
            $news->increment('share');
            
            return response()->json([
                'success' => true,
                'shares' => $news->share + 1
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }

    // Admin Comment Function - SIMPLE
    public function adminComment(Request $request, $id)
    {
        try {
            // Pastikan user sudah login
            if (!Auth::check()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Anda harus login untuk berkomentar'
                ], 401);
            }

            $comment = Comment::create([
                'newsID' => $id,
                'userID' => Auth::id(),
                'content' => $request->content,
                'date' => now(),
                'status' => 'active'
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Komentar berhasil dikirim!'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * TAMPILAN BUAT BERITA BARU (User)
     */
    public function createView()
    {
        return view('user.createNews');
    }

    // ==================== API METHODS ====================

    /**
     * GET ALL NEWS (API) - Untuk public access
     */
    public function index()
    {
        try {
            $news = News::with(['user', 'comments'])
                       ->withCount('comments')
                       ->orderBy('postDate', 'desc')
                       ->get();

            return response()->json([
                'success' => true,
                'data' => $news
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to fetch news: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * GET SINGLE NEWS (API) - Untuk public access
     */
    public function show($id)
    {
        try {
            $news = News::with(['user', 'comments.user'])
                       ->withCount('comments')
                       ->find($id);

            if (!$news) {
                return response()->json([
                    'success' => false,
                    'message' => 'News not found'
                ], 404);
            }

            return response()->json([
                'success' => true,
                'data' => $news
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to fetch news: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * CREATE NEW NEWS (API) - Untuk admin atau user
     */
    public function store(Request $request)
    {
        try {
            // Validasi input
            $validator = Validator::make($request->all(), [
                'title' => 'required|string|max:200',
                'konten' => 'required|string',
                'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048'
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Validation failed',
                    'errors' => $validator->errors()
                ], 400);
            }

            // Handle image upload
            $imagePath = null;
            if ($request->hasFile('image')) {
                try {
                    $image = $request->file('image');
                    
                    // Validasi bahwa ini benar-benar file image
                    if (!$image->isValid()) {
                        return response()->json([
                            'success' => false,
                            'message' => 'File gambar tidak valid'
                        ], 400);
                    }
                    
                    // Gunakan nama asli file dengan timestamp untuk menghindari konflik
                    $originalName = $image->getClientOriginalName();
                    $extension = $image->getClientOriginalExtension();
                    $imageName = pathinfo($originalName, PATHINFO_FILENAME) . '_' . time() . '.' . $extension;
                    
                    // Pastikan folder images ada
                    $imagesPath = public_path('images');
                    if (!file_exists($imagesPath)) {
                        mkdir($imagesPath, 0777, true);
                    }
                    
                    // Pindahkan file ke folder images
                    $image->move($imagesPath, $imageName);
                    
                    // Verifikasi file berhasil dipindahkan
                    if (!file_exists($imagesPath . '/' . $imageName)) {
                        return response()->json([
                            'success' => false,
                            'message' => 'Gagal menyimpan file gambar'
                        ], 500);
                    }
                    
                    // Simpan hanya nama file, bukan path lengkap
                    $imagePath = $imageName;
                } catch (\Exception $e) {
                    \Log::error('Image upload error: ' . $e->getMessage());
                    return response()->json([
                        'success' => false,
                        'message' => 'Gagal mengunggah gambar: ' . $e->getMessage()
                    ], 500);
                }
            }

            // Cek apakah user sudah login
            if (!Auth::check()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Anda harus login untuk membuat berita'
                ], 401);
            }

            // Ambil user yang sedang login
            $user = Auth::user();
            $userID = $user->userID;
            
            // Status: 'published' untuk admin, 'waiting' untuk user biasa
            $status = ($user->role === 'admin') ? 'published' : 'waiting';

            // Create news dengan status
            $news = News::create([
                'userID' => $userID,
                'title' => $request->title,
                'konten' => $request->konten,
                'image' => $imagePath,
                'postDate' => now(),
                'likes' => 0,
                'share' => 0,
                'status' => $status
            ]);

            // Load user relationship
            $news->load('user');
            
            // Pesan berbeda untuk admin dan user biasa
            $message = ($user->role === 'admin') 
                ? 'Berita berhasil dibuat dan langsung dipublikasikan!' 
                : 'Berita berhasil dibuat! Berita Anda sedang menunggu persetujuan admin sebelum dipublikasikan.';

            return response()->json([
                'success' => true,
                'message' => $message,
                'data' => $news
            ], 201);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to create news: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * UPDATE NEWS (API) - Hanya untuk user pemilik berita atau admin
     */
    public function update(Request $request, $id)
    {
        try {
            $news = News::find($id);

            if (!$news) {
                return response()->json([
                    'success' => false,
                    'message' => 'News not found'
                ], 404);
            }

            // Check authorization - user must own the news or be admin
            if ($news->userID != Auth::id() && !Auth::user()->isAdmin()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Unauthorized to update this news'
                ], 403);
            }

            $validator = Validator::make($request->all(), [
                'title' => 'sometimes|required|string|max:200',
                'konten' => 'sometimes|required|string',
                'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048'
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Validation failed',
                    'errors' => $validator->errors()
                ], 400);
            }

            // Handle image update
            if ($request->hasFile('image')) {
                // Delete old image if exists
                if ($news->image && file_exists(public_path('images/' . $news->image))) {
                    unlink(public_path('images/' . $news->image));
                }
                
                $image = $request->file('image');
                
                // Gunakan nama asli file
                $imageName = $image->getClientOriginalName();
                
                // Cek jika file dengan nama yang sama sudah ada, tambahkan timestamp
                if (file_exists(public_path('images/' . $imageName))) {
                    $imageName = pathinfo($image->getClientOriginalName(), PATHINFO_FILENAME) 
                               . '_' . time() 
                               . '.' . $image->getClientOriginalExtension();
                }
                
                $image->move(public_path('images'), $imageName);
                
                // Simpan hanya nama file, bukan path lengkap
                $news->image = $imageName;
            }

            // Update fields
            $news->title = $request->title ?? $news->title;
            $news->konten = $request->konten ?? $news->konten;
            $news->save();

            $news->load('user');

            return response()->json([
                'success' => true,
                'message' => 'News updated successfully',
                'data' => $news
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to update news: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * DELETE NEWS (API) - Hanya untuk user pemilik berita atau admin
     */
    public function destroy($id)
    {
        try {
            $news = News::find($id);

            if (!$news) {
                return response()->json([
                    'success' => false,
                    'message' => 'News not found'
                ], 404);
            }

            // Check authorization - user must own the news or be admin
            if ($news->userID != Auth::id() && !Auth::user()->isAdmin()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Unauthorized to delete this news'
                ], 403);
            }

            // Delete image if exists
            if ($news->image && file_exists(public_path('images/' . $news->image))) {
                unlink(public_path('images/' . $news->image));
            }

            // Delete related comments first
            Comment::where('newsID', $id)->delete();

            // Delete news
            $news->delete();

            return response()->json([
                'success' => true,
                'message' => 'News deleted successfully'
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to delete news: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * LIKE NEWS (API) - Untuk user yang login
     */
    public function like($id)
    {
        try {
            $news = News::find($id);

            if (!$news) {
                return response()->json([
                    'success' => false,
                    'message' => 'News not found'
                ], 404);
            }

            // Increment likes
            $news->increment('likes');

            return response()->json([
                'success' => true,
                'message' => 'News liked successfully',
                'data' => [
                    'likes' => $news->likes
                ]
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to like news: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * SHARE NEWS (API) - Untuk user yang login
     */
    public function share($id)
    {
        try {
            $news = News::find($id);

            if (!$news) {
                return response()->json([
                    'success' => false,
                    'message' => 'News not found'
                ], 404);
            }

            // Increment shares
            $news->increment('share');

            return response()->json([
                'success' => true,
                'message' => 'News shared successfully',
                'data' => [
                    'shares' => $news->share
                ]
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to share news: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * GET USER'S NEWS (API) - Untuk melihat berita milik user tertentu
     */
    public function getUserNews($userID)
    {
        try {
            $user = User::find($userID);

            if (!$user) {
                return response()->json([
                    'success' => false,
                    'message' => 'User not found'
                ], 404);
            }

            $news = News::with(['user', 'comments'])
                       ->withCount('comments')
                       ->where('userID', $userID)
                       ->orderBy('postDate', 'desc')
                       ->get();

            return response()->json([
                'success' => true,
                'data' => $news
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to fetch user news: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * SEARCH NEWS (API) - Untuk pencarian berita
     */
    public function search(Request $request)
    {
        try {
            $validator = Validator::make($request->all(), [
                'keyword' => 'required|string|min:2'
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Validation failed',
                    'errors' => $validator->errors()
                ], 400);
            }

            $keyword = $request->keyword;

            $news = News::with(['user', 'comments'])
                       ->withCount('comments')
                       ->where('title', 'like', "%{$keyword}%")
                       ->orWhere('konten', 'like', "%{$keyword}%")
                       ->orWhereHas('user', function($query) use ($keyword) {
                           $query->where('userName', 'like', "%{$keyword}%");
                       })
                       ->orderBy('postDate', 'desc')
                       ->get();

            return response()->json([
                'success' => true,
                'data' => $news,
                'count' => $news->count()
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to search news: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * GET NEWS BY CATEGORY (API) - Jika ada fitur kategori
     */
    public function getByCategory(Request $request, $category)
    {
        try {
            // Ini contoh jika nanti ada field category di tabel news
            $news = News::with(['user', 'comments'])
                       ->withCount('comments')
                       ->where('category', $category) // Sesuaikan dengan field yang ada
                       ->orderBy('postDate', 'desc')
                       ->get();

            return response()->json([
                'success' => true,
                'data' => $news,
                'count' => $news->count()
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to fetch category news: ' . $e->getMessage()
            ], 500);
        }
    }

    // UNLIKE METHOD
public function unlike($id)
{
    try {
        $news = News::find($id);

        if (!$news) {
            return response()->json([
                'success' => false,
                'message' => 'News not found'
            ], 404);
        }

        // Decrement likes
        $news->decrement('likes');

        return response()->json([
            'success' => true,
            'message' => 'News unliked successfully',
            'data' => [
                'likes' => $news->likes
            ]
        ]);

    } catch (\Exception $e) {
        return response()->json([
            'success' => false,
            'message' => 'Failed to unlike news: ' . $e->getMessage()
        ], 500);
    }
}

// ADD COMMENT METHOD
public function addComment(Request $request, $id)
{
    try {
        $validator = Validator::make($request->all(), [
            'content' => 'required|string|max:1000'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $validator->errors()
            ], 400);
        }

        $comment = Comment::create([
            'newsID' => $id,
            'userID' => 1, // Default admin userID
            'content' => $request->content,
            'date' => now(),
            'status' => 'active'
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Comment added successfully',
            'data' => $comment
        ]);

    } catch (\Exception $e) {
        return response()->json([
            'success' => false,
            'message' => 'Failed to add comment: ' . $e->getMessage()
        ], 500);
    }
}

// User Show View
public function userShowView($id)
{
    $news = News::with(['user', 'comments' => function($query) {
        $query->where('status', 'active')->with('user')->orderBy('date', 'desc');
    }])
    ->withCount(['comments as active_comments_count' => function($query) {
        $query->where('status', 'active');
    }])
    ->findOrFail($id);
    
    return view('user.readMore', compact('news'));
}

// ==================== USER INTERACTION METHODS ====================

// User Like - SIMPLE INCREMENT
public function userLike($id)
{
    try {
        $news = News::findOrFail($id);
        $news->increment('likes');
        
        return response()->json([
            'success' => true,
            'message' => 'News liked successfully',
            'likes' => $news->likes
        ]);
    } catch (\Exception $e) {
        return response()->json([
            'success' => false,
            'message' => $e->getMessage()
        ], 500);
    }
}

// User Unlike - SIMPLE DECREMENT
public function userUnlike($id)
{
    try {
        $news = News::findOrFail($id);
        if ($news->likes > 0) {
            $news->decrement('likes');
        }
        
        return response()->json([
            'success' => true,
            'message' => 'News unliked successfully',
            'likes' => $news->likes
        ]);
    } catch (\Exception $e) {
        return response()->json([
            'success' => false,
            'message' => $e->getMessage()
        ], 500);
    }
}

// User Share - SIMPLE INCREMENT
public function userShare($id)
{
    try {
        $news = News::findOrFail($id);
        $news->increment('share');
        
        return response()->json([
            'success' => true,
            'message' => 'News shared successfully',
            'shares' => $news->share
        ]);
    } catch (\Exception $e) {
        return response()->json([
            'success' => false,
            'message' => $e->getMessage()
        ], 500);
    }
}

// User Comment - MENGGUNAKAN AUTH USER ID
public function userComment(Request $request, $id)
{
    try {
        $validator = Validator::make($request->all(), [
            'content' => 'required|string|max:1000'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation error',
                'errors' => $validator->errors()
            ], 400);
        }

        // Cek apakah user sudah login
        if (!Auth::check()) {
            return response()->json([
                'success' => false,
                'message' => 'Silakan login terlebih dahulu untuk memberikan komentar'
            ], 401);
        }
        
        $userID = Auth::id();

        $comment = Comment::create([
            'newsID' => $id,
            'userID' => $userID,
            'content' => $request->content,
            'date' => now(),
            'status' => 'active'
        ]);

        $comment->load('user');

        return response()->json([
            'success' => true,
            'message' => 'Comment added successfully',
            'data' => $comment
        ]);
    } catch (\Exception $e) {
        return response()->json([
            'success' => false,
            'message' => $e->getMessage()
        ], 500);
    }
}


    
    
}