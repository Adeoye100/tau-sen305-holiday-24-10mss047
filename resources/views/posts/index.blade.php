@extends('layouts.app')

@section('title', $activeCategory ? $activeCategory->name.' | TAU Dispatch' : 'TAU Dispatch')

@section('content')
    <div class="grid grid-cols-1 divide-y divide-twilight-700/70 lg:grid-cols-[minmax(0,1fr)_300px] lg:divide-x lg:divide-y-0">
        {{-- Calm Medium-style editorial feed --}}
        <section class="p-6 sm:p-8">
            <div class="mb-6 flex flex-wrap items-baseline justify-between gap-3 border-b border-twilight-700/80 pb-4">
                <div>
                    <h2 class="text-xl font-bold tracking-tight text-ink-100 sm:text-2xl">
                        @if ($activeCategory)
                            {{ $activeCategory->name }}
                        @elseif ($search !== '')
                            Search results for "{{ $search }}"
                        @else
                            Latest stories
                        @endif
                    </h2>
                    @if ($activeCategory && $activeCategory->description)
                        <p class="mt-1 text-sm text-ink-400">{{ $activeCategory->description }}</p>
                    @elseif ($search !== '')
                        <p class="mt-1 text-sm text-ink-400">
                            Showing {{ $posts->total() }} {{ $posts->total() === 1 ? 'post' : 'posts' }} matching your query.
                        </p>
                    @endif
                </div>

                @if ($activeCategory || $search !== '')
                    <a
                        href="{{ route('home') }}"
                        class="text-xs font-medium text-skyline transition hover:text-lantern"
                    >
                        Clear filter
                    </a>
                @endif
            </div>

            @if ($posts->isEmpty())
                <div class="rounded-lg border border-twilight-700/80 bg-twilight-850/60 px-6 py-12 text-center">
                    <p class="text-base font-semibold text-ink-100">No published posts found</p>
                    <p class="mt-1.5 text-sm text-ink-400">
                        @if ($search !== '')
                            Try another keyword or clear your search filter.
                        @else
                            There are no published articles in this category yet.
                        @endif
                    </p>
                    <div class="mt-5 flex justify-center gap-3">
                        <a
                            href="{{ route('home') }}"
                            class="rounded-md border border-twilight-700 px-4 py-2 text-sm text-ink-100 transition hover:border-ink-400"
                        >
                            View all posts
                        </a>
                        @auth
                            @if (Route::has('posts.create'))
                                <a
                                    href="{{ route('posts.create') }}"
                                    class="rounded-md bg-lantern px-4 py-2 text-sm font-semibold text-twilight-950 transition hover:bg-[#f0aa64]"
                                >
                                    Write a post
                                </a>
                            @endif
                        @endauth
                    </div>
                </div>
            @else
                <div class="divide-y divide-twilight-700/75">
                    @foreach ($posts as $post)
                        <article class="py-7 first:pt-1 last:pb-2">
                            <div class="flex items-start justify-between gap-6">
                                <div class="min-w-0 flex-1">
                                    <div class="mb-2 flex flex-wrap items-center gap-x-2 gap-y-1 text-xs text-ink-400">
                                        <span class="inline-flex h-5 w-5 items-center justify-center rounded-full bg-twilight-800 font-mono text-[10px] font-semibold text-lantern">
                                            {{ strtoupper(substr($post->user->name, 0, 1)) }}
                                        </span>
                                        <span class="font-medium text-ink-300">{{ $post->user->name }}</span>
                                        <span>in</span>
                                        <a
                                            href="{{ route('home', ['category' => $post->category->slug]) }}"
                                            class="font-medium text-skyline transition hover:text-lantern"
                                        >
                                            {{ $post->category->name }}
                                        </a>
                                        <span class="font-mono text-ink-400">
                                            {{ $post->published_at?->format('M j, Y') }}
                                        </span>
                                    </div>

                                    <a href="{{ route('posts.show', $post) }}" class="group block">
                                        <h3 class="text-lg font-bold leading-snug tracking-tight text-ink-100 transition group-hover:text-lantern sm:text-xl">
                                            {{ $post->title }}
                                        </h3>
                                        <p class="mt-2 line-clamp-2 text-sm leading-relaxed text-ink-300">
                                            {{ $post->excerpt(180) }}
                                        </p>
                                    </a>

                                    <div class="mt-4 flex items-center gap-4 font-mono text-xs text-ink-400">
                                        <span>{{ $post->readingTimeMinutes() }} min read</span>
                                        <a
                                            href="{{ route('posts.show', $post) }}#comments"
                                            class="inline-flex items-center gap-1.5 transition hover:text-ink-100"
                                        >
                                            <svg class="h-3.5 w-3.5" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                                <path fill-rule="evenodd" d="M3.43 2.524A41.29 41.29 0 0 1 10 2c2.236 0 4.43.18 6.57.524 1.437.231 2.43 1.49 2.43 2.902v5.148c0 1.413-.993 2.67-2.43 2.902a41.102 41.102 0 0 1-3.55.414c-.28.02-.521.18-.643.413l-1.712 3.293a.75.75 0 0 1-1.33 0l-1.713-3.293a.783.783 0 0 0-.642-.413 41.108 41.108 0 0 1-3.55-.414C1.993 13.245 1 11.986 1 10.574V5.426c0-1.413.993-2.67 2.43-2.902Z" clip-rule="evenodd" />
                                            </svg>
                                            <span>{{ $post->comments_count }} {{ $post->comments_count === 1 ? 'comment' : 'comments' }}</span>
                                        </a>
                                    </div>
                                </div>

                                @if ($post->featuredImageUrl())
                                    <a href="{{ route('posts.show', $post) }}" class="hidden sm:block shrink-0">
                                        <img
                                            src="{{ $post->featuredImageUrl() }}"
                                            alt="{{ $post->title }}"
                                            class="h-24 w-36 rounded-md border border-twilight-700 object-cover transition hover:opacity-90"
                                        >
                                    </a>
                                @endif
                            </div>
                        </article>
                    @endforeach
                </div>

                @if ($posts->hasPages())
                    <div class="mt-8 border-t border-twilight-700/80 pt-5">
                        {{ $posts->links() }}
                    </div>
                @endif
            @endif
        </section>

        {{-- Calm right-hand rail (inspired by Medium reference 3.png) --}}
        <aside class="space-y-7 bg-twilight-950/35 p-6">
            <div class="rounded-lg border border-twilight-700/80 bg-twilight-850/90 p-5">
                <h3 class="text-sm font-semibold text-ink-100">Write on TAU Dispatch</h3>
                <p class="mt-2 text-xs leading-relaxed text-ink-400">
                    Share lab breakdowns, Laravel tips, or study notes with other students. Save drafts privately and publish when ready.
                </p>
                <div class="mt-4">
                    @auth
                        @if (Route::has('posts.create'))
                            <a
                                href="{{ route('posts.create') }}"
                                class="inline-block rounded-full bg-lantern px-4 py-1.5 text-xs font-semibold text-twilight-950 transition hover:bg-[#f0aa64]"
                            >
                                Start writing
                            </a>
                        @endif
                    @else
                        @if (Route::has('register'))
                            <a
                                href="{{ route('register') }}"
                                class="inline-block rounded-full bg-lantern px-4 py-1.5 text-xs font-semibold text-twilight-950 transition hover:bg-[#f0aa64]"
                            >
                                Create author account
                            </a>
                        @endif
                    @endauth
                </div>
            </div>

            <div>
                <h3 class="mb-4 text-xs font-semibold uppercase tracking-wider text-ink-400">
                    Recent dispatches
                </h3>
                <div class="space-y-4">
                    @foreach ($recentPicks as $pick)
                        <div>
                            <p class="text-xs text-ink-400">
                                {{ $pick->user->name }}
                                <span class="text-twilight-700">/</span>
                                <span class="text-skyline">{{ $pick->category->name }}</span>
                            </p>
                            <a
                                href="{{ route('posts.show', $pick) }}"
                                class="mt-1 block text-sm font-semibold leading-snug text-ink-100 transition hover:text-lantern"
                            >
                                {{ $pick->title }}
                            </a>
                            <p class="mt-1 font-mono text-[11px] text-ink-400">
                                {{ $pick->published_at?->format('M j') }}
                            </p>
                        </div>
                    @endforeach
                </div>
            </div>
        </aside>
    </div>
@endsection
