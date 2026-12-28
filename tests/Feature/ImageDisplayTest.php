<?php

namespace Tests\Feature;

use App\Models\StudentProject;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ImageDisplayTest extends TestCase
{
    use RefreshDatabase;

    public function test_portfolio_detail_renders_absolute_image_url_for_relative_path(): void
    {
        config()->set('filesystems.default', 'public');
        config()->set('filesystems.disks.public.url', 'http://localhost:8000/storage');
        Storage::forgetDisk('public');

        $project = StudentProject::factory()->create([
            'thumbnail' => 'student-projects/contoh.png',
        ]);

        $this->get(route('portfolio.show', $project))
            ->assertOk()
            ->assertSee('src="http://localhost:8000/storage/student-projects/contoh.png"', false)
            ->assertDontSee('src="student-projects/contoh.png"', false);
    }
}
