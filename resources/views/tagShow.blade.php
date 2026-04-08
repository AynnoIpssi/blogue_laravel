<x-app-layout>
    <section class="post-channel">
        <section class="filter-part"><x-filter-bar /></section>
        
        <div class="tag-posts-wrapper">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem;">
                <h2 class="tag-list-title" style="margin-bottom: 0;">Posts pour le tag : <span style="color: var(--jjk-blood-glow);">#{{ $tag->tagname }}</span></h2>
                <a href="{{ route('tags.index') }}" class="btn-tag-action">Retour aux Tags</a>
            </div>

            @if($posts->isEmpty())
                <div class="no-tags-msg">
                    <p>Aucun post associé à ce tag pour le moment.</p>
                </div>
            @else
                @foreach ($posts as $post)
                    <x-post-card :post="$post" />
                @endforeach
            @endif
        </div>
    </section>
</x-app-layout>
