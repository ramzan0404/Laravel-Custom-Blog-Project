<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\Post\CreateRequest;
use App\Http\Requests\Auth\Post\UpdateRequest;
use App\Models\Category;
use App\Models\Gallery;
use App\Models\Post;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;

class PostController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    { 
        $posts = Post::with('category', 'gallery')->get();
        return view('auth.posts.index', ['posts' => $posts]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {   $categories = Category::all();
        return view('auth.posts.create', ['categories' => $categories]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(CreateRequest $request)
    {
        try {
            $gallery = null;
            if ($request->hasFile('file')) {
                $file = $request->file('file');
                $fileName = time() . '_' . $file->getClientOriginalName();
                $imagePath = public_path('images/posts');
                $file->move($imagePath, $fileName);

                $galleryData = [];

                if (Schema::hasColumn('galleries', 'name')) {
                    $galleryData['name'] = $fileName;
                }

                $gallery = Gallery::create($galleryData);
            }

            $postData = [
                'category_id' => $request->input('category'),
                'is_published' => $request->boolean('is_publish'),
                'title' => $request->input('title'),
                'description' => $request->input('description'),
            ];

            if ($gallery) {
                $postData['gallery_id'] = $gallery->id;
            }

            Post::create($postData);
        } catch (\Exception $e) {
            return $e->getMessage();
        }
        $request->session()->flash('alert-success', 'Post created successfully.');
        return to_route('posts.index');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {  
        $post = Post::findOrFail($id);
        $categories = Category::all();
        return view('auth.posts.update', ['post' => $post, 'categories' => $categories]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateRequest $request, string $id)
    {
        $post = Post::findOrFail($id);
        $gallery = $post->gallery;
        $oldImageName = $gallery?->name;

        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $fileName = time() . '_' . $file->getClientOriginalName();
            $imagePath = public_path('images/posts');

            if (! is_dir($imagePath)) {
                mkdir($imagePath, 0755, true);
            }

            $file->move($imagePath, $fileName);

            if ($gallery) {
                $gallery->update(['name' => $fileName]);
            } else {
                $gallery = Gallery::create(['name' => $fileName]);
                $post->gallery_id = $gallery->id;
            }

            if ($oldImageName && $oldImageName !== $fileName) {
                $oldImagePath = public_path('images/posts/' . $oldImageName);

                if (file_exists($oldImagePath)) {
                    unlink($oldImagePath);
                }
            }
        }

        $post->update([
            'title' => $request->string('title')->toString(),
            'category_id' => $request->integer('category_id'),
            'is_published' => $request->boolean('is_published'),
            'description' => $request->string('description')->toString(),
            'gallery_id' => $post->gallery_id,
        ]);

        return to_route('posts.index')->with('alert-success', 'Post updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
{
    $post = Post::findOrFail($id);

    // Store the gallery before deleting the post
    $gallery = $post->gallery;

    // Delete the post first
    $post->delete();

    // Now delete the gallery
    if ($gallery) {

        $imagePath = public_path('images/posts/' . $gallery->name);

        if (file_exists($imagePath)) {
            unlink($imagePath);
        }

        $gallery->delete();
    }

    return redirect()
        ->route('posts.index')
        ->with('alert-success', 'Post deleted successfully.');
    }
}
