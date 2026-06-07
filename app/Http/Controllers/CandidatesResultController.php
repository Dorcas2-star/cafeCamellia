<?php

namespace App\Http\Controllers;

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
        //
        $posts =Posts::all();
        $candidates = CandidatesResult::with('post')->get();
        return view("candidates.index",compact(['candidates','posts']));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(Request $request)
    {
        $data = $request->validate([
            "CandidateNationalId" => ["required", "integer"],
            "FirstName" => ["required", "string", "max:255"],
            "LastName" => ["required", "string", "max:255"],
            "DateOfBirth" => ["required", "date"],
            "PhoneNumber" => ["required", "string", "max:13"],
            "ExamDate" => ["required", "date"],
            "Marks" => ["required", "integer", "min:0", "max:100"],
            "Gender" => ["required", "string", "in:Male,Female"],
            "postId" => ["required", "integer", "exists:posts,postId"],
        ]);
        CandidatesResult::create($data);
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
     * Show the form for editing the specified resource.
     */
 
    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request)
    {
        $request->validate([
            "id" => ["required", "integer", "exists:candidates_results,id"],
        ]);

        $data = $request->validate([
            "CandidateNationalId" => ["required", "integer"],
            "FirstName" => ["required", "string", "max:255"],
            "LastName" => ["required", "string", "max:255"],
            "DateOfBirth" => ["required", "date"],
            "PhoneNumber" => ["required", "string", "max:13"],
            "ExamDate" => ["required", "date"],
            "Marks" => ["required", "integer", "min:0", "max:100"],
            "Gender" => ["required", "string", "in:Male,Female"],
            "postId" => ["required", "integer", "exists:posts,postId"],
        ]);

        $candidate = CandidatesResult::findOrFail($request->id);
        $candidate->update($data);
        return redirect()->route("candidates");
    }

    /**
     * Remove the specified resource from storage.
     */
    public function delete(Request $request)
    {
        $request->validate([
            "candidateId" => ["required", "integer", "exists:candidates_results,id"],
        ]);

        $candidate = CandidatesResult::findOrFail($request->candidateId);
        $candidate->delete();
        return redirect()->route("candidates");
    }
}
