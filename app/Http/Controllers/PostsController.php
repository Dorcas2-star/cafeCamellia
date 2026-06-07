<?php

namespace App\Http\Controllers;

use App\Models\Posts;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class PostsController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $data = Posts::all();
         return view("posts.index",compact("data"));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(Request $request)
{
    $data = $request->validate([
        'postName' => ['required', 'string','unique:posts,postName'],
    ]);

    Posts::create($data);

    return redirect()->back()->with('success', 'Post was created successfully.');
}


    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request)
    {
        $request->validate([
            'postId' => ['required', 'integer'],
        ]);

        $validateddata = $request->validate([
            'postName' => ['required', 'string', 'unique:posts,postName,' . $request->postId . ',postId'],
        ]);

        $post = Posts::find($request->postId);

        if (!$post) {
            return redirect()->back()->withErrors(['postId' => 'Post not found.']);
        }

        try {
            $post->update($validateddata);
        } catch (\Exception $e) {
            Log::error('Failed to update post: ' . $e->getMessage());
            return redirect()->back()->withErrors(['error' => 'Failed to update post. Please try again.']);
        }

        return redirect()->back()->with('success', 'Post was updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function delete(Request $request)
    {
        $request->validate([
            'postId' => ['required', 'integer'],
        ]);

        $post = Posts::find($request->postId);

        if (!$post) {
            return redirect()->back()->withErrors(['postId' => 'Post not found.']);
        }

        try {
            $post->delete();
        } catch (\Exception $e) {
            Log::error('Failed to delete post: ' . $e->getMessage());
            return redirect()->back()->withErrors(['error' => 'Failed to delete post. It may have associated candidates.']);
        }

        return redirect()->back()->with('success', 'Post was deleted successfully.');
    }
}
