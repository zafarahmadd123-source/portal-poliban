<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\InternshipRequest;
use App\Models\Internship;
use App\Models\Partner;
use App\Support\SlugGenerator;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class InternshipController extends Controller
{
    public function index(Request $request): View
    {
        Gate::authorize('viewAny', Internship::class);

        $search = trim((string) $request->query('q', ''));
        $partnerFilter = trim((string) $request->query('partner', ''));
        $statusFilter = trim((string) $request->query('status', ''));

        $internships = Internship::query()
            ->with('partner')
            ->when($search !== '', fn ($query) => $query->where(function ($query) use ($search) {
                $query->whereLike('title', "%{$search}%")
                    ->orWhereLike('location', "%{$search}%")
                    ->orWhereLike('description', "%{$search}%");
            }))
            ->when($partnerFilter !== '', fn ($query) => $query->whereHas('partner', fn ($partnerQuery) => $partnerQuery->where('slug', $partnerFilter)))
            ->when($statusFilter !== '', fn ($query) => $query->where('status', $statusFilter))
            ->latest('deadline')
            ->paginate(10)
            ->withQueryString();

        return view('admin.internships.index', [
            'internships' => $internships,
            'partners' => Partner::orderBy('name')->get(),
            'search' => $search,
            'partnerFilter' => $partnerFilter,
            'statusFilter' => $statusFilter,
        ]);
    }

    public function create(): View
    {
        Gate::authorize('create', Internship::class);

        return view('admin.internships.create', [
            'internship' => new Internship(['status' => 'aktif', 'deadline' => now()->addMonth()->toDateString()]),
            'partners' => Partner::orderBy('name')->get(),
        ]);
    }

    public function store(InternshipRequest $request): RedirectResponse
    {
        Gate::authorize('create', Internship::class);

        $data = $request->validated();
        $data['slug'] = ($data['slug'] ?? null) ?: SlugGenerator::generate(Internship::class, $data['title']);

        Internship::create($data);

        return redirect()->route('admin.internships.index')->with('status', 'Lowongan magang berhasil ditambahkan.');
    }

    public function edit(Internship $internship): View
    {
        Gate::authorize('update', $internship);

        return view('admin.internships.edit', [
            'internship' => $internship,
            'partners' => Partner::orderBy('name')->get(),
        ]);
    }

    public function update(InternshipRequest $request, Internship $internship): RedirectResponse
    {
        Gate::authorize('update', $internship);

        $data = $request->validated();

        if (empty($data['slug'])) {
            unset($data['slug']);
        }

        $internship->update($data);

        return redirect()->route('admin.internships.index')->with('status', 'Lowongan magang berhasil diperbarui.');
    }

    public function destroy(Internship $internship): RedirectResponse
    {
        Gate::authorize('delete', $internship);

        $internship->delete();

        return redirect()->route('admin.internships.index')->with('status', 'Lowongan magang berhasil dihapus.');
    }
}
