<?php

namespace App\Http\Controllers\OperatorInformasi;

use App\Http\Controllers\Controller;
use App\Models\AppSetting;
use Illuminate\Http\Request;

class HomepageContentController extends Controller
{
    public function edit()
    {
        return view('operator_informasi.homepage.edit', [
            'hero' => AppSetting::value('homepage_hero', []),
            'about' => AppSetting::value('homepage_about', []),
            'programs' => AppSetting::value('homepage_programs', []),
            'statistics' => AppSetting::value('homepage_statistics', []),
            'news' => AppSetting::value('homepage_news', []),
            'cta' => AppSetting::value('homepage_cta', []),
            'footer' => AppSetting::value('homepage_footer', []),
        ]);
    }

    public function update(Request $request)
    {
        $validated = $request->validate([
            'hero.badge' => ['required', 'string', 'max:120'],
            'hero.title' => ['required', 'string', 'max:255'],
            'hero.description' => ['required', 'string', 'max:1200'],
            'hero.primary_label' => ['required', 'string', 'max:80'],
            'hero.primary_url' => ['required', 'string', 'max:255'],
            'hero.secondary_label' => ['required', 'string', 'max:80'],
            'hero.secondary_url' => ['required', 'string', 'max:255'],
            'hero.portal_label' => ['required', 'string', 'max:120'],
            'hero.image_title' => ['required', 'string', 'max:160'],
            'hero.image_caption' => ['required', 'string', 'max:500'],
            'hero.image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:3072'],

            'about.badge' => ['required', 'string', 'max:120'],
            'about.title' => ['required', 'string', 'max:255'],
            'about.intro' => ['required', 'string', 'max:1200'],
            'about.description' => ['required', 'string', 'max:1200'],
            'about.vision_title' => ['required', 'string', 'max:120'],
            'about.vision_body' => ['required', 'string', 'max:600'],
            'about.mission_title' => ['required', 'string', 'max:120'],
            'about.mission_body' => ['required', 'string', 'max:600'],
            'about.highlight_label' => ['required', 'string', 'max:120'],
            'about.highlight_title' => ['required', 'string', 'max:160'],
            'about.image_title' => ['required', 'string', 'max:160'],
            'about.image_caption' => ['required', 'string', 'max:500'],
            'about.image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:3072'],

            'programs.badge' => ['required', 'string', 'max:120'],
            'programs.title' => ['required', 'string', 'max:255'],
            'programs.description' => ['required', 'string', 'max:900'],
            'programs.cta_label' => ['required', 'string', 'max:80'],

            'statistics.badge' => ['required', 'string', 'max:120'],
            'statistics.title' => ['required', 'string', 'max:255'],
            'statistics.description' => ['required', 'string', 'max:900'],
            'statistics.accreditation_title' => ['required', 'string', 'max:160'],
            'statistics.partnership_title' => ['required', 'string', 'max:160'],
            'statistics.service_title' => ['required', 'string', 'max:160'],

            'news.badge' => ['required', 'string', 'max:120'],
            'news.title' => ['required', 'string', 'max:255'],
            'news.description' => ['required', 'string', 'max:900'],
            'news.button_label' => ['required', 'string', 'max:80'],
            'news.button_url' => ['required', 'string', 'max:255'],

            'cta.badge' => ['required', 'string', 'max:120'],
            'cta.title' => ['required', 'string', 'max:255'],
            'cta.description' => ['required', 'string', 'max:900'],
            'cta.primary_label' => ['required', 'string', 'max:80'],
            'cta.primary_url' => ['required', 'string', 'max:255'],
            'cta.secondary_label' => ['required', 'string', 'max:80'],
            'cta.secondary_url' => ['required', 'string', 'max:255'],
            'cta.panel_title' => ['required', 'string', 'max:120'],
            'cta.highlight_text' => ['required', 'string', 'max:160'],

            'footer.brand_name' => ['required', 'string', 'max:120'],
            'footer.brand_city' => ['required', 'string', 'max:120'],
            'footer.description' => ['required', 'string', 'max:900'],
            'footer.address' => ['required', 'string', 'max:500'],
            'footer.email' => ['required', 'email', 'max:120'],
            'footer.phone' => ['required', 'string', 'max:80'],
            'footer.copyright_text' => ['required', 'string', 'max:255'],
        ]);

        $hero = $validated['hero'];
        $about = $validated['about'];

        $hero['image_path'] = $this->storeImage($request, 'hero.image', data_get($request->input('hero'), 'existing_image_path'));
        $about['image_path'] = $this->storeImage($request, 'about.image', data_get($request->input('about'), 'existing_image_path'));

        $statistics = array_merge($validated['statistics'], [
            'items' => collect(range(1, 4))->map(fn (int $index) => [
                'number' => (string) $request->input("statistics_items.$index.number"),
                'label' => (string) $request->input("statistics_items.$index.label"),
                'description' => (string) $request->input("statistics_items.$index.description"),
            ])->all(),
        ]);

        $news = array_merge($validated['news'], [
            'items' => collect(range(1, 3))->map(function (int $index) use ($request) {
                return [
                    'category' => (string) $request->input("news_items.$index.category"),
                    'title' => (string) $request->input("news_items.$index.title"),
                    'date' => (string) $request->input("news_items.$index.date"),
                    'summary' => (string) $request->input("news_items.$index.summary"),
                    'url' => (string) $request->input("news_items.$index.url"),
                    'image_path' => $this->storeImage($request, "news_images.$index", $request->input("news_items.$index.existing_image_path")),
                ];
            })->all(),
        ]);

        $cta = array_merge($validated['cta'], [
            'features' => collect(range(1, 6))
                ->map(fn (int $index) => trim((string) $request->input("cta_features.$index")))
                ->filter()
                ->values()
                ->all(),
        ]);

        $this->saveSetting('homepage_hero', $hero);
        $this->saveSetting('homepage_about', $about);
        $this->saveSetting('homepage_programs', $validated['programs']);
        $this->saveSetting('homepage_statistics', $statistics);
        $this->saveSetting('homepage_news', $news);
        $this->saveSetting('homepage_cta', $cta);
        $this->saveSetting('homepage_footer', $validated['footer']);
        $this->saveSetting('campus_address', $validated['footer']['address']);
        $this->saveSetting('campus_email', $validated['footer']['email']);
        $this->saveSetting('campus_phone', $validated['footer']['phone']);

        activityLog(
            'homepage-content-update',
            'Konten beranda kampus diperbarui',
            'Operator informasi memperbarui konten halaman utama kampus.',
            'success'
        );

        return back()->with('success', 'Konten halaman utama berhasil diperbarui.');
    }

    protected function saveSetting(string $key, mixed $value): void
    {
        $definition = AppSetting::definitions()[$key] ?? null;

        if (! $definition) {
            return;
        }

        AppSetting::query()->updateOrCreate(
            ['key' => $key],
            [
                'value' => is_array($value) ? json_encode($value, JSON_UNESCAPED_UNICODE) : (string) $value,
                'type' => $definition['type'],
                'label' => $definition['label'],
                'group' => $definition['group'],
                'description' => $definition['description'],
            ]
        );
    }

    protected function storeImage(Request $request, string $key, ?string $existing = null): ?string
    {
        if ($request->hasFile($key)) {
            return $request->file($key)->store('homepage', 'public');
        }

        return $existing;
    }
}
