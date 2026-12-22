<div class="space-y-6">
    <div>
        <label for="title" class="block text-xs font-semibold uppercase tracking-wider text-ink-300">
            Title
        </label>
        <input
            id="title"
            type="text"
            name="title"
            value="{{ old('title', $post->title ?? '') }}"
            required
            placeholder="Write a clear, specific headline"
            class="mt-1.5 w-full rounded-md border border-twilight-700 bg-twilight-950/90 px-4 py-3 text-base font-semibold text-ink-100 placeholder:text-ink-400 focus:border-lantern focus:outline-none"
        >
        @error('title')
            <p class="mt-1.5 text-xs text-rose-300">{{ $message }}</p>
        @enderror
    </div>

    <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">
        <div>
            <label for="category_id" class="block text-xs font-semibold uppercase tracking-wider text-ink-300">
                Category
            </label>
            <select
                id="category_id"
                name="category_id"
                required
                class="mt-1.5 w-full rounded-md border border-twilight-700 bg-twilight-950/90 px-3.5 py-2.5 text-sm text-ink-100 focus:border-lantern focus:outline-none"
            >
                <option value="">Select a category</option>
                @foreach ($categories as $category)
                    <option
                        value="{{ $category->id }}"
                        @selected((int) old('category_id', $post->category_id ?? 0) === $category->id)
                    >
                        {{ $category->name }}
                    </option>
                @endforeach
            </select>
            @error('category_id')
                <p class="mt-1.5 text-xs text-rose-300">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="status" class="block text-xs font-semibold uppercase tracking-wider text-ink-300">
                Status
            </label>
            <select
                id="status"
                name="status"
                required
                class="mt-1.5 w-full rounded-md border border-twilight-700 bg-twilight-950/90 px-3.5 py-2.5 text-sm text-ink-100 focus:border-lantern focus:outline-none"
            >
                <option value="published" @selected(old('status', $post->status ?? 'published') === 'published')>
                    Published (visible on main feed)
                </option>
                <option value="draft" @selected(old('status', $post->status ?? 'published') === 'draft')>
                    Draft (private in dashboard)
                </option>
            </select>
            @error('status')
                <p class="mt-1.5 text-xs text-rose-300">{{ $message }}</p>
            @enderror
        </div>
    </div>

    <div>
        <label for="featured_image" class="block text-xs font-semibold uppercase tracking-wider text-ink-300">
            Featured image (optional, JPG/PNG/WebP up to 2 MB)
        </label>
        <input
            id="featured_image"
            type="file"
            name="featured_image"
            accept="image/jpeg,image/png,image/webp"
            class="mt-1.5 block w-full rounded-md border border-twilight-700 bg-twilight-950/90 px-3 py-2 text-xs text-ink-300 file:mr-3 file:rounded file:border-0 file:bg-twilight-800 file:px-3 file:py-1.5 file:text-xs file:font-medium file:text-ink-100 hover:file:bg-twilight-700"
        >
        @error('featured_image')
            <p class="mt-1.5 text-xs text-rose-300">{{ $message }}</p>
        @enderror

        @if (isset($post) && $post->featuredImageUrl())
            <div class="mt-3 flex items-center gap-4 rounded-md border border-twilight-700/80 bg-twilight-950/60 p-3">
                <img
                    src="{{ $post->featuredImageUrl() }}"
                    alt="{{ $post->title }}"
                    class="h-16 w-24 rounded object-cover"
                >
                <label class="flex items-center gap-2 text-xs text-rose-300">
                    <input type="checkbox" name="remove_image" value="1" class="rounded border-twilight-700 bg-twilight-950">
                    <span>Remove current image</span>
                </label>
            </div>
        @endif
    </div>

    <div>
        <label for="body" class="block text-xs font-semibold uppercase tracking-wider text-ink-300">
            Body
        </label>
        <textarea
            id="body"
            name="body"
            rows="12"
            required
            placeholder="Write your article paragraphs here..."
            class="mt-1.5 w-full rounded-md border border-twilight-700 bg-twilight-950/90 p-4 text-sm leading-relaxed text-ink-100 placeholder:text-ink-400 focus:border-lantern focus:outline-none"
        >{{ old('body', $post->body ?? '') }}</textarea>
        @error('body')
            <p class="mt-1.5 text-xs text-rose-300">{{ $message }}</p>
        @enderror
    </div>

    <div class="flex items-center justify-end gap-3 border-t border-twilight-700/80 pt-5">
        <a
            href="{{ route('dashboard') }}"
            class="rounded-md border border-twilight-700 px-4 py-2 text-xs font-medium text-ink-300 transition hover:border-ink-400 hover:text-ink-100"
        >
            Cancel
        </a>
        <button
            type="submit"
            class="cursor-pointer rounded-full bg-lantern px-6 py-2 text-xs font-semibold text-twilight-950 transition hover:bg-[#f0aa64]"
        >
            {{ $submitLabel }}
        </button>
    </div>
</div>
