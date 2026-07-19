<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class post extends Controller
{
    function post_index(){

        $id = 9;

        $posts = DB::table('posts')
            ->where('id', $id)
            ->delete();

        dd($posts);
    }
}
