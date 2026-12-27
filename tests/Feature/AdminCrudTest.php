<?php

namespace Tests\Feature;

use App\Models\News;
use App\Models\StudentProject;
use App\Models\Tag;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminCrudTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    private User $editor;

    protected function setUp(): void
    {
        parent::setUp();

        Storage::fake('local');
        $this->admin = User::factory()->admin()->create();
        $this->editor = User::factory()->editor()->create();
    }

    public function test_news_crud_enforces_server_validation_and_unique_slug(): void
    {
        $payload = [
            'title' => 'Berita Perdana Institut Informatika',
            'slug' => 'berita-perdana-institut-informatika',
            'excerpt' => 'Ringkasan berita',
            'body' => 'Isi lengkap berita.',
            'status' => News::STATUS_PUBLISHED,
            'published_at' => now()->format('Y-m-d\TH:i'),
        ];

        $this->actingAs($this->editor)
            ->post('/admin/news', $payload)
            ->assertRedirect(route('admin.news.index'));

        $news = News::query()->where('slug', 'berita-perdana-institut-informatika')->firstOrFail();
        $this->assertSame($this->editor->id, $news->author_id);

        $this->actingAs($this->editor)
            ->post('/admin/news', [
                ...$payload,
                'title' => 'Judul Berbeda',
                'slug' => 'berita-perdana-institut-informatika',
            ])
            ->assertSessionHasErrors('slug');

        $this->actingAs($this->editor)
            ->post('/admin/news', ['title' => '', 'body' => '', 'status' => 'tidak-valid'])
            ->assertSessionHasErrors(['title', 'body', 'status']);

        $this->actingAs($this->editor)
            ->put('/admin/news/'.$news->slug, [
                ...$payload,
                'title' => 'Berita Perdana Diperbarui',
                'slug' => 'berita-perdana-institut-informatika',
            ])
            ->assertRedirect(route('admin.news.index'));

        $this->assertSame('Berita Perdana Diperbarui', $news->fresh()->title);

        $this->actingAs($this->editor)
            ->delete('/admin/news/'.$news->slug)
            ->assertRedirect(route('admin.news.index'));

        $this->assertDatabaseMissing('news', ['id' => $news->id]);
    }

    public function test_student_project_creation_with_tags_and_url_validation(): void
    {
        $tags = Tag::factory()->count(2)->create();

        $this->actingAs($this->editor)
            ->post('/admin/student-projects', [
                'title' => 'Sistem Deteksi Dini',
                'slug' => 'sistem-deteksi-dini',
                'student_name' => 'Raka Pratama',
                'student_year' => '2026',
                'summary' => 'Ringkasan proyek',
                'description' => 'Deskripsi lengkap proyek.',
                'status' => StudentProject::STATUS_PUBLISHED,
                'published_at' => now()->format('Y-m-d\TH:i'),
                'tags' => $tags->pluck('id')->all(),
                'demo_url' => 'javascript:alert(1)',
            ])
            ->assertSessionHasErrors('demo_url');

        $this->actingAs($this->editor)
            ->post('/admin/student-projects', [
                'title' => 'Sistem Deteksi Dini',
                'slug' => 'sistem-deteksi-dini',
                'student_name' => 'Raka Pratama',
                'student_year' => '2026',
                'summary' => 'Ringkasan proyek',
                'description' => 'Deskripsi lengkap proyek.',
                'status' => StudentProject::STATUS_PUBLISHED,
                'published_at' => now()->format('Y-m-d\TH:i'),
                'tags' => $tags->pluck('id')->all(),
                'demo_url' => 'https://demo.informatika.ac.id',
            ])
            ->assertRedirect(route('admin.student-projects.index'));

        $project = StudentProject::query()->where('slug', 'sistem-deteksi-dini')->firstOrFail();
        $this->assertSame(2, $project->tags()->count());
        $this->assertSame($this->editor->id, $project->created_by);

        $this->actingAs($this->editor)
            ->put('/admin/student-projects/'.$project->slug, [
                'title' => 'Sistem Deteksi Dini Diperbarui',
                'slug' => 'sistem-deteksi-dini',
                'student_name' => 'Raka Pratama',
                'summary' => 'Ringkasan proyek',
                'description' => 'Deskripsi lengkap proyek.',
                'status' => StudentProject::STATUS_PUBLISHED,
                'tags' => [$tags->first()->id],
                'demo_url' => 'https://demo.informatika.ac.id',
            ])
            ->assertRedirect(route('admin.student-projects.index'));

        $this->assertSame('Sistem Deteksi Dini Diperbarui', $project->fresh()->title);
        $this->assertSame(1, $project->tags()->count());
    }

    public function test_image_upload_accepts_up_to_2mb_and_rejects_larger_on_default_disk(): void
    {
        $this->actingAs($this->admin)
            ->post('/admin/news', [
                'title' => 'Berita Bergambar',
                'slug' => 'berita-bergambar',
                'body' => 'Isi berita bergambar.',
                'status' => News::STATUS_DRAFT,
                'thumbnail' => UploadedFile::fake()->createWithContent(
                    'sampul.png',
                    base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVR42mP8z8BQDwAEhQGAhKmMIQAAAABJRU5ErkJggg==')
                ),
            ])
            ->assertRedirect(route('admin.news.index'));

        $news = News::query()->where('slug', 'berita-bergambar')->firstOrFail();
        $this->assertNotNull($news->thumbnail);
        Storage::disk()->assertExists($news->thumbnail);

        $this->actingAs($this->admin)
            ->post('/admin/news', [
                'title' => 'Berita Gambar Besar',
                'slug' => 'berita-gambar-besar',
                'body' => 'Isi berita.',
                'status' => News::STATUS_DRAFT,
                'thumbnail' => UploadedFile::fake()->create('besar.png', 2049, 'image/png'),
            ])
            ->assertSessionHasErrors('thumbnail');
    }

    public function test_admin_cannot_delete_self_or_demote_the_only_admin(): void
    {
        $this->actingAs($this->admin)->delete('/admin/users/'.$this->admin->id)
            ->assertSessionHasErrors('delete');

        $this->assertNotNull(User::query()->find($this->admin->id));

        $this->actingAs($this->admin)->put('/admin/users/'.$this->admin->id, [
            'name' => $this->admin->name,
            'email' => $this->admin->email,
            'role' => 'editor',
        ])->assertSessionHasErrors('role');

        $this->assertSame('admin', $this->admin->fresh()->role);
    }
}
