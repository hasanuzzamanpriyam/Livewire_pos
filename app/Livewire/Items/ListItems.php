<?php

namespace App\Livewire\Items;

use App\Models\Item;
use Livewire\Component;
use Filament\Tables\Table;
use Filament\Actions\Action;
use Filament\Actions\DeleteBulkAction;
use Filament\Tables\Filters\SelectFilter;
use Illuminate\Contracts\View\View;
use Filament\Actions\BulkActionGroup;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Contracts\HasTable;
use Filament\Notifications\Notification;
use Filament\Tables\Columns\ImageColumn;
use Illuminate\Database\Eloquent\Builder;
use Filament\Actions\Contracts\HasActions;
use Filament\Schemas\Contracts\HasSchemas;
use Filament\Tables\Concerns\InteractsWithTable;
use Filament\Actions\Concerns\InteractsWithActions;
use Filament\Schemas\Concerns\InteractsWithSchemas;

class ListItems extends Component implements HasActions, HasSchemas, HasTable
{
    use InteractsWithActions;
    use InteractsWithTable;
    use InteractsWithSchemas;

    public function table(Table $table): Table
    {
        return $table
            ->query(fn(): Builder => Item::query()->orderBy('created_at', 'desc'))
            ->columns([
                TextColumn::make('name')->label('Item Name')
                    ->searchable()->sortable(),
                TextColumn::make('sku')->label('SKU')
                    ->searchable()->sortable(),
                TextColumn::make('price')->label('Price')
                    ->money('USD', true)->sortable(),
                ImageColumn::make('image')->label('Image')->disk('public'),
                TextColumn::make('status')->label('Status')->badge()
                    ->color(fn(string $state): string => match ($state) {
                        'active' => 'success',
                        'inactive' => 'danger',
                    }),
            ])
            ->filters([
                SelectFilter::make('status')
                    ->options([
                        'active' => 'Active',
                        'inactive' => 'Inactive',
                    ])
                    ->label('Status'),
            ])
            ->headerActions([
                Action::make('create')
                    ->url(fn(): string => route('create-item'))->icon('heroicon-s-plus'),
            ])
            ->recordActions([
                Action::make('edit')
                    ->url(fn(Item $record): string => route('edit-item', $record)),


                Action::make('delete')
                    ->requiresConfirmation()
                    ->action(fn(Item $record) => $record->delete())
                    ->color('danger')
                    ->icon('heroicon-s-trash')
                    ->successNotification(
                        Notification::make()
                            ->title('Deleted successfully')
                            ->success()
                    )
            ])
            ->toolbarActions([
                DeleteBulkAction::make()
                    ->successNotification(
                        Notification::make()
                            ->title('Items deleted successfully')
                            ->success()
                    ),
            ]);
    }

    public function render(): View
    {
        return view('livewire.items.list-items');
    }
}
