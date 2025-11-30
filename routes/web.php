<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\NewsController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\SearchController;

// Public routes
Route::get('/', function () {
    return view('index');
});

Route::get('/news', [NewsController::class, 'indexView'])->name('news.index');
Route::post('/news', [NewsController::class, 'store'])->name('news.store');

Route::get('/news/{id}', [NewsController::class, 'showView'])->name('news.show');

Route::get('/readMore', function () {
    return view('readMore');
});

Route::get('/search', [SearchController::class, 'search'])->name('search');

Route::get('/contactUs', function () {
    return view('contactUs');
});

// User routes
Route::get('user/login', function () {
    return view('user.login');
});

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.process');

// Menampilkan halaman create account
Route::get('/create', [AuthController::class, 'showRegister'])->name('user.register');
Route::post('/create', [AuthController::class, 'userRegister'])->name('user.register.process');


// ROUTE USER NEWS - DIUBAH MENGGUNAKAN CONTROLLER
Route::middleware('auth')->group(function () {
    Route::get('/user/news', [NewsController::class, 'indexView'])->name('user.news');
    Route::get('/user/news', [UserController::class, 'news'])->name('user.news.index');
});


Route::get('/user/account', [UserController::class, 'profileView'])->name('user.account');

Route::get('/user/news/{id}', [NewsController::class, 'userShowView'])->name('user.news.show');

Route::get('/user/readMore', function () {
    return view('user.readMore');
});

Route::get('/user/editProfile', [UserController::class, 'editProfileView'])->name('user.editProfile');

Route::get('/user/createNews', [NewsController::class, 'createView'])->name('user.createNews');

// Admin routes
Route::get('/admin/login', function () {
    return view('admin.login');
});

// ROUTE ADMIN NEWS - DIUBAH MENGGUNAKAN CONTROLLER
Route::get('/admin/news', [AdminController::class, 'adminNewsView'])->name('admin.news.index');

// Route::get('/admin/search', function () {
//     return view('admin.search');
// });

Route::get('/admin/search', [SearchController::class, 'adminSearch'])->name('admin.search');

// User Search  
Route::get('/user/search', [SearchController::class, 'userSearch'])->name('user.search');

Route::get('/admin/news/{id}', function ($id) {
    return view('admin.readMore', compact('id'));
});

Route::get('/admin/readMore', function () {
    return view('admin.readMore');
});

Route::get('/admin/account', function () {
    return view('admin.account');
});

Route::get('/admin/editProfile', function () {
    return view('admin.editProfile');
});

Route::get('/admin/createNews', function () {
    return view('admin.createNews');
});

Route::get('/debug/news', function() {
    $news = \App\Models\News::with('user')->orderBy('postDate', 'desc')->get();
    return response()->json([
        'total' => $news->count(),
        'data' => $news->map(function($item) {
            return [
                'id' => $item->newsID,
                'title' => $item->title,
                'image' => $item->image,
                'post_date' => $item->postDate,
                'user' => $item->user->userName ?? 'Unknown'
            ];
        })
    ]);
});

// Admin Management Routes dengan Controller
Route::get('/admin/management/user', [AdminController::class, 'usersView'])->name('admin.management.user');
Route::get('/admin/management/news', [AdminController::class, 'dashboardView'])->name('admin.management.news');
Route::get('/admin/management/comments', [AdminController::class, 'commentsView'])->name('admin.management.comments');

// ROUTE DELETE
Route::delete('/admin/management/user/{id}', [AdminController::class, 'deleteUser'])->name('admin.user.delete');
Route::delete('/admin/management/news/{id}', [AdminController::class, 'deleteNews'])->name('admin.news.delete');
Route::put('/admin/management/news/{id}', [AdminController::class, 'updateNews'])->name('admin.news.update');
Route::delete('/admin/management/comments/{id}', [AdminController::class, 'deleteComment'])->name('admin.comments.delete');
Route::put('/admin/management/comments/{id}/status', [AdminController::class, 'updateCommentStatus'])->name('admin.comments.status');

Route::prefix('admin')->group(function () {
    Route::get('/news/{id}', [NewsController::class, 'adminShowView'])->name('admin.news.show');
    Route::post('/news/{id}/like', [NewsController::class, 'adminLike'])->name('admin.news.like');
    Route::post('/news/{id}/unlike', [NewsController::class, 'unlike'])->name('admin.news.unlike');
    Route::post('/news/{id}/share', [NewsController::class, 'adminShare'])->name('admin.news.share');
    Route::post('/news/{id}/comment', [NewsController::class, 'adminComment'])->name('admin.news.comment');
});

// Route::prefix('user')->group(function () {
//     Route::post('/news/{id}/like', [NewsController::class, 'userLike'])->name('user.news.like');
//     Route::post('/news/{id}/unlike', [NewsController::class, 'userUnlike'])->name('user.news.unlike');
//     Route::post('/news/{id}/share', [NewsController::class, 'userShare'])->name('user.news.share');
//     Route::post('/news/{id}/comment', [NewsController::class, 'userComment'])->name('user.news.comment');
// });

// Route::middleware(['auth:sanctum'])->prefix('user')->group(function () {
//     Route::post('/news/{id}/like', [NewsController::class, 'userLike']);
//     Route::post('/news/{id}/unlike', [NewsController::class, 'userUnlike']);
//     Route::post('/news/{id}/share', [NewsController::class, 'userShare']);
//     Route::post('/news/{id}/comment', [NewsController::class, 'userComment']);
// });

// User News Interaction Routes (TANPA MIDDLEWARE DULU)
Route::post('/user/news/{id}/like', [NewsController::class, 'userLike'])->name('user.news.like');
Route::post('/user/news/{id}/unlike', [NewsController::class, 'userUnlike'])->name('user.news.unlike');
Route::post('/user/news/{id}/share', [NewsController::class, 'userShare'])->name('user.news.share');
Route::post('/user/news/{id}/comment', [NewsController::class, 'userComment'])->name('user.news.comment');