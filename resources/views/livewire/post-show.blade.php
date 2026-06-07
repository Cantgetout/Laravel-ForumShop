<div>
    {{-- Stop trying to control. --}}
    @push('links')
        <link rel="canonical" href="{{ url()->current() }}" />
    @endpush
    <span class="block mt-1 text-sm text-gray-600">
        {{ $post->getFormattedDateAttribute() }} by {{ $post->user->name }}
    </span>
    <x-post.article :title="$post->title">
        <x-pill :href="route('posts.index', ['topic' => $post->topic->slug])">{{$post->topic->name}}</x-pill>
        <div class="whitespace-pre-wrap break-words font-sans leading-relaxed">
        {{ $post->body }}
        </div>
        <div>
            @livewire('like-store', ['likeable' => $post], key('like-store-'.$post->id))
        </div>
    </x-post.article>
    <div>
        @livewire('comment-section', ['post' => $post], key('post-show-'.$post->id))
    </div>
</div>

