<x-app-layout>
    <form method="post" action="{{ route('admin.edit', $post->id) }}" class="posts-form" enctype="multipart/form-data">
        @csrf
        @method('PATCH')

        <div class="form-group">
            <x-input-label for="title" :value="__('title')" />
            <x-text-input id="title" name="title" type="text" class="form-input" :value="old('title', $post->title)" required autofocus autocomplete="title" />
        </div>

        <div class="form-group">
            <x-input-label for="content" :value="__('Bio :')" />
            <textarea id="content" name="content" class="form-textarea">{{ $post->content }} </textarea>
        </div>

        <button id="edit-post-button" ><a href="{{ '../dashboard' }}">Edit</a></button>
    </form>
    
</x-app-layout>