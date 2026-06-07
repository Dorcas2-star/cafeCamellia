<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CandidateRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'CandidateNationalId' => ['required'],
            'FirstName' => ['required'],
            'LastName' => ['required'],
            'DateOfBirth' => ['required'],
            'PhoneNumber' => ['required', 'max:13'],
            'ExamDate' => ['required'],
            'Marks' => ['required'],
            'Gender' => ['required'],
            'postId' => ['required'],
        ];
    }
}
