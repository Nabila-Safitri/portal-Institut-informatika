<?php

namespace App\Http\Requests\Admin\Setting;

use Illuminate\Foundation\Http\FormRequest;

class UpdateSettingsRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $rules = ['settings' => ['required', 'array']];

        foreach ($this->input('settings', []) as $key => $value) {
            $rules['settings.'.$key] = ['nullable', 'string', 'max:5000'];
        }

        return $rules;
    }

    public function messages(): array
    {
        return [
            'settings.required' => 'Data pengaturan wajib diisi.',
            'settings.*.string' => 'Nilai pengaturan harus berupa teks.',
            'settings.*.max' => 'Nilai pengaturan terlalu panjang (maksimal 5000 karakter).',
        ];
    }
}
