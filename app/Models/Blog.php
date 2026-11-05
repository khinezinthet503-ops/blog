<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;

class Blog extends Model
{   use HasFactory;
    // protected $guarded = ['id'];
    // protected $fillable = ['title','intro','body'];

    protected $with=['author','category'];
    public function scopeFilter($query,$filter)
    
    {
        $query->when($filter['search'] ?? false,function($query,$search){
        $query->where(function($query)use($search) {
            $query->where('title','LIKE','%'.$search.'%')
                    ->orWhere('body','LIKE','%'.$search.'%');
                   
            });
        });
        $query->when($filter['category'] ?? false,function($query,$slug){
            $query->whereHas('category',function ($query) use($slug) {
               $query ->where('slug',$slug);
                
            });
        });
         $query->when($filter['username'] ?? false,function($query,$usernmae){
            $query->whereHas('author',function ($query) use($usernmae) {
               $query ->where('username',$usernmae);
                
            });
        });
        
    }
    
    public function category()
    {
        return $this->belongsTo(Category::class);

    }
    public function author()
    {
        return $this->belongsTo(User::class,'user_id');
    }
    public function comments()
    {
        return $this->hasMany(Comment::class);
    }
    public function subscribers()
    {
        return $this->belongsToMany(User::class);
    }
    public function unSubscribed()
    {
        $this->subscribers()->detach(Auth::id());
    }
    public function subscribed()
    {
        $this->subscribers()->attach(Auth::id());
    }
}