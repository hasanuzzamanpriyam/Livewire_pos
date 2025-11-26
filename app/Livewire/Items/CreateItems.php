<?php

namespace App\Livewire\Items;

use App\Models\Item;
use App\Models\Inventory;
use Livewire\Component;
use Filament\Schemas\Schema;
use Illuminate\Contracts\View\View;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Schemas\Components\Section;
use Filament\Forms\Components\FileUpload;
use Filament\Actions\Contracts\HasActions;
use Filament\Schemas\Contracts\HasSchemas;
use Filament\Forms\Components\ToggleButtons;
use Filament\Actions\Concerns\InteractsWithActions;
use Filament\Schemas\Concerns\InteractsWithSchemas;

class CreateItems extends Component implements HasActions, HasSchemas
{
    use InteractsWithActions;
    use InteractsWithSchemas;

    public ?array $data = [];

    public function mount(): void
    {
        $this->form->fill();
    }

    public function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Item Information')
                    ->description('Fill the data of Item')
                    ->columns(2)
                    ->schema([
                        TextInput::make('name')
                            ->label('Item Name')
                            ->required(),

                        TextInput::make('price')
                            ->numeric()
                            ->required(),

                        TextInput::make('sku')
                            ->string()
                            ->required(),

                        FileUpload::make('image')
                            ->directory('images')
                            ->disk('public')
                            ->nullable(),

                        TextInput::make('quantity')
                            ->label('Initial Quantity')
                            ->numeric()
                            ->default(0)
                            ->minValue(0)
                            ->required(),

                        ToggleButtons::make('status')
                            ->label('Is this item active?')
                            ->grouped()
                            ->options([
                                'active' => 'Active',
                                'inactive' => 'Inactive',
                            ])
                            ->colors([
                                'inactive' => 'danger',
                            ])
                            ->required()
                    ])
            ])
            ->statePath('data')
            ->model(Item::class);
    }

    public function create(): void
    {
        $data = $this->form->getState();

        // Extract quantity from data before creating item
        $quantity = $data['quantity'] ?? 0;
        unset($data['quantity']);

        \Illuminate\Support\Facades\DB::transaction(function () use ($data, $quantity) {
            $record = Item::create($data);

            // Create inventory record for the new item
            Inventory::create([
                'item_id' => $record->id,
                'quantity' => $quantity,
            ]);

            $this->form->model($record)->saveRelationships();
        });

        Notification::make()
            ->title('Item created successfully')
            ->success()
            ->send();

        // Redirect to items list
        $this->redirect(route('manage-items'));
    }

    public function render(): View
    {
        return view('livewire.items.create-items');
    }
}
