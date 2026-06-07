<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CandidatesResult extends Model
{
    use HasFactory;

    protected $table = 'candidates_results';

    protected $fillable = ['CandidateNationalId', 'FirstName', 'LastName', 'DateOfBirth', 'ExamDate', 'PhoneNumber', 'Marks', 'Gender', 'postId'];

    public function post()
    {
        return $this->belongsTo(Posts::class, 'postId');
    }
}
