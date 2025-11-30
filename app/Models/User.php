<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $table = 'users'; 
    protected $primaryKey = 'userID';
    public $timestamps = false;

    protected $fillable = [
        'userName',
        'password',
        'email',
        'photoProfile',
        'birthDate',
        'address',
        'role'
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
    'email_verified_at' => 'datetime',
    'password' => 'hashed', 
    'birthDate' => 'date',
];


    public function news()
    {
        return $this->hasMany(News::class, 'userID', 'userID');
    }

    public function comments()
    {
        return $this->hasMany(Comment::class, 'userID', 'userID');
    }
}