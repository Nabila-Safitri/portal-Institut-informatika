<?php

namespace Tests\Feature;

use App\Models\StudentProject;
use App\Models\Tag;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class StudentProjectTrashTest extends TestCase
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

    private function createTrashedProject(string $slug = 'proyek-sampah-uji'): StudentProject
    {
        Storage::disk()->put('student-projects/sampah.png', 'isi-gambar');

        $project = StudentProject::factory()->create([
            'title' => 'Proyek Sampah Uji',
            'slug' => $slug,
            'status' => StudentProject::STATUS_PUBLISHED,
            'published_at' => now(),
            'thumbnail' => 'student-projects/sampah.png',
        ]);
        $project->tags()->attach(Tag::factory()->create()->id);

        return $project;
    }

    public function test_soft_delete_keeps_image_and_tags_and_hides_project_from_public_pages(): void
    {
        $project = $this->createTrashedProject();
        $tagId = $project->tags()->first()->id;

        $this->get('/portofolio')->assertOk()->assertSee('Proyek Sampah Uji');
        $this->get('/portofolio/'.$project->slug)->assertOk();

        $this->actingAs($this->admin)
            ->delete('/admin/student-projects/'.$project->slug)
            ->assertRedirect(route('admin.student-projects.index'));

        $this->assertSoftDeleted('student_projects', ['id' => $project->id]);
        $this->assertDatabaseHas('student_project_tag', [
            'student_project_id' => $project->id,
            'tag_id' => $tagId,
        ]);
        Storage::disk()->assertExists('student-projects/sampah.png');

        $this->get('/portofolio')->assertOk()->assertDontSee('Proyek Sampah Uji');
        $this->get('/portofolio/'.$project->slug)->assertNotFound();

        $this->actingAs($this->admin)->get('/admin/student-projects')
            ->assertOk()->assertDontSee('Proyek Sampah Uji');

        $this->actingAs($this->admin)->get('/admin/student-projects/trash')
            ->assertOk()
            ->assertSee('Proyek Sampah Uji')
            ->assertSee('Pulihkan')
            ->assertSee('Hapus Permanen');
    }

    public function test_editor_can_view_and_restore_trash_but_only_admin_can_force_delete(): void
    {
        $project = $this->createTrashedProject();
        $tagId = $project->tags()->first()->id;

        $this->actingAs($this->editor)->delete('/admin/student-projects/'.$project->slug);
        $this->assertSoftDeleted('student_projects', ['id' => $project->id]);

        $this->actingAs($this->editor)->get('/admin/student-projects/trash')
            ->assertOk()
            ->assertSee('Proyek Sampah Uji')
            ->assertDontSee('Hapus Permanen');

        $this->actingAs($this->editor)
            ->post('/admin/student-projects/'.$project->slug.'/restore')
            ->assertRedirect(route('admin.student-projects.trash'));

        $this->assertDatabaseHas('student_projects', ['id' => $project->id, 'deleted_at' => null]);
        $this->assertDatabaseHas('student_project_tag', ['student_project_id' => $project->id, 'tag_id' => $tagId]);
        Storage::disk()->assertExists('student-projects/sampah.png');
        $this->get('/portofolio/'.$project->slug)->assertOk();

        $this->actingAs($this->editor)->delete('/admin/student-projects/'.$project->slug);
        $this->actingAs($this->editor)
            ->delete('/admin/student-projects/'.$project->slug.'/force-delete')
            ->assertForbidden();

        $this->assertSoftDeleted('student_projects', ['id' => $project->id]);
        Storage::disk()->assertExists('student-projects/sampah.png');

        $this->actingAs($this->admin)
            ->delete('/admin/student-projects/'.$project->slug.'/force-delete')
            ->assertRedirect(route('admin.student-projects.trash'));

        $this->assertDatabaseMissing('student_projects', ['id' => $project->id]);
        $this->assertDatabaseMissing('student_project_tag', ['student_project_id' => $project->id]);
        Storage::disk()->assertMissing('student-projects/sampah.png');
    }

    public function test_unique_slug_checks_trashed_projects(): void
    {
        $project = $this->createTrashedProject('proyek-slug-unik');
        $this->actingAs($this->editor)->delete('/admin/student-projects/'.$project->slug);

        $this->actingAs($this->editor)
            ->post('/admin/student-projects', [
                'title' => 'Proyek Baru Slug Sama',
                'slug' => 'proyek-slug-unik',
                'student_name' => 'Raka Pratama',
                'description' => 'Deskripsi proyek.',
                'status' => StudentProject::STATUS_DRAFT,
            ])
            ->assertSessionHasErrors('slug');
    }
}
