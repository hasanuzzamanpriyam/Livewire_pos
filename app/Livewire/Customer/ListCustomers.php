<?php

namespace App\Livewire\Customer;

use Livewire\Component;
use App\Models\Customer;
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

class ListCustomers extends Component implements HasActions, HasSchemas, HasTable
{
    use InteractsWithActions;
    use InteractsWithTable;
    use InteractsWithSchemas;

    public function table(Table $table): Table
    {
        return $table
            ->query(fn(): Builder => Customer::query()->orderBy('created_at', 'desc'))
            ->columns([
                TextColumn::make('name')->label('Customer Name')
                    ->searchable()->sortable(),
                TextColumn::make('email')->label('Email')
                    ->searchable()->sortable(),
                TextColumn::make('phone')->label('Phone')
                    ->searchable()->sortable(),
            ])
            ->filters([
                //
            ])
            ->headerActions([
                Action::make('create')
                    ->url(fn(): string => route('create-customer'))->icon('heroicon-s-plus'),
            ])
            ->recordActions([
                Action::make('edit')
                    ->url(fn(Customer $record): string => route('edit-customer', $record)),


                Action::make('delete')
                    ->requiresConfirmation()
                    ->action(fn(Customer $record) => $record->delete())
                    ->color('danger')
                    ->icon('heroicon-s-trash')
                    ->successNotification(
                        Notification::make()
                            ->title('Customer Deleted successfully')
                            ->success()
                    )
            ])
            ->toolbarActions([
                DeleteBulkAction::make()
                    ->successNotification(
                        Notification::make()
                            ->title('Customers deleted successfully')
                            ->success()
                    ),
            ]);
    }

    public function render(): View
    {
        return view('livewire.customer.list-customers');
    }
}
