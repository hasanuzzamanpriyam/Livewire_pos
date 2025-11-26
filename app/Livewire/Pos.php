<?php

namespace App\Livewire;

use App\Models\Item;
use App\Models\Sale;
use Livewire\Component;
use App\Models\Customer;
use App\Models\Inventory;
use App\Models\SalesItem;
use Filament\Actions\Action;
use App\Models\PaymentMethod;
use Livewire\Attributes\Computed;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Filament\Notifications\Notification;

class POS extends Component
{
    //properties
    public $items;
    public $customers;
    public $paymentMethods;
    public $search = '';
    public $cart = [];

    //properties for checkout
    public $customer_id = null;
    public $payment_method_id = null;
    public $paid_amount = 0;
    public $discount_amount = 0; //flat amount not a percentage

    protected function rules()
    {
        return [
            'customer_id' => 'nullable|exists:customers,id',
            'payment_method_id' => 'nullable|exists:payment_methods,id',
            'paid_amount' => 'required|numeric|min:0',
            'discount_amount' => 'required|numeric|min:0',
        ];
    }


    public function mount()
    {
        //load all the items,
        $this->items = Item::with([
            'inventory'
        ])
            ->where('status', 'active')
            ->get();

        //load customers
        $this->customers = Customer::all();

        //load payment methods
        $this->paymentMethods = PaymentMethod::all();
    }

    #[Computed]
    public function filteredItems()
    {
        if (empty($this->search)) {
            return $this->items;
        }

        return $this->items->filter(function ($item) {
            return str_contains(strtolower($item->name), strtolower($this->search))
                || str_contains(strtolower($item->sku), strtolower($this->search));
        });
    }

    // Placeholder for subtotal
    #[Computed]
    public function subtotal()
    {
        return collect($this->cart)->sum(fn($item) => $item['price'] * $item['quantity']);
    }

    //placeholder for tax
    #[Computed]
    public function tax()
    {
        return $this->subtotal * config('pos.tax_rate', 0.15);
    }
    #[Computed]
    public function totalBeforeDiscount()
    {
        return $this->subtotal + $this->tax;
    }

    #[Computed]
    public function total()
    {
        $discountedTotal = $this->totalBeforeDiscount - $this->discount_amount;

        return max(0, $discountedTotal);
    }

    #[Computed]
    public function change()
    {
        if ($this->paid_amount > $this->total) {
            return $this->paid_amount - $this->total;
        }
        return 0;
    }

    public function addToCart($itemId)
    {
        //access the item from db get its inventory
        $item = Item::find($itemId);

        if (!$item) {
            Notification::make()
                ->title('Error')
                ->body('Item not found')
                ->danger()
                ->send();
            return;
        }

        //inventory
        $inventory = Inventory::where('item_id', $itemId)->first();

        if (isset($this->cart[$itemId])) {
            $this->cart[$itemId]['quantity']++;
        } else {
            $this->cart[$itemId] = [
                'id' => $item->id,
                'name' => $item->name,
                'sku' => $item->sku,
                'price' => $item->price,
                'quantity' => 1,
            ];
        }
    }

    //remove items from the cart
    public function removeFromCart($itemId)
    {
        unset($this->cart[$itemId]);
    }

    //update the quantity on the cart for that item
    public function updateQuantity($itemId, $quantity)
    {
        if (!isset($this->cart[$itemId])) {
            return;
        }

        //ensure qunatoty of an item is not less than 1
        $quantity = max(1, (int) $quantity);

        $this->cart[$itemId]['quantity'] = $quantity;
    }

    //checkout
    public function checkout()
    {
        //check if the cart is not empty
        if (empty($this->cart)) {
            Notification::make()
                ->title('Failed Sale!')
                ->body('Your cart is empty!')
                ->danger()
                ->send();
            return;
        }

        //validate inputs
        $this->validate();

        //basic validation for paid amount
        if ($this->paid_amount < $this->total) {
            Notification::make()
                ->title('Failed Sale!')
                ->body('Paid Amount is less than total!')
                ->danger()
                ->send();
            return;
        }

        //create the sale... db transaction
        try {
            DB::beginTransaction();

            //create a sale
            $sale = Sale::create([
                'total' => $this->total,
                'paid_amount' => $this->paid_amount,
                'customer_id' => $this->customer_id,
                'payment_method_id' => $this->payment_method_id,
                'discount' => $this->discount_amount
            ]);

            // create the sale items
            foreach ($this->cart as $item) {
                SalesItem::create([
                    'sale_id' => $sale->id,
                    'item_id' => $item['id'],
                    'quantity' => $item['quantity'],
                    'price' => $item['price'],
                ]);

                //update the stock
                $inventory = Inventory::where('item_id', $item['id'])->first();
                if ($inventory) {
                    $newQuantity = $inventory->quantity - $item['quantity'];

                    // Check for negative inventory if not allowed
                    if ($newQuantity < 0 && !config('pos.allow_negative_inventory', false)) {
                        throw new \Exception("Insufficient inventory for item: {$item['name']}");
                    }

                    $inventory->quantity = $newQuantity;
                    $inventory->save();
                }
            }

            DB::commit();

            //reset cart
            $this->cart = [];

            //reset other properties
            $this->search = '';
            $this->customer_id = null;
            $this->payment_method_id = null;
            $this->paid_amount = 0;
            $this->discount_amount = 0;

            Notification::make()
                ->title('Sale Completed')
                ->body('Do you want to print the receipt?')
                ->success()
                ->duration(10000)
                ->actions([
                    Action::make('print')
                        ->button()
                        ->label('Yes, Print Receipt')
                        ->url(route('sales.receipt', ['sale' => $sale->id]), shouldOpenInNewTab: true)
                        ->color('primary')
                        ->openUrlInNewTab(false)
                        ->extraAttributes([
                            'onclick' => 'event.preventDefault(); printReceipt(this.href);'
                        ]),
                ])
                ->send();
        } catch (\Exception $th) {
            DB::rollback();

            Log::error('Checkout failed', [
                'error' => $th->getMessage(),
                'user_id' => Auth::id(),
                'cart' => $this->cart
            ]);

            Notification::make()
                ->title('Failed Sale!')
                ->body($th->getMessage() ?: 'Failed to complete the sale, try again.')
                ->danger()
                ->send();
        }
    }


    public function render()
    {
        return view('livewire.pos');
    }
}
