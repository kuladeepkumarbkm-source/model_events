<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class User extends Model
{
    use HasFactory;

    // protected $fillable = [
    //     'name',
    //     'email',
    // ];


    // public function post()
    // {
    //     return $this->belongsTo(Post::class);
    // }

     public function posts()
    {
        return $this->hasMany(Post::class);
    }

    protected static function booted()
    {
        static ::deleted(function($user)
        {
            $user->posts()->delete();
        });

        static::created(function($user)
        {

        });

        static::updated(function($user)
        {

        });
    }
}
