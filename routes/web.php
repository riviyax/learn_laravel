<?php

use App\Http\Controllers\CreatePost;
use App\Http\Controllers\MailController;
use App\Http\Controllers\UserControl;
use App\Models\Post;
use Illuminate\Support\Facades\Route;

Route::get('/user/{name}', [UserControl::class, 'index']);

Route::get('/welcome', [UserControl::class, 'home']);

Route::get('/hello', [UserControl::class, 'about']);

Route::get('/', function () {

    $posts = [];
    if (auth()->check()) {
     $posts = auth()->user()->usersPosts()->latest()->get();
    }
    
    // $posts = Post::all();
    return view('welcome', ['posts' => $posts, 'user' => auth()->user()]);
});
// $type = "admin";
// Route::view('/login', 'login', ["type" => $type]);

Route::view('/login', 'auth.login');
Route::view('/register', 'auth.register');

Route::post('/login-attempt', [UserControl::class, 'login']);

Route::post('/register-attempt', [UserControl::class, 'register']);

Route::post('/logout', function () {
    auth()->logout();
    return redirect('/');
});

Route::get('/post', [post::class, 'post_index']);

Route::get('/send-mail', [MailController::class, 'sendTestMail']);

Route::post('/create-post', [CreatePost::class, 'create_post']);

Route::get('/edit-post/{postData}', [CreatePost::class, 'edit_post']);

Route::put('/edit-post/{updatePostData}', [CreatePost::class, 'update_post']);

Route::delete('/delete-post/{deletePostData}', [CreatePost::class, 'delete_post']);

Route::get('/postlist', [CreatePost::class, 'post_list']);

// Route::get('/', function () {
//     return view('home');
// });

// Route::get('/about', function () {
//     return view('about');
// });

// Route::get('/name', function () {
//     return view('name');
// });

// Route::get('/name/{name}', function ($name) {
//     return view('name', ['name' => $name]);    
// });

// Route::get('/contact', function () {
//     return "This is contact page";
// });

// Route::view('/welcome', 'welcome');
