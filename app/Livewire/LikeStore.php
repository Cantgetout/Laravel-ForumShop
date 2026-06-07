<?php

namespace App\Livewire;

use App\Models\Like;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Database\Eloquent\Relations\Relation;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Number;

class LikeStore extends Component
{
    public Model $likeable;
    public bool $liked = false;
    public function mount(Model $likeable){
        $this->likeable = $likeable;

        if (Auth::check()) {
            $this->liked = $likeable->likes()
                ->whereBelongsTo(Auth::user())
                ->exists();
        } else {
            $this->liked = false;
        }
    }

    public function toggle(){
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        $this->authorize('toggle', [Like::class, $this->likeable]);

        $like = $this->likeable->likes()->whereBelongsTo(Auth::user())->first();

        if($like){
            //the like exists -> destroy
            $like->delete();
            $this->likeable->decrement('likes_count');
            $this->liked = false;
        }else{
            //the $like is null -> create a like
            $this->likeable->likes()->create([
                'user_id' => Auth::user()->id,
            ]);
            $this->likeable->increment('likes_count');
            $this->liked = true;
        }
        $this->likeable->likes_count = Number::abbreviate($this->likeable->likes_count);

    }

    public function render()
    {
        return view('livewire.like-store');
    }
}

// class LikeStore extends Component
// {
//     public Model $likeable;
//     public function mount(Model $likeable){
//         $this->likeable = $likeable;
//     }

//     public function store(){
//         if (!Auth::check()) {
//             return redirect()->route('login');
//         }

//         $this->authorize('create', [Like::class, $this->likeable]);

//         $this->likeable->likes()->create([
//             'user_id' => Auth::user()->id,
//         ]);
//         $this->likeable->increment('likes_count');
//     }

//     public function findLikeable(){
//         $modelName = Relation::getMorphedModel($this->type);
    
//         if ($modelName === null) {
//             abort(404);
//         }
    
//         $this->likeable = $modelName::findOrFail($this->id);
//     }

//     public function render()
//     {
//         return view('livewire.like-store');
//     }
// }
