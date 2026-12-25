<?php

namespace App\Http\Controllers\PublicSite;

use App\Http\Controllers\Controller;
use App\Models\Internship;
use App\Models\Partner;
use App\Support\PortalPresenter;
use Illuminate\Http\Request;
use Illuminate\View\View;

class InternshipController extends Controller
{
    public function index(Request $request): View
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

        $partners = Partner::query()
            ->where('is_active', true)
            ->orderBy('name')
            ->get()
            ->map(fn (Partner $partner) => PortalPresenter::partner($partner))
            ->values();

        $all = Internship::query()
            ->with('partner')
            ->whereHas('partner', fn ($query) => $query->where('is_active', true))
            ->orderBy('deadline')
            ->get()
            ->map(fn (Internship $internship) => PortalPresenter::internship($internship))
            ->values();

        $internships = $all
            ->when($status !== 'semua', fn ($items) => $items->where('status', $status))
            ->when($partnerSlug !== '', fn ($items) => $items->filter(
                fn (array $item) => ($item['partner']['slug'] ?? null) === $partnerSlug
            ))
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

    public function show(string $slug): View
    {
        $internshipModel = Internship::query()
            ->with('partner')
            ->whereHas('partner', fn ($query) => $query->where('is_active', true))
            ->where('slug', $slug)
            ->firstOrFail();

        $related = Internship::query()
            ->with('partner')
            ->whereHas('partner', fn ($query) => $query->where('is_active', true))
            ->where('status', 'aktif')
            ->where('slug', '!=', $slug)
            ->orderBy('deadline')
            ->take(3)
            ->get()
            ->map(fn (Internship $internship) => PortalPresenter::internship($internship));

        return view('public.internships.show', [
            'internship' => PortalPresenter::internship($internshipModel),
            'related' => $related,
        ]);
    }
}
