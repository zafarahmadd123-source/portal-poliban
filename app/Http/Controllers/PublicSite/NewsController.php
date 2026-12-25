<?php

namespace App\Http\Controllers\PublicSite;

use App\Http\Controllers\Controller;
use App\Models\Post;
use App\Support\PortalPresenter;
use Illuminate\Http\Request;
use Illuminate\View\View;

class NewsController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('q', ''));

        $query = Post::query()
            ->published()
            ->with('author')
            ->latest('published_at')
            ->latest('id');

        if ($search !== '') {
            $query->where(function ($query) use ($search) {
                $query->whereLike('title', "%{$search}%")
                    ->orWhereLike('category', "%{$search}%")
                    ->orWhereLike('excerpt', "%{$search}%")
                    ->orWhereLike('content', "%{$search}%")
                    ->orWhereHas('author', fn ($authorQuery) => $authorQuery->whereLike('name', "%{$search}%"));
            });
        }

        $posts = $query->paginate(6)->withQueryString();
        $posts->through(fn (Post $post) => PortalPresenter::post($post));

        return view('public.news.index', [
            'posts' => $posts,
            'search' => $search,
            'total' => $posts->total(),
        ]);
    }

    public function show(string $slug): View
    {
        $post = Post::query()
            ->published()
            ->with('author')
            ->where('slug', $slug)
            ->firstOrFail();

        $related = Post::query()
            ->published()
            ->with('author')
            ->where('slug', '!=', $slug)
            ->latest('published_at')
            ->latest('id')
            ->take(3)
            ->get()
            ->map(fn (Post $relatedPost) => PortalPresenter::post($relatedPost));

        return view('public.news.show', [
            'post' => PortalPresenter::post($post),
            'related' => $related,
        ]);
    }
}
