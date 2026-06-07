<?php

use App\Livewire\PostCreate;
use App\Models\Post;
use App\Models\Topic;
use App\Models\User;
use Illuminate\Auth\AuthenticationException;
use Livewire\Livewire;

beforeEach(function () {
    $this->validData = fn() => [
        'title' => str_repeat('a', 10),   // min length met
        'topic_id' => Topic::factory()->create()->getKey(),
        'body'  => str_repeat('b', 100),  // min length met
    ];
});

it('requires authentication', function () {
    $this->get(route('posts.create'))
        ->assertRedirect(route('login'));
});

it('stores a post', function () {
    $user = User::factory()->create();
    $data = ($this->validData)();

    Livewire::actingAs($user)
        ->test(PostCreate::class)
        ->set('title', $data['title'])
        ->set('body', $data['body'])
        ->set('topic_id', $data['topic_id'])
        ->call('store');

        $this->assertDatabaseHas(Post::class, [
        ...$data,
        'user_id' => $user->id,
    ]);
});

it('redirects to the post show page', function () {
    $user = User::factory()->create();
    $data = ($this->validData)();

    Livewire::actingAs($user)
        ->test(PostCreate::class)
        ->set('title', $data['title'])
        ->set('body', $data['body'])
        ->set('topic_id', $data['topic_id'])
        ->call('store')
        ->assertRedirect(Post::latest('id')->first()->showRoute());
});

it('requires valid data', function (array $badData, array|string $errors) {
    $user = User::factory()->create();

    Livewire::actingAs($user)
        ->test(PostCreate::class)
        ->set('title', $badData['title'] ?? str_repeat('a', 9))
        ->set('body', $badData['body'] ?? str_repeat('b', 99))
        ->set('topic_id', $badData['topic_id'] ?? null)
        ->call('store')
        ->assertHasErrors($errors);
})->with([
    [['title' => null], 'title'],
    [['title' => true], 'title'],
    [['title' => 1], 'title'],
    [['title' => 1.5], 'title'],
    [['title' => str_repeat('a', 121)], 'title'],
    [['title' => str_repeat('a', 9)], 'title'],
    [['topic_id' => null], 'topic_id'],
    [['topic_id' => -1], 'topic_id'],
    [['body' => null], 'body'],
    [['body' => true], 'body'],
    [['body' => 1], 'body'],
    [['body' => 1.5], 'body'],
    [['body' => str_repeat('a', 10_001)], 'body'],
    [['body' => str_repeat('a', 99)], 'body'],
]);