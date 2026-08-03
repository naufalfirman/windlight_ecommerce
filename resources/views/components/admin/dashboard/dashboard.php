<?php

use Livewire\Component;
use App\Models\User;
use App\Models\Product;
use App\Models\Order;
use Illuminate\Support\Facades\DB;

new class extends Component
{
    public int $totalRevenue;
    public int $totalOrders;
    public int $totalProducts;
    public int $totalCustomers;

    public function mount(): void
    {
        $this->totalRevenue  = (int) Order::where('payment_status', 'paid')->sum('grand_total');
        $this->totalOrders   = Order::count();
        $this->totalProducts = Product::count();
        $this->totalCustomers = User::where('role', 'customer')->count();
    }

    public function render(): \Illuminate\View\View
    {
        $recentOrders = Order::with('user')
            ->latest()
            ->limit(5)
            ->get();

        return view('components.admin.dashboard.dashboard', compact('recentOrders'))
            ->layout('layouts.admin', ['title' => 'Dashboard']);
    }
};