<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\StudentProject;
use App\Models\Tag;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PortfolioController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('q', ''));
        $activeTagSlug = trim((string) $request->query('tag', ''));

        $tags = Tag::query()
            ->withCount(['studentProjects' => fn (Builder $query) => $query->published()])
            ->orderBy('name')
            ->get();

        $activeTag = $activeTagSlug !== ''
            ? $tags->firstWhere('slug', $activeTagSlug)
            : null;

        $projects = StudentProject::query()
            ->published()
            ->with(['tags', 'studyProgram'])
            ->when($activeTagSlug !== '', function (Builder $query) use ($activeTagSlug): void {
                $query->whereHas('tags', fn (Builder $tagQuery) => $tagQuery->where('slug', $activeTagSlug));
            })
            ->when($search !== '', function (Builder $query) use ($search): void {
                $pattern = '%'.mb_strtolower($search).'%';

                $query->where(function (Builder $subQuery) use ($pattern): void {
                    $subQuery
                        ->whereRaw('LOWER(title) LIKE ?', [$pattern])
                        ->orWhereRaw('LOWER(summary) LIKE ?', [$pattern])
                        ->orWhereRaw('LOWER(student_name) LIKE ?', [$pattern]);
                });
            })
            ->latest('published_at')
            ->paginate(9)
            ->withQueryString();

        return view('public.portofolio.index', compact(
            'projects',
            'tags',
            'search',
            'activeTagSlug',
            'activeTag',
        ));
    }

    public function show(StudentProject $project): View
    {
        abort_unless($project->status === StudentProject::STATUS_PUBLISHED, 404);

        $project->load(['tags', 'studyProgram']);

        return view('public.portofolio.show', compact('project'));
    }
}
