<?php

namespace App\Http\Controllers;

use App\Models\Post;
use App\Models\User;
use Illuminate\Http\Request;

class CreatePost extends Controller
{
    public function post_list(Post $posts)
    {
        $posts = Post::latest()->get();
        $username = [];
        foreach ($posts as $post) {
            $user = User::find($post->user_id);
            $username[$post->id] = $user->name;
        }
        return view('postlist', ['posts' => $posts, 'username' => $username]);
        // return dd($posts);
    }
    public function delete_post(Post $deletePostData)
    {
        if (!auth()->check()) {
            abort(403, 'Unauthorized action.');
        }
        // Check if they are logged out OR if they don't own the post
        if (auth()->user()->id !== $deletePostData->user_id) {
            abort(403, 'Unauthorized action.');
        }

        $deletePostData->delete();

        return redirect('/');
    }
    public function update_post(Request $request, Post $updatePostData)
    {
        if (!auth()->check()) {
            abort(403, 'Unauthorized action.');
        }
        // Check if they are logged out OR if they don't own the post
        if (auth()->user()->id !== $updatePostData->user_id) {
            abort(403, 'Unauthorized action.');
        }

        $incomingData = $request->validate([
            'title' => 'required|min:3|max:100',
            'content' => 'required|min:3|max:1000',
        ]); 

        $incomingData['title'] = strip_tags($incomingData['title']);
        $incomingData['content'] = strip_tags($incomingData['content']);

        $updatePostData->update($incomingData);

        return redirect('/');
    }

public function edit_post(Post $postData)
{
    if (!auth()->check()) {
        abort(403, 'Unauthorized action.');
    }
    // Check if they are logged out OR if they don't own the post
    if (auth()->user()->id !== $postData->user_id) {
        abort(403, 'Unauthorized action.');
    }

    return view('edit-post', ['post' => $postData]);
}

    public function create_post(Request $request)
    {
        $incomingData = $request->validate([
            'title' => 'required|min:3|max:100',
            'content' => 'required|min:3|max:1000',
        ]); 

        $incomingData['title'] = strip_tags($incomingData['title']);
        $incomingData['content'] = strip_tags($incomingData['content']);
        $incomingData['user_id'] = auth()->id();

        Post::create($incomingData);
        return redirect('/');
    }
}