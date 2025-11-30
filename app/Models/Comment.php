<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Comment extends Model
{
    use HasFactory;

    protected $table = 'Comments';
    protected $primaryKey = 'commentID';
    public $timestamps = false;

    protected $fillable = [
        'newsID',
        'userID',
        'date',
        'content',
        'status'
    ];

    protected $casts = [
        'date' => 'datetime'
    ];

    public function news()
    {
        return $this->belongsTo(News::class, 'newsID', 'newsID');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'userID', 'userID');
    }
    
}