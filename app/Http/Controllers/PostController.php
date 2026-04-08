<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Post;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Tag;

class PostController extends Controller
{

    //lien vers mon dashboard--------------------------------------------------------------------------------------->
    public function index(){ //je créer une fonction nomé index
        $post = Post::with('user', 'likes', 'comments.user')->where('user_id', Auth::id())->get(); //dans ma fonction index je creez un variable post qui stocke dans user_id l'id de l'user et qui la recupe avec get
        return view('dashboard', ['posts' => $post]); // j'affiche mes valeur dans le dashboard
    }

    //searchbar name post------------------------------------------------------------------------------------------->
    public function search(){
        $q = request()->input('q'); 
        
        $post = Post::where('title', 'like', "%$q%")
        ->with('user', 'likes', 'comments.user')
        ->orWhere('content', 'like', "%$q%")
        ->paginate(6);

        return view('posts.search')->with('posts', $post);
    }

    //lien vers mon post.create------------------------------------------------------------------------------------->
    public function create() {
        return view('posts.create', ['tags' => Tag::all()]);
    }

    //Fonction Create A post---------------------------------------------------------------------------------------->
    public function store(Request $request) {

        $request->validate([
            'title' => ['required', 'string', 'max:50'],
            'content' => ['required', 'string', 'max:2000'],
            'is_private' => ['nullable', 'boolean'],
        ]);

        $post = Post::create([
            'title' => $request->title,
            'content' => $request->content,
            'is_private' => $request->boolean('is_private'),
            'user_id' => Auth::id(),
            
        ]);

        if ($request->tags){
            $post->tags()->attach($request->tags);
        }

        return redirect(route('dashboard', absolute: false));
    }

    //lien vers mon edit post--------------------------------------------------------------------------------------->
    public function edit($id){

    $post = Post::findOrFail($id);
    $tags = Tag::all();

    if ($post->user_id == Auth::id()) {
        return view('posts.edit', [
            'post' => $post,
            'tags' => $tags, 
        ]);
    }}

    //Fonction pour modifer mes posts------------------------------------------------------------------------------->
    public function update(Request $request, $id){

        $post = Post::findOrFail($id);
        if ($post->user_id == Auth::id()) {

            $request->validate([
                'title' => ['required', 'string', 'max:50'],
                'content' => ['required', 'string', 'max:2000'],
                'is_private' => ['nullable', 'boolean']
            ]);

            $post->update([
                'title' => $request->title,
                'content' => $request->content,
            ]); 
        }

        return redirect(route('dashboard'));
    }

    //fonction delete post------------------------------------------------------------------------------------------>
    public function destroy($id){
        $post = Post::findOrFail($id); 
        if ($post->user_id == Auth::id()) {
            $post->delete();
        }
        
        return redirect()->back();
    }

    //lien vers mon feed avec bare de préférence-------------------------------------------------------------------->
    public function feed(Request $request){ //je créer une fonction nomé feed request pour récupérer les donné navigateur


        //A modifier pour le réutiliser comme un composant.
        if ($request->query('sort') == 'recent'){

            $post = Post::with('user', 'likes', 'comments.user')
            ->orderBy('created_at', 'desc')->get();
            return view('feed', ['posts' => $post]);

        } elseif($request->query('sort') == 'oldest'){

            $post = Post::with('user', 'likes', 'comments.user')
            ->orderBy('created_at', 'asc')->get();
            return view('feed', ['posts' => $post]);

        } elseif($request->query('sort') == 'liked'){
            
            $post = Post::withCount(['likes' => function($query) {$query->where('like_unlike', false);}])
            ->with('user', 'likes', 'comments.user')
            ->orderBy('likes_count', 'desc')->get();
            return view('feed', ['posts' => $post]);

        } elseif($request->query('sort') == 'commented'){

            $post = Post::withCount('comments')
            ->with('user', 'likes', 'comments.user')
            ->orderBy('comments_count', 'desc')->get();
            return view('feed', ['posts' => $post]);
        } else{
            $post = Post::with('user', 'likes', 'comments.user')->get(); 
            return view('feed', ['posts' => $post]);
        };
    }
    
}
