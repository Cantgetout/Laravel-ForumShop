<?php

use Livewire\Livewire;
use App\Livewire\CommentEdit;
use App\Models\Comment;
use App\Models\User;

it('requires authentication', function () {
    Livewire::test(CommentEdit::class, ['comment' => Comment::factory()->create()])
        ->set('body', 'Updated comment')
        ->call('editComment')
        ->assertRedirect(route('login'));
})->skip('Livewire handles this via middleware; test via HTTP if needed.');

it('can update a comment', function () {
    $comment = Comment::factory()->create(['body' => 'Old body']);

    Livewire::actingAs($comment->user)
        ->test(CommentEdit::class, ['comment' => $comment])
        ->set('body', 'Updated body')
        ->call('editComment');

    expect($comment->refresh()->body)->toBe('Updated body');
});

it('cannot update a comment from another user', function () {
    $comment = Comment::factory()->create();

    Livewire::actingAs(User::factory()->create())
        ->test(CommentEdit::class, ['comment' => $comment])
        ->set('body', 'Hacked update')
        ->call('editComment')
        ->assertForbidden();
});

it('requires a valid body', function ($invalidBody) {
    $comment = Comment::factory()->create();

    Livewire::actingAs($comment->user)
        ->test(CommentEdit::class, ['comment' => $comment])
        ->set('body', $invalidBody)
        ->call('editComment')
        ->assertHasErrors(['body']);
})->with([
    null,
    '',
    [''],
    str_repeat('a', 2501),
]);