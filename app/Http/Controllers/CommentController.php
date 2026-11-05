<?php

namespace App\Http\Controllers;

use App\Mail\SubscriberMail;
use App\Models\Blog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;

class CommentController extends Controller
{
    //
    public function store(Blog $blog)
    {
        request()->validate([
            'body'=>'required|min:5',
        ]);
      
      $comment=$blog->comments()->create([
        'body'=>request('body'),
        'user_id'=>Auth::id(),
      ]);
      //mail
      $subscribers=$blog->subscribers->filter(fn ($subscriber)=>Auth::id() != $subscriber->id);
      $subscribers->each(function ($subscriber) use ($blog,$comment){
        Mail::to($subscriber->email)->queue(new SubscriberMail($blog,$comment));
      });

      return redirect('/blogs/'.$blog->slug);
    }
}