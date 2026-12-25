<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\SiteLinkRequest;
use App\Models\SiteLink;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class SiteLinkController extends Controller
{
    public function index(Request $request): View
    {
        Gate::authorize('viewAny', SiteLink::class);

        $search = trim((string) $request->query('q', ''));

        $links = SiteLink::query()
            ->when($search !== '', fn ($query) => $query->where(function ($query) use ($search) {
                $query->whereLike('label', "%{$search}%")
                    ->orWhereLike('url', "%{$search}%")
                    ->orWhereLike('category', "%{$search}%");
            }))
            ->orderBy('sort_order')
            ->orderBy('label')
            ->paginate(10)
            ->withQueryString();

        return view('admin.site-links.index', [
            'links' => $links,
            'search' => $search,
        ]);
    }

    public function create(): View
    {
        Gate::authorize('create', SiteLink::class);

        return view('admin.site-links.create', [
            'link' => new SiteLink(['is_active' => true, 'sort_order' => 0]),
        ]);
    }

    public function store(SiteLinkRequest $request): RedirectResponse
    {
        Gate::authorize('create', SiteLink::class);

        $data = $request->validated();
        $data['is_active'] = $request->boolean('is_active');
        $data['sort_order'] = $data['sort_order'] ?? 0;

        SiteLink::create($data);

        return redirect()->route('admin.site-links.index')->with('status', 'Tautan sistem berhasil ditambahkan.');
    }

    public function edit(SiteLink $siteLink): View
    {
        Gate::authorize('update', $siteLink);

        return view('admin.site-links.edit', [
            'link' => $siteLink,
        ]);
    }

    public function update(SiteLinkRequest $request, SiteLink $siteLink): RedirectResponse
    {
        Gate::authorize('update', $siteLink);

        $data = $request->validated();
        $data['is_active'] = $request->boolean('is_active');
        $data['sort_order'] = $data['sort_order'] ?? 0;

        $siteLink->update($data);

        return redirect()->route('admin.site-links.index')->with('status', 'Tautan sistem berhasil diperbarui.');
    }

    public function destroy(SiteLink $siteLink): RedirectResponse
    {
        Gate::authorize('delete', $siteLink);

        $siteLink->delete();

        return redirect()->route('admin.site-links.index')->with('status', 'Tautan sistem berhasil dihapus.');
    }
}
