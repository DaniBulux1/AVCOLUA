<form wire:submit.prevent="guardar">
    <input type="text" wire:model="nombre" placeholder="Nombre">
    <input type="text" wire:model="dpi" placeholder="DPI">
    <button type="submit">Guardar</button>
</form>

@if (session()->has('success'))
    <div class="text-green-600">
        {{ session('success') }}
    </div>
@endif
