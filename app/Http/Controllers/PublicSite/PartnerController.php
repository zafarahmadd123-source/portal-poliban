<?php

namespace App\Http\Controllers\PublicSite;

use App\Http\Controllers\Controller;
use App\Models\Partner;
use App\Support\PortalPresenter;
use Illuminate\View\View;

class PartnerController extends Controller
{
    public function index(): View
    {
        $partners = Partner::query()
            ->where('is_active', true)
            ->orderBy('name')
            ->get()
            ->map(fn (Partner $partner) => PortalPresenter::partner($partner))
            ->values();

        return view('public.partners.index', [
            'partners' => $partners,
            'industries' => $partners->pluck('industry')->unique()->values(),
            'activeCount' => $partners->count(),
        ]);
    }
}
