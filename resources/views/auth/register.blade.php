@extends('layouts.app')

@section('title', 'Create account | TAU Dispatch')

@section('content')
    <div class="mx-auto max-w-md px-6 py-10 sm:py-12">
        <h1 class="text-2xl font-bold tracking-tight text-ink-100">Create account</h1>
        <p class="mt-1.5 text-sm text-ink-400">
            Join TAU Dispatch to write posts and reply to discussions.
        </p>

        <form method="POST" action="{{ route('register.store') }}" class="mt-7 space-y-5">
            @csrf

            <div>
                <label for="name" class="block text-xs font-semibold uppercase tracking-wider text-ink-300">
                    Full name
                </label>
                <input
                    id="name"
                    type="text"
                    name="name"
                    value="{{ old('name') }}"
                    required
                    autofocus
                    autocomplete="name"
                    placeholder="Adeoye Opeyemi"
                    class="mt-1.5 w-full rounded-md border border-twilight-700 bg-twilight-950/90 px-3.5 py-2.5 text-sm text-ink-100 placeholder:text-ink-400 focus:border-lantern focus:outline-none"
                >
                @error('name')
                    <p class="mt-1.5 text-xs text-rose-300">{{ $message }}</p>
                @enderror
            </div>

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
                    autocomplete="new-password"
                    placeholder="At least 8 characters"
                    class="mt-1.5 w-full rounded-md border border-twilight-700 bg-twilight-950/90 px-3.5 py-2.5 text-sm text-ink-100 placeholder:text-ink-400 focus:border-lantern focus:outline-none"
                >
                @error('password')
                    <p class="mt-1.5 text-xs text-rose-300">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="password_confirmation" class="block text-xs font-semibold uppercase tracking-wider text-ink-300">
                    Confirm password
                </label>
                <input
                    id="password_confirmation"
                    type="password"
                    name="password_confirmation"
                    required
                    autocomplete="new-password"
                    class="mt-1.5 w-full rounded-md border border-twilight-700 bg-twilight-950/90 px-3.5 py-2.5 text-sm text-ink-100 focus:border-lantern focus:outline-none"
                >
            </div>

            <button
                type="submit"
                class="w-full cursor-pointer rounded-md bg-lantern px-4 py-2.5 text-sm font-semibold text-twilight-950 transition hover:bg-[#f0aa64]"
            >
                Create account
            </button>
        </form>

        <p class="mt-6 text-center text-xs text-ink-400">
            Already have an account?
            <a href="{{ route('login') }}" class="font-medium text-skyline hover:underline">Log in</a>
        </p>
    </div>
@endsection
