<?php

namespace App\Http\Controllers\OperatorInformasi;

use App\Http\Controllers\Controller;
use App\Models\CampusBanner;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class BannerController extends Controller
{
    public function index()
    {
        return view('operator_informasi.banners.index', [
            'banners' => CampusBanner::query()->orderByDesc('is_featured')->orderBy('sort_order')->latest()->get(),
        ]);
    }

    public function create()
    {
        return view('operator_informasi.banners.form', [
            'banner' => new CampusBanner([
                'status' => CampusBanner::STATUS_DRAFT,
                'publish_at' => now(),
                'is_active' => false,
                'is_featured' => false,
                'sort_order' => 1,
            ]),
            'mode' => 'create',
        ]);
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);
        $data['image_path'] = $request->file('image')?->store('campus/banners', 'public');

        $banner = CampusBanner::query()->create($data);

        activityLog('banner-create', 'Banner kampus ditambahkan', "Banner \"{$banner->title}\" berhasil ditambahkan.", 'success');

        return redirect()->route('operator-informasi.banners.index')->with('success', 'Banner berhasil ditambahkan.');
    }

    public function edit(CampusBanner $banner)
    {
        return view('operator_informasi.banners.form', [
            'banner' => $banner,
            'mode' => 'edit',
        ]);
    }

    public function update(Request $request, CampusBanner $banner)
    {
        $data = $this->validated($request);

        if ($request->hasFile('image')) {
            if ($banner->image_path) {
                Storage::disk('public')->delete($banner->image_path);
            }

            $data['image_path'] = $request->file('image')->store('campus/banners', 'public');
        }

        $banner->update($data);

        activityLog('banner-update', 'Banner kampus diperbarui', "Banner \"{$banner->title}\" berhasil diperbarui.", 'info');

        return redirect()->route('operator-informasi.banners.index')->with('success', 'Banner berhasil diperbarui.');
    }

    public function destroy(CampusBanner $banner)
    {
        $banner->delete();

        activityLog('banner-archive', 'Banner kampus diarsipkan', "Banner \"{$banner->title}\" diarsipkan dari website kampus.", 'warning');

        return redirect()->route('operator-informasi.banners.index')->with('success', 'Banner berhasil diarsipkan.');
    }

    protected function validated(Request $request): array
    {
        return $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'subtitle' => ['nullable', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:1200'],
            'cta_label' => ['nullable', 'string', 'max:80'],
            'cta_url' => ['nullable', 'string', 'max:255'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096', 'dimensions:min_width=1600,min_height=900,ratio=16/9'],
            'status' => ['required', 'in:' . implode(',', array_keys(CampusBanner::statusOptions()))],
            'publish_at' => ['nullable', 'date'],
            'sort_order' => ['required', 'integer', 'min:0'],
            'is_active' => ['nullable', 'boolean'],
            'is_featured' => ['nullable', 'boolean'],
        ]) + $this->workflowFields($request);
    }

    protected function workflowFields(Request $request): array
    {
        $status = $request->input('status', CampusBanner::STATUS_DRAFT);
        $publishAt = $request->input('publish_at');

        if ($status === CampusBanner::STATUS_DRAFT) {
            $publishAt = null;
        }

        if (in_array($status, [CampusBanner::STATUS_PUBLISHED, CampusBanner::STATUS_SCHEDULED], true) && blank($publishAt)) {
            $publishAt = now();
        }

        if ($status === CampusBanner::STATUS_PUBLISHED && $publishAt && now()->lt($publishAt)) {
            $status = CampusBanner::STATUS_SCHEDULED;
        }

        return [
            'status' => $status,
            'publish_at' => $publishAt,
            'is_active' => in_array($status, [CampusBanner::STATUS_PUBLISHED, CampusBanner::STATUS_SCHEDULED], true) && (! $publishAt || now()->gte($publishAt)),
            'is_featured' => $request->boolean('is_featured'),
        ];
    }
}
