@props(['post'])

<div class="post-container">

    <div class="post-header">
        <a href="{{ route('user.show', $post->user->id)}}"><img id="user-picture-profil" src="{{ asset('storage/' . $post->user->picture_profil) }}" alt="Photo de profile"></a>
        <a href="{{ route('user.show', $post->user->id)}}"><h2 class="user-name"> {{$post->user->name}}</h2></a>
        <p class="post-publication">{{$post->created_at->diffForHumans()}}</p>
    </div>

    <div class="post-title-item">
        <h1 class="post-title">{{$post->title}}</h1>
    </div>

    <div class="post-content">
        <p class="post-content-item">{{$post->content}}</p>
    </div>

    <div class="post-like-unlike-comment">
        <x-post-actions :post="$post" />
    </div>

    <div class="post-tags-item">
        @foreach ($post->tags as $tag)
            <p class="post-tags">{{ $tag->tagname }}</p>
        @endforeach
    </div>
                
</div>