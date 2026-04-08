<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use Illuminate\View\View;
use App\Models\Post;

class UserController extends Controller
{
    public function show(string $id): View //Return une view (sert a affiché);
    {
        return view('userView', [
            
            'user' => User::findOrFail($id), //récupère toute les info et si trouve pas page 404
            'posts' => Post::with('user', 'likes', 'comments.user')->where('user_id', $id)->get(), //Récupère les post de l'user ciblé
        ]); 
    }
}
