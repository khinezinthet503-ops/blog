<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Facades\Auth;

#[Fillable(['name', 'email', 'password','username'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function blogs(){
        return $this->hasMany(Blog::class);
    }
     public function getNameAttribute($value)//accessors
     {
        return ucwords($value);
     }
     public function setPasswordAttribute($value)//mutators
     {
        $this->attributes['password']=bcrypt($value);
     }
     public function subscribedBlogs()
     {
      return  $this->belongsToMany(Blog::class);
     }
     public function isSubscribed($blog)
     {
        return Auth::user()->subscribedBlogs &&
        Auth::user()->subscribedBlogs->contains('id',$blog->id);
    
     }
}