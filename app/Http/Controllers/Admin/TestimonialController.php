<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\TestimonialRequest;
use App\Models\Testimonial;
use App\Support\MediaStorage;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class TestimonialController extends Controller
{
    public function index(Request $request): View
    {
        Gate::authorize('viewAny', Testimonial::class);

        $search = trim((string) $request->query('q', ''));

        $testimonials = Testimonial::query()
            ->when($search !== '', fn ($query) => $query->where(function ($query) use ($search) {
                $query->whereLike('name', "%{$search}%")
                    ->orWhereLike('program', "%{$search}%")
                    ->orWhereLike('role', "%{$search}%");
            }))
            ->orderBy('sort_order')
            ->orderBy('name')
            ->paginate(10)
            ->withQueryString();

        return view('admin.testimonials.index', [
            'testimonials' => $testimonials,
            'search' => $search,
        ]);
    }

    public function create(): View
    {
        Gate::authorize('create', Testimonial::class);

        return view('admin.testimonials.create', [
            'testimonial' => new Testimonial(['is_active' => true, 'sort_order' => 0]),
        ]);
    }

    public function store(TestimonialRequest $request): RedirectResponse
    {
        Gate::authorize('create', Testimonial::class);

        $data = $this->prepareData($request);

        Testimonial::create($data);

        return redirect()->route('admin.testimonials.index')->with('status', 'Testimoni berhasil ditambahkan.');
    }

    public function edit(Testimonial $testimonial): View
    {
        Gate::authorize('update', $testimonial);

        return view('admin.testimonials.edit', [
            'testimonial' => $testimonial,
        ]);
    }

    public function update(TestimonialRequest $request, Testimonial $testimonial): RedirectResponse
    {
        Gate::authorize('update', $testimonial);

        $testimonial->update($this->prepareData($request, $testimonial));

        return redirect()->route('admin.testimonials.index')->with('status', 'Testimoni berhasil diperbarui.');
    }

    public function destroy(Testimonial $testimonial): RedirectResponse
    {
        Gate::authorize('delete', $testimonial);

        MediaStorage::delete($testimonial->photo);
        $testimonial->delete();

        return redirect()->route('admin.testimonials.index')->with('status', 'Testimoni berhasil dihapus.');
    }

    /**
     * @return array<string, mixed>
     */
    private function prepareData(TestimonialRequest $request, ?Testimonial $testimonial = null): array
    {
        $data = $request->validated();
        $data['is_active'] = $request->boolean('is_active');
        $data['sort_order'] = $data['sort_order'] ?? 0;

        if ($request->hasFile('photo')) {
            if ($testimonial) {
                MediaStorage::delete($testimonial->photo);
            }
            $data['photo'] = MediaStorage::store($request->file('photo'), 'testimonials');
        } else {
            unset($data['photo']);
        }

        return $data;
    }
}
