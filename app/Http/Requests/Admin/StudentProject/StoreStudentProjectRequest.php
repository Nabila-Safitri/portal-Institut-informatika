<?php

namespace App\Http\Requests\Admin\StudentProject;

use App\Models\StudentProject;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class StoreStudentProjectRequest extends FormRequest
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
        return [
            'title' => ['required', 'string', 'max:255'],
            'slug' => ['required', 'string', 'max:255', 'alpha_dash', 'unique:student_projects,slug'],
            'student_name' => ['required', 'string', 'max:255'],
            'student_year' => ['nullable', 'string', 'max:20'],
            'study_program_id' => ['nullable', 'exists:study_programs,id'],
            'summary' => ['nullable', 'string', 'max:1000'],
            'description' => ['required', 'string'],
            'thumbnail' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'demo_url' => ['nullable', 'url', 'max:500', 'regex:/^https?:\/\//i'],
            'repo_url' => ['nullable', 'url', 'max:500', 'regex:/^https?:\/\//i'],
            'tags' => ['nullable', 'array'],
            'tags.*' => ['integer', 'exists:tags,id'],
            'is_featured' => ['nullable', 'boolean'],
            'status' => ['required', 'string', Rule::in([StudentProject::STATUS_DRAFT, StudentProject::STATUS_PUBLISHED])],
            'published_at' => ['nullable', 'date'],
        ];
    }

    public function messages(): array
    {
        return [
            'title.required' => 'Judul proyek wajib diisi.',
            'slug.required' => 'Slug wajib diisi.',
            'slug.unique' => 'Slug proyek sudah digunakan.',
            'slug.alpha_dash' => 'Slug hanya boleh berisi huruf, angka, tanda minus, dan garis bawah.',
            'student_name.required' => 'Nama mahasiswa atau tim wajib diisi.',
            'description.required' => 'Deskripsi proyek wajib diisi.',
            'thumbnail.image' => 'Thumbnail harus berupa gambar.',
            'thumbnail.mimes' => 'Thumbnail harus berformat jpg, jpeg, png, atau webp.',
            'thumbnail.max' => 'Ukuran thumbnail maksimal 2 MB.',
            'demo_url.url' => 'URL demo harus berupa tautan yang valid.',
            'demo_url.regex' => 'URL demo harus diawali http:// atau https://.',
            'repo_url.url' => 'URL repository harus berupa tautan yang valid.',
            'repo_url.regex' => 'URL repository harus diawali http:// atau https://.',
            'tags.array' => 'Pilihan tag tidak valid.',
            'tags.*.exists' => 'Tag yang dipilih tidak ditemukan.',
            'status.required' => 'Status wajib dipilih.',
            'status.in' => 'Status tidak valid.',
            'published_at.date' => 'Tanggal terbit tidak valid.',
        ];
    }
}
