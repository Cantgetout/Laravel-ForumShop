<div>
<div class="mt-8">
        <h2 class="text-xl font-semibold">Comments</h2>
        @livewire('comment-create', ['post' => $post] )
        <ul class="divide-y mt-4">
            @foreach ($comments as $comment)
            <li wire:key="{{ $comment->id }}" class="px-2 py-4">
                <x-comment :comment="$comment"></x-comment>
            </li>
            @endforeach
        </ul>
        
        <div class="mt-4">
            {{ $comments->links(data: ['scrollTo' => false]) }}
        </div>
    </div>
</div>