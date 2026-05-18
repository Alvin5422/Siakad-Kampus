<?php

namespace App\Http\Controllers\OperatorInformasi;

use App\Http\Controllers\Controller;
use App\Models\CampusGalleryItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class GalleryController extends Controller
{
    public function index()
    {
        return view('operator_informasi.galleries.index', [
            'items' => CampusGalleryItem::query()->orderByDesc('is_featured')->orderBy('sort_order')->latest()->get(),
        ]);
    }

    public function create()
    {
        return view('operator_informasi.galleries.form', [
            'item' => new CampusGalleryItem([
                'category' => 'Galeri Kampus',
                'is_active' => true,
                'is_featured' => false,
                'sort_order' => 1,
                'taken_at' => now()->toDateString(),
            ]),
            'mode' => 'create',
        ]);
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);
        $data['image_path'] = $request->file('image')->store('campus/gallery', 'public');

        $item = CampusGalleryItem::query()->create($data);

        activityLog('gallery-create', 'Foto galeri kampus ditambahkan', "Galeri \"{$item->title}\" berhasil ditambahkan.", 'success');

        return redirect()->route('operator-informasi.galleries.index')->with('success', 'Foto galeri berhasil ditambahkan.');
    }

    public function edit(CampusGalleryItem $gallery)
    {
        return view('operator_informasi.galleries.form', [
            'item' => $gallery,
            'mode' => 'edit',
        ]);
    }

    public function update(Request $request, CampusGalleryItem $gallery)
    {
        $data = $this->validated($request, false);

        if ($request->hasFile('image')) {
            if ($gallery->image_path) {
                Storage::disk('public')->delete($gallery->image_path);
            }

            $data['image_path'] = $request->file('image')->store('campus/gallery', 'public');
        }

        $gallery->update($data);

        activityLog('gallery-update', 'Foto galeri kampus diperbarui', "Galeri \"{$gallery->title}\" berhasil diperbarui.", 'info');

        return redirect()->route('operator-informasi.galleries.index')->with('success', 'Foto galeri berhasil diperbarui.');
    }

    public function destroy(CampusGalleryItem $gallery)
    {
        $gallery->delete();

        activityLog('gallery-archive', 'Foto galeri kampus diarsipkan', "Galeri \"{$gallery->title}\" diarsipkan.", 'warning');

        return redirect()->route('operator-informasi.galleries.index')->with('success', 'Foto galeri berhasil diarsipkan.');
    }

    protected function validated(Request $request, bool $imageRequired = true): array
    {
        return $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:1200'],
            'category' => ['required', 'string', 'max:120'],
            'image' => [$imageRequired ? 'required' : 'nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096', 'dimensions:min_width=1200,min_height=900,ratio=4/3'],
            'taken_at' => ['nullable', 'date'],
            'sort_order' => ['required', 'integer', 'min:0'],
            'is_active' => ['nullable', 'boolean'],
            'is_featured' => ['nullable', 'boolean'],
        ]) + [
            'is_active' => $request->boolean('is_active'),
            'is_featured' => $request->boolean('is_featured'),
        ];
    }
}
