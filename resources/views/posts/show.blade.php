@extends('layouts.app')

@section('title', $post->title.' | TAU Dispatch')

@section('content')
    <div class="mx-auto max-w-3xl px-6 py-8 sm:px-10 sm:py-10">
        {{-- Breadcrumb & status --}}
        <div class="mb-5 flex flex-wrap items-center justify-between gap-3 text-xs text-ink-400">
            <div class="flex items-center gap-2">
                <a href="{{ route('home') }}" class="text-skyline hover:underline">Main feed</a>
                <span>/</span>
                <a href="{{ route('home', ['category' => $post->category->slug]) }}" class="text-skyline hover:underline">
                    {{ $post->category->name }}
                </a>
                @if (! $post->isPublished())
                    <span class="rounded border border-lantern/50 bg-lantern/15 px-2 py-0.5 font-mono text-[11px] text-lantern">
                        Draft
                    </span>
                @endif
            </div>

            @can('update', $post)
                <div class="flex items-center gap-2">
                    @if (Route::has('posts.edit'))
                        <a
                            href="{{ route('posts.edit', $post) }}"
                            class="rounded-md border border-twilight-700 bg-twilight-850 px-3 py-1 text-xs font-medium text-ink-100 transition hover:border-lantern hover:text-lantern"
                        >
                            Edit post
                        </a>
                    @endif
                    @if (Route::has('posts.destroy'))
                        <form
                            method="POST"
                            action="{{ route('posts.destroy', $post) }}"
                            onsubmit="return confirm('Delete this post permanently?');"
                        >
                            @csrf
                            @method('DELETE')
                            <button
                                type="submit"
                                class="cursor-pointer rounded-md border border-rose-500/40 bg-rose-500/10 px-3 py-1 text-xs font-medium text-rose-300 transition hover:bg-rose-500/20"
                            >
                                Delete
                            </button>
                        </form>
                    @endif
                </div>
            @endcan
        </div>

        {{-- Article header --}}
        <h1 class="text-2xl font-bold leading-tight tracking-tight text-ink-100 sm:text-4xl">
            {{ $post->title }}
        </h1>

        <div class="mt-4 flex flex-wrap items-center gap-x-4 gap-y-2 border-b border-twilight-700/80 pb-6 text-sm text-ink-400">
            <div class="flex items-center gap-2.5">
                <span class="inline-flex h-8 w-8 items-center justify-center rounded-full bg-twilight-800 font-mono text-xs font-semibold text-lantern">
                    {{ strtoupper(substr($post->user->name, 0, 1)) }}
                </span>
                <div>
                    <p class="font-medium text-ink-100">{{ $post->user->name }}</p>
                    <p class="font-mono text-xs text-ink-400">
                        {{ $post->published_at ? $post->published_at->format('M j, Y') : 'Unpublished draft' }}
                        ({{ $post->readingTimeMinutes() }} min read)
                    </p>
                </div>
            </div>
        </div>

        @if ($post->featuredImageUrl())
            <figure class="my-7 overflow-hidden rounded-lg border border-twilight-700">
                <img
                    src="{{ $post->featuredImageUrl() }}"
                    alt="{{ $post->title }}"
                    class="max-h-[420px] w-full object-cover"
                >
            </figure>
        @endif

        {{-- Reading body --}}
        <div class="mt-7 space-y-5 text-[16px] leading-[1.8] text-ink-100/95">
            @foreach (preg_split("/\r\n|\n|\r/", $post->body) as $paragraph)
                @if (trim($paragraph) !== '')
                    <p>{{ $paragraph }}</p>
                @endif
            @endforeach
        </div>

        {{-- Comments section --}}
        <section id="comments" class="mt-12 border-t border-twilight-700/80 pt-8">
            <h2 class="text-lg font-bold text-ink-100">
                Comments ({{ $post->comments_count }})
            </h2>

            @auth
                @if (Route::has('comments.store'))
                    <form method="POST" action="{{ route('comments.store', $post) }}" class="mt-4">
                        @csrf
                        <label for="comment-body" class="sr-only">Write a comment</label>
                        <textarea
                            id="comment-body"
                            name="body"
                            rows="3"
                            required
                            placeholder="Add a clear, helpful comment..."
                            class="w-full rounded-lg border border-twilight-700 bg-twilight-950/80 p-3.5 text-sm text-ink-100 placeholder:text-ink-400 focus:border-lantern focus:outline-none"
                        >{{ old('body') }}</textarea>
                        @error('body')
                            <p class="mt-1.5 text-xs text-rose-300">{{ $message }}</p>
                        @enderror
                        <div class="mt-3 flex justify-end">
                            <button
                                type="submit"
                                class="cursor-pointer rounded-full bg-lantern px-5 py-2 text-xs font-semibold text-twilight-950 transition hover:bg-[#f0aa64]"
                            >
                                Post comment
                            </button>
                        </div>
                    </form>
                @endif
            @else
                <div class="mt-4 rounded-lg border border-twilight-700/80 bg-twilight-850/60 p-4 text-sm text-ink-300">
                    @if (Route::has('login'))
                        <a href="{{ route('login') }}" class="font-medium text-lantern hover:underline">Log in</a>
                        or
                        <a href="{{ route('register') }}" class="font-medium text-skyline hover:underline">create an account</a>
                        to join the discussion.
                    @endif
                </div>
            @endauth

            <div class="mt-6 divide-y divide-twilight-700/70">
                @forelse ($post->comments as $comment)
                    <div class="py-5">
                        <div class="flex items-start justify-between gap-4">
                            <div class="flex items-center gap-2 text-xs text-ink-400">
                                <span class="inline-flex h-6 w-6 items-center justify-center rounded-full bg-twilight-800 font-mono text-[10px] font-semibold text-skyline">
                                    {{ strtoupper(substr($comment->user->name, 0, 1)) }}
                                </span>
                                <span class="font-medium text-ink-100">{{ $comment->user->name }}</span>
                                <span class="font-mono">{{ $comment->created_at->diffForHumans() }}</span>
                            </div>

                            @can('delete', $comment)
                                @if (Route::has('comments.destroy'))
                                    <form
                                        method="POST"
                                        action="{{ route('comments.destroy', $comment) }}"
                                        onsubmit="return confirm('Remove this comment?');"
                                    >
                                        @csrf
                                        @method('DELETE')
                                        <button
                                            type="submit"
                                            class="cursor-pointer text-xs text-rose-300/85 transition hover:text-rose-200"
                                        >
                                            Delete
                                        </button>
                                    </form>
                                @endif
                            @endcan
                        </div>
                        <p class="mt-2.5 pl-8 text-sm leading-relaxed text-ink-300">
                            {{ $comment->body }}
                        </p>
                    </div>
                @empty
                    <p class="py-6 text-sm text-ink-400">No comments yet. Be the first to reply.</p>
                @endforelse
            </div>
        </section>

        @if ($relatedPosts->isNotEmpty())
            <section class="mt-10 border-t border-twilight-700/80 pt-7">
                <h3 class="mb-4 text-xs font-semibold uppercase tracking-wider text-ink-400">
                    More in {{ $post->category->name }}
                </h3>
                <div class="grid grid-cols-1 gap-4 sm:grid-cols-3">
                    @foreach ($relatedPosts as $related)
                        <a
                            href="{{ route('posts.show', $related) }}"
                            class="rounded-lg border border-twilight-700/80 bg-twilight-850/60 p-4 transition hover:border-lantern/60"
                        >
                            <p class="text-sm font-semibold leading-snug text-ink-100">{{ $related->title }}</p>
                            <p class="mt-2 font-mono text-[11px] text-ink-400">{{ $related->user->name }}</p>
                        </a>
                    @endforeach
                </div>
            </section>
        @endif
    </div>
@endsection
