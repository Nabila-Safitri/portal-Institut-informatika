<?php

namespace App\Http\Requests\Admin\StudyProgram;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class UpdateStudyProgramRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $this->merge(['slug' => Str::slug((string) ($this->input('slug') ?: $this->input('name')))]);
    }

    public function rules(): array
    {
        $program = $this->route('study_program');

        return array_replace((new StoreStudyProgramRequest)->rules(), [
            'slug' => ['required', 'string', 'max:255', 'alpha_dash', Rule::unique('study_programs', 'slug')->ignore($program?->id)],
            'remove_image' => ['nullable', 'boolean'],
        ]);
    }

    public function messages(): array
    {
        return (new StoreStudyProgramRequest)->messages();
    }
}
