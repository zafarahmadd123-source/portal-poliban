<?php

namespace App\Http\Controllers\PublicSite;

use App\Http\Controllers\Controller;
use App\Http\Controllers\PublicSite\Concerns\ProvidesPortalSampleData;

class StudyProgramController extends Controller
{
    use ProvidesPortalSampleData;

    public function index()
    {
        $programs = collect($this->studyPrograms());

        return view('public.study-programs.index', [
            'programs' => $programs,
            'departments' => $programs->pluck('department')->unique()->values(),
        ]);
    }

    public function show(string $slug)
    {
        $program = collect($this->studyPrograms())->firstWhere('slug', $slug);

        abort_if($program === null, 404);

        $related = collect($this->studyPrograms())
            ->where('slug', '!=', $slug)
            ->take(3)
            ->values();

        return view('public.study-programs.show', [
            'program' => $program,
            'related' => $related,
        ]);
    }
}
