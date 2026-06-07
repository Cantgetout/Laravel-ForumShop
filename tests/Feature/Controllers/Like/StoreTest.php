<?php
use App\Livewire\LikeStore;
use App\Models\Like;
use App\Models\Post;
use App\Models\Comment;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Livewire\Livewire;

it('requires authentication', function () {
    $post = Post::factory()->create();

    Livewire::test(LikeStore::class, [
        'likeable' => $post
    ])->call('toggle')
      ->assertRedirect('/login'); // redirects guest users
});

it('allows liking a likeable', function (Model $likeable) {
    $user = User::factory()->create();

    Livewire::actingAs($user)
        ->test(LikeStore::class, [
            'likeable' => $likeable
        ])
        ->call('toggle');

    $this->assertDatabaseHas('likes', [
        'user_id' => $user->id,
        'likeable_id' => $likeable->id,
        'likeable_type' => $likeable->getMorphClass(),
    ]);

    expect($likeable->refresh()->likes_count)->toBe(1);
})->with([
    fn () => Post::factory()->create(),
    fn () => Comment::factory()->create(),
]);

it('allows unliking a likeable', function (Model $likeable) {
    $user = User::factory()->create();
    $like = Like::factory()->for($user)->for($likeable, 'likeable')->create();

    Livewire::actingAs($user)
        ->test(LikeStore::class, [
            'likeable' => $likeable
        ])
        ->call('toggle'); // toggles off

    $this->assertDatabaseMissing('likes', [
        'id' => $like->id,
    ]);

    expect($likeable->refresh()->likes_count)->toBe(0);
})->with([
    fn () => Post::factory()->create(['likes_count' => 1]),
    fn () => Comment::factory()->create(['likes_count' => 1]),
]);

it('prevents liking/unliking unsupported models', function () {
    $user = User::factory()->create();

    Livewire::actingAs($user)
        ->test(LikeStore::class, [
            'likeable' => $user, // unsupported
        ])
        ->call('toggle')
        ->assertForbidden();
});

it('fails if not given a model', function () {
    $this->expectException(\Illuminate\View\ViewException::class);

    Livewire::test(LikeStore::class, [
        'likeable' => 'foo', // invalid type
    ]);
});
// use App\Livewire\LikeStore;
// use App\Models\Like;
// use App\Models\Post;
// use App\Models\Comment;
// use App\Models\User;
// use Illuminate\Database\Eloquent\Model;
// use Livewire\Livewire;

// it('requires authentication', function () {
//     $post = Post::factory()->create();

//     Livewire::test(LikeStore::class, [
//         'likeable' => $post
//     ])->call('store')
//       ->assertRedirect('/login'); // Livewire automatically redirects unauthenticated
// });

// it('allows liking a likeable', function (Model $likeable) {
//     $user = User::factory()->create();

//     Livewire::actingAs($user)
//         ->test(LikeStore::class, [
//             'likeable' => $likeable
//         ])
//         ->call('store');

//     $this->assertDatabaseHas('likes', [
//         'user_id' => $user->id,
//         'likeable_id' => $likeable->id,
//         'likeable_type' => $likeable->getMorphClass(),
//     ]);

//     expect($likeable->refresh()->likes_count)->toBe(1);
// })->with([
//     fn () => Post::factory()->create(),
//     fn () => Comment::factory()->create(),
// ]);

// it('prevents liking something you already liked', function () {
//     $like = Like::factory()->create();
//     $likeable = $like->likeable;

//     Livewire::actingAs($like->user)
//         ->test(LikeStore::class, [
//             'likeable' => $likeable
//         ])
//         ->call('store')
//         ->assertForbidden();
// });

// it('only allows liking supported models', function () {
//     $user = User::factory()->create();

//     Livewire::actingAs($user)
//         ->test(LikeStore::class, [
//             'likeable' => $user
//         ])
//         ->call('store')
//         ->assertForbidden();
// });

// it('fails if not given a model', function () {
//     $this->expectException(\Illuminate\View\ViewException::class);

//     Livewire::test(LikeStore::class, [
//         'likeable' => 'foo', 
//     ]);
// });
