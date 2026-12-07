<?php

namespace App\Http\Controllers;

use App\Models\Post;
use App\Support\Seo;

class BlogController extends Controller
{
    public function index()
    {
        return view('blog.index', [
            'posts' => Post::published()->paginate(17),
            'seo' => Seo::make('Our Articles: Asia Travel Guides', 'Travel guides, itineraries and ideas for planning a luxury journey across Japan, Thailand, Vietnam, Singapore and the rest of Asia.', [
                'canonical' => route('blog.index'),
                'breadcrumbs' => [['name' => 'Home', 'url' => url('/')], ['name' => 'Travel guides', 'url' => route('blog.index')]],
            ]),
        ]);
    }

    public function show(Post $post)
    {
        abort_unless($post->is_published && $post->published_at?->isPast(), 404);

        return view('blog.show', [
            'post' => $post,
            'related' => Post::published()->where('id', '!=', $post->id)->when($post->category, fn ($q) => $q->where('category', $post->category))->take(3)->get(),
            'seo' => Seo::make($post->seo_title ?: $post->title, $post->meta_description ?: $post->excerpt, [
                'image' => $post->image, 'noindex' => $post->noindex, 'type' => 'article',
                'breadcrumbs' => [['name' => 'Home', 'url' => url('/')], ['name' => 'Travel guides', 'url' => route('blog.index')], ['name' => $post->title, 'url' => route('blog.show', $post->slug)]],
                'schema' => [['@context' => 'https://schema.org', '@type' => 'Article', 'headline' => $post->title, 'datePublished' => $post->published_at?->toIso8601String(), 'dateModified' => $post->updated_at->toIso8601String()]],
            ]),
        ]);
    }
}
