<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Like;
use App\Models\Post;
use Illuminate\Support\Facades\Auth;

class LikeController extends Controller
{

    //Ajouté un like / supprimé (toggle)--------------------------------------------------------------------------
    public function like($postId){
        $like = Like::where('user_id', Auth::id())->where('post_id', $postId)->first();

        //Logique de like avec verrifications.
        if (!$like) {

            Like::create([
                'like_unlike' => false,
                'user_id' => Auth::id() ,
                'post_id' => $postId,
            ]);

        } elseif($like->like_unlike == false){

            $like->delete();

        } else{

            $like->update(['like_unlike' => false]);

        };

        return redirect()->back();
    }

    //Unlike / suprimmé (toggle)----------------------------------------------------------------------------------
    public function unlike($postId){
        $unlike = Like::where('user_id', Auth::id())->where('post_id', $postId)->first();

        if(!$unlike) {

            Like::create([
                'like_unlike' => true,
                'user_id' => Auth::id(),
                'post_id' => $postId,
            ]);

        } elseif ($unlike->like_unlike == true) {

            $unlike->delete();

        } else {

            $unlike->update(['like_unlike' => true]);

        }

        return redirect()->back();
    }
}
