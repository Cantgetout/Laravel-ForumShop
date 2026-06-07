<?php

use App\Livewire\PostCreate;
use App\Models\Topic;
use App\Models\User;
use Livewire\Livewire;

use function Pest\Laravel\actingAs;
use function Pest\Laravel\get;

it('requires authentication', function () {
    get(route('posts.create'))->assertRedirect(route('login'));
});

it('returns the correct Livewire component', function () {
    actingAs(User::factory()->create())
        ->get(route('posts.create'))
        ->assertSeeLivewire("post-create"); // component class: App\Http\Livewire\Posts\Create
});
it('passes topics to the create view', function () {
    $topics = Topic::factory(10)->create();
    Livewire::test(PostCreate::class)
        ->assertViewHas(['topics']) ;
});