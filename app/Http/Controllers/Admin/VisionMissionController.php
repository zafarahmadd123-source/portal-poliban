<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\VisionMissionRequest;
use App\Models\Page;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class VisionMissionController extends Controller
{
    public function edit(): View
    {
        Gate::authorize('viewAny', Page::class);

        $pages = Page::whereIn('slug', ['visi', 'misi', 'profil'])->get()->keyBy('slug');

        return view('admin.vision-mission.edit', [
            'vision' => $pages->get('visi')?->content ?? '',
            'missions' => $pages->get('misi')?->content ?? '',
            'overview' => $pages->get('profil')?->content ?? '',
            'isPublished' => (bool) ($pages->get('visi')?->is_published ?? true),
        ]);
    }

    public function update(VisionMissionRequest $request): RedirectResponse
    {
        Gate::authorize('viewAny', Page::class);

        $published = $request->boolean('is_published');

        Page::updateOrCreate(
            ['slug' => 'visi'],
            ['title' => 'Visi', 'content' => $request->validated('vision'), 'is_published' => $published]
        );

        Page::updateOrCreate(
            ['slug' => 'misi'],
            ['title' => 'Misi', 'content' => $request->validated('missions'), 'is_published' => $published]
        );

        Page::updateOrCreate(
            ['slug' => 'profil'],
            ['title' => 'Profil Institusi', 'content' => $request->validated('overview'), 'is_published' => $published]
        );

        return redirect()->route('admin.vision-mission.edit')->with('status', 'Visi, misi, dan gambaran umum berhasil diperbarui.');
    }
}
