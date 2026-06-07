<x-layouts.livewire.app :title="$post->title">
    <x-container>
        @livewire('post-show', ['post' => $post])
    </x-container>
</x-layouts.livewire.app >
