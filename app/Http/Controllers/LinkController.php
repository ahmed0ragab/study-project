<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\Request;

class LinkController extends Controller
{
     public function showPost(Post $post)
    {
        return view('post.show', compact('post'));
      
    }
}
