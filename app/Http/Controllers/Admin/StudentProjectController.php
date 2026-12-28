<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Admin\Concerns\HandlesAdminResources;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StudentProject\StoreStudentProjectRequest;
use App\Http\Requests\Admin\StudentProject\UpdateStudentProjectRequest;
use App\Models\StudentProject;
use App\Models\StudyProgram;
use App\Models\Tag;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class StudentProjectController extends Controller
{
    use HandlesAdminResources;

    public function index(Request $request): View
    {
        $search = trim((string) $request->query('q', ''));

        $projects = StudentProject::query()
            ->with(['studyProgram', 'tags'])
            ->when($search !== '', function ($query) use ($search): void {
                $pattern = '%'.mb_strtolower($search).'%';
                $query->where(function ($sub) use ($pattern): void {
                    $sub->whereRaw('LOWER(title) LIKE ?', [$pattern])
                        ->orWhereRaw('LOWER(student_name) LIKE ?', [$pattern])
                        ->orWhereRaw('LOWER(slug) LIKE ?', [$pattern]);
                });
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.student-projects.index', compact('projects', 'search'));
    }

    public function create(): View
    {
        return view('admin.student-projects.create', [
            'project' => new StudentProject,
            'tags' => Tag::query()->orderBy('name')->get(),
            'studyPrograms' => StudyProgram::query()->orderBy('name')->get(),
        ]);
    }

    public function store(StoreStudentProjectRequest $request): RedirectResponse
    {
        $data = $request->validated();
        unset($data['tags']);
        $data['created_by'] = $request->user()->id;
        $data['is_featured'] = $request->boolean('is_featured');
        $data['thumbnail'] = $this->storeImage($request->file('thumbnail'), 'student-projects');

        $project = StudentProject::query()->create($data);
        $project->tags()->sync($request->input('tags', []));

        return redirect()->route('admin.student-projects.index')->with('status', 'Proyek mahasiswa berhasil ditambahkan.');
    }

    public function edit(StudentProject $student_project): View
    {
        $student_project->load('tags');

        return view('admin.student-projects.edit', [
            'project' => $student_project,
            'tags' => Tag::query()->orderBy('name')->get(),
            'studyPrograms' => StudyProgram::query()->orderBy('name')->get(),
        ]);
    }

    public function update(UpdateStudentProjectRequest $request, StudentProject $student_project): RedirectResponse
    {
        $data = $request->validated();
        unset($data['tags'], $data['remove_thumbnail']);
        $data['is_featured'] = $request->boolean('is_featured');

        if ($request->hasFile('thumbnail')) {
            $this->deleteImage($student_project->thumbnail);
            $data['thumbnail'] = $this->storeImage($request->file('thumbnail'), 'student-projects');
        } elseif ($request->boolean('remove_thumbnail')) {
            $this->deleteImage($student_project->thumbnail);
            $data['thumbnail'] = null;
        }

        $student_project->update($data);
        $student_project->tags()->sync($request->input('tags', []));

        return redirect()->route('admin.student-projects.index')->with('status', 'Proyek mahasiswa berhasil diperbarui.');
    }

    public function trash(): View
    {
        $projects = StudentProject::onlyTrashed()
            ->with(['studyProgram', 'tags'])
            ->orderByDesc('deleted_at')
            ->paginate(10);

        return view('admin.student-projects.trash', compact('projects'));
    }

    public function destroy(StudentProject $student_project): RedirectResponse
    {
        $student_project->delete();

        return redirect()->route('admin.student-projects.index')->with('status', 'Proyek mahasiswa dipindahkan ke sampah.');
    }

    public function restore(StudentProject $student_project): RedirectResponse
    {
        $student_project->restore();

        return redirect()->route('admin.student-projects.trash')->with('status', 'Proyek mahasiswa berhasil dipulihkan.');
    }

    public function forceDelete(StudentProject $student_project): RedirectResponse
    {
        $student_project->tags()->detach();
        $this->deleteImage($student_project->thumbnail);
        $student_project->forceDelete();

        return redirect()->route('admin.student-projects.trash')->with('status', 'Proyek mahasiswa berhasil dihapus permanen.');
    }
}
