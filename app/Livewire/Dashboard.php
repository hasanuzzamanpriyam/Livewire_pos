<?php

namespace App\Livewire;

use App\Models\Item;
use App\Models\Sale;
use App\Models\User;
use Livewire\Component;
use App\Models\Customer;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class Dashboard extends Component
{
    public $usersCount;
    public $customersCount;
    public $itemsCount;
    public $salesCount;
    public $totalRevenue;
    public $revenueData = [];
    public $revenueLabels = [];

    public function mount()
    {
        $this->usersCount = User::count();
        $this->customersCount = Customer::count();
        $this->itemsCount = Item::count();
        $this->salesCount = Sale::count();
        $this->totalRevenue = Sale::sum('total');

        // Get revenue for the last 7 days
        $sales = Sale::select(
            DB::raw('DATE(created_at) as date'),
            DB::raw('SUM(total) as revenue')
        )
            ->where('created_at', '>=', Carbon::now()->subDays(7))
            ->groupBy('date')
            ->orderBy('date')
            ->get();

        $this->revenueLabels = $sales->pluck('date')->map(fn($date) => Carbon::parse($date)->format('M d'))->toArray();
        $this->revenueData = $sales->pluck('revenue')->toArray();

        $this->dispatch('updateChart', ['revenueData' => $this->revenueData, 'revenueLabels' => $this->revenueLabels]);

        return view('livewire.dashboard');
    }
}
