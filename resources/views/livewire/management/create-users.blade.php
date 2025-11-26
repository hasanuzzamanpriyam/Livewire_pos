<div>
    <form wire:submit="create">
        {{ $this->form }}

        <x-filament::button type="submit" class="mt-3">
            Create
            <x-slot name="icon">
                <x-heroicon-o-check-circle class="w-5 h-5" />
            </x-slot>
        </x-filament::button>
    </form>

    <x-filament-actions::modals />
</div>
