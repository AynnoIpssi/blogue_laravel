<?php

namespace App\Http\Controllers;

use App\Models\Tag;
use Illuminate\Http\Request;

class TagController extends Controller
{
    public function index(Request $request)
    {
        $q = $request->input('q');
        
        $tagsQuery = Tag::withCount('posts');

        if ($q) {
            $tagsQuery->where('tagname', 'LIKE', '%' . $q . '%');
        }

        $tags = $tagsQuery->get();

        return view('tags', compact('tags', 'q'));
    }

    public function show(Tag $tag)
    {
        $posts = $tag->posts()->with(['user', 'likes', 'comments'])->latest()->get();

        return view('tagShow', compact('tag', 'posts'));
    }
}
