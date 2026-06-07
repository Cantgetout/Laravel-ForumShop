<div>
    {{-- Care about people's approval and you will be their prisoner. --}}
    @if ($show)
    <x-confirmation-modal :show="$show">
        <x-slot name="title">{{ $title }}</x-slot>
        <x-slot name="content">{{ $content }}</x-slot>
        <x-slot name="footer">
            <x-button wire:click="cancel">Cancel</x-button>
            <x-button wire:click="confirm" class="ml-3">Confirm</x-button>
        </x-slot>
    </x-confirmation-modal>
    @endif
</div>
