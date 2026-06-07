<?php

namespace App\Livewire;

use App\Models\Like;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\Relation;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class LikeDestroy extends Component
{
    public Model $likeable;
    public function mount(Model $likeable){
        $this->likeable = $likeable;
    }
    
    public function destroy(){
        if (!Auth::check()) {
            return redirect()->route('login');
        }
        
        $this->authorize('delete', [Like::class, $this->likeable]);

        $this->likeable->likes()->whereBelongsTo(Auth::user())->delete();
        
        $this->likeable->decrement('likes_count');

    }

    public function render()
    {
        $this->likeable->loadCount('likes');
        return view('livewire.like-destroy');
    }
}
