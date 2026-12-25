<?php

namespace App\Http\Controllers\PublicSite;

use App\Http\Controllers\Controller;
use App\Http\Controllers\PublicSite\Concerns\ProvidesPortalSampleData;
use Illuminate\Http\Request;

class InternshipController extends Controller
{
    use ProvidesPortalSampleData;

    public function index(Request $request)
    {
        $statusOptions = [
            'aktif' => 'Aktif',
            'ditutup' => 'Ditutup',
            'semua' => 'Semua status',
        ];

        $status = (string) $request->query('status', 'aktif');
        if (! array_key_exists($status, $statusOptions)) {
            $status = 'aktif';
        }

        $partnerSlug = trim((string) $request->query('partner', ''));
        $all = collect($this->internships());
        $partners = collect($this->partners())
            ->where('is_active', true)
            ->sortBy('name')
            ->values();

        $internships = $all
            ->when($status !== 'semua', fn ($items) => $items->where('status', $status))
            ->when($partnerSlug !== '', fn ($items) => $items->filter(
                fn (array $item) => $item['partner'] !== null && $item['partner']['slug'] === $partnerSlug
            ))
            ->sortBy('deadline_iso')
            ->values();

        return view('public.internships.index', [
            'internships' => $internships,
            'partners' => $partners,
            'statusOptions' => $statusOptions,
            'filters' => [
                'status' => $status,
                'partner' => $partnerSlug,
            ],
            'activeCount' => $all->where('status', 'aktif')->count(),
            'closedCount' => $all->where('status', 'ditutup')->count(),
        ]);
    }

    public function show(string $slug)
    {
        $all = collect($this->internships());
        $internship = $all->firstWhere('slug', $slug);

        abort_if($internship === null, 404);

        $related = $all
            ->where('slug', '!=', $slug)
            ->where('status', 'aktif')
            ->sortBy('deadline_iso')
            ->take(3)
            ->values();

        return view('public.internships.show', [
            'internship' => $internship,
            'related' => $related,
        ]);
    }
}
