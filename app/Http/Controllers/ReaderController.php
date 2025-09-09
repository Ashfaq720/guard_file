<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Post;

class ReaderController extends Controller
{
    // Public posts list
    public function index()
    {
        $posts = Post::latest()->get();
        return view('reader.index', compact('posts'));
    }

    public function show($id)
    {
        $post = Post::findOrFail($id);
        return view('reader.show', compact('post'));
    }
}
