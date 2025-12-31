<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;

class StoreCertificateRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        // Assuming you have a role system in place
        return Auth::check() && Auth::user()->hasRole('instructor');
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array|string>
     */
    public function rules(): array
    {
        return [
            'students' => 'required|array',
            'students.*' => 'exists:users,id',
            'course_id' => 'required|exists:courses,id',
            'certificate_id' => 'required|exists:certificates,id',
        ];
    }
}
