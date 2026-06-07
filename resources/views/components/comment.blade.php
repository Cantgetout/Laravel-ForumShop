@props (['comment'])

<div class="sm:flex">
    <div class="mb-4 flex-shrink-0 sm:mb-0 sm:mr-4">
        <img src="{{ $comment->user->profile_photo_url }}" class="h-10 w-10 rounded-full" />
    </div>
    <div class="flex-1">
        <p class="mt-1 break-all">{{ $comment->body }}</p>
        <span class="first-letter:uppercase block pt-1 text-xs text-gray-600"> 
            By {{ $comment->user->name }} {{ $comment->getFormattedDateAttribute() }} |
            @livewire('like-store', ['likeable' => $comment], key('like-store-'.$comment->id))
        </span>
        <div class="mt-2 flex justify-end space-x-3 empty:hidden">
            @can('update', $comment)
                @livewire('comment-edit', ['comment' => $comment], key('comment-edit-'.$comment->id))
            @endcan
            @can('delete', $comment)
                @livewire('comment-destroy', ['comment' => $comment], key('comment-destroy-'.$comment->id))
            @endcan
        </div>
    </div>
</div>