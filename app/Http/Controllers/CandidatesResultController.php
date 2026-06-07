<?php

namespace App\Http\Controllers;

use App\Models\CandidatesResult;
use App\Models\Posts;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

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
            "CandidateNationalId" => ["required"],
            "FirstName" => ["required"],
            "LastName" => ["required"],
            "DateOfBirth" => ["required"],
            "PhoneNumber" => ["required", "max:13"],
            "ExamDate" => ["required"],
            "Marks" => ["required"],
            "Gender" => ["required"],
            "postId" => ["required", "integer", "exists:posts,postId"],
        ]);

        try {
            CandidatesResult::create($data);
        } catch (\Exception $e) {
            Log::error('Failed to create candidate: ' . $e->getMessage());
            return redirect()->route("candidates")->withErrors(['error' => 'Failed to add candidate. Please try again.']);
        }

        return redirect()->route("candidates")->with('success', 'Candidate was added successfully.');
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
            'id' => ['required', 'integer'],
        ]);

        $data = $request->validate([
            "CandidateNationalId" => ["required"],
            "FirstName" => ["required"],
            "LastName" => ["required"],
            "DateOfBirth" => ["required"],
            "PhoneNumber" => ["required", "max:13"],
            "ExamDate" => ["required"],
            "Marks" => ["required"],
            "Gender" => ["required"],
            "postId" => ["required", "integer", "exists:posts,postId"],
        ]);

        $candidate = CandidatesResult::find($request->id);

        if (!$candidate) {
            return redirect()->route("candidates")->withErrors(['error' => 'Candidate not found.']);
        }

        try {
            $candidate->update($data);
        } catch (\Exception $e) {
            Log::error('Failed to update candidate: ' . $e->getMessage());
            return redirect()->route("candidates")->withErrors(['error' => 'Failed to update candidate. Please try again.']);
        }

        return redirect()->route("candidates")->with('success', 'Candidate was updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function delete(Request $request)
    {
        $request->validate([
            'candidateId' => ['required', 'integer'],
        ]);

        $candidate = CandidatesResult::find($request->candidateId);

        if (!$candidate) {
            return redirect()->route("candidates")->withErrors(['error' => 'Candidate not found.']);
        }

        try {
            $candidate->delete();
        } catch (\Exception $e) {
            Log::error('Failed to delete candidate: ' . $e->getMessage());
            return redirect()->route("candidates")->withErrors(['error' => 'Failed to delete candidate. Please try again.']);
        }

        return redirect()->route("candidates")->with('success', 'Candidate was deleted successfully.');
    }
}
