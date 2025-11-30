<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use App\Models\User;

class UserController extends Controller
{
    public function profileView()
    {
        $user = Auth::user(); // ambil user yang login
        
        // Ambil berita yang diunggah oleh user
        $userNews = $user->news()->orderBy('postDate', 'desc')->get();
        
        return view('user.account', compact('user', 'userNews'));
    }

    public function news()
{
    try {
        $user = Auth::user(); // Ambil data user yang login
        $news = $user->news()->orderBy('postDate', 'desc')->get();

        $newsChunks = $news->chunk(2);


        return view('user.news', compact('user', 'news', 'newsChunks'));
    } catch (\Throwable $e) {
        \Log::error($e); // simpan error ke laravel.log
        abort(500, $e->getMessage());
    }
}

    public function editProfileView()
    {
        $user = Auth::user();
        return view('user.editProfile', compact('user'));
    }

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
                'redirect' => '/user/account'
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal update profile: ' . $e->getMessage()
            ], 500);
        }
    }

}
