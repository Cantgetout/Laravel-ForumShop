<?php

namespace App\Livewire;

use App\Models\Comment;
use Livewire\Attributes\On;
use Livewire\Component;

class CommentDestroy extends Component
{
    public Comment $comment;
    public function mount(Comment $comment){
        $this->comment = $comment;
    }
    
    public function confirmDelete(){
        $this->dispatch('openConfirmModal', 'Delete Comment', 'Are you sure you want to delete?', 'deleteComment', $this->comment->id)
            ->to(ConfirmationModal::class);
    }

    #[On('deleteComment')] 
    public function deleteComment($id){
        if($this->comment->id === $id){
            $this->authorize('delete', $this->comment);

            $this->comment->delete();

            $this->dispatch('refresh-page');
        }
    }
    public function render()
    {
        return view('livewire.comment-destroy');
    }
}
