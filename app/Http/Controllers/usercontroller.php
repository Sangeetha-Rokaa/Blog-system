<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Blog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;

class UserController extends Controller
{
    public function dashboard()
    {
        if (!Session::has('user_id')) {
            return redirect()->route('login');
        }

        $user = User::find(Session::get('user_id'));
        $blogs = Blog::where('user_id', $user->id)->latest()->get();
        
        return view('user.dashboard', compact('user', 'blogs'));
    }
}