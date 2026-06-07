<?php

use App\Livewire\CommentCreate;
use App\Models\Comment;
use App\Models\Post;
use App\Models\User;
use Livewire\Livewire;

use function Pest\Laravel\actingAs;

it('requires authentication to save a comment', function () {
    $post = Post::factory()->create();

    Livewire::test(CommentCreate::class, ['post' => $post])
        ->set('body', 'This is a guest comment.')
        ->call('saveComment')
        ->assertRedirect('/login'); 
});

it('can store a comment', function () {
    $user = User::factory()->create();
    $post = Post::factory()->create();

    Livewire::actingAs($user)
        ->test(CommentCreate::class, ['post' => $post])
        ->set('body', 'This is a comment')
        ->call('saveComment');

    expect(Comment::where([
        'post_id' => $post->id,
        'user_id' => $user->id,
        'body'    => 'This is a comment',
    ])->exists())->toBeTrue();
});

it('stores a comment and flashes success message', function () {
    $user = User::factory()->create();
    $post = Post::factory()->create();

    Livewire::actingAs($user)
        ->test(CommentCreate::class, ['post' => $post])
        ->set('body', 'Livewire comment')
        ->call('saveComment')
        ->assertSet('body', '');
    $this->assertDatabaseHas('comments', [
        'body' => 'Livewire comment',
        'post_id' => $post->id,
        'user_id' => $user->id,
    ]);
});

it('requires a valid body', function ($value) {
    $user = User::factory()->create();
    $post = Post::factory()->create();

    Livewire::actingAs($user)
        ->test(\App\Livewire\CommentCreate::class, ['post' => $post])
        ->set('body', $value)
        ->call('saveComment')
        ->assertHasErrors(['body']);
})->with([
    null,
    '',
    [''],
    str_repeat('a', 2501),
]);