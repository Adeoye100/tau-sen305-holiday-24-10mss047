<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'TAU Dispatch')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="text-ink-100 antialiased">
    <div class="dispatch-backdrop" aria-hidden="true"></div>

    {{-- Top global brand bar (Wiki.gg reference style) --}}
    <header class="sticky top-0 z-40 border-b border-twilight-700/80 bg-twilight-950/95 backdrop-blur-sm">
        <div class="mx-auto flex h-12 max-w-[1380px] items-center justify-between gap-4 px-4 sm:px-6">
            <a href="{{ route('home') }}" class="group flex items-center gap-2.5">
                <img
                    src="{{ asset('images/AD_white.jpeg') }}"
                    alt="Adept logo"
                    class="adept-logo-mark h-7 w-7 object-contain"
                >
                <span class="text-sm font-medium tracking-tight text-ink-100 transition group-hover:text-lantern">
                    Made by Adept
                </span>
            </a>

            <nav class="flex items-center gap-2 sm:gap-4 text-sm">
                @auth
                    @if (Route::has('posts.create'))
                        <a
                            href="{{ route('posts.create') }}"
                            class="inline-flex items-center gap-1.5 rounded-full bg-lantern px-3.5 py-1.5 text-xs font-semibold text-twilight-950 transition hover:bg-[#f0aa64]"
                        >
                            Write
                        </a>
                    @endif
                    @if (Route::has('dashboard'))
                        <a
                            href="{{ route('dashboard') }}"
                            class="hidden sm:inline-block text-ink-300 transition hover:text-ink-100"
                        >
                            Dashboard
                        </a>
                    @endif
                    <span class="hidden md:inline-block font-mono text-xs text-ink-400">
                        {{ auth()->user()->name }}
                    </span>
                    @if (Route::has('logout'))
                        <form method="POST" action="{{ route('logout') }}" class="inline">
                            @csrf
                            <button
                                type="submit"
                                class="cursor-pointer rounded-md border border-twilight-700 px-2.5 py-1 text-xs text-ink-300 transition hover:border-ink-400 hover:text-ink-100"
                            >
                                Log out
                            </button>
                        </form>
                    @endif
                @else
                    @if (Route::has('register'))
                        <a href="{{ route('register') }}" class="text-xs sm:text-sm text-ink-300 transition hover:text-ink-100">
                            Create account
                        </a>
                    @endif
                    @if (Route::has('login'))
                        <a
                            href="{{ route('login') }}"
                            class="rounded-md border border-twilight-700 bg-twilight-850 px-3 py-1 text-xs sm:text-sm font-medium text-ink-100 transition hover:border-lantern/70 hover:text-lantern"
                        >
                            Log in
                        </a>
                    @endif
                @endauth
            </nav>
        </div>
    </header>

    {{-- Open atmospheric Striker.otf title banner over background.png --}}
    <div class="mx-auto max-w-[1380px] px-4 pt-8 pb-6 text-center sm:pt-10 sm:pb-7">
        <a href="{{ route('home') }}" class="inline-block">
            <h1 class="dispatch-wordmark text-4xl tracking-wider text-white sm:text-6xl">
                TAU DISPATCH
            </h1>
        </a>
        <p class="mt-1.5 text-xs sm:text-sm text-ink-100/80">
            Multi-user engineering notes, coursework breakdowns, and campus dispatches
        </p>
    </div>

    {{-- Wiki.gg framed 2-column shell floating over background.png --}}
    <div class="mx-auto max-w-[1380px] px-3 pb-14 sm:px-6">
        <div class="grid grid-cols-1 items-start gap-5 lg:grid-cols-[216px_minmax(0,1fr)]">

            {{-- Floating left Wiki navigation rail (moves below feed on mobile) --}}
            <aside class="order-2 space-y-3.5 lg:order-1 lg:sticky lg:top-16">
                <div class="rounded-lg border border-twilight-700/85 bg-twilight-900/92 p-3.5 shadow-lg shadow-black/30">
                    <h2 class="mb-2 border-b border-twilight-700/80 pb-1.5 text-xs font-semibold uppercase tracking-wider text-ink-400">
                        Navigation
                    </h2>
                    <ul class="space-y-1 text-sm">
                        <li>
                            <a
                                href="{{ route('home') }}"
                                class="flex items-center justify-between rounded px-2 py-1.5 transition {{ request()->routeIs('home') && !request('category') ? 'bg-twilight-800 text-lantern font-medium' : 'text-skyline hover:bg-twilight-850 hover:text-ink-100' }}"
                            >
                                <span>Main feed</span>
                            </a>
                        </li>
                        @auth
                            @if (Route::has('dashboard'))
                                <li>
                                    <a
                                        href="{{ route('dashboard') }}"
                                        class="flex items-center justify-between rounded px-2 py-1.5 transition {{ request()->routeIs('dashboard') ? 'bg-twilight-800 text-lantern font-medium' : 'text-skyline hover:bg-twilight-850 hover:text-ink-100' }}"
                                    >
                                        <span>My stories</span>
                                    </a>
                                </li>
                            @endif
                            @if (Route::has('posts.create'))
                                <li>
                                    <a
                                        href="{{ route('posts.create') }}"
                                        class="flex items-center justify-between rounded px-2 py-1.5 transition {{ request()->routeIs('posts.create') ? 'bg-twilight-800 text-lantern font-medium' : 'text-skyline hover:bg-twilight-850 hover:text-ink-100' }}"
                                    >
                                        <span>Write a post</span>
                                    </a>
                                </li>
                            @endif
                        @else
                            @if (Route::has('login'))
                                <li>
                                    <a href="{{ route('login') }}" class="block rounded px-2 py-1.5 text-skyline transition hover:bg-twilight-850 hover:text-ink-100">
                                        Sign in to write
                                    </a>
                                </li>
                            @endif
                        @endauth
                    </ul>
                </div>

                <div class="rounded-lg border border-twilight-700/85 bg-twilight-900/92 p-3.5 shadow-lg shadow-black/30">
                    <h2 class="mb-2 border-b border-twilight-700/80 pb-1.5 text-xs font-semibold uppercase tracking-wider text-ink-400">
                        Categories
                    </h2>
                    <ul class="space-y-1 text-sm">
                        @foreach ($sidebarCategories as $cat)
                            <li>
                                <a
                                    href="{{ route('home', ['category' => $cat->slug]) }}"
                                    class="flex items-center justify-between rounded px-2 py-1.5 transition {{ request('category') === $cat->slug ? 'bg-twilight-800 text-lantern font-medium' : 'text-skyline hover:bg-twilight-850 hover:text-ink-100' }}"
                                >
                                    <span class="truncate">{{ $cat->name }}</span>
                                    <span class="ml-2 font-mono text-xs text-ink-400">{{ $cat->posts_count }}</span>
                                </a>
                            </li>
                        @endforeach
                    </ul>
                </div>

                <div class="hidden lg:block rounded-lg border border-twilight-700/85 bg-twilight-900/92 p-3.5 shadow-lg shadow-black/30">
                    <h2 class="mb-2 border-b border-twilight-700/80 pb-1.5 text-xs font-semibold uppercase tracking-wider text-ink-400">
                        API Access
                    </h2>
                    <ul class="space-y-1.5 font-mono text-xs text-ink-400">
                        <li><a href="{{ url('/api/v1/posts') }}" class="text-skyline hover:underline">GET /api/v1/posts</a></li>
                        <li><a href="{{ url('/api/v1/categories') }}" class="text-skyline hover:underline">GET /api/v1/categories</a></li>
                        <li><span>JWT: /api/v1/auth/login</span></li>
                    </ul>
                </div>
            </aside>

            {{-- Framed main content sheet with Wiki-style top tab + search strip --}}
            <main class="order-1 min-w-0 lg:order-2">
                <div class="flex flex-wrap items-end justify-between gap-2 px-1">
                    <div class="flex items-center gap-1">
                        <a
                            href="{{ route('home') }}"
                            class="rounded-t-md border border-b-0 px-3.5 py-2 text-xs sm:text-sm font-medium transition {{ request()->routeIs('home') ? 'border-twilight-700 bg-twilight-900/95 text-ink-100' : 'border-transparent bg-twilight-950/65 text-skyline hover:text-ink-100' }}"
                        >
                            Main page
                        </a>
                        @auth
                            @if (Route::has('dashboard'))
                                <a
                                    href="{{ route('dashboard') }}"
                                    class="rounded-t-md border border-b-0 px-3.5 py-2 text-xs sm:text-sm font-medium transition {{ request()->routeIs('dashboard') ? 'border-twilight-700 bg-twilight-900/95 text-ink-100' : 'border-transparent bg-twilight-950/65 text-skyline hover:text-ink-100' }}"
                                >
                                    My posts
                                </a>
                            @endif
                        @endauth
                        @yield('extra-tabs')
                    </div>

                    <form action="{{ route('home') }}" method="GET" class="mb-1 flex items-center gap-1.5">
                        @if (request('category'))
                            <input type="hidden" name="category" value="{{ request('category') }}">
                        @endif
                        <div class="relative">
                            <input
                                type="search"
                                name="search"
                                value="{{ request('search') }}"
                                placeholder="Search TAU Dispatch"
                                aria-label="Search posts"
                                class="w-48 sm:w-64 rounded-md border border-twilight-700 bg-twilight-950/90 py-1.5 pr-8 pl-3 text-xs sm:text-sm text-ink-100 placeholder:text-ink-400 focus:border-lantern focus:outline-none"
                            >
                            <button
                                type="submit"
                                aria-label="Submit search"
                                class="absolute inset-y-0 right-0 flex items-center px-2.5 text-ink-400 transition hover:text-ink-100"
                            >
                                <svg class="h-4 w-4" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                    <path fill-rule="evenodd" d="M9 3.5a5.5 5.5 0 1 0 0 11 5.5 5.5 0 0 0 0-11ZM2 9a7 7 0 1 1 12.452 4.391l3.328 3.329a.75.75 0 1 1-1.06 1.06l-3.329-3.328A7 7 0 0 1 2 9Z" clip-rule="evenodd" />
                                </svg>
                            </button>
                        </div>
                    </form>
                </div>

                <div class="rounded-b-lg rounded-tr-lg border border-twilight-700/90 bg-twilight-900/95 shadow-2xl shadow-black/50">
                    @if (session('status'))
                        <div class="border-b border-emerald-500/30 bg-emerald-500/10 px-6 py-3 text-sm text-emerald-200">
                            {{ session('status') }}
                        </div>
                    @endif

                    @if (session('error'))
                        <div class="border-b border-rose-500/30 bg-rose-500/10 px-6 py-3 text-sm text-rose-200">
                            {{ session('error') }}
                        </div>
                    @endif

                    @yield('content')
                </div>
            </main>
        </div>
    </div>
</body>
</html>
