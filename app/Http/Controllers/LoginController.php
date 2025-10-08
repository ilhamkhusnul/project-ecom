<?php

namespace App\Http\Controllers;
use App\Models\post; 
use Illuminate\View\View;

class loginController extends Controller
{
    public function index() : view
    {
        return view('login');
    }
    public function dashboard()
    {
        $posts = Post::latest()->paginate(10);

        return view('dashboard', compact('posts'));;
    }
    public function user()
    {
        return view('user');
    }
    public function product()
    {
        return view('product');
    }
}
