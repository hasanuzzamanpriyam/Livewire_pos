<?php

namespace App\Livewire\Items;

use App\Models\Item;
use Livewire\Component;
use Filament\Schemas\Schema;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Storage;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Schemas\Components\Section;
use Filament\Forms\Components\FileUpload;
use Filament\Actions\Contracts\HasActions;
use Filament\Schemas\Contracts\HasSchemas;
use Filament\Forms\Components\ToggleButtons;
use Filament\Actions\Concerns\InteractsWithActions;
use Filament\Schemas\Concerns\InteractsWithSchemas;

class EditItems extends Component implements HasActions, HasSchemas
{
    use InteractsWithActions;
    use InteractsWithSchemas;

    public Item $record;

    public ?array $data = [];

    public function mount(): void
    {
        // Populate the form with the record's attributes
        $this->form->fill($this->record->attributesToArray());
    }

    public function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Item Information')
                    ->description('Edit data ofItem')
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
            ->model($this->record);
    }

    public function save(): void
    {
        $data = $this->form->getState();

        // Delete old image if a new one was uploaded
        if (isset($data['image']) && $data['image'] !== $this->record->image) {
            if (!empty($this->record->image) && Storage::disk('public')->exists($this->record->image)) {
                Storage::disk('public')->delete($this->record->image);
            }
        }

        $this->record->update($data);

        Notification::make()
            ->title('Item updated successfully')
            ->success()
            ->send();
    }

    public function render(): View
    {
        return view('livewire.items.edit-items');
    }
}
