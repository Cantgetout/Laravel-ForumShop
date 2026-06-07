<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Laravel\Scout\Searchable;

class Post extends Model
{
    /** @use HasFactory<\Database\Factories\PostFactory> */
    use HasFactory;
    use Searchable;

    protected $guarded = [];
    //protected $withCount = ['likes'];
    public function getFormattedDateAttribute(): string
    {
        return Carbon::parse($this->created_at)->diffForHumans();
    }
    public function comments(): HasMany{
        return $this->hasMany(Comment::class);
    }

    public function user(): BelongsTo{
        return $this->belongsTo(User::class);
    }

    public function topic(): BelongsTo{
        return $this->belongsTo(Topic::class);
    }
    public function title(): Attribute
    {
        return Attribute::set(fn ($value) => Str::title($value));
    }

    public function showRoute(array $parameters = [])
    {
        return route('posts.show', [$this, Str::slug($this->title), ...$parameters]);//This method showRoute builds a URL for showing a specific post. It calls the named route 'posts.show'. It passes an array of parameters to the route: $this — usually the Post model instance (so Laravel can resolve the post ID). Str::slug($this->title) — a URL-friendly "slug" version of the post's title. ...$parameters — any additional parameters passed to the method. So it generates a URL like /posts/123/my-post-title, combining the post ID and a slug of its title for better readability and SEO.
    }

    public function likes(): MorphMany{
        return $this->morphMany(Like::class, 'likeable');
    }
}
