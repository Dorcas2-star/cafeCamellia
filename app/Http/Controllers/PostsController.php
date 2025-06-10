<?php

namespace App\Http\Controllers;

use App\Models\Posts;
use Illuminate\Http\Request;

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
        //
        $validateddata = $request->validate([
        'postName' => ['required', 'string','unique:posts,postName'],
    ]);
        $data = $request->postId;
        $query = Posts::find($data);
        $query->update($validateddata);
        return redirect()->back();
    }

    /**
     * Remove the specified resource from storage.
     */
    public function delete(Request $request)
    {
        //
        $data = $request->postId;
        $query = Posts::find($data);
        $query->delete();
        return redirect()->back();
    }
}
