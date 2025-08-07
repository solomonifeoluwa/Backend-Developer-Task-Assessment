<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreJobRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'title' => 'required|string',
            'company_name' => 'required|string',
            'location' => 'required|string',
            'employment_type' => 'required|string',
            'salary_range' => 'required|string',
            'submission_deadline' => 'required|date',
            'sector' => 'required|string',
            'description' => 'nullable|string',
        ];
    }
}
