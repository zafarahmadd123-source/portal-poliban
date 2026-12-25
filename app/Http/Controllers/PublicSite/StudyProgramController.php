<?php

namespace App\Http\Controllers\PublicSite;

use App\Http\Controllers\Controller;
use App\Models\StudyProgram;
use App\Support\PortalPresenter;
use Illuminate\View\View;

class StudyProgramController extends Controller
{
    public function index(): View
    {
        $programs = StudyProgram::query()
            ->where('is_active', true)
            ->orderBy('name')
            ->get()
            ->map(fn (StudyProgram $program) => PortalPresenter::studyProgram($program))
            ->values();

        return view('public.study-programs.index', [
            'programs' => $programs,
            'departments' => $programs->pluck('department')->unique()->values(),
        ]);
    }

    public function show(string $slug): View
    {
        $programModel = StudyProgram::query()
            ->where('is_active', true)
            ->where('slug', $slug)
            ->firstOrFail();

        $related = StudyProgram::query()
            ->where('is_active', true)
            ->where('slug', '!=', $slug)
            ->orderBy('name')
            ->take(3)
            ->get()
            ->map(fn (StudyProgram $program) => PortalPresenter::studyProgram($program));

        return view('public.study-programs.show', [
            'program' => PortalPresenter::studyProgram($programModel),
            'related' => $related,
        ]);
    }
}
