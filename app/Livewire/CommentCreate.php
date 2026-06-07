<?php

namespace App\Livewire;

use App\Models\Comment;
use App\Models\Post;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;


class CommentCreate extends Component
{
    protected $listeners = ['startEditing'];

    public Post $post;
    public string $body = '';

    public bool $isEdit = false;
    public Comment $editingComment;
    
    public function resetEditing()
    {
        $this->isEdit = false;
        $this->body = '';
    }
    public function startEditing(Comment $comment)
    {
        $this->isEdit = true;
        $this->editingComment = $comment;
        $this->body = $comment->body; // Fill textarea with comment body
    }
    public function mount(Post $post)
    {
        $this->post = $post;
    }

    public function saveComment()
    {
        //if the field was in edit mode redirect to the editCOmment component
        if ($this->isEdit) {
            $this->dispatch('editConfirm', $this->editingComment, $this->body)->to(CommentEdit::class);
            $this->resetEditing();
        }else{ 

            if (!Auth::check()) {
                return redirect('/login');
            }
            $this->validate([
                'body' => ['required', 'string', 'max:2500']
            ]);

            //Validates Livewire public properties

            $comment = Comment::make([
                'body' => $this->body
            ]);

            $comment->user()->associate(Auth::user());
            $comment->post()->associate($this->post);

            $comment->save();

            $this->body = '';

            session()->flash('flash.banner', 'Comment posted!');

            $this->dispatch('refresh-page');
        }
    }


    public function render()
    {
        return view('livewire.comment-create');
    }
}
