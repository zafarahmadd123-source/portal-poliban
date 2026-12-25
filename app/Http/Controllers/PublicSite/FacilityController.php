<?php

namespace App\Http\Controllers\PublicSite;

use App\Http\Controllers\Controller;
use App\Http\Controllers\PublicSite\Concerns\ProvidesPortalSampleData;

class FacilityController extends Controller
{
    use ProvidesPortalSampleData;

    public function index()
    {
        return view('public.facilities.index', [
            'facilities' => collect($this->facilities()),
        ]);
    }
}
