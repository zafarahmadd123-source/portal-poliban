<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\GreetingRequest;
use App\Models\Page;
use App\Support\MediaStorage;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class GreetingController extends Controller
{
    public function edit(): View
    {
        Gate::authorize('viewAny', Page::class);

        $page = Page::firstOrNew(
            ['slug' => 'sambutan-pimpinan'],
            ['title' => 'Sambutan Pimpinan', 'content' => '', 'is_published' => true]
        );

        return view('admin.greeting.edit', [
            'page' => $page,
        ]);
    }

    public function update(GreetingRequest $request): RedirectResponse
    {
        Gate::authorize('viewAny', Page::class);

        $page = Page::firstOrNew(
            ['slug' => 'sambutan-pimpinan'],
            ['title' => 'Sambutan Pimpinan', 'content' => '', 'is_published' => true]
        );

        $data = [
            'title' => $request->validated('title'),
            'director_name' => $request->validated('director_name'),
            'director_title' => $request->validated('director_title'),
            'content' => $request->validated('content'),
            'is_published' => $request->boolean('is_published'),
        ];

        if ($request->hasFile('image')) {
            MediaStorage::delete($page->image_path);
            $data['image_path'] = MediaStorage::store($request->file('image'), 'greeting');
        }

        $page->fill($data)->save();

        return redirect()->route('admin.greeting.edit')->with('status', 'Sambutan pimpinan berhasil diperbarui.');
    }
}
