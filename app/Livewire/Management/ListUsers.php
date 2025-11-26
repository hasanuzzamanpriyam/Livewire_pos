<?php

namespace App\Livewire\Management;

use App\Models\User;
use Livewire\Component;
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

class ListUsers extends Component implements HasActions, HasSchemas, HasTable
{
    use InteractsWithActions;
    use InteractsWithTable;
    use InteractsWithSchemas;

    public function table(Table $table): Table
    {
        return $table
            ->query(fn(): Builder => User::query())
            ->columns([
                TextColumn::make('name')->label('Name')
                    ->searchable()->sortable(),
                TextColumn::make('email')->label('Email')
                    ->searchable()->sortable(),
                TextColumn::make('role')->label('Role')->badge()->sortable(),
            ])
            ->filters([
                //
            ])
            ->headerActions([
                Action::make('create')
                    ->url(fn(): string => route('create-user'))
                    ->icon('heroicon-s-plus')
            ])
            ->recordActions([
                Action::make('edit')
                    ->url(fn(User $record): string => route('edit-user', $record)),


                Action::make('delete')
                    ->requiresConfirmation()
                    ->action(fn(User $record) => $record->delete())
                    ->color('danger')
                    ->icon('heroicon-s-trash')
                    ->successNotification(
                        Notification::make()
                            ->title('User Deleted successfully')
                            ->success()
                    )
            ])
            ->toolbarActions([
                DeleteBulkAction::make()
                    ->successNotification(
                        Notification::make()
                            ->title('Users deleted successfully')
                            ->success()
                    ),
            ]);
    }

    public function render(): View
    {
        return view('livewire.management.list-users');
    }
}
