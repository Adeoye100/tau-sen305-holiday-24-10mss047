@extends('layouts.app')

@section('title', 'My posts | TAU Dispatch')

@section('content')
    <div class="p-6 sm:p-8">
        <div class="flex flex-wrap items-center justify-between gap-4 border-b border-twilight-700/80 pb-5">
            <div>
                <h1 class="text-2xl font-bold tracking-tight text-ink-100">My posts</h1>
                <p class="mt-1 text-sm text-ink-400">
                    Manage your published articles and private drafts.
                </p>
            </div>
            <a
                href="{{ route('posts.create') }}"
                class="rounded-full bg-lantern px-4 py-2 text-xs font-semibold text-twilight-950 transition hover:bg-[#f0aa64]"
            >
                New post
            </a>
        </div>

        {{-- Filter tabs --}}
        <div class="mt-5 flex flex-wrap items-center gap-2 border-b border-twilight-700/70 pb-4 text-xs">
            <a
                href="{{ route('dashboard') }}"
                class="rounded-md border px-3 py-1.5 font-medium transition {{ $statusFilter === '' ? 'border-lantern bg-lantern/15 text-lantern' : 'border-twilight-700 text-ink-300 hover:border-ink-400' }}"
            >
                All ({{ $counts['all'] }})
            </a>
            <a
                href="{{ route('dashboard', ['status' => 'published']) }}"
                class="rounded-md border px-3 py-1.5 font-medium transition {{ $statusFilter === 'published' ? 'border-lantern bg-lantern/15 text-lantern' : 'border-twilight-700 text-ink-300 hover:border-ink-400' }}"
            >
                Published ({{ $counts['published'] }})
            </a>
            <a
                href="{{ route('dashboard', ['status' => 'draft']) }}"
                class="rounded-md border px-3 py-1.5 font-medium transition {{ $statusFilter === 'draft' ? 'border-lantern bg-lantern/15 text-lantern' : 'border-twilight-700 text-ink-300 hover:border-ink-400' }}"
            >
                Drafts ({{ $counts['draft'] }})
            </a>
        </div>

        @if ($posts->isEmpty())
            <div class="mt-6 rounded-lg border border-twilight-700/80 bg-twilight-850/60 px-6 py-12 text-center">
                <p class="text-base font-semibold text-ink-100">No posts here yet</p>
                <p class="mt-1.5 text-sm text-ink-400">Start a draft or publish your first dispatch.</p>
                <a
                    href="{{ route('posts.create') }}"
                    class="mt-5 inline-block rounded-full bg-lantern px-5 py-2 text-xs font-semibold text-twilight-950 transition hover:bg-[#f0aa64]"
                >
                    Write a post
                </a>
            </div>
        @else
            <div class="divide-y divide-twilight-700/75">
                @foreach ($posts as $post)
                    <div class="flex flex-col justify-between gap-4 py-5 sm:flex-row sm:items-center">
                        <div class="min-w-0 flex-1">
                            <div class="flex flex-wrap items-center gap-2 text-xs">
                                @if ($post->isPublished())
                                    <span class="rounded border border-emerald-500/40 bg-emerald-500/10 px-2 py-0.5 font-mono text-[11px] text-emerald-300">
                                        Published
                                    </span>
                                @else
                                    <span class="rounded border border-lantern/45 bg-lantern/10 px-2 py-0.5 font-mono text-[11px] text-lantern">
                                        Draft
                                    </span>
                                @endif
                                <span class="text-skyline">{{ $post->category->name }}</span>
                                <span class="font-mono text-ink-400">
                                    Updated {{ $post->updated_at->diffForHumans() }}
                                </span>
                                <span class="font-mono text-ink-400">
                                    {{ $post->comments_count }} {{ $post->comments_count === 1 ? 'comment' : 'comments' }}
                                </span>
                            </div>

                            <a
                                href="{{ route('posts.show', $post) }}"
                                class="mt-2 block text-base font-bold text-ink-100 transition hover:text-lantern"
                            >
                                {{ $post->title }}
                            </a>
                        </div>

                        <div class="flex shrink-0 items-center gap-2">
                            <a
                                href="{{ route('posts.show', $post) }}"
                                class="rounded-md border border-twilight-700 px-3 py-1.5 text-xs text-ink-300 transition hover:border-ink-400 hover:text-ink-100"
                            >
                                View
                            </a>
                            <a
                                href="{{ route('posts.edit', $post) }}"
                                class="rounded-md border border-twilight-700 bg-twilight-850 px-3 py-1.5 text-xs font-medium text-ink-100 transition hover:border-lantern hover:text-lantern"
                            >
                                Edit
                            </a>
                            <form
                                method="POST"
                                action="{{ route('posts.destroy', $post) }}"
                                onsubmit="return confirm('Delete this post permanently?');"
                            >
                                @csrf
                                @method('DELETE')
                                <button
                                    type="submit"
                                    class="cursor-pointer rounded-md border border-rose-500/40 bg-rose-500/10 px-3 py-1.5 text-xs font-medium text-rose-300 transition hover:bg-rose-500/20"
                                >
                                    Delete
                                </button>
                            </form>
                        </div>
                    </div>
                @endforeach
            </div>

            @if ($posts->hasPages())
                <div class="mt-6 border-t border-twilight-700/80 pt-5">
                    {{ $posts->links() }}
                </div>
            @endif
        @endif
    </div>
@endsection
