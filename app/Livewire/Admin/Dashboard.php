<?php

namespace App\Livewire\Admin;

use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Livewire\Component;

class Dashboard extends Component
{
    public $totalRevenue = 0;
    public $totalOrders = 0;
    public $totalProducts = 0;
    public $totalCustomers = 0;

    public function mount()
    {
        $this->totalRevenue = Order::where('payment_status', 'paid')->sum('grand_total');
        $this->totalOrders = Order::count();
        $this->totalProducts = Product::count();
        $this->totalCustomers = User::where('role', 'customer')->count();
    }

    public function render()
    {
        return view('components.admin.dashboard.dashboard', [
            'recentOrders' => Order::with('user')->latest()->take(5)->get(),
            'lowStockProducts' => Product::where('stock', '<=', 5)->where('status', true)->take(5)->get(),
        ]);
    }
}
