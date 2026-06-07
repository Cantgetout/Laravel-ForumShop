<?php

namespace App\Livewire;

use App\Models\Post;
use App\Models\Topic;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Livewire\Component;
use Livewire\WithPagination;

class PostIndex extends Component
{
    use WithPagination;

    public ?string $search = '';
    public ?Topic $topic = null;

    protected $queryString = ['search', 'topic'];

    public function mount($topic = null)
    {
        $this->topic = $topic;
    }

    public function updatingSearch()
    {
        // Whenever "search" changes, reset pagination
        $this->resetPage();
    }

    public function clearSearch()
    {
        $this->search = '';
        $this->resetPage();
    }

    public function getPostsProperty()
    {
        if($this->search){
            return Post::search($this->search)  //Uses Laravel Scout’s search() method, which offloads the query to your Meilisearch index instead of SQL.
                //a hook: after Scout finds matching post IDs, it lets you run a normal Eloquent query to eager load relations.
                ->query(fn(Builder $query) => $query->with(['user', 'topic']))
                //if a $topic is selected (e.g. filtering by category), add a where('topic_id', ...) filter inside the Meilisearch query. Notice this closure uses \Laravel\Scout\Builder, because at this point the query is handled by Scout, not plain Eloquent.
                ->when($this->topic, fn(\Laravel\Scout\Builder $query) => $query->where('topic_id', $this->topic->id))
                ->paginate();
            }else{
                return Post::with(['user', 'topic'])    //Eager load user and topic relations right away
                ->when($this->topic, fn(Builder $query) => $query->whereBelongsTo($this->topic))//If there is a topic add filter: posts with the topic
                ->latest()  //sort by created at
                ->latest('id')  //then by id
                ->paginate();
        }

        // return Post::with(['user', 'topic'])
        //     ->when($this->topic, fn (Builder $query) => $query->whereBelongsTo($this->topic))
        //     ->when(
        //         $this->search,
        //         fn (Builder $query) => $query->whereAny(['title', 'body'], 'like', '%' . $this->search . '%')
        //     )
        //     ->latest()
        //     ->latest('id')
        //     ->paginate();
    }

    public function render()
    {
        return view('livewire.post-index', [
            'posts' => $this->posts, // comes from getPostsProperty()
            'topics' => Topic::all(),
            'topic' => $this->topic,
        ]);
    }
}
