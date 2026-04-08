<x-app-layout>
<main>
    <section class="user-profile-head">
        <img id="picture_profil" src="{{ asset('storage/' . $user->picture_profil) }}" alt="picture profile">
        <h1 id="name">{{$user->name}}</h1>
        <p id="description">{{$user->description}}</p>

        @auth
            @if(auth()->id() !== $user->id)
                <a href="{{ route('chat.show', $user->id) }}" class="btn-add-friend" style="text-decoration: none; display: flex; align-items: center; background-color: #1a1a1a; border: 1px solid #e63946;">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="margin-right: 5px;"><path d="m3 21 1.9-5.7a8.5 8.5 0 1 1 3.8 3.8z"/></svg>
                    Message
                </a>
            @endif
        @endauth
    </section>

    <p id="user-post">{{$user->name}} Post: </p>

    <section class="user-profile-post">
        @foreach ($posts as $post)
            <div class="user-view-post">
                <x-post-card :post="$post" />
            </div>
        @endforeach
    </section>
</main>
</x-app-layout>