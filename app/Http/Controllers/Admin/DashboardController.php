<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Announcement;
use App\Models\Facility;
use App\Models\News;
use App\Models\StudentProject;
use App\Models\StudyProgram;
use App\Models\Tag;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(Request $request): View
    {
        $user = $request->user();

        $stats = [
            ['label' => 'Berita', 'count' => News::query()->count(), 'route' => route('admin.news.index'), 'icon' => 'newspaper', 'tone' => 'bg-primary-container text-primary'],
            ['label' => 'Pengumuman', 'count' => Announcement::query()->count(), 'route' => route('admin.announcements.index'), 'icon' => 'campaign', 'tone' => 'bg-accent-container text-on-accent-container'],
            ['label' => 'Proyek Mahasiswa', 'count' => StudentProject::query()->count(), 'route' => route('admin.student-projects.index'), 'icon' => 'folder_special', 'tone' => 'bg-emerald-50 text-emerald-800'],
            ['label' => 'Tag Portofolio', 'count' => Tag::query()->count(), 'route' => route('admin.tags.index'), 'icon' => 'sell', 'tone' => 'bg-amber-50 text-amber-800'],
        ];

        if ($user->isAdmin()) {
            $stats = array_merge($stats, [
                ['label' => 'Program Studi', 'count' => StudyProgram::query()->count(), 'route' => route('admin.study-programs.index'), 'icon' => 'school', 'tone' => 'bg-sky-50 text-sky-800'],
                ['label' => 'Fasilitas', 'count' => Facility::query()->count(), 'route' => route('admin.facilities.index'), 'icon' => 'apartment', 'tone' => 'bg-violet-50 text-violet-800'],
                ['label' => 'Pengguna', 'count' => User::query()->count(), 'route' => route('admin.users.index'), 'icon' => 'group', 'tone' => 'bg-rose-50 text-rose-800'],
            ]);
        }

        $recentNews = News::query()->latest()->limit(5)->get(['id', 'title', 'slug', 'status', 'published_at', 'created_at']);
        $recentProjects = StudentProject::query()->latest()->limit(5)->get(['id', 'title', 'slug', 'student_name', 'status', 'published_at', 'created_at']);

        return view('admin.dashboard', [
            'stats' => $stats,
            'recentNews' => $recentNews,
            'recentProjects' => $recentProjects,
        ]);
    }
}
