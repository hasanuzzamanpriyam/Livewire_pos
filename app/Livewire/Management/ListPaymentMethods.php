<?php

namespace App\Livewire\Management;

use Livewire\Component;
use Filament\Tables\Table;
use Filament\Actions\Action;
use App\Models\PaymentMethod;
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

class ListPaymentMethods extends Component implements HasActions, HasSchemas, HasTable
{
    use InteractsWithActions;
    use InteractsWithTable;
    use InteractsWithSchemas;

    public function table(Table $table): Table
    {
        return $table
            ->query(fn(): Builder => PaymentMethod::query()->orderBy('created_at', 'desc'))
            ->columns([
                TextColumn::make('name')->label('Payment Method Name')
                    ->badge()->color('info')->sortable(),
                TextColumn::make('description')->label('Description'),
                TextColumn::make('created_at')->label('Added On')
                    ->dateTime('M d, Y')->sortable(),
            ])
            ->filters([
                //
            ])
            ->headerActions([
                Action::make('create')
                    ->url(fn(): string => route('create-payment-method'))
                    ->icon('heroicon-o-plus'),
            ])
            ->recordActions([
                Action::make('edit')
                    ->url(fn(PaymentMethod $record): string => route('edit-payment-method', $record)),


                Action::make('delete')
                    ->requiresConfirmation()
                    ->action(fn(PaymentMethod $record) => $record->delete())
                    ->color('danger')
                    ->icon('heroicon-s-trash')
                    ->successNotification(
                        Notification::make()
                            ->title('Payment Method Deleted successfully')
                            ->success()
                    )
            ])
            ->toolbarActions([
                DeleteBulkAction::make()
                    ->successNotification(
                        Notification::make()
                            ->title('Payment Methods deleted successfully')
                            ->success()
                    ),
            ]);
    }

    public function render(): View
    {
        return view('livewire.management.list-payment-methods');
    }
}
