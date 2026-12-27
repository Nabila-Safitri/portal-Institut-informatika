<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Admin\Concerns\HandlesAdminResources;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StudyProgram\StoreStudyProgramRequest;
use App\Http\Requests\Admin\StudyProgram\UpdateStudyProgramRequest;
use App\Models\StudyProgram;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class StudyProgramController extends Controller
{
    use HandlesAdminResources;

    public function index(Request $request): View
    {
        $search = trim((string) $request->query('q', ''));
        $studyPrograms = StudyProgram::query()
            ->withCount('studentProjects')
            ->when($search !== '', function ($query) use ($search): void {
                $pattern = '%'.mb_strtolower($search).'%';
                $query->whereRaw('LOWER(name) LIKE ?', [$pattern])
                    ->orWhereRaw('LOWER(slug) LIKE ?', [$pattern]);
            })
            ->orderBy('sort_order')
            ->latest('id')
            ->paginate(10)
            ->withQueryString();

        return view('admin.study-programs.index', compact('studyPrograms', 'search'));
    }

    public function create(): View
    {
        return view('admin.study-programs.create', ['studyProgram' => new StudyProgram]);
    }

    public function store(StoreStudyProgramRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $data['is_active'] = $request->boolean('is_active', true);
        $data['image'] = $this->storeImage($request->file('image'), 'study-programs');

        StudyProgram::query()->create($data);

        return redirect()->route('admin.study-programs.index')->with('status', 'Program studi berhasil ditambahkan.');
    }

    public function edit(StudyProgram $study_program): View
    {
        return view('admin.study-programs.edit', ['studyProgram' => $study_program]);
    }

    public function update(UpdateStudyProgramRequest $request, StudyProgram $study_program): RedirectResponse
    {
        $data = $request->validated();
        unset($data['remove_image']);
        $data['is_active'] = $request->boolean('is_active');

        if ($request->hasFile('image')) {
            $this->deleteImage($study_program->image);
            $data['image'] = $this->storeImage($request->file('image'), 'study-programs');
        } elseif ($request->boolean('remove_image')) {
            $this->deleteImage($study_program->image);
            $data['image'] = null;
        }

        $study_program->update($data);

        return redirect()->route('admin.study-programs.index')->with('status', 'Program studi berhasil diperbarui.');
    }

    public function destroy(StudyProgram $study_program): RedirectResponse
    {
        $this->deleteImage($study_program->image);
        $study_program->delete();

        return redirect()->route('admin.study-programs.index')->with('status', 'Program studi berhasil dihapus.');
    }
}
