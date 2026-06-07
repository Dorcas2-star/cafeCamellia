<?php

namespace App\Http\Controllers;

use App\Http\Requests\CandidateRequest;
use App\Models\CandidatesResult;
use App\Models\Posts;
use Illuminate\Http\Request;

class CandidatesResultController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $posts = Posts::all();
        $candidates = CandidatesResult::with('post')->get();
        return view("candidates.index", compact(['candidates', 'posts']));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(CandidateRequest $request)
    {
        CandidatesResult::create($request->validated());
        return redirect()->route("candidates");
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
    public function show(CandidatesResult $candidatesResult)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(CandidateRequest $request)
    {
        $id = $request->id;
        $query = CandidatesResult::find($id);
        $query->update($request->validated());
        return redirect()->route("candidates");
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(CandidatesResult $candidatesResult)
    {
        //
    }
}
