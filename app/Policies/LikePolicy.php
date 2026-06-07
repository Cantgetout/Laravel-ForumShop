<?php

namespace App\Policies;

use App\Models\Like;
use App\Models\Post;
use App\Models\User;
use App\Models\Comment;
use Illuminate\Auth\Access\Response;
use Illuminate\Database\Eloquent\Model;

class LikePolicy
{

    public function toggle(User $user, Model $likeable): bool
    {
        //$likeable::class → gets the class name of the model passed in (Post, Comment, etc.).
        //in_array(..., [Post::class, Comment::class]) → checks if $likeable is either a Post or a Comment. 
        //If it’s not one of those two, immediately return false.
        if (! in_array($likeable::class, [Post::class, Comment::class])) {
            return false;
        }
        return true;
    }
}
