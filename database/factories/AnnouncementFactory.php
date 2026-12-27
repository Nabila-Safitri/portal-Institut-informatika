<?php

namespace Database\Factories;

use App\Models\Announcement;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Announcement>
 */
class AnnouncementFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $title = fake()->unique()->sentence(5);

        return [
            'author_id' => User::factory(),
            'title' => rtrim($title, '.'),
            'slug' => Str::slug($title),
            'body' => implode("\n\n", fake()->paragraphs(3)),
            'attachment_url' => null,
            'is_pinned' => false,
            'status' => Announcement::STATUS_PUBLISHED,
            'published_at' => now()->subDays(fake()->numberBetween(1, 45)),
        ];
    }

    public function pinned(): static
    {
        return $this->state(fn (array $attributes) => [
            'is_pinned' => true,
        ]);
    }

    public function draft(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => Announcement::STATUS_DRAFT,
            'published_at' => null,
        ]);
    }
}
