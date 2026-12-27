<?php

namespace App\Http\Requests\Admin\Facility;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class UpdateFacilityRequest extends FormRequest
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
        $facility = $this->route('facility');

        return array_replace((new StoreFacilityRequest)->rules(), [
            'slug' => ['required', 'string', 'max:255', 'alpha_dash', Rule::unique('facilities', 'slug')->ignore($facility?->id)],
            'remove_image' => ['nullable', 'boolean'],
        ]);
    }

    public function messages(): array
    {
        return (new StoreFacilityRequest)->messages();
    }
}
