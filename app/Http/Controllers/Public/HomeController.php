<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Announcement;
use App\Models\Facility;
use App\Models\News;
use App\Models\Setting;
use App\Models\StudentProject;
use App\Models\StudyProgram;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
        $settings = Setting::query()->pluck('value', 'key');

        $studyPrograms = StudyProgram::query()
            ->active()
            ->limit(4)
            ->get();

        $facilities = Facility::query()
            ->active()
            ->limit(4)
            ->get();

        $latestNews = News::query()
            ->published()
            ->with('author')
            ->latest('published_at')
            ->limit(3)
            ->get();

        $latestAnnouncements = Announcement::query()
            ->published()
            ->orderByDesc('is_pinned')
            ->latest('published_at')
            ->limit(4)
            ->get();

        $heroProjects = StudentProject::query()
            ->published()
            ->with('tags')
            ->latest('published_at')
            ->limit(3)
            ->get();

        $featuredProjects = StudentProject::query()
            ->published()
            ->featured()
            ->with(['tags', 'studyProgram'])
            ->latest('published_at')
            ->limit(3)
            ->get();

        if ($featuredProjects->isEmpty()) {
            $featuredProjects = StudentProject::query()
                ->published()
                ->with(['tags', 'studyProgram'])
                ->latest('published_at')
                ->limit(3)
                ->get();
        }

        $missionItems = collect(preg_split('/\r\n|\r|\n/', (string) ($settings['mission_items'] ?? '')))
            ->map(fn (string $item): string => trim($item))
            ->filter()
            ->values();

        return view('public.home', compact(
            'settings',
            'studyPrograms',
            'facilities',
            'latestNews',
            'latestAnnouncements',
            'heroProjects',
            'featuredProjects',
            'missionItems',
        ));
    }
}
