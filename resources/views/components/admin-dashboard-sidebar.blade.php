<aside class="sidebar" class="sidebar">
    <div class="sidebar-header">
        <img src="{{ asset('storage/' . Auth::user()->picture_profil) }}" alt="pp">
        <h1 class="name">{{Auth::user()->name}}</h1>
    </div>

    <section class="sidebar-link">
        <ul>
            <li><a href="{{ route('profile.edit') }}">Profil setting</a></li>
            <li><a href="{{ route('user.show', Auth::id()) }}">profil View</a></li>
            <li><a href="{{ route('posts.create') }}">Create a post</a></li>
            <li><a href="{{ route('admin.feed') }}">Feed Admin</a></li>
            <li><a href="{{ route('admin.userGestion') }}">User Gestion</a></li>
            <li><a href="{{  route('tags.index') }}">Tags</a></li>
        </ul>
    </section>
</aside>