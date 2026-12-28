<?php

namespace Tests\Unit;

use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ImageUrlHelperTest extends TestCase
{
    public function test_http_and_https_urls_are_returned_unchanged(): void
    {
        $this->assertSame(
            'https://cdn.example.test/news/cover.png',
            image_url('https://cdn.example.test/news/cover.png')
        );

        $this->assertSame(
            'http://cdn.example.test/uploads/facility.jpg',
            image_url('http://cdn.example.test/uploads/facility.jpg')
        );

        $this->assertSame(
            'https://cdn.example.test/hero.webp',
            image_url('  https://cdn.example.test/hero.webp  ')
        );
    }

    public function test_relative_path_is_resolved_through_default_disk_url(): void
    {
        config()->set('filesystems.default', 'public');
        config()->set('filesystems.disks.public.url', 'http://localhost:8000/storage');
        Storage::forgetDisk('public');

        $this->assertSame(
            'http://localhost:8000/storage/student-projects/contoh.png',
            image_url('student-projects/contoh.png')
        );
        $this->assertSame(Storage::url('news/cover.png'), image_url('news/cover.png'));
    }

    public function test_relative_path_is_resolved_through_s3_disk_url(): void
    {
        config()->set('filesystems.default', 's3');
        config()->set('filesystems.disks.s3', [
            'driver' => 's3',
            'key' => 'test-key',
            'secret' => 'test-secret',
            'region' => 'ap-southeast-1',
            'bucket' => 'uploads',
            'url' => 'https://cdn.example.test/storage/v1/object/public/uploads',
            'endpoint' => 'https://cdn.example.test/storage/v1/s3',
            'use_path_style_endpoint' => true,
        ]);
        Storage::forgetDisk('s3');

        $this->assertSame(
            'https://cdn.example.test/storage/v1/object/public/uploads/student-projects/contoh.png',
            image_url('student-projects/contoh.png')
        );
    }

    public function test_empty_value_falls_back_to_placeholder(): void
    {
        $this->assertSame(asset('images/placeholder.svg'), image_url(null));
        $this->assertSame(asset('images/placeholder.svg'), image_url(''));
        $this->assertSame(asset('images/placeholder.svg'), image_url('   '));
        $this->assertSame(
            'https://cdn.example.test/custom-placeholder.svg',
            image_url(null, 'https://cdn.example.test/custom-placeholder.svg')
        );
    }
}
