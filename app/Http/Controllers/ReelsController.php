<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\Request;

class ReelsController extends Controller
{
    public function index()
    {
        $reels = Post::all();
        return view('reels.index', compact('reels'));
    }
}
