<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PostController extends Controller
{
    use AuthorizesRequests;
    
    public function index()
    {
        $posts = Post::all();
        return view("posts.index", compact("posts"));
    }

    
    public function create()
    {
        return view("posts.create");
    }

    
    public function store(Request $request)
    {
        $data = $request->validate([
            "title" => 'required',
            "content" => 'required'
        ]);
        Auth::user()->posts()->create($data);

        return redirect("/posts");
    }

    
    public function edit(Post $post)
    {
        $this->authorize('update', $post);
        return view('posts.edit', compact('post'));
    }

    
    public function update(Request $request, Post $post)
    {
        $this->authorize('update', $post);

        $post->update($request->all());
        return redirect('/posts');
    }

    
    public function destroy(Post $post)
    {
        $this->authorize('delete', $post);

        $post->delete();
        return redirect('/posts');
    }
}
