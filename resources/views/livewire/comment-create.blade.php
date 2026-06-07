<div class="mt-4 mb-10">
    {{-- To attain knowledge, add things every day; To attain wisdom, subtract things every day. --}}
    <form id="comment-form" wire:submit.prevent="saveComment" wire:loading.attr="disabled" >
        <div>
            <x-label for="body" class="sr-only">Comment</x-label>
            <x-textarea wire:model.defer="body" id="body" rows="4" placeholder="Speak your mind..."/> 
            @error('body')
                <span class="text-red-500 text-sm mt-1">{{ $message }}</span>
            @enderror
        </div>

        <x-button type="submit" class="mt-3">{{ $isEdit ? 'Update Comment' : 'Post Comment' }} </x-button>
        @if($isEdit)
            <x-button type="button" class="ml-2" wire:click="resetEditing">Cancel edit</x-button>
        @endif
    </form>
</div>
<script>
    window.addEventListener('refresh-page', () => {
        setTimeout(() => location.reload());
    });
    window.addEventListener('scroll-to-edit-comment', () => {
        const el = document.getElementById('comment-form');
        if (el) {
            el.scrollIntoView({ behavior: 'smooth', block: 'center' });
        }
    });
</script>