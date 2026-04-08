<x-app-layout>
    <section class="dashbaord-container">

        <section class="dashboard-sidebar">
            <div class="sidebar-dashboard">
                <x-admin-dashboard-sidebar />
            </div>
        </section>

        <section class="dashboard-post">
            <h2 class="dashboard-post-title">Your Post :</h2>
            @foreach ($posts as $post)
                <div class="post-dashboard">
                    <x-post-card :post="$post" />
                    <form method="POST" action="{{ route('posts.destroy', $post->id) }}">
                        @csrf
                        @method('DELETE')
                        <button type="submit">Supprimer</button>
                    </form>
                    <a href="{{ route('admin.edit', $post->id) }}">Modifier</a>
                </div>
            @endforeach
        </section>

    </section>
</x-app-layout>
