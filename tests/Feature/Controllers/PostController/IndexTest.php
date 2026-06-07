<?php

use App\Livewire\CommentSection;
use App\Livewire\PostIndex;
use Livewire\Livewire;
use App\Livewire\PostsIndex;
use App\Models\Post;
use App\Models\Topic;

use function Pest\Laravel\get;

//Sends a GET request to the posts.index route, Asserts that the response is OK (HTTP 200), Asserts that the response contains a Livewire component named posts.index
it('should return the correct view', function () {
    get(route('posts.index'))
        ->assertOk()
        ->assertSeeLivewire("post-index");
});


//Livewire::test(PostIndex::class) boots up the component. assertViewHas('posts') asserts that the view returned by the component includes a posts variable.
it('passes posts to the view', function () {
    $topic = Topic::factory()->create();
    Livewire::test(PostIndex::class, ['topic' => $topic])
        ->assertViewHas(['posts']) ;
});

it('passes topics to the view', function () {
    $topics = Topic::factory(10)->create();
    Livewire::test(PostIndex::class)
        ->assertViewHas(['topics']) ;
});

it('passes comments to the view', function () {
    Livewire::test(CommentSection::class)
        ->assertViewHas('comments') ;
});

it('can filter to a topic', function () {
    $general = Topic::factory()->create();
    $postsInTopic = Post::factory(2)->for($general)->create();
    $postsInOtherTopic = Post::factory(3)->create(); // belongs to random topics

    // Hit the topic-specific posts route
    $response = $this->get(route('posts.index', $general));

    $response->assertStatus(200);

    // Should see posts in the given topic
    foreach ($postsInTopic as $post) {
        $response->assertSee($post->title);
    }

    // Should NOT see posts from other topics
    foreach ($postsInOtherTopic as $post) {
        $response->assertDontSee($post->title);
    }
});

it('passes the selected topic to the view', function () {
    $topic = Topic::factory()->create();

    $response = $this->get(route('posts.index', ['topic' => $topic->slug]));

    $response->assertStatus(200)
             ->assertViewHas('topic', function ($viewTopic) use ($topic) {
                 return $viewTopic->id === $topic->id;
             });
});