<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Admin\Concerns\HandlesAdminResources;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\News\StoreNewsRequest;
use App\Http\Requests\Admin\News\UpdateNewsRequest;
use App\Models\News;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class NewsController extends Controller
{
    use HandlesAdminResources;

    public function index(Request $request): View
    {
        $search = trim((string) $request->query('q', ''));

        $news = News::query()
            ->with('author')
            ->when($search !== '', function ($query) use ($search): void {
                $pattern = '%'.mb_strtolower($search).'%';
                $query->where(function ($sub) use ($pattern): void {
                    $sub->whereRaw('LOWER(title) LIKE ?', [$pattern])
                        ->orWhereRaw('LOWER(slug) LIKE ?', [$pattern]);
                });
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.news.index', compact('news', 'search'));
    }

    public function create(): View
    {
        return view('admin.news.create', ['news' => new News]);
    }

    public function store(StoreNewsRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $data['author_id'] = $request->user()->id;
        $data['thumbnail'] = $this->storeImage($request->file('thumbnail'), 'news');

        News::query()->create($data);

        return redirect()->route('admin.news.index')->with('status', 'Berita berhasil ditambahkan.');
    }

    public function edit(News $news): View
    {
        return view('admin.news.edit', compact('news'));
    }

    public function update(UpdateNewsRequest $request, News $news): RedirectResponse
    {
        $data = $request->validated();
        unset($data['remove_thumbnail']);

        if ($request->hasFile('thumbnail')) {
            $this->deleteImage($news->thumbnail);
            $data['thumbnail'] = $this->storeImage($request->file('thumbnail'), 'news');
        } elseif ($request->boolean('remove_thumbnail')) {
            $this->deleteImage($news->thumbnail);
            $data['thumbnail'] = null;
        }

        $news->update($data);

        return redirect()->route('admin.news.index')->with('status', 'Berita berhasil diperbarui.');
    }

    public function destroy(News $news): RedirectResponse
    {
        $this->deleteImage($news->thumbnail);
        $news->delete();

        return redirect()->route('admin.news.index')->with('status', 'Berita berhasil dihapus.');
    }
}
