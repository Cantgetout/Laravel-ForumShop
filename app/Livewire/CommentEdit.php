<?php

namespace App\Livewire;

use App\Models\Comment;
use Livewire\Attributes\On;
use Livewire\Component;

class CommentEdit extends Component
{
    public Comment $comment;
    public string $body;

    public function mount(Comment $comment){
        $this->comment = $comment;
    }

    public function fillBody(){
        $this->authorize('update', $this->comment);
        $this->dispatch('startEditing', $this->comment)->to(CommentCreate::class);
        $this->dispatch('scroll-to-edit-comment');
    }

    #[On('editConfirm')]
    public function confirmEdit(Comment $newComment, string $newBody){
        $this->comment = $newComment;
        $this->body = $newBody;
        $this->dispatch('openConfirmModal', 'Edit comment', 'Are you sure you want to edit the comment?', 'editComment', $this->comment->id)
            ->to(ConfirmationModal::class);
    }

    #[On('editComment')]
    public function editComment()
    {
        $this->authorize('update', $this->comment);
        $data = $this->validate([
            'body' => ['required', 'string', 'max:2500']
        ]);
        $this->comment->update($data);
        $this->body = '';
        $this->dispatch('refresh-page');
    }
    public function render()
    {
        return view('livewire.comment-edit');
    }
}
