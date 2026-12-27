<?php

namespace Tests\Feature;

use App\Models\Announcement;
use App\Models\Facility;
use App\Models\News;
use App\Models\Setting;
use App\Models\StudentProject;
use App\Models\StudyProgram;
use App\Models\Tag;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PublicPortalTest extends TestCase
{
    use RefreshDatabase;

    public function test_portfolio_lists_published_with_pagination_tag_filter_search_and_slug_detail(): void
    {
        $ai = Tag::factory()->create(['name' => 'AI', 'slug' => 'ai']);
        $web = Tag::factory()->create(['name' => 'Web', 'slug' => 'web']);

        $first = StudentProject::factory()->create([
            'title' => 'Deteksi Banjir Cerdas',
            'slug' => 'deteksi-banjir-cerdas',
            'student_name' => 'Raka Pratama',
            'summary' => 'Sistem peringatan dini berbasis AI',
            'status' => StudentProject::STATUS_PUBLISHED,
            'published_at' => now(),
        ]);
        $first->tags()->sync([$ai->id]);

        $second = StudentProject::factory()->create([
            'title' => 'Portal Kampus Modern',
            'slug' => 'portal-kampus-modern',
            'student_name' => 'Nadia Putri',
            'summary' => 'Aplikasi web informasi kampus',
            'status' => StudentProject::STATUS_PUBLISHED,
            'published_at' => now()->subDay(),
        ]);
        $second->tags()->sync([$web->id]);

        $draft = StudentProject::factory()->draft()->create([
            'slug' => 'proyek-draft-rahasia',
            'title' => 'Proyek Draft Rahasia',
        ]);

        $this->get('/portofolio')->assertOk()
            ->assertSee($first->title)->assertSee($second->title)
            ->assertDontSee($draft->title);

        $this->get('/portofolio?tag=ai')->assertOk()
            ->assertSee($first->title)->assertDontSee($second->title);

        $this->get('/portofolio?q=NADIA')->assertOk()
            ->assertSee($second->title)->assertDontSee($first->title);

        $this->get('/portofolio?tag=web&q=kampus')->assertOk()
            ->assertSee($second->title)->assertDontSee($first->title);

        $this->get('/portofolio/'.$first->slug)->assertOk()->assertSee($first->title);
        $this->get('/portofolio/'.$draft->slug)->assertNotFound();

        StudentProject::factory()->count(10)->create([
            'status' => StudentProject::STATUS_PUBLISHED,
            'published_at' => now()->subDays(3),
        ]);

        $this->get('/portofolio')->assertOk()->assertSee('Berikutnya');
    }

    public function test_public_pages_render_published_database_content(): void
    {
        Setting::factory()->create(['key' => 'site_name', 'group' => 'footer', 'value' => 'Institut Informatika']);

        $news = News::factory()->create(['title' => 'Berita Publik Terbit', 'status' => News::STATUS_PUBLISHED]);
        News::factory()->draft()->create(['title' => 'Berita Draft Tersembunyi']);
        $announcement = Announcement::factory()->create(['title' => 'Pengumuman Publik', 'status' => Announcement::STATUS_PUBLISHED]);
        $program = StudyProgram::factory()->create(['name' => 'Teknik Informatika', 'is_active' => true]);
        $facility = Facility::factory()->create(['name' => 'Lab AI', 'is_active' => true]);

        $this->get('/')->assertOk()->assertSee('Institut Informatika');
        $this->get('/berita')->assertOk()->assertSee($news->title)->assertDontSee('Berita Draft Tersembunyi');
        $this->get('/berita/'.$news->slug)->assertOk()->assertSee($news->title);
        $this->get('/pengumuman')->assertOk()->assertSee($announcement->title);
        $this->get('/visi-misi')->assertOk();
        $this->get('/program-studi')->assertOk()->assertSee($program->name);
        $this->get('/fasilitas')->assertOk()->assertSee($facility->name);
    }
}
