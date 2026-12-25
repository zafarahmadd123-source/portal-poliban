<?php

namespace App\Http\Controllers\PublicSite;

use App\Http\Controllers\Controller;
use App\Http\Controllers\PublicSite\Concerns\ProvidesPortalSampleData;

class ProfileController extends Controller
{
    use ProvidesPortalSampleData;

    public function index()
    {
        return view('public.profile', [
            'profile' => $this->profileData(),
            'stats' => $this->institutionStats(),
        ]);
    }
}
