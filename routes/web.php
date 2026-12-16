<?php

use App\Http\Controllers\AdminBlogController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BlogController;
use App\Http\Controllers\CommentController;
use Illuminate\Support\Facades\Route;



Route::get('/', [BlogController::class,'index']);
// if wildcard and variable name are same,Blog::findOrFail($slug) will work.
Route::get('/blogs/{blog:slug}', [BlogController::class,'show']);//=>wildcard contraint
Route::get('/register',[AuthController::class,'create'])->middleware('guest');
Route::post('/register',[AuthController::class,'store'])->middleware('guest');

Route::get('/logout', [AuthController::class, 'logout'])->middleware('auth');
Route::post('/logout',[AuthController::class, 'logout'])->middleware('auth');

Route::get('login',[AuthController::class, 'login'])->middleware('guest');
Route::post('login',[AuthController::class, 'post_login'])->middleware('guest');

Route::post('/blogs/{blog:slug}/comments',[CommentController::class,'store']);

Route::post('/blogs/{blog:slug}/subscription',[BlogController::class,'subscriptionHandler']);

Route::middleware('can:admin')->group(function()
{
Route::get('/admin/blogs  ',[AdminBlogController::class,'index']);
Route::get('/admin/blogs/create',[AdminBlogController::class, 'create']);
Route::post('/admin/blogs/create',[AdminBlogController::class, 'store']);
Route::delete('/admin/blogs/{blog}/delete',[AdminBlogController::class, 'destory']);
Route::get('/admin/blogs/{blog}/edit',[AdminBlogController::class,'edit']);
Route::patch('/admin/blogs/{blog}/update',[AdminBlogController::class,'update']);
});