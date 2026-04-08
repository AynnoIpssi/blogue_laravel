<x-app-layout>
    <div class="admin-feed">
        @foreach ($posts as $post)
            <div class="admin-post">
                <x-post-card :post="$post" />
                <form method="POST" action="{{ route('admin.destroy', $post->id) }}">
                    @csrf
                    @method('DELETE')
                    <button type="submit">Supprimer</button>
                </form>
                <a href="{{ route('admin.update', $post->id) }}">Modifier</a>
            </div>
        @endforeach
    </div>
</x-app-layout>