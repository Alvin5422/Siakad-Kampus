<?php

namespace App\Http\Controllers\OperatorInformasi;

use App\Http\Controllers\Controller;
use App\Models\CampusAnnouncement;
use App\Support\CampusSlug;
use Illuminate\Http\Request;

class AnnouncementController extends Controller
{
    public function index()
    {
        return view('operator_informasi.announcements.index', [
            'announcements' => CampusAnnouncement::query()->with('author')->latest('published_at')->latest()->get(),
        ]);
    }

    public function create()
    {
        return view('operator_informasi.announcements.form', [
            'announcement' => new CampusAnnouncement([
                'audience' => 'Umum',
                'status' => CampusAnnouncement::STATUS_DRAFT,
                'is_published' => false,
                'is_pinned' => false,
                'published_at' => now(),
            ]),
            'mode' => 'create',
        ]);
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);
        $data['author_id'] = $request->user()->id;

        $announcement = CampusAnnouncement::query()->create($data);

        activityLog('announcement-create', 'Pengumuman kampus ditambahkan', "Pengumuman \"{$announcement->title}\" berhasil dibuat.", 'success');

        return redirect()->route('operator-informasi.announcements.index')->with('success', 'Pengumuman berhasil ditambahkan.');
    }

    public function edit(CampusAnnouncement $announcement)
    {
        return view('operator_informasi.announcements.form', [
            'announcement' => $announcement,
            'mode' => 'edit',
        ]);
    }

    public function update(Request $request, CampusAnnouncement $announcement)
    {
        $data = $this->validated($request);

        $announcement->update($data);

        activityLog('announcement-update', 'Pengumuman kampus diperbarui', "Pengumuman \"{$announcement->title}\" berhasil diperbarui.", 'info');

        return redirect()->route('operator-informasi.announcements.index')->with('success', 'Pengumuman berhasil diperbarui.');
    }

    public function destroy(CampusAnnouncement $announcement)
    {
        $announcement->delete();

        activityLog('announcement-archive', 'Pengumuman kampus diarsipkan', "Pengumuman \"{$announcement->title}\" diarsipkan.", 'warning');

        return redirect()->route('operator-informasi.announcements.index')->with('success', 'Pengumuman berhasil diarsipkan.');
    }

    protected function validated(Request $request): array
    {
        return $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'slug' => ['nullable', 'string', 'max:160'],
            'audience' => ['required', 'string', 'max:120'],
            'summary' => ['required', 'string', 'max:500'],
            'body' => ['required', 'string'],
            'status' => ['required', 'in:' . implode(',', array_keys(CampusAnnouncement::statusOptions()))],
            'is_pinned' => ['nullable', 'boolean'],
            'published_at' => ['nullable', 'date'],
            'expires_at' => ['nullable', 'date', 'after_or_equal:published_at'],
            'meta_title' => ['nullable', 'string', 'max:160'],
            'meta_description' => ['nullable', 'string', 'max:320'],
        ]) + $this->workflowFields($request);
    }

    protected function workflowFields(Request $request): array
    {
        $status = $request->input('status', CampusAnnouncement::STATUS_DRAFT);
        $publishedAt = $request->input('published_at');

        if ($status === CampusAnnouncement::STATUS_DRAFT) {
            $publishedAt = null;
        }

        if (in_array($status, [CampusAnnouncement::STATUS_PUBLISHED, CampusAnnouncement::STATUS_SCHEDULED], true) && blank($publishedAt)) {
            $publishedAt = now();
        }

        if ($status === CampusAnnouncement::STATUS_PUBLISHED && $publishedAt && now()->lt($publishedAt)) {
            $status = CampusAnnouncement::STATUS_SCHEDULED;
        }

        return [
            'slug' => CampusSlug::unique(CampusAnnouncement::class, $request->input('slug') ?: $request->input('title'), $request->route('announcement')?->id),
            'status' => $status,
            'is_published' => in_array($status, [CampusAnnouncement::STATUS_PUBLISHED, CampusAnnouncement::STATUS_SCHEDULED], true),
            'is_pinned' => $request->boolean('is_pinned'),
            'published_at' => $publishedAt,
        ];
    }
}
