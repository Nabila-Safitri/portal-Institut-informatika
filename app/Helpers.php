<?php

use Illuminate\Support\Facades\Storage;

if (! function_exists('image_url')) {
    function image_url(?string $value, ?string $placeholder = null): string
    {
        $value = trim((string) $value);

        if ($value === '') {
            return $placeholder ?? asset('images/placeholder.svg');
        }

        if (preg_match('#^https?://#i', $value) === 1) {
            return $value;
        }

        return Storage::url($value);
    }
}
