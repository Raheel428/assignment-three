<?php

namespace App\Http\Requests;

use App\Models\Project;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ProjectRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    public function rules(): array
    {
        return [
            'title' => ['required', 'string',
                'max:150'],

            'start_date' => ['required',
                'date_format:Y-m-d'],

            'end_date' => [
                'required',
                'date_format:Y-m-d',
                'after_or_equal:start_date',
            ],

            'short_description' => [
                'required',
                'string',
                'max:255',
            ],

            'phase' => [
                'required',
                'string',
                Rule::in(array_keys(Project::PHASES)),
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'end_date.after_or_equal' => 'End date must be the same as or later than start date.',
        ];
    }
}
