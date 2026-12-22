@extends('layouts.app')

@section('title', 'Write a post | TAU Dispatch')

@section('content')
    <div class="mx-auto max-w-3xl px-6 py-8 sm:px-10">
        <div class="mb-6 border-b border-twilight-700/80 pb-4">
            <h1 class="text-2xl font-bold tracking-tight text-ink-100">Write a post</h1>
            <p class="mt-1 text-sm text-ink-400">
                Publish immediately to the public feed or keep it as a private draft.
            </p>
        </div>

        <form method="POST" action="{{ route('posts.store') }}" enctype="multipart/form-data">
            @csrf
            @include('posts._form', ['submitLabel' => 'Save post'])
        </form>
    </div>
@endsection
