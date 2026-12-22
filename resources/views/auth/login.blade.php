@extends('layouts.app')

@section('title', 'Log in | TAU Dispatch')

@section('content')
    <div class="mx-auto max-w-md px-6 py-10 sm:py-12">
        <h1 class="text-2xl font-bold tracking-tight text-ink-100">Log in</h1>
        <p class="mt-1.5 text-sm text-ink-400">
            Sign in to publish articles, manage drafts, and post comments.
        </p>

        <form method="POST" action="{{ route('login.store') }}" class="mt-7 space-y-5">
            @csrf

            <div>
                <label for="email" class="block text-xs font-semibold uppercase tracking-wider text-ink-300">
                    Email
                </label>
                <input
                    id="email"
                    type="email"
                    name="email"
                    value="{{ old('email') }}"
                    required
                    autofocus
                    autocomplete="email"
                    placeholder="you@tau.edu.ng"
                    class="mt-1.5 w-full rounded-md border border-twilight-700 bg-twilight-950/90 px-3.5 py-2.5 text-sm text-ink-100 placeholder:text-ink-400 focus:border-lantern focus:outline-none"
                >
                @error('email')
                    <p class="mt-1.5 text-xs text-rose-300">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="password" class="block text-xs font-semibold uppercase tracking-wider text-ink-300">
                    Password
                </label>
                <input
                    id="password"
                    type="password"
                    name="password"
                    required
                    autocomplete="current-password"
                    class="mt-1.5 w-full rounded-md border border-twilight-700 bg-twilight-950/90 px-3.5 py-2.5 text-sm text-ink-100 focus:border-lantern focus:outline-none"
                >
                @error('password')
                    <p class="mt-1.5 text-xs text-rose-300">{{ $message }}</p>
                @enderror
            </div>

            <label class="flex items-center gap-2 text-xs text-ink-300">
                <input
                    type="checkbox"
                    name="remember"
                    value="1"
                    class="rounded border-twilight-700 bg-twilight-950 text-lantern focus:ring-lantern"
                >
                <span>Keep me signed in</span>
            </label>

            <button
                type="submit"
                class="w-full cursor-pointer rounded-md bg-lantern px-4 py-2.5 text-sm font-semibold text-twilight-950 transition hover:bg-[#f0aa64]"
            >
                Log in
            </button>
        </form>

        <p class="mt-6 text-center text-xs text-ink-400">
            New to TAU Dispatch?
            <a href="{{ route('register') }}" class="font-medium text-skyline hover:underline">Create an account</a>
        </p>
    </div>
@endsection
