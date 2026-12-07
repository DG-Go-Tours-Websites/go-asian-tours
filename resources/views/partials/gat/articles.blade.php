{{-- "Our Articles": three article cards, as on goasiantours.com. Vars: $posts (collection), $title (optional) --}}
@php $list = collect($posts ?? [])->take(3); @endphp
@if($list->isNotEmpty())
<section class="bg-white py-20 lg:pb-24 lg:pt-[5.6rem]" aria-labelledby="articles-title">
    <div class="container-x">
        @include('partials.gat.title', ['id' => 'articles-title', 'title' => $title ?? 'Our Articles'])
        <div data-carousel="md" class="-mx-4 mt-12 flex snap-x snap-mandatory gap-5 overflow-x-auto px-4 pb-4 [scrollbar-width:none] [&::-webkit-scrollbar]:hidden md:mx-0 md:grid md:grid-cols-3 md:gap-[1.875rem] md:overflow-visible md:px-0 lg:mt-[6.4rem]">
            @foreach($list as $post)
                <article class="flex w-[85%] shrink-0 snap-start flex-col bg-brand-mist md:w-auto">
                    <a href="{{ route('blog.show', $post->slug) }}" class="block h-56 overflow-hidden bg-brand-frost sm:h-[17.5rem]" tabindex="-1" aria-hidden="true">
                        @if($post->image)<x-picture :path="$post->image" alt="" sizes="(min-width: 768px) 30vw, 85vw" class="h-full w-full object-cover transition duration-700 hover:scale-105"/>@endif
                    </a>
                    <div class="flex flex-1 flex-col px-5 pb-5 pt-12">
                        <h3 class="font-display text-lg font-bold uppercase leading-tight text-brand-teal"><a href="{{ route('blog.show', $post->slug) }}" class="hover:text-brand-copper">{{ $post->title }}</a></h3>
                        @if($post->excerpt)<p class="mt-3 text-[0.9375rem] leading-snug">{{ \Illuminate\Support\Str::limit($post->excerpt, 120) }}</p>@endif
                        <div class="mt-auto flex items-center justify-between gap-3 border-t border-ink/20 pt-4">
                            <span class="inline-flex items-center gap-1.5 text-sm"><x-icon name="calendar" class="size-4"/>{{ $post->published_at?->format('F j, Y') }}</span>
                            <a href="{{ route('blog.show', $post->slug) }}" class="btn btn-teal btn-sm min-w-[9.75rem] text-lg normal-case">Read More<span class="sr-only">: {{ $post->title }}</span></a>
                        </div>
                    </div>
                </article>
            @endforeach
        </div>
    </div>
</section>
@endif
