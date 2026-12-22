@extends('layouts.app')

@section('title', 'Edit post | TAU Dispatch')

@section('content')
    <div class="mx-auto max-w-3xl px-6 py-8 sm:px-10">
        <div class="mb-6 border-b border-twilight-700/80 pb-4">
            <h1 class="text-2xl font-bold tracking-tight text-ink-100">Edit post</h1>
            <p class="mt-1 text-sm text-ink-400">
                Update content, switch draft or published status, or change the featured image.
            </p>
        </div>

        <form method="POST" action="{{ route('posts.update', $post) }}" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            @include('posts._form', ['post' => $post, 'submitLabel' => 'Update post'])
        </form>
    </div>
@endsection
