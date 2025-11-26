<?php

namespace App\Livewire\Items;

use Livewire\Component;
use App\Models\Inventory;
use Filament\Schemas\Schema;
use Illuminate\Contracts\View\View;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Schemas\Components\Section;
use Filament\Actions\Contracts\HasActions;
use Filament\Schemas\Contracts\HasSchemas;
use Filament\Actions\Concerns\InteractsWithActions;
use Filament\Schemas\Concerns\InteractsWithSchemas;

class EditListInventories extends Component implements HasActions, HasSchemas
{
    use InteractsWithActions;
    use InteractsWithSchemas;

    public Inventory $record;

    public ?array $data = [];

    public function mount(): void
    {
        $this->record->load('item');
        $this->form->fill([
            ...$this->record->attributesToArray(),
            'item_name' => $this->record->item?->name,
        ]);
    }

    public function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Inventory Information')
                    ->description('Edit quantity of Inventory')
                    ->columns(2)
                    ->schema([
                        TextInput::make('item_name')
                            ->label('Item Name')
                            ->disabled()
                            ->dehydrated(false),

                        TextInput::make('quantity')
                            ->required()
                            ->numeric()
                            ->minValue(5)
                            ->label('Quantity')
                    ]),
            ])
            ->statePath('data')
            ->model($this->record);
    }

    public function save(): void
    {
        $data = $this->form->getState();

        $this->record->update($data);

        Notification::make()
            ->title('Inventory updated successfully')
            ->success()
            ->send();
    }

    public function render(): View
    {
        return view('livewire.items.edit-list-inventories');
    }
}
