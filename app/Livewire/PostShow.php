<?php

namespace App\Livewire;

use App\Models\Post;
use Illuminate\Support\Number;
use Livewire\Component;

class PostShow extends Component
{
    protected Post $post;

    public function mount(Post $post){
        $this->post = $post;
        $this->post->likes_count = Number::abbreviate($this->post->likes_count);
    }
    public function render()
    {
 
        return view('livewire.post-show', ['post' => $this->post]);
    }
}
