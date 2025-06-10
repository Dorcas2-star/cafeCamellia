<?php

namespace App\Http\Controllers;

use App\Models\CandidatesResult;
use App\Models\Posts;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    //
    function index(Request $request)
    {   $posts = Posts::all();
        $result = CandidatesResult::with('post');
        if($request->postId){
           $result = $result->where('postId',$request->postId);
        }
        $result = $result->orderBy('marks','desc')->get();

        return view('report.index', compact(['posts','result']));
    }
}
