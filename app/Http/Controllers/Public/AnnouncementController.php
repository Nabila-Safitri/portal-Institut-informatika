<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Announcement;
use Illuminate\View\View;

class AnnouncementController extends Controller
{
    public function index(): View
    {
        $announcements = Announcement::query()
            ->published()
            ->with('author')
            ->orderByDesc('is_pinned')
            ->latest('published_at')
            ->paginate(10);

        return view('public.pengumuman.index', compact('announcements'));
    }

    public function show(Announcement $announcement): View
    {
        abort_unless($announcement->status === Announcement::STATUS_PUBLISHED, 404);

        $announcement->load('author');

        return view('public.pengumuman.show', compact('announcement'));
    }
}
