<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Post;

class ExploreController extends Controller
{
    public function index()
    {
        // Ambil semua postingan user lain untuk explore
        $posts = Post::latest()->get();
        return view('explore', compact('posts'));
    }
}
