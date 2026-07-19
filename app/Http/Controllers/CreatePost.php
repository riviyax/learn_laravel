<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\Request;

class CreatePost extends Controller
{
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
