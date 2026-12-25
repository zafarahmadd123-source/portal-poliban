<?php

namespace App\Http\Controllers\PublicSite;

use App\Http\Controllers\Controller;
use App\Support\PortalPresenter;
use Illuminate\View\View;

class ProfileController extends Controller
{
    public function index(): View
    {
        return view('public.profile', [
            'profile' => PortalPresenter::profile(),
            'stats' => PortalPresenter::stats(),
        ]);
    }
}
