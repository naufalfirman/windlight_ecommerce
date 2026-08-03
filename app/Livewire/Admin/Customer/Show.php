<?php

namespace App\Livewire\Admin\Customer;

use App\Models\User;
use App\Models\Order;
use Livewire\Component;
use Livewire\WithPagination;

class Show extends Component
{
    use WithPagination;

    public User $user;

    public function mount(User $user)
    {
        $this->user = $user;
        
        // Eager load order count for stats
        $this->user->loadCount('orders');
    }

    public function render()
    {
        $orders = Order::where('user_id', $this->user->id)
            ->latest()
            ->paginate(5);
            
        $totalSpent = Order::where('user_id', $this->user->id)
            ->where('payment_status', 'paid')
            ->sum('grand_total');

        return view('components.admin.customer.show', [
            'orders' => $orders,
            'totalSpent' => $totalSpent,
        ]);
    }
}
