{{-- "Our Articles": three article cards, as on goasiantours.com. Vars: $posts (collection), $title (optional) --}}
@php $list = collect($posts ?? [])->take(3); @endphp
@if($list->isNotEmpty())
<section class="bg-white py-20 sm:py-24" aria-labelledby="articles-title">
    <div class="container-x">
        @include('partials.gat.title', ['id' => 'articles-title', 'title' => $title ?? 'Our Articles'])
        <div data-carousel="md" class="-mx-4 mt-12 flex snap-x snap-mandatory gap-5 overflow-x-auto px-4 pb-4 [scrollbar-width:none] [&::-webkit-scrollbar]:hidden md:mx-0 md:grid md:grid-cols-3 md:overflow-visible md:px-0">
            @foreach($list as $post)
                <article class="flex w-[85%] shrink-0 snap-start flex-col bg-brand-mist md:w-auto">
                    <a href="{{ route('blog.show', $post->slug) }}" class="block aspect-[3/2] overflow-hidden bg-brand-frost" tabindex="-1" aria-hidden="true">
                        @if($post->image)<x-picture :path="$post->image" alt="" sizes="(min-width: 768px) 30vw, 85vw" class="h-full w-full object-cover transition duration-700 hover:scale-105"/>@endif
                    </a>
                    <div class="flex flex-1 flex-col p-5">
                        <h3 class="font-display text-lg uppercase leading-snug text-brand-teal"><a href="{{ route('blog.show', $post->slug) }}" class="hover:text-brand-copper">{{ $post->title }}</a></h3>
                        @if($post->excerpt)<p class="mt-2 text-sm text-ink-soft">{{ \Illuminate\Support\Str::limit($post->excerpt, 120) }}</p>@endif
                        <div class="mt-auto flex items-center justify-between gap-3 border-t border-ink/15 pt-4 mt-5">
                            <span class="inline-flex items-center gap-1.5 text-xs text-ink-soft"><x-icon name="calendar" class="size-3.5"/>{{ $post->published_at?->format('F j, Y') }}</span>
                            <a href="{{ route('blog.show', $post->slug) }}" class="btn btn-teal btn-sm normal-case">Read More<span class="sr-only">: {{ $post->title }}</span></a>
                        </div>
                    </div>
                </article>
            @endforeach
        </div>
    </div>
</section>
@endif
