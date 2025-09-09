<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Post;
use Illuminate\Support\Facades\Auth;
use App\Models\Category;

class CreatorController extends Controller
{
    // Creator Dashboard
    public function dashboard()
    {
        $posts = Post::where('user_id', Auth::id())->get();
        return view('creator.dashboard', compact('posts'));
    }

    // Create Post
    public function create()
    {
        $categories = Category::all();
        return view('creator.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'body' => 'required|string',
            'category_id' => 'required|exists:categories,id'
        ]);

        Post::create([
            'title' => $request->title,
            'body' => $request->body,
            'category_id' => $request->category_id,
            'user_id' => Auth::id(),
        ]);

        return redirect()->route('creator.dashboard')->with('success', 'Post created successfully');
    }

    public function edit($id)
    {
        $post = Post::findOrFail($id);
        $categories = Category::all();
        return view('creator.edit', compact('post', 'categories'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'body' => 'required|string',
            'category_id' => 'required|exists:categories,id'
        ]);

        $post = Post::findOrFail($id);
        $post->update($request->only('title', 'body', 'category_id'));

        return redirect()->route('creator.dashboard')->with('success', 'Post updated successfully');
    }

    public function destroy($id)
    {
        Post::findOrFail($id)->delete();
        return back()->with('success', 'Post deleted successfully');
    }
}
