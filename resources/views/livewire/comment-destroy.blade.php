<div >
    {{-- Knowing others is intelligence; knowing yourself is true wisdom. --}}
    <button 
        wire:click="confirmDelete" 
        wire:loading.attr="disabled" 
        class="font-mono text-red-700 text-xs hover:font-semibold">   
        Delete
    </button>
</div>
<script>
    window.addEventListener('refresh-page', () => {
        setTimeout(() => location.reload());
    });
</script>
