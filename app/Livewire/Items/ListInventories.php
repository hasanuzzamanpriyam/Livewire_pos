<?php

namespace App\Livewire\Items;

use Livewire\Component;
use App\Models\Inventory;
use Filament\Tables\Table;
use Filament\Actions\Action;
use Illuminate\Contracts\View\View;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Contracts\HasTable;
use Filament\Notifications\Notification;
use Illuminate\Database\Eloquent\Builder;
use Filament\Actions\Contracts\HasActions;
use Filament\Schemas\Contracts\HasSchemas;
use Filament\Tables\Concerns\InteractsWithTable;
use Filament\Actions\Concerns\InteractsWithActions;
use Filament\Schemas\Concerns\InteractsWithSchemas;

class ListInventories extends Component implements HasActions, HasSchemas, HasTable
{
    use InteractsWithActions;
    use InteractsWithTable;
    use InteractsWithSchemas;

    public function table(Table $table): Table
    {
        return $table
            ->query(fn(): Builder => Inventory::query()->orderBy('created_at', 'desc'))
            ->columns([
                TextColumn::make('Item.name')->label('Item Name')
                    ->searchable()->sortable(),
                TextColumn::make('quantity')->label('Quantity')
                    ->badge()
                    ->color(fn(Inventory $record): string => match (true) {
                        $record->quantity <= 5 => 'danger',
                        $record->quantity <= 10 => 'warning',
                        default => 'success',
                    })
                    ->sortable(),
                TextColumn::make('created_at')->label('Added On')
                    ->dateTime('M d, Y')->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                //
            ])
            ->headerActions([
                Action::make('create')
                    ->url(fn(): string => route('create-inventory'))
                    ->icon('heroicon-s-plus')
            ])
            ->recordActions([
                Action::make('edit')
                    ->url(fn(Inventory $record): string => route('edit-inventory', $record)),


                Action::make('delete')
                    ->requiresConfirmation()
                    ->action(fn(Inventory $record) => $record->delete())
                    ->color('danger')
                    ->icon('heroicon-s-trash')
                    ->successNotification(
                        Notification::make()
                            ->title('Inventory Deleted successfully')
                            ->success()
                    )
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make()
                        ->successNotification(
                            Notification::make()
                                ->title('Inventories Deleted successfully')
                                ->success()
                        ),
                ]),
            ]);
    }

    public function render(): View
    {
        return view('livewire.products.list-inventories');
    }
}
