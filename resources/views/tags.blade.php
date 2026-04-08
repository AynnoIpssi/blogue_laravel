<x-app-layout>
    <section class="tag-list-container">
        <h2 class="tag-list-title">Découvrir les Tags</h2>
        
        <form action="{{ route('tags.index') }}" method="GET" class="tag-search-form">
            <input type="text" name="q" placeholder="Rechercher par nom de tag..." value="{{ $q ?? '' }}" class="tag-search-input">
            <button type="submit" class="btn-tag-action">Rechercher</button>
            @if(!empty($q))
                <a href="{{ route('tags.index') }}" class="btn-tag-action">Réinitialiser</a>
            @endif
        </form>

        @if($tags->isEmpty())
            <div class="tags-grid" style="display: block;">
                <p class="no-tags-msg">Aucun tag trouvé.</p>
            </div>
        @else
            <div class="tags-grid">
                @foreach($tags as $tag)
                    <a href="{{ route('tags.show', $tag->id) }}" class="tag-card">
                        <span class="tag-card-name">#{{ $tag->tagname }}</span>
                        <span class="tag-card-count">{{ $tag->posts_count }} @choice('post|posts', $tag->posts_count)</span>
                    </a>
                @endforeach
            </div>
        @endif
    </section>
</x-app-layout>
