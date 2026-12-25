<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\PostRequest;
use App\Models\Post;
use App\Support\MediaStorage;
use App\Support\SlugGenerator;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class PostController extends Controller
{
    protected string $postType = 'berita';

    protected string $routePrefix = 'posts';

    protected string $viewPrefix = 'admin.posts';

    protected string $moduleTitle = 'Berita';

    public function index(Request $request): View
    {
        Gate::authorize('viewAny', Post::class);

        $search = trim((string) $request->query('q', ''));

        $posts = Post::query()
            ->with('author')
            ->where('type', $this->postType)
            ->when($search !== '', fn ($query) => $query->where(function ($query) use ($search) {
                $query->whereLike('title', "%{$search}%")
                    ->orWhereLike('category', "%{$search}%")
                    ->orWhereLike('excerpt', "%{$search}%");
            }))
            ->latest('published_at')
            ->latest('id')
            ->paginate(10)
            ->withQueryString();

        return view($this->viewPrefix.'.index', [
            'posts' => $posts,
            'search' => $search,
            'postType' => $this->postType,
            'routePrefix' => $this->routePrefix,
            'moduleTitle' => $this->moduleTitle,
        ]);
    }

    public function create(): View
    {
        Gate::authorize('create', Post::class);

        $post = new Post([
            'type' => $this->postType,
            'category' => $this->postType === 'pengumuman' ? 'Pengumuman' : 'Berita',
            'published_at' => now(),
        ]);

        return view($this->viewPrefix.'.create', [
            'post' => $post,
            'postType' => $this->postType,
            'routePrefix' => $this->routePrefix,
            'moduleTitle' => $this->moduleTitle,
        ]);
    }

    public function store(PostRequest $request): RedirectResponse
    {
        Gate::authorize('create', Post::class);

        $data = $request->validated();
        $data['type'] = $this->postType;
        $data['author_id'] = $request->user()->id;
        $data['category'] = ($data['category'] ?? null) ?: ($this->postType === 'pengumuman' ? 'Pengumuman' : 'Berita');
        $data['slug'] = ($data['slug'] ?? null) ?: SlugGenerator::generate(Post::class, $data['title']);

        if ($request->hasFile('image')) {
            $data['image'] = MediaStorage::store($request->file('image'), 'posts');
        } else {
            unset($data['image']);
        }

        Post::create($data);

        return redirect()->route('admin.'.$this->routePrefix.'.index')->with('status', $this->moduleTitle.' berhasil ditambahkan.');
    }

    public function edit(Post $post): View
    {
        abort_if($post->type !== $this->postType, 404);
        Gate::authorize('update', $post);

        return view($this->viewPrefix.'.edit', [
            'post' => $post,
            'postType' => $this->postType,
            'routePrefix' => $this->routePrefix,
            'moduleTitle' => $this->moduleTitle,
        ]);
    }

    public function update(PostRequest $request, Post $post): RedirectResponse
    {
        abort_if($post->type !== $this->postType, 404);
        Gate::authorize('update', $post);

        $data = $request->validated();
        $data['category'] = ($data['category'] ?? null) ?: ($this->postType === 'pengumuman' ? 'Pengumuman' : 'Berita');

        if (empty($data['slug'])) {
            unset($data['slug']);
        }

        if ($request->hasFile('image')) {
            MediaStorage::delete($post->image);
            $data['image'] = MediaStorage::store($request->file('image'), 'posts');
        } else {
            unset($data['image']);
        }

        $post->update($data);

        return redirect()->route('admin.'.$this->routePrefix.'.index')->with('status', $this->moduleTitle.' berhasil diperbarui.');
    }

    public function destroy(Post $post): RedirectResponse
    {
        abort_if($post->type !== $this->postType, 404);
        Gate::authorize('delete', $post);

        MediaStorage::delete($post->image);
        $post->delete();

        return redirect()->route('admin.'.$this->routePrefix.'.index')->with('status', $this->moduleTitle.' berhasil dihapus.');
    }
}
