<?php

use App\Models\Comment;
use App\Models\Post;
use App\Models\User;
use Livewire\Livewire;

use function Pest\Laravel\actingAs;

it('requires authentication', function () {
    $comment = Comment::factory()->create();

    Livewire::test('comment-destroy', ['comment' => $comment])
        ->call('deleteComment', $comment->id)
        ->assertForbidden();
});

it('can delete a comment', function () {
    $comment = Comment::factory()->create();
    actingAs($comment->user);

    Livewire::test('comment-destroy', ['comment' => $comment])
        ->call('deleteComment', $comment->id);

    $this->assertModelMissing($comment);
});

it('redirects to the post show page', function () {
    $comment = Comment::factory()->create();
    actingAs($comment->user);

    Livewire::test('comment-destroy', ['comment' => $comment])
        ->call('deleteComment', $comment->id)
        ->assertDispatched('refresh-page');
    // Note: Since it's a Livewire component, redirection would usually be done via event or JS.
    // You can test the event dispatch like above.
});

it('prevents deleting a comment you didnt create', function () {
    $comment = Comment::factory()->create();
    actingAs(User::factory()->create());

    Livewire::test('comment-destroy', ['comment' => $comment])
        ->call('deleteComment', $comment->id)
        ->assertForbidden();
});

it('prevents deleting a comment posted over an hour ago', function () {
    $this->freezeTime();
    $comment = Comment::factory()->create();

    $this->travel(1)->hour();

    actingAs($comment->user);
    Livewire::test('comment-destroy', ['comment' => $comment])
        ->call('deleteComment', $comment->id)
        ->assertForbidden();
});