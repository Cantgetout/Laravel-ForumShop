@php

@endphp
<div>
    <x-page-heading>Create a post</x-page-heading>

    <form id="post-form" wire:submit.prevent="store" class="mt-6">
        <!-- Title -->
        <div>
            <x-label for="title" class="sr-only">Title</x-label>
            <input
                id="title"
                type="text"
                wire:model.defer="title"
                class=" w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                placeholder="Give it a great title…"
            >
            @error('title') 
                <span class="text-red-500 text-sm mt-1">{{ $message }}</span>
            @enderror
        </div>

        <!-- Topic dropdown -->
        <div class="mt-3">
            <x-label for="topic_id" class="block">Select a topic</x-label>
            <select wire:model.defer="topic_id" id="topic_id"
                class="mt-1 rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                @foreach($topics as $topic)
                    <option value="{{ $topic->id }}" {{ $topic->id === 1 ? 'selected' : '' }}>{{ $topic->name }}</option>
                @endforeach
            </select>
            @error('topic_id') 
                <span class="text-red-500 text-sm mt-1">{{ $message }}</span>
            @enderror
        </div>
        <!-- <div>
            <x-editor wire:model="body"></x-editor>
        </div> -->
        <!-- Body -->
        <div class="mt-3">
            <x-label for="body" class="sr-only">Body</x-label>
            <textarea
                id="body"
                wire:model.defer="body"
                rows="25"
                class="w-full border-gray-300 rounded-md shadow-sm"
            ></textarea>
            @error('body') 
                <span class="text-red-500 text-sm mt-1">{{ $message }}</span>
            @enderror
        </div>

        <!-- Submit -->
        <div class="mt-3">
            <x-button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded-md">
                Create Post
            </x-button>
        </div>
    </form>
</div>