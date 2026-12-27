<?php

namespace Database\Factories;

use App\Models\StudentProject;
use App\Models\StudyProgram;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<StudentProject>
 */
class StudentProjectFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $title = fake()->unique()->sentence(5);

        return [
            'study_program_id' => StudyProgram::factory(),
            'created_by' => User::factory(),
            'title' => rtrim($title, '.'),
            'slug' => Str::slug($title),
            'student_name' => fake()->name(),
            'student_year' => (string) fake()->numberBetween(2022, 2026),
            'summary' => fake()->paragraph(2),
            'description' => implode("\n\n", fake()->paragraphs(4)),
            'thumbnail' => null,
            'demo_url' => fake()->optional(0.7)->url(),
            'repo_url' => fake()->optional(0.7)->url(),
            'is_featured' => false,
            'status' => StudentProject::STATUS_PUBLISHED,
            'published_at' => now()->subDays(fake()->numberBetween(1, 90)),
        ];
    }

    public function featured(): static
    {
        return $this->state(fn (array $attributes) => [
            'is_featured' => true,
        ]);
    }

    public function draft(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => StudentProject::STATUS_DRAFT,
            'published_at' => null,
        ]);
    }
}
