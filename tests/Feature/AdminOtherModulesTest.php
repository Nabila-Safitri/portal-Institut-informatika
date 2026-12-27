<?php

namespace Tests\Feature;

use App\Models\Announcement;
use App\Models\Facility;
use App\Models\Setting;
use App\Models\StudyProgram;
use App\Models\Tag;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminOtherModulesTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_manage_announcements_tags_study_programs_facilities_settings_and_users(): void
    {
        $admin = User::factory()->admin()->create();
        $this->actingAs($admin);

        $this->post('/admin/announcements', [
            'title' => 'Pengumuman Ujian',
            'slug' => 'pengumuman-ujian',
            'body' => 'Jadwal ujian akan diumumkan.',
            'status' => Announcement::STATUS_PUBLISHED,
            'is_pinned' => true,
        ])->assertRedirect(route('admin.announcements.index'));

        $announcement = Announcement::query()->where('slug', 'pengumuman-ujian')->firstOrFail();
        $this->assertTrue($announcement->is_pinned);

        $this->put('/admin/announcements/'.$announcement->slug, [
            'title' => 'Pengumuman Ujian Diperbarui',
            'slug' => 'pengumuman-ujian',
            'body' => 'Jadwal ujian berubah.',
            'status' => Announcement::STATUS_PUBLISHED,
        ])->assertRedirect(route('admin.announcements.index'));

        $this->post('/admin/tags', ['name' => 'IoT', 'slug' => 'iot'])
            ->assertRedirect(route('admin.tags.index'));
        $tag = Tag::query()->where('slug', 'iot')->firstOrFail();
        $this->put('/admin/tags/'.$tag->id, ['name' => 'IoT', 'slug' => 'iot'])
            ->assertRedirect(route('admin.tags.index'));

        $this->post('/admin/study-programs', [
            'name' => 'Teknik Informatika',
            'slug' => 'teknik-informatika',
            'degree' => 'S1',
            'description' => 'Profil program studi.',
            'sort_order' => 1,
            'is_active' => true,
        ])->assertRedirect(route('admin.study-programs.index'));
        $program = StudyProgram::query()->where('slug', 'teknik-informatika')->firstOrFail();
        $this->put('/admin/study-programs/'.$program->id, [
            'name' => 'Teknik Informatika',
            'slug' => 'teknik-informatika',
            'degree' => 'S1',
            'description' => 'Profil program studi diperbarui.',
            'sort_order' => 2,
            'is_active' => true,
        ])->assertRedirect(route('admin.study-programs.index'));
        $this->assertSame(2, $program->fresh()->sort_order);

        $this->post('/admin/facilities', [
            'name' => 'Laboratorium AI',
            'slug' => 'laboratorium-ai',
            'description' => 'Fasilitas riset AI.',
            'sort_order' => 1,
            'is_active' => true,
        ])->assertRedirect(route('admin.facilities.index'));
        $facility = Facility::query()->where('slug', 'laboratorium-ai')->firstOrFail();
        $this->put('/admin/facilities/'.$facility->id, [
            'name' => 'Laboratorium AI',
            'slug' => 'laboratorium-ai',
            'description' => 'Fasilitas riset AI terbaru.',
            'sort_order' => 3,
            'is_active' => true,
        ])->assertRedirect(route('admin.facilities.index'));
        $this->assertSame(3, $facility->fresh()->sort_order);

        Setting::factory()->create(['key' => 'hero_title', 'group' => 'hero', 'value' => 'Lama']);
        $this->put('/admin/settings', ['settings' => ['hero_title' => 'Institut Informatika']])
            ->assertRedirect(route('admin.settings.edit'));
        $this->assertSame('Institut Informatika', Setting::getValue('hero_title'));

        $this->post('/admin/users', [
            'name' => 'Editor Baru',
            'email' => 'editor.baru@informatika.test',
            'password' => 'rahasia123',
            'password_confirmation' => 'rahasia123',
            'role' => 'editor',
        ])->assertRedirect(route('admin.users.index'));
        $user = User::query()->where('email', 'editor.baru@informatika.test')->firstOrFail();
        $this->put('/admin/users/'.$user->id, [
            'name' => 'Editor Diperbarui',
            'email' => $user->email,
            'role' => 'editor',
        ])->assertRedirect(route('admin.users.index'));
        $this->assertSame('Editor Diperbarui', $user->fresh()->name);
    }
}
