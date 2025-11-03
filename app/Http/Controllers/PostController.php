<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PostController extends Controller
{
	public function index()
	{
		$posts = Post::latest()->paginate(10);
		return view('posts.index', compact('posts'));
	}

	public function create()
	{
		return view('posts.create');
	}

	public function store(Request $request)
	{
		$validated = $request->validate([
			'title' => ['required', 'string', 'max:255'],
			'content' => ['nullable', 'string'],
		]);
		$validated['user_id'] = Auth::id();
		Post::create($validated);
		return redirect()->route('posts.index')->with('status', 'Post created');
	}

	public function show(Post $post)
	{
		return view('posts.show', compact('post'));
	}

	public function edit(Post $post)
	{
		abort_unless(Auth::user()->isAdmin() || $post->user_id === Auth::id(), 403);
		return view('posts.edit', compact('post'));
	}

	public function update(Request $request, Post $post)
	{
		abort_unless(Auth::user()->isAdmin() || $post->user_id === Auth::id(), 403);
		$validated = $request->validate([
			'title' => ['required', 'string', 'max:255'],
			'content' => ['nullable', 'string'],
		]);
		$post->update($validated);
		return redirect()->route('posts.index')->with('status', 'Post updated');
	}

	public function destroy(Post $post)
	{
		abort_unless(Auth::user()->isAdmin() || $post->user_id === Auth::id(), 403);
		$post->delete();
		return redirect()->route('posts.index')->with('status', 'Post deleted');
	}
}


