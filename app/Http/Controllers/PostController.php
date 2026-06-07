<?php

namespace App\Http\Controllers;

use App\Http\Resources\PostResource;
use App\Models\Post;
use App\Models\Topic;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class PostController extends Controller
{
    public function __construct()
    {
        $this->authorizeResource(Post::class);
    }
    public function index(?Topic $topic = null){
    //return PostResource::collection(Post::paginate());
        return view('posts.index', ['topic' => $topic]);
    }

    public function show(Request $request, Post $post){
        //ako route-a/slug-a se promeni, tozi method pak se vika, zatova pravim proverka: ako ne e sushtiq route/path, redirect-vame kum nanovo 
        //generiraniq slug na post id-to. Zatova ako se promeni zaglavieto, post id-to shte si e sushtoto, aka pak shte se generira slug ot noviq title

        if (! Str::endsWith($post->showRoute(), $request->path())) {
            return redirect($post->showRoute($request->query()));
        }

        $post->load(['user', 'topic']); // eager load the user relation
        return view('posts.show', ['post' => $post]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'min:10', 'max:120'],
            'body' => ['required', 'string', 'min:100', 'max:10000'],
        ]);

        $post = Post::create([
            ...$data,
            'user_id' => $request->user()->id,
        ]);
        return redirect($post->showRoute());
    }

    public function create(){
        return view('posts.create');
    }
}
