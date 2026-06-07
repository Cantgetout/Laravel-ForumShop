<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Post;
use App\Models\Topic;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;

class PostCreate extends Component
{
    use AuthorizesRequests;

    public string $title = '';
    public string $body = '';
    public ?int $topic_id = 1;

    public function store()
    {
        $this->authorize('create', Post::class);

        $data = $this->validate([
            'title' => ['required', 'string', 'min:10', 'max:120'],
            'body' => ['required', 'string', 'min:100', 'max:10000'],
            'topic_id' => ['required', 'exists:topics,id'],
        ]);

        $post = Post::create([
            ...$data,
            'user_id' => auth()->id(),
        ]);

        return redirect($post->showRoute());
    }

    public function render()
    {
        return view('livewire.post-create', ['topics' => Topic::all()]);
    }
}