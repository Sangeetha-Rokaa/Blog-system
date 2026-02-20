<?php

namespace App\Http\Controllers;

use App\Models\Blog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;

class BlogController extends Controller
{
    public function store(Request $request)
    {
        if (!Session::has('user_id')) {
            return redirect()->route('login');
        }

        $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $imagePath = null;
        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('uploads'), $filename);
            $imagePath = '/uploads/' . $filename;
        }

        Blog::create([
            'user_id' => Session::get('user_id'),
            'title' => $request->title,
            'content' => $request->content,
            'image' => $imagePath,
        ]);

        return redirect()->route('user.dashboard')->with('success', 'Blog published successfully!');
    }

    public function show($id)
    {
        $blog = Blog::with('user')->findOrFail($id);
        return view('blog-detail', compact('blog'));
    }
}
