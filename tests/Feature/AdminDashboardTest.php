<?php

namespace Tests\Feature;

use App\Models\Announcement;
use App\Models\News;
use App\Models\StudentProject;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminDashboardTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_and_editor_can_open_dashboard_when_news_announcements_and_projects_exist(): void
    {
        $news = News::factory()->create();
        $announcement = Announcement::factory()->create();
        $project = StudentProject::factory()->create();

        $admin = User::factory()->admin()->create();
        $editor = User::factory()->editor()->create();

        foreach ([$admin, $editor] as $user) {
            $this->actingAs($user)
                ->get('/admin')
                ->assertOk()
                ->assertSee(route('admin.news.edit', $news))
                ->assertSee(route('admin.student-projects.edit', $project));
        }

        $this->assertDatabaseHas('announcements', ['id' => $announcement->id]);
    }
}
