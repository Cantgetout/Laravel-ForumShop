<?php

use App\Livewire\PostIndex;
use Livewire\Livewire;
use App\Livewire\PostShow;
use App\Models\Post;
use App\Models\User;

use function Pest\Laravel\get;

//Sends a GET request to the posts.index route, Asserts that the response is OK (HTTP 200), Asserts that the response contains a Livewire component named posts.index
it('should return the correct view', function () {
    $post = Post::factory()->create();

    get($post->showRoute())
        ->assertOk()
        ->assertSeeLivewire('post-show');
});

it('passes posts to the view', function () {
    $post = Post::factory()->for(User::factory())->create();

    Livewire::test(PostShow::class, ['post' => $post])
        ->assertViewHas(['post']);
});