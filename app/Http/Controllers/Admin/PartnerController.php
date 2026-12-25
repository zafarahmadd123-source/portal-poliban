<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\PartnerRequest;
use App\Models\Partner;
use App\Support\MediaStorage;
use App\Support\SlugGenerator;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class PartnerController extends Controller
{
    public function index(Request $request): View
    {
        Gate::authorize('viewAny', Partner::class);

        $search = trim((string) $request->query('q', ''));

        $partners = Partner::query()
            ->withCount('internships')
            ->when($search !== '', fn ($query) => $query->where(function ($query) use ($search) {
                $query->whereLike('name', "%{$search}%")
                    ->orWhereLike('industry', "%{$search}%")
                    ->orWhereLike('description', "%{$search}%");
            }))
            ->orderBy('name')
            ->paginate(10)
            ->withQueryString();

        return view('admin.partners.index', [
            'partners' => $partners,
            'search' => $search,
        ]);
    }

    public function create(): View
    {
        Gate::authorize('create', Partner::class);

        return view('admin.partners.create', [
            'partner' => new Partner(['is_active' => true]),
        ]);
    }

    public function store(PartnerRequest $request): RedirectResponse
    {
        Gate::authorize('create', Partner::class);

        $data = $this->prepareData($request);
        $data['slug'] = ($data['slug'] ?? null) ?: SlugGenerator::generate(Partner::class, $data['name']);

        Partner::create($data);

        return redirect()->route('admin.partners.index')->with('status', 'Mitra industri berhasil ditambahkan.');
    }

    public function edit(Partner $partner): View
    {
        Gate::authorize('update', $partner);

        return view('admin.partners.edit', [
            'partner' => $partner,
        ]);
    }

    public function update(PartnerRequest $request, Partner $partner): RedirectResponse
    {
        Gate::authorize('update', $partner);

        $data = $this->prepareData($request, $partner);

        if (empty($data['slug'])) {
            unset($data['slug']);
        }

        $partner->update($data);

        return redirect()->route('admin.partners.index')->with('status', 'Mitra industri berhasil diperbarui.');
    }

    public function destroy(Partner $partner): RedirectResponse
    {
        Gate::authorize('delete', $partner);

        MediaStorage::delete($partner->logo);
        $partner->delete();

        return redirect()->route('admin.partners.index')->with('status', 'Mitra industri berhasil dihapus.');
    }

    /**
     * @return array<string, mixed>
     */
    private function prepareData(PartnerRequest $request, ?Partner $partner = null): array
    {
        $data = $request->validated();
        $data['is_active'] = $request->boolean('is_active');

        if ($request->hasFile('logo')) {
            if ($partner) {
                MediaStorage::delete($partner->logo);
            }
            $data['logo'] = MediaStorage::store($request->file('logo'), 'partners');
        } else {
            unset($data['logo']);
        }

        return $data;
    }
}
