<?php

namespace App\Http\Controllers\PublicSite;

use App\Http\Controllers\Controller;
use App\Models\Facility;
use App\Support\PortalPresenter;
use Illuminate\View\View;

class FacilityController extends Controller
{
    public function index(): View
    {
        $facilities = Facility::query()
            ->where('is_active', true)
            ->orderBy('name')
            ->get()
            ->map(fn (Facility $facility) => PortalPresenter::facility($facility));

        return view('public.facilities.index', [
            'facilities' => $facilities,
        ]);
    }
}
