<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StudyProgramRequest;
use App\Models\StudyProgram;
use App\Support\MediaStorage;
use App\Support\SlugGenerator;
use App\Support\Text;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class StudyProgramController extends Controller
{
    public function index(Request $request): View
    {
        Gate::authorize('viewAny', StudyProgram::class);

        $search = trim((string) $request->query('q', ''));

        $programs = StudyProgram::query()
            ->when($search !== '', fn ($query) => $query->where(function ($query) use ($search) {
                $query->whereLike('name', "%{$search}%")
                    ->orWhereLike('department', "%{$search}%")
                    ->orWhereLike('accreditation', "%{$search}%");
            }))
            ->orderBy('name')
            ->paginate(10)
            ->withQueryString();

        return view('admin.study-programs.index', [
            'programs' => $programs,
            'search' => $search,
        ]);
    }

    public function create(): View
    {
        Gate::authorize('create', StudyProgram::class);

        return view('admin.study-programs.create', [
            'program' => new StudyProgram(['is_active' => true, 'degree' => 'D4', 'icon_tone' => 'primary']),
        ]);
    }

    public function store(StudyProgramRequest $request): RedirectResponse
    {
        Gate::authorize('create', StudyProgram::class);

        $data = $this->prepareData($request);
        $data['slug'] = ($data['slug'] ?? null) ?: SlugGenerator::generate(StudyProgram::class, $data['name']);

        StudyProgram::create($data);

        return redirect()->route('admin.study-programs.index')->with('status', 'Program studi berhasil ditambahkan.');
    }

    public function edit(StudyProgram $studyProgram): View
    {
        Gate::authorize('update', $studyProgram);

        return view('admin.study-programs.edit', [
            'program' => $studyProgram,
        ]);
    }

    public function update(StudyProgramRequest $request, StudyProgram $studyProgram): RedirectResponse
    {
        Gate::authorize('update', $studyProgram);

        $data = $this->prepareData($request, $studyProgram);

        if (empty($data['slug'])) {
            unset($data['slug']);
        }

        $studyProgram->update($data);

        return redirect()->route('admin.study-programs.index')->with('status', 'Program studi berhasil diperbarui.');
    }

    public function destroy(StudyProgram $studyProgram): RedirectResponse
    {
        Gate::authorize('delete', $studyProgram);

        MediaStorage::delete($studyProgram->image);
        $studyProgram->delete();

        return redirect()->route('admin.study-programs.index')->with('status', 'Program studi berhasil dihapus.');
    }

    /**
     * @return array<string, mixed>
     */
    private function prepareData(StudyProgramRequest $request, ?StudyProgram $program = null): array
    {
        $data = $request->validated();
        $data['is_active'] = $request->boolean('is_active');
        $data['courses'] = Text::optionalLines($data['courses'] ?? null);
        $data['careers'] = Text::optionalLines($data['careers'] ?? null);

        if ($request->hasFile('image')) {
            if ($program) {
                MediaStorage::delete($program->image);
            }
            $data['image'] = MediaStorage::store($request->file('image'), 'study-programs');
        } else {
            unset($data['image']);
        }

        return $data;
    }
}
