@props(['post'])

<div class="post-actions">

    <!--Section like ---------------------------------------------------------------------------------------------------------------->
    <form action="{{route('like', $post->id)}}" method="POST" id="like-form">
        @csrf
        <div class="like">
            <button id="like_button">
                <span id="like-count">{{ $post->likes->where('like_unlike', false)->count() }}  Like</span>
            </button>
        </div>
    </form>  
    
    <!--Section new com + affichage com---------------------------------------------------------------------------------------------->
    <div class="comment-section">
        <div class="comment-input-wrapper">

            <!--Créer un message----------------------------------------------------------------------------------------------------->
            <form action="{{route('comments.store', $post->id)}}" method="POST" id="comment-form">
                @csrf
                <div class="comment">
                    <input type="text" name='content' placeholder="enter a comment">
                </div>
            </form>

            <!--Section affichage des commentaires----------------------------------------------------------------------------------->
            <div class="show-comment" x-data="{open : false, showAll : false}">
                <button class="button-show-comment" @click="open = ! open">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" :class="{'rotated': open}">
                        <path d="m6 9 6 6 6-6"/>
                    </svg>
                </button>

                <!--Afiche mes trois premier commentaires---------------------------------------------------------------------------->
                <div class="comment" x-show="open">
                    @foreach ($post->comments->take(3) as $comment)

                        <div class="comment-header">
                            <div class="picture-profile-name">
                                <a href="{{ route('user.show', $post->user->id)}}"><img id="picture-profile" src="{{asset('storage/' . $comment->user->picture_profil)}}" alt="picture profile"></a>
                                <a href="{{ route('user.show', $post->user->id)}}">{{$comment->user->name}}</a>
                            </div>

                            <div class="timestamp">
                                <p id="comment-time-timestamp">{{$comment->created_at}}</p>
                            </div>

                            <div class="comment-content">
                                <p id="comment-content">{{$comment->content}}</p>
                            </div>
                        </div>
                    
                    @endforeach

                    <!--Afiche Tous mes commentaires---------------------------------------------------------------------------------->
                    <button class="show-all" @click="showAll = ! showAll">Show All</button>
                    <div class="comment-all" x-show="showAll">
                        @foreach ($post->comments->skip(3) as $comment)

                            <div class="comment-header">
                                <div class="picture-profile-name">
                                    <a href="{{ route('user.show', $post->user->id)}}"><img id="picture-profile" src="{{asset('storage/' . $comment->user->picture_profil)}}" alt="picture profile"></a>
                                    <a href="{{ route('user.show', $post->user->id)}}">{{$comment->user->name}}</a>
                                </div>

                                <div class="timestamp">
                                    <p id="comment-time-timestamp">{{$comment->created_at}}</p>
                                </div>

                                <div class="comment-content">
                                    <p id="comment-content">{{$comment->content}}</p>
                                </div>
                            </div>
                        
                        @endforeach
                    </div>
                </div>
            </div>

        </div>
    </div>

    <!--Section unlike--------------------------------------------------------------------------------------------------------------->
    <form action="{{route('unlike', $post->id)}}" method="POST" id="unlike-form">
        @csrf
        <div class="unlike">
            <button id="unlike_button">
                <span id="unlike-count">{{ $post->likes->where('like_unlike', true)->count() }}</span>
                Unlike
            </button>
        </div>
    </form>    
</div>