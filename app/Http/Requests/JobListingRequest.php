<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class JobListingRequest extends FormRequest
{
    public function authorize(): bool
    {
        return backpack_auth()->check();
    }

    public function rules(): array
    {
        return [
            'title' => 'required|string|max:255',
            'description' => 'required|string|max:10000',
            'requirements' => 'nullable|string|max:10000',
            'location' => 'nullable|string|max:255',
            'employment_type' => 'nullable|string|max:255',
            'salary' => 'nullable|string|max:255',
            'application_deadline' => 'nullable|date_format:Y-m-d',
        ];
    }
}
