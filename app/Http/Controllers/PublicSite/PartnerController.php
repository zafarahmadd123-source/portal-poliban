<?php

namespace App\Http\Controllers\PublicSite;

use App\Http\Controllers\Controller;
use App\Http\Controllers\PublicSite\Concerns\ProvidesPortalSampleData;

class PartnerController extends Controller
{
    use ProvidesPortalSampleData;

    public function index()
    {
        $partners = collect($this->partners())->sortBy('name')->values();

        return view('public.partners.index', [
            'partners' => $partners,
            'industries' => $partners->pluck('industry')->unique()->values(),
            'activeCount' => $partners->where('is_active', true)->count(),
        ]);
    }
}
