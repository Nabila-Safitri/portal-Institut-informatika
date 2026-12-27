<?php

namespace App\Http\Requests\Admin\Announcement;

use App\Models\Announcement;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class UpdateAnnouncementRequest extends FormRequest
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
        $announcement = $this->route('announcement');

        return [
            'title' => ['required', 'string', 'max:255'],
            'slug' => ['required', 'string', 'max:255', 'alpha_dash', Rule::unique('announcements', 'slug')->ignore($announcement?->id)],
            'body' => ['required', 'string'],
            'attachment_url' => ['nullable', 'url', 'max:500', 'regex:/^https?:\/\//i'],
            'is_pinned' => ['nullable', 'boolean'],
            'status' => ['required', 'string', Rule::in([Announcement::STATUS_DRAFT, Announcement::STATUS_PUBLISHED])],
            'published_at' => ['nullable', 'date'],
        ];
    }

    public function messages(): array
    {
        return [
            'title.required' => 'Judul pengumuman wajib diisi.',
            'slug.required' => 'Slug wajib diisi.',
            'slug.unique' => 'Slug pengumuman sudah digunakan.',
            'slug.alpha_dash' => 'Slug hanya boleh berisi huruf, angka, tanda minus, dan garis bawah.',
            'body.required' => 'Isi pengumuman wajib diisi.',
            'attachment_url.url' => 'URL lampiran harus berupa tautan yang valid.',
            'attachment_url.regex' => 'URL lampiran harus diawali http:// atau https://.',
            'status.required' => 'Status wajib dipilih.',
            'status.in' => 'Status tidak valid.',
            'published_at.date' => 'Tanggal terbit tidak valid.',
        ];
    }
}
