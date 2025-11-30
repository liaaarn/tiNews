<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class News extends Model
{
    use HasFactory;

    protected $table = 'news';
    protected $primaryKey = 'newsID';
    public $timestamps = false;

    protected $fillable = [
        'userID',
        'title',
        'konten',
        'image',
        'postDate',
        'likes',
        'share',
        'status'
    ];

    protected $casts = [
        'editableContent' => 'boolean',
        'postDate' => 'datetime'
    ];

    // public function user()
    // {
    //     return $this->belongsTo(User::class, 'userID', 'userID');
    // }

    // public function comments()
    // {
    //     return $this->hasMany(Comment::class, 'newsID', 'newsID');
    // }

    public function user()
    {
        return $this->belongsTo(User::class, 'userID', 'userID');
    }

    /**
     * Helper method untuk cek apakah news dibuat oleh admin
     * Sekarang cek langsung dari role user
     */
    public function isFromAdmin()
    {
        return $this->user && $this->user->role === 'admin';
    }

    /**
     * Helper method untuk mendapatkan adminID dari userID
     * Returns userID jika role admin, null jika bukan
     */
    public function getAdminID()
    {
        if ($this->isFromAdmin()) {
            return $this->userID;
        }
        return null;
    }

    /**
     * Helper method untuk mendapatkan author info (user atau admin)
     * Sekarang semua user ada di tabel Users dengan kolom role
     */
    public function getAuthorInfo()
    {
        if ($this->user) {
            $isAdmin = $this->user->role === 'admin';
            return $isAdmin 
                ? 'Admin: ' . $this->user->userName . ' (#' . $this->user->userID . ')'
                : $this->user->userName;
        }
        return 'User #' . $this->userID;
    }

    public function comments()
    {
        return $this->hasMany(Comment::class, 'newsID', 'newsID')
                    ->where('status', 'active');
    }
    
}