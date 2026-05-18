<?php

namespace App\Http\Controllers\OperatorInformasi;

use App\Http\Controllers\Controller;
use App\Models\CampusArticleCategory;
use App\Support\CampusSlug;
use Illuminate\Http\Request;

class ArticleCategoryController extends Controller
{
    public function index()
    {
        return view('operator_informasi.article-categories.index', [
            'categories' => CampusArticleCategory::query()
                ->orderBy('sort_order')
                ->orderBy('name')
                ->get(),
        ]);
    }

    public function create()
    {
        return view('operator_informasi.article-categories.form', [
            'category' => new CampusArticleCategory([
                'is_active' => true,
                'sort_order' => 1,
            ]),
            'mode' => 'create',
        ]);
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);
        $data['slug'] = CampusSlug::unique(CampusArticleCategory::class, $data['name']);

        $category = CampusArticleCategory::query()->create($data);

        activityLog('article-category-create', 'Kategori artikel ditambahkan', "Kategori \"{$category->name}\" berhasil dibuat.", 'success');

        return redirect()->route('operator-informasi.article-categories.index')->with('success', 'Kategori artikel berhasil ditambahkan.');
    }

    public function edit(CampusArticleCategory $articleCategory)
    {
        return view('operator_informasi.article-categories.form', [
            'category' => $articleCategory,
            'mode' => 'edit',
        ]);
    }

    public function update(Request $request, CampusArticleCategory $articleCategory)
    {
        $data = $this->validated($request);
        $data['slug'] = CampusSlug::unique(CampusArticleCategory::class, $data['name'], $articleCategory->id);

        $articleCategory->update($data);

        activityLog('article-category-update', 'Kategori artikel diperbarui', "Kategori \"{$articleCategory->name}\" berhasil diperbarui.", 'info');

        return redirect()->route('operator-informasi.article-categories.index')->with('success', 'Kategori artikel berhasil diperbarui.');
    }

    public function destroy(CampusArticleCategory $articleCategory)
    {
        $articleCategory->delete();

        activityLog('article-category-archive', 'Kategori artikel diarsipkan', "Kategori \"{$articleCategory->name}\" diarsipkan.", 'warning');

        return redirect()->route('operator-informasi.article-categories.index')->with('success', 'Kategori artikel berhasil diarsipkan.');
    }

    protected function validated(Request $request): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'description' => ['nullable', 'string', 'max:600'],
            'sort_order' => ['required', 'integer', 'min:0'],
            'is_active' => ['nullable', 'boolean'],
        ]) + [
            'is_active' => $request->boolean('is_active'),
        ];
    }
}
