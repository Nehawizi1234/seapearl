<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Blog;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;

class BlogController extends Controller
{
    public function index()
    {
        $blogs = Blog::orderBy('sort_order')->orderByDesc('id')->get();
        return view('backend.pages.blogs.index', compact('blogs'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'title'          => 'required|string|max:255',
            'featured_image' => 'required|image|mimes:jpg,jpeg,png,webp|max:5120',
        ]);

        $path = $request->file('featured_image')->store('uploads/blogs', 'public');

        Blog::create([
            'title'             => $request->title,
            'slug'              => Str::slug($request->title) . '-' . uniqid(),
            'author'            => $request->author ?? 'Admin',
            'comments_count'    => $request->comments_count ?? 0,
            'short_description' => $request->short_description,
            'content'           => $request->content,
            'content_2'         => $request->content_2,
            'featured_image'    => $path,
            'category'          => $request->category,
            'published_at'      => $request->published_at ?? now(),
            'is_active'         => true,
            'sort_order'        => $request->sort_order ?? 0,
            'quote_text'        => $request->quote_text,
            'quote_author'      => $request->quote_author,
            'quote_designation' => $request->quote_designation,
        ]);

        return back()->with('success', 'Blog added successfully.');
    }

    public function update(Request $request, Blog $blog)
    {
        $data = [
            'title'             => $request->title,
            'author'            => $request->author,
            'comments_count'    => $request->comments_count ?? 0,
            'short_description' => $request->short_description,
            'content'           => $request->content,
            'content_2'         => $request->content_2,
            'category'          => $request->category,
            'published_at'      => $request->published_at,
            'sort_order'        => $request->sort_order ?? 0,
            'is_active'         => $request->has('is_active'),
            'quote_text'        => $request->quote_text,
            'quote_author'      => $request->quote_author,
            'quote_designation' => $request->quote_designation,
        ];

        if ($request->hasFile('featured_image')) {
            $data['featured_image'] = $request->file('featured_image')->store('uploads/blogs', 'public');
        }

        $blog->update($data);

        return back()->with('success', 'Blog updated successfully.');
    }

    public function destroy(Blog $blog)
    {
        $blog->delete();
        return back()->with('success', 'Blog deleted successfully.');
    }
    /**
 * CKEditor image upload endpoint.
 */
public function uploadEditorImage(Request $request)
{
    if (!$request->hasFile('upload')) {
        return response()->json(['error' => ['message' => 'No file uploaded']], 400);
    }

    $file = $request->file('upload');

    $request->validate([
        'upload' => 'image|mimes:jpg,jpeg,png,webp,gif|max:5120',
    ]);

    $path = $file->store('uploads/editor', 'public');

    return response()->json([
        'url' => asset('storage/' . $path),
    ]);
}
}
