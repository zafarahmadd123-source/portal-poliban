<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\GreetingRequest;
use App\Models\Page;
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

        Page::updateOrCreate(
            ['slug' => 'sambutan-pimpinan'],
            [
                'title' => $request->validated('title'),
                'content' => $request->validated('content'),
                'is_published' => $request->boolean('is_published'),
            ]
        );

        return redirect()->route('admin.greeting.edit')->with('status', 'Sambutan pimpinan berhasil diperbarui.');
    }
}
