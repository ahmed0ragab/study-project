<?php

use App\Http\Controllers\Form\PostController;
use App\Livewire\Counter;
use App\Livewire\Form\CreatePost;
use App\Livewire\Form\UpdatePost;
use App\Livewire\UrlShortener;
use App\Models\Link;
use Illuminate\Support\Facades\Route;







Route::get('/',function(){
    return "welcome home page ";
});

Route::get('/posts', [PostController::class,'index']);
Route::get('/counter', Counter::class);
Route::get('/link', UrlShortener::class);

Route::get('/posts/create',CreatePost::class);
Route::get('/posts/{post}/edit',UpdatePost::class);
Route::get('/post/{post}',[PostController::class,'show']);


Route::get('/{code}', function ($code) {

    $link = Link::where('short_code', $code)->first();

    if (!$link) {
        abort(404);
    }

    return redirect()->to($link->original_url);

});
