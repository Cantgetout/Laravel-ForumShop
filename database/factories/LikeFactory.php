<?php

namespace Database\Factories;

use App\Models\Post;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;
/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Like>
 */
class LikeFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
   public function definition(): array
    {
        return [
            'user_id' => User::factory(['email' => 'test+' . Str::uuid() . '@example.com']),
            'likeable_type' => $this->likeableType(...),
            'likeable_id' => Post::factory(),
        ];
    }

    protected function likeableType(array $values)
    {
        $type = $values['likeable_id'];
        $modelName = $type instanceof Factory
            ? $type->modelName()
            : $type::class;

        return (new $modelName)->getMorphClass();
    }
}
/*
$values['likeable_id'] is whatever you passed (Post::factory(), Comment::factory(), or even a real model).

If it’s a factory, it calls modelName() to figure out what model it creates (App\Models\Post, App\Models\Comment).

If it’s already a model, it just takes its class.

Finally, it calls getMorphClass() → this is where Laravel translates the model class into the morph alias.


*/
