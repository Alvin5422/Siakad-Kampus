<?php

namespace App\Http\Controllers\OperatorInformasi;

use App\Http\Controllers\Controller;
use App\Models\CampusArticle;
use App\Models\CampusArticleCategory;
use App\Support\CampusSlug;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ArticleController extends Controller
{
    public function index()
    {
        return view('operator_informasi.articles.index', [
            'articles' => CampusArticle::query()->with(['author', 'categoryRelation'])->latest('published_at')->latest()->get(),
        ]);
    }

    public function create()
    {
        return view('operator_informasi.articles.form', [
            'article' => new CampusArticle([
                'status' => CampusArticle::STATUS_DRAFT,
                'is_published' => false,
                'published_at' => now(),
            ]),
            'mode' => 'create',
            'categories' => $this->categories(),
        ]);
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);
        $data['author_id'] = $request->user()->id;
        $data['cover_image_path'] = $request->file('cover_image')?->store('campus/articles', 'public');

        $article = CampusArticle::query()->create($data);

        activityLog('article-create', 'Artikel kampus ditambahkan', "Artikel \"{$article->title}\" berhasil dibuat.", 'success');

        return redirect()->route('operator-informasi.articles.index')->with('success', 'Artikel berhasil ditambahkan.');
    }

    public function edit(CampusArticle $article)
    {
        return view('operator_informasi.articles.form', [
            'article' => $article,
            'mode' => 'edit',
            'categories' => $this->categories(),
        ]);
    }

    public function update(Request $request, CampusArticle $article)
    {
        $data = $this->validated($request);

        if ($request->hasFile('cover_image')) {
            if ($article->cover_image_path) {
                Storage::disk('public')->delete($article->cover_image_path);
            }

            $data['cover_image_path'] = $request->file('cover_image')->store('campus/articles', 'public');
        }

        $article->update($data);

        activityLog('article-update', 'Artikel kampus diperbarui', "Artikel \"{$article->title}\" berhasil diperbarui.", 'info');

        return redirect()->route('operator-informasi.articles.index')->with('success', 'Artikel berhasil diperbarui.');
    }

    public function destroy(CampusArticle $article)
    {
        $article->delete();

        activityLog('article-archive', 'Artikel kampus diarsipkan', "Artikel \"{$article->title}\" diarsipkan.", 'warning');

        return redirect()->route('operator-informasi.articles.index')->with('success', 'Artikel berhasil diarsipkan.');
    }

    protected function validated(Request $request): array
    {
        return $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'slug' => ['nullable', 'string', 'max:160'],
            'category_id' => ['nullable', 'exists:campus_article_categories,id'],
            'excerpt' => ['required', 'string', 'max:500'],
            'body' => ['required', 'string'],
            'cover_image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096', 'dimensions:min_width=1200,min_height=675,ratio=16/9'],
            'status' => ['required', 'in:' . implode(',', array_keys(CampusArticle::statusOptions()))],
            'is_featured' => ['nullable', 'boolean'],
            'published_at' => ['nullable', 'date'],
            'meta_title' => ['nullable', 'string', 'max:160'],
            'meta_description' => ['nullable', 'string', 'max:320'],
        ]) + $this->workflowFields($request);
    }

    protected function workflowFields(Request $request): array
    {
        $status = $request->input('status', CampusArticle::STATUS_DRAFT);
        $publishedAt = $request->input('published_at');

        if ($status === CampusArticle::STATUS_DRAFT) {
            $publishedAt = null;
        }

        if (in_array($status, [CampusArticle::STATUS_PUBLISHED, CampusArticle::STATUS_SCHEDULED], true) && blank($publishedAt)) {
            $publishedAt = now();
        }

        if ($status === CampusArticle::STATUS_PUBLISHED && $publishedAt && now()->lt($publishedAt)) {
            $status = CampusArticle::STATUS_SCHEDULED;
        }

        return [
            'category' => optional(CampusArticleCategory::query()->find($request->input('category_id')))->name ?: 'Berita',
            'slug' => CampusSlug::unique(CampusArticle::class, $request->input('slug') ?: $request->input('title'), $request->route('article')?->id),
            'status' => $status,
            'is_published' => in_array($status, [CampusArticle::STATUS_PUBLISHED, CampusArticle::STATUS_SCHEDULED], true),
            'is_featured' => $request->boolean('is_featured'),
            'published_at' => $publishedAt,
        ];
    }

    protected function categories()
    {
        return CampusArticleCategory::query()
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get();
    }
}
