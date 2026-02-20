<?php

namespace App\Http\Controllers;
use App\Models\User;
use App\Models\Blog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Session;

class AdminController extends Controller
{
    public function showLogin()
    {
        return view('admin.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        $user = User::where('email', $request->email)->first();

        \Log::info('Admin login attempt', [
            'email' => $request->email,
            'user_found' => $user ? true : false,
            'is_admin' => $user ? $user->is_admin : null,
            'password_match' => $user ? Hash::check($request->password, $user->password) : false,
        ]);

        if ($user && $user->is_admin && Hash::check($request->password, $user->password)) {
            Session::put('admin_id', $user->id);
            Session::put('admin_name', $user->name);
            return redirect()->route('admin.dashboard');
        }

        return back()->withErrors(['email' => 'Invalid admin credentials']);
    }

    public function dashboard()
    {
        if (!Session::has('admin_id')) {
            return redirect()->route('admin.login');
        }

        $blogs = Blog::with('user')->latest()->get();
        $users = User::where('is_admin', false)->latest()->get();
        $recentUsers = User::where('is_admin', false)->latest()->take(5)->get();
        
        return view('admin.dashboard', compact('blogs', 'users', 'recentUsers'));
    }

    public function deleteBlog($id)
    {
        if (!Session::has('admin_id')) {
            return response()->json(['error' => 'Unauthorized'], 401);
        }

        $blog = Blog::find($id);
        if ($blog) {
            $blog->delete();
            return response()->json(['success' => true]);
        }

        return response()->json(['error' => 'Blog not found'], 404);
    }

    public function updateBlog(Request $request, $id)
    {
        if (!Session::has('admin_id')) {
            return response()->json(['error' => 'Unauthorized'], 401);
        }

        $blog = Blog::find($id);
        if ($blog) {
            $blog->update([
                'title' => $request->title,
                'content' => $request->content,
            ]);
            return response()->json(['success' => true, 'blog' => $blog]);
        }

        return response()->json(['error' => 'Blog not found'], 404);
    }

    public function logout()
    {
        Session::forget('admin_id');
        Session::forget('admin_name');
        return redirect()->route('home');
    }
}
