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
        //
      $data = $request->validate([
        "CandidateNationalId"=>["required"],
        "FirstName"=>["required"],
        "LastName" =>["required"],
        "DateOfBirth" =>["required"],
        "PhoneNumber" =>["required","max:13"],
        "ExamDate" => ["required"],
        "Marks" =>["required"],
        "Gender" =>["required"],
        "postId" =>["required"]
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
        //
        $data = $request->validate([
        "CandidateNationalId"=>["required"],
        "FirstName"=>["required"],
        "LastName" =>["required"],
        "DateOfBirth" =>["required"],
        "PhoneNumber" =>["required","max:13"],
        "ExamDate" => ["required"],
        "Marks" =>["required"],
        "Gender" =>["required"],
        "postId" =>["required"]
      ]);
      $id = $request->id;
      $query = CandidatesResult::find($id);
      $query->update($data);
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
