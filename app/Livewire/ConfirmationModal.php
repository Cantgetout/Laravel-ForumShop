<?php

namespace App\Livewire;

use Livewire\Attributes\On;
use Livewire\Component;

class ConfirmationModal extends Component
{
    public $show = false;
    public $title = '';
    public $content = '';
    public $onConfirm; // The event name to emit on confirm
    public $id;

    #[On('openConfirmModal')]
    public function open($title, $content, $onConfirm, $comId)
    {
        $this->title = $title;
        $this->content = $content;
        $this->onConfirm = $onConfirm;
        $this->show = true;
        $this->id = $comId;
    }

    public function cancel()
    {
        $this->reset(['show', 'title', 'content', 'onConfirm']);
    }

    public function confirm()
    {
        $this->dispatch($this->onConfirm, $this->id);
        $this->cancel();
    }

    public function render()
    {
        return view('livewire.confirmation-modal');
    }
}
