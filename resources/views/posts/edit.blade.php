<x-app-layout>
    <form method="POST" action="{{ route('posts.update', $post->id) }}" id="Edit_post">
        @csrf
        @method('PATCH')

        <label for="title-posts-input">Title :</label>
        <input type="text" name="title" id="title-posts-input" placeholder="Enter a title." value="{{ old('title', $post->title) }}">
        @error('title')
            <div class="error-message" style="color: red; font-size: 0.875rem;">
                {{ $message }}
            </div>
        @enderror

        <label for="content-post-input" id="Content-post-label">Content :</label>
        <textarea type="text" name="content" id="content-post-input" placeholder="Enter a content.">{{ old('content', $post->content) }}</textarea>
        @error('content')
            <div class="error-message" style="color: red; font-size: 0.875rem;">
                {{ $message }}
            </div>
        @enderror

        {{-- Custom Tag Dropdown --}}
        <div class="tag-dropdown" x-data="{ open: false, selected: [] }">
            <button type="button" class="tag-dropdown-trigger" @click="open = !open">
                <span x-text="selected.length ? selected.length + ' tag(s)' : 'Tags'"></span>
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" :class="{'rotated': open}">
                    <path d="m6 9 6 6 6-6"/>
                </svg>
            </button>

            <div class="tag-dropdown-menu" x-show="open" @click.outside="open = false" x-transition>
                @foreach ($tags as $tag)
                    <label class="tag-option" :class="{ 'tag-selected': selected.includes('{{ $tag->id }}') }">
                        <input type="checkbox" name="tags[]" value="{{ $tag->id }}" x-model="selected" {{ in_array($tag->id, $post->tags->pluck('id')->toArray()) ? 'checked' : '' }}>
                        {{ $tag->tagname }}
                    </label>
                @endforeach
            </div>
        </div>

        {{-- Private Toggle --}}
        <label class="private-toggle">
            <input type="checkbox" name="is_private" {{ $post->is_private ? 'checked' : '' }}>
            <span>Private feed</span>
        </label>

        <button type="submit" id="button-submit">Update Post</button>
    </form>
</x-app-layout>