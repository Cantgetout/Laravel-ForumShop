<div>
    {{-- A good traveler has no fixed plans and is not intent upon arriving. --}}
    <button wire:click="fillBody" wire:loading.attr="disabled" class="font-mono text-green-700 text-xs hover:font-semibold">Edit</button> 
</div>
<script>
    window.addEventListener('refresh-page', () => {
        setTimeout(() => location.reload());
    });
</script>