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
        'share'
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

    public function comments()
    {
        return $this->hasMany(Comment::class, 'newsID', 'newsID')
                    ->where('status', 'active');
    }
    
}