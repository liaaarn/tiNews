<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class UserController extends Controller
{
    public function profileView()
    {
        $user = Auth::user(); // ambil user yang login
        return view('user.account', compact('user'));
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

}
