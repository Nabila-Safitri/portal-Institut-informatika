<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\News;
use Illuminate\View\View;

class NewsController extends Controller
{
    public function index(): View
    {
        $newsList = News::query()
            ->published()
            ->with('author')
            ->latest('published_at')
            ->paginate(9);

        return view('public.berita.index', compact('newsList'));
    }

    public function show(News $news): View
    {
        abort_unless($news->status === News::STATUS_PUBLISHED, 404);

        $news->load('author');

        return view('public.berita.show', compact('news'));
    }
}
