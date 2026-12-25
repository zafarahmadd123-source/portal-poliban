<?php

namespace App\Http\Controllers\PublicSite;

use App\Http\Controllers\Controller;
use App\Http\Controllers\PublicSite\Concerns\ProvidesPortalSampleData;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;

class NewsController extends Controller
{
    use ProvidesPortalSampleData;

    public function index(Request $request)
    {
        $search = trim((string) $request->query('q', ''));
        $items = collect($this->newsItems());

        if ($search !== '') {
            $needle = mb_strtolower($search);

            $items = $items->filter(function (array $post) use ($needle) {
                $haystack = mb_strtolower(implode(' ', [
                    $post['title'],
                    $post['category'],
                    $post['excerpt'],
                    $post['author'],
                    implode(' ', $post['content']),
                ]));

                return str_contains($haystack, $needle);
            })->values();
        }

        $perPage = 6;
        $page = max(1, (int) $request->query('page', 1));

        $posts = new LengthAwarePaginator(
            $items->forPage($page, $perPage)->values(),
            $items->count(),
            $perPage,
            $page,
            [
                'path' => $request->url(),
                'query' => $request->query(),
            ]
        );

        return view('public.news.index', [
            'posts' => $posts,
            'search' => $search,
            'total' => $items->count(),
        ]);
    }

    public function show(string $slug)
    {
        $news = collect($this->newsItems());
        $post = $news->firstWhere('slug', $slug);

        abort_if($post === null, 404);

        $related = $news
            ->where('slug', '!=', $slug)
            ->take(3)
            ->values();

        return view('public.news.show', [
            'post' => $post,
            'related' => $related,
        ]);
    }
}
