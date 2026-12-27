<?php

namespace App\Http\Controllers\Admin\Concerns;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

trait HandlesAdminResources
{
    protected function normalizeSlug(?string $value, string $fallback): string
    {
        $slug = Str::slug((string) $value);

        return $slug !== '' ? $slug : Str::slug($fallback);
    }

    protected function storeImage(?UploadedFile $file, string $directory): ?string
    {
        if ($file === null) {
            return null;
        }

        return $file->store($directory);
    }

    protected function deleteImage(?string $path): void
    {
        if (! $path || str_starts_with($path, 'http://') || str_starts_with($path, 'https://')) {
            return;
        }

        $disk = Storage::disk();
        if ($disk->exists($path)) {
            $disk->delete($path);
        }
    }
}
