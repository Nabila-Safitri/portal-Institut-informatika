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
            if ($key === 'welcome_leader_photo') {
                continue;
            }

            $rules['settings.'.$key] = ['nullable', 'string', 'max:5000'];
        }

        $rules['welcome_leader_photo'] = ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'];

        return $rules;
    }

    public function messages(): array
    {
        return [
            'settings.required' => 'Data pengaturan wajib diisi.',
            'settings.*.string' => 'Nilai pengaturan harus berupa teks.',
            'settings.*.max' => 'Nilai pengaturan terlalu panjang (maksimal 5000 karakter).',
            'welcome_leader_photo.image' => 'Foto rektor harus berupa berkas gambar.',
            'welcome_leader_photo.mimes' => 'Foto rektor harus berformat jpg, jpeg, png, atau webp.',
            'welcome_leader_photo.max' => 'Ukuran foto rektor maksimal 2 MB.',
        ];
    }
}
