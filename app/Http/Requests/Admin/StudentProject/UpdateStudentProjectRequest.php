<?php

namespace App\Http\Requests\Admin\StudentProject;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class UpdateStudentProjectRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $this->merge(['slug' => Str::slug((string) ($this->input('slug') ?: $this->input('title')))]);
    }

    public function rules(): array
    {
        $project = $this->route('student_project');

        return array_replace((new StoreStudentProjectRequest)->rules(), [
            'slug' => ['required', 'string', 'max:255', 'alpha_dash', Rule::unique('student_projects', 'slug')->ignore($project?->id)],
            'remove_thumbnail' => ['nullable', 'boolean'],
        ]);
    }

    public function messages(): array
    {
        return (new StoreStudentProjectRequest)->messages();
    }
}
