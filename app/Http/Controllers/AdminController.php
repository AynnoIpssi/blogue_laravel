<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Post;
use App\Models\User;
use Illuminate\View\View;

class AdminController extends Controller
{

    //Retourné mon dashboard---------------------------------------------------------------------------------------->
    public function index(){ //je créer une fonction nomé index
        $post = Post::with('user', 'likes', 'comments.user')->get();
        return view('admin.dashboard', ['posts' => $post]); // j'affiche mes valeur dans le dashboard
    }

    //Retouné la vue pour edit un post------------------------------------------------------------------------------>
    public function edit($id){
        $post = Post::findOrFail($id);
        return view('admin.edit',['post' => $post,]);
    }

    //Modifier les posts-------------------------------------------------------------------------------------------->
    public function adminPostPatch(Request $request, $id){

        $post = Post::findOrFail($id);

        $request->validate([
            'title' => ['required', 'string', 'max:50'],
            'content' => ['required', 'string', 'max:2000'],
        ]);

        $post->update([
            'title' => $request->title,
            'content' => $request->content,
        ]); 

        return redirect(route('admin.dashboard'));
    }

    //Suprimé un Post----------------------------------------------------------------------------------------------->
    public function adminDeletePost($id){
        $post = Post::findOrFail($id); 
        $post->delete();
        return redirect()->back();
    }

    //Retouné le panel user gestion--------------------------------------------------------------------------------->
    public function adminUserGestion(){
        $users = User::get();
        return view('admin.userGestion', ['users' => $users]);//Récupère les info de l'user
    }

    //Ajouté un role------------------------------------------------------------------------------------------------>
    public function adminUserRole(Request $request, $id){

        $request->validate(['user_statut' => ['integer']]);
        $user = User::findOrFail($id);
        $user->update(['user_statut' => $request->user_statut]); 

        return redirect()->back();
    }

    //Suprimé un User----------------------------------------------------------------------------------------------->
    public function adminUserDelete($id){
        $user = User::findOrFail($id);
        $user->delete();
        return redirect()->back();
    }

    //Retourné ma vue adminfeed-------------------------------------------------------------------------------------
    public function adminFeed(Request $request){


        //A modifier pour le réutiliser comme un composant.
        //ma bare pour les préférence de feed.
        if ($request->query('sort') == 'recent'){

            $post = Post::with('user', 'likes', 'comments.user')
            ->orderBy('created_at', 'desc')->get();
            return view('admin.feed', ['posts' => $post]);

        } elseif($request->query('sort') == 'oldest'){

            $post = Post::with('user', 'likes', 'comments.user')
            ->orderBy('created_at', 'asc')->get();
            return view('admin.feed', ['posts' => $post]);

        } elseif($request->query('sort') == 'liked'){
            
            $post = Post::withCount(['likes' => function($query) {$query->where('like_unlike', false);}])
            ->with('user', 'likes', 'comments.user')
            ->orderBy('likes_count', 'desc')->get();
            return view('admin.feed', ['posts' => $post]);

        } elseif($request->query('sort') == 'commented'){

            $post = Post::withCount('comments')
            ->with('user', 'likes', 'comments.user')
            ->orderBy('comments_count', 'desc')->get();
            return view('admin.feed', ['posts' => $post]);
        } else{
            $post = Post::with('user', 'likes', 'comments.user')->get(); 
            return view('admin.feed', ['posts' => $post]);
        };
    }

}