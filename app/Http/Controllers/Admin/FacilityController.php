<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\FacilityRequest;
use App\Models\Facility;
use App\Support\MediaStorage;
use App\Support\SlugGenerator;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class FacilityController extends Controller
{
    public function index(Request $request): View
    {
        Gate::authorize('viewAny', Facility::class);

        $search = trim((string) $request->query('q', ''));

        $facilities = Facility::query()
            ->when($search !== '', fn ($query) => $query->where(function ($query) use ($search) {
                $query->whereLike('name', "%{$search}%")
                    ->orWhereLike('category', "%{$search}%")
                    ->orWhereLike('location', "%{$search}%");
            }))
            ->orderBy('name')
            ->paginate(10)
            ->withQueryString();

        return view('admin.facilities.index', [
            'facilities' => $facilities,
            'search' => $search,
        ]);
    }

    public function create(): View
    {
        Gate::authorize('create', Facility::class);

        return view('admin.facilities.create', [
            'facility' => new Facility(['is_active' => true]),
        ]);
    }

    public function store(FacilityRequest $request): RedirectResponse
    {
        Gate::authorize('create', Facility::class);

        $data = $this->prepareData($request);
        $data['slug'] = ($data['slug'] ?? null) ?: SlugGenerator::generate(Facility::class, $data['name']);

        Facility::create($data);

        return redirect()->route('admin.facilities.index')->with('status', 'Fasilitas berhasil ditambahkan.');
    }

    public function edit(Facility $facility): View
    {
        Gate::authorize('update', $facility);

        return view('admin.facilities.edit', [
            'facility' => $facility,
        ]);
    }

    public function update(FacilityRequest $request, Facility $facility): RedirectResponse
    {
        Gate::authorize('update', $facility);

        $data = $this->prepareData($request, $facility);

        if (empty($data['slug'])) {
            unset($data['slug']);
        }

        $facility->update($data);

        return redirect()->route('admin.facilities.index')->with('status', 'Fasilitas berhasil diperbarui.');
    }

    public function destroy(Facility $facility): RedirectResponse
    {
        Gate::authorize('delete', $facility);

        MediaStorage::delete($facility->image);
        $facility->delete();

        return redirect()->route('admin.facilities.index')->with('status', 'Fasilitas berhasil dihapus.');
    }

    /**
     * @return array<string, mixed>
     */
    private function prepareData(FacilityRequest $request, ?Facility $facility = null): array
    {
        $data = $request->validated();
        $data['is_active'] = $request->boolean('is_active');

        if ($request->hasFile('image')) {
            if ($facility) {
                MediaStorage::delete($facility->image);
            }
            $data['image'] = MediaStorage::store($request->file('image'), 'facilities');
        } else {
            unset($data['image']);
        }

        return $data;
    }
}
