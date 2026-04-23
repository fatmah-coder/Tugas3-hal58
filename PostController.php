<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\Request;

class PostController extends Controller
{
    public function index()
    {
        $posts = Post::all();
        return view('posts.index', compact('posts'));
    }

    public function create()
    {
        return view('posts.create');
    }

    public function store(Request $request)
    {
        $gambar = $request->file('image')->store('posts', 'public');

        Post::create([
            'title' => $request->title,
            'content' => $request->content,
            'image' => $gambar
        ]);

        return redirect('/posts');
    }

    public function edit($id)
    {
        $post = Post::find($id);
        return view('posts.edit', compact('post'));
    }

    public function update(Request $request, $id)
    {
        /** @var Post $post */
        $post = Post::find($id);

        if (!$post) {
            return redirect('/posts')->with('error', 'Post not found');
        }

        $post->update([
            'title' => $request->title,
            'content' => $request->content
        ]);

        return redirect('/posts');
    }

    public function destroy($id)
    {
        Post::destroy($id);

        return redirect('/posts');
    }
}