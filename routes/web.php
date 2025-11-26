<?php

use App\Livewire\Pos;
use Laravel\Fortify\Features;
use App\Livewire\Items\EditItems;
use App\Livewire\Items\ListItems;
use App\Livewire\Sales\ListSales;
use App\Livewire\Settings\Profile;
use App\Livewire\Items\CreateItems;
use App\Livewire\Settings\Password;
use App\Livewire\Settings\TwoFactor;
use App\Livewire\Settings\Appearance;
use Illuminate\Support\Facades\Route;
use App\Livewire\Management\ListUsers;
use App\Livewire\Items\ListInventories;
use App\Livewire\Customer\ListCustomers;
use App\Livewire\Management\CreateUsers;
use App\Livewire\Items\CreateInventories;
use App\Livewire\Customer\CreateCustomers;
use App\Livewire\Management\EditListUsers;
use App\Livewire\Items\EditListInventories;
use App\Livewire\Customer\EditListCustomers;
use App\Livewire\Management\ListPaymentMethods;
use App\Livewire\Management\CreatePaymentMethods;
use App\Livewire\Management\EditListPaymentMethods;

Route::get('/', function () {
    return view('welcome');
})->name('home');

use App\Livewire\Dashboard;

Route::get('dashboard', Dashboard::class)
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

Route::middleware(['auth'])->group(function () {
    Route::redirect('settings', 'settings/profile');

    Route::get('settings/profile', Profile::class)->name('profile.edit');
    Route::get('settings/password', Password::class)->name('user-password.edit');
    Route::get('settings/appearance', Appearance::class)->name('appearance.edit');

    Route::get('settings/two-factor', TwoFactor::class)
        ->middleware(
            when(
                Features::canManageTwoFactorAuthentication()
                    && Features::optionEnabled(Features::twoFactorAuthentication(), 'confirmPassword'),
                ['password.confirm'],
                [],
            ),
        )
        ->name('two-factor.show');
});




Route::get('/sales/{sale}/receipt', function (\App\Models\Sale $sale) {
    $sale->load(['salesItems.item', 'customer', 'paymentMethod']);
    return view('pdf', ['records' => collect([$sale])]);
})->middleware(['auth'])->name('sales.receipt');


Route::middleware(['auth'])->group(function () {
    // Users
    Route::get('create-user', CreateUsers::class)->name('create-user');
    Route::get('manage-users', ListUsers::class)->name('manage-users');
    Route::get('edit-user/{record}', EditListUsers::class)->name('edit-user');

    // Items
    Route::get('manage-items', ListItems::class)->name('manage-items');
    Route::get('create-item', CreateItems::class)->name('create-item');
    Route::get('edit-item/{record}', EditItems::class)->name('edit-item');

    // Inventories
    Route::get('create-inventory', CreateInventories::class)->name('create-inventory');
    Route::get('manage-inventories', ListInventories::class)->name('manage-inventories');
    Route::get('edit-inventory/{record}', EditListInventories::class)->name('edit-inventory');

    // Customers
    Route::get('create-customer', CreateCustomers::class)->name('create-customer');
    Route::get('manage-customers', ListCustomers::class)->name('manage-customers');
    Route::get('edit-customer/{record}', EditListCustomers::class)->name('edit-customer');

    // Sales
    Route::get('manage-sales', ListSales::class)->name('manage-sales');

    // Payment Methods
    Route::get('create-payment-method', CreatePaymentMethods::class)->name('create-payment-method');
    Route::get('manage-payment-methods', ListPaymentMethods::class)->name('manage-payment-methods');
    Route::get('edit-payment-method/{record}', EditListPaymentMethods::class)->name('edit-payment-method');


    Route::get('pos', Pos::class)->name('pos');
});
