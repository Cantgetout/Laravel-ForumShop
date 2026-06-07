<div>
    {{-- A good traveler has no fixed plans and is not intent upon arriving. --}} 
    @if($topic)
        <a href="{{route('posts.index', ['search' => $search]) }}" class="text-indigo-500 hover:text-indigo-700 block mb-2">Back to all posts</a>
        <x-page-heading>{{ $topic->name }}</x-page-heading>
        <p class="mt-1 text-gray-600 text-sm">{{ $topic->description }}</p>
    @else
        <x-page-heading>{{ 'All posts' }}</x-page-heading>
    @endif

    <menu class="flex space-x-1 mt-3 overflow-x-auto pb-2 pt-1">
        @foreach ($topics as $t)
            <li>
                <x-pill 
                    :href="route('posts.index', ['topic' => $t->slug, 'search' => $search])"
                    :filled="$topic && $t->id === $topic->id"
                >
                    {{ $t->name }}
                </x-pill>
            </li>
        @endforeach
    </menu>
    <x-label for="search">Search</x-label>
    <div class="flex space-x-2 mt-1">
        <input wire:model.live="search" id="search" class="w-full"/>
        <x-button wire:click="clearSearch" class="bg-red-500 font-mono text-red-700 text-xs hover:bg-red-800 hover:font-semibold">Clear</x-button>
    </div>
    <ul class="divide-y divide-gray-300 mt-4">
        @foreach ($posts as $post)
        <li wire:key="{{$post->id}}" class="flex flex-col items-baseline justify-between md:flex-row">
            <a href="{{ $post->showRoute() }} " class="block px-2 py-4 group">
                <span class="font-bold text-lg group-hover:text-indigo-500">{{ $post->title }}</span>
                <span class="block mt-1 text-sm text-gray-600"> {{ $post->getFormattedDateAttribute() }} by {{ $post->user->name }} </span>
            </a>
            <x-pill :href="route('posts.index', ['topic' => $post->topic->slug])" class="mb-2 rounded-full border border-pink-500 px-2 py-0.5 text-pink-500 hover:bg-indigo-500 hover:text-indigo-50">
                {{$post->topic->name}}
            </x-pill>
        </li>
        @endforeach
    </ul>
    {{ $posts->links() }} 
</div>