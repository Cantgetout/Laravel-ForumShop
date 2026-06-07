<?php

namespace App\Livewire;

use App\Models\Post;
use Illuminate\Support\Number;
use Livewire\Component;
use Livewire\WithPagination;

class CommentSection extends Component
{
    use WithPagination;

    public Post $post;

    public function mount(Post $post)
    {
        $this->post = $post;
    }

    public function getCommentsProperty()
    {
        return $this->post->comments()
            ->with('user')
            ->latest()
            ->latest('id')
            ->paginate(5);
    }

    public function render()
    {
        return view('livewire.comment-section', [
            'comments' => $this->comments, // refers to getCommentsProperty()
        ]);
    }
}
