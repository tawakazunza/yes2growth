<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Post;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class PostController extends Controller
{
    // Show the form
    public function create()
    {
        return view('admin.posts.create');
    }

    // Save the form data to the database
    public function store(Request $request)
    {
        // 1. Validate the form data
        $validated = $request->validate([
            'title' => 'required|max:255',
            'excerpt' => 'nullable',
            'body' => 'required',
        ]);

        // 2. Automatically generate a slug from the title (e.g. "My Post" -> "my-post")
        $validated['slug'] = Str::slug($validated['title']);
        
        // 3. Check if the "publish" checkbox was checked
        $validated['is_published'] = $request->has('is_published');

        // 4. Save to the database
        Post::create($validated);

        // 5. Redirect back to the dashboard with a success message
        return redirect()->route('dashboard')->with('status', 'Blog post created successfully!');
    }
}