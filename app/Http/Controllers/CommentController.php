<?php

namespace App\Http\Controllers;

use App\Models\Comment;
use App\Models\News;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;

class CommentController extends Controller
{
    // Get comments for specific news
    public function index($newsID)
    {
        $comments = Comment::with('user')
                          ->where('newsID', $newsID)
                          ->where('status', 'active')
                          ->orderBy('date', 'desc')
                          ->get();

        return response()->json([
            'success' => true,
            'data' => $comments
        ]);
    }

    // Create new comment - DIPERBAIKI
    public function store(Request $request, $newsID = null)
    {
        // Jika newsID dari parameter route
        $actualNewsID = $newsID ?: $request->newsID;

        $validator = Validator::make($request->all(), [
            'content' => 'required|string|min:5|max:500'
        ], [
            'content.required' => 'Komentar tidak boleh kosong',
            'content.min' => 'Komentar minimal 5 karakter',
            'content.max' => 'Komentar maksimal 500 karakter'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validasi gagal',
                'errors' => $validator->errors()
            ], 400);
        }

        try {
            // Cek apakah berita exists
            $news = News::find($actualNewsID);
            if (!$news) {
                return response()->json([
                    'success' => false,
                    'message' => 'Berita tidak ditemukan'
                ], 404);
            }

            // Cek apakah user login
            if (!Auth::check()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Anda harus login untuk berkomentar'
                ], 401);
            }

            // Create comment
            $comment = Comment::create([
                'newsID' => $actualNewsID,
                'userID' => Auth::id(),
                'content' => $request->content,
                'date' => now(),
                'status' => 'active'
            ]);

            // Load user relationship
            $comment->load('user');

            return response()->json([
                'success' => true,
                'message' => 'Komentar berhasil dikirim',
                'data' => $comment
            ], 201);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal mengirim komentar: ' . $e->getMessage()
            ], 500);
        }
    }

    // Update comment
    public function update(Request $request, $id)
    {
        $comment = Comment::find($id);

        if (!$comment) {
            return response()->json([
                'success' => false,
                'message' => 'Comment not found'
            ], 404);
        }

        $validator = Validator::make($request->all(), [
            'content' => 'required|string|min:5|max:500'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation error',
                'errors' => $validator->errors()
            ], 400);
        }

        $comment->update([
            'content' => $request->content
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Comment updated successfully',
            'data' => $comment->load('user')
        ]);
    }

    // Delete comment (soft delete by changing status)
    public function destroy($id)
    {
        $comment = Comment::find($id);

        if (!$comment) {
            return response()->json([
                'success' => false,
                'message' => 'Comment not found'
            ], 404);
        }

        $comment->update(['status' => 'deleted']);

        return response()->json([
            'success' => true,
            'message' => 'Comment deleted successfully'
        ]);
    }

    // Get user comments
    public function getUserComments($userID)
    {
        $comments = Comment::with('news')
                          ->where('userID', $userID)
                          ->where('status', 'active')
                          ->orderBy('date', 'desc')
                          ->get();

        return response()->json([
            'success' => true,
            'data' => $comments
        ]);
    }
}