<span>
    @if ($likeable instanceof \App\Models\Post)
        <span class="text-pink-500 font-bold">
            {{ $likeable->likes_count }} likes
        </span>

        @auth
            <span class="mt-2 block">
                <button 
                    wire:click="toggle" 
                    class="inline-block {{$liked ? 'bg-red-600 hover:bg-red-800' : 'bg-pink-500 hover:bg-pink-600' }}  transition-colors text-white py-1.5 px-3 rounded-full"
                >
                    @if ($liked)
                        <x-heroicon-o-hand-thumb-down class="size-4 inline-block mr-1"/>
                        Dislike Post
                    @else
                        <x-heroicon-o-heart class="size-4 inline-block mr-1"/>
                        Like Post
                    @endif
                </button>
            </span>
        @endauth

    @elseif ($likeable instanceof \App\Models\Comment)
        <span class="text-xs text-gray-600">
            <span>
                {{ $likeable->likes_count }} likes
            </span>
                <button 
                    wire:click="toggle" 
                    class="inline-block {{$liked ? 'bg-red-600 hover:bg-red-800' : 'bg-pink-500 hover:bg-pink-600' }}  transition-colors text-white py-1.5 px-3 rounded-full"
                >
                    @if ($liked)
                        <x-heroicon-o-hand-thumb-down class="size-4 inline-block"/>
                    @else
                        <x-heroicon-o-heart class="size-4 inline-block"/>
                    @endif
                </button>
        </span>
    @endif
</span>