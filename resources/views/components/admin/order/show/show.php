<?php

use Livewire\Component;
use App\Models\Order;
use App\Services\OrderService;

new class extends Component
{
    public Order $order;
    public string $orderStatus;

    protected function getOrderService(): OrderService
    {
        return app(OrderService::class);
    }

    public function mount(Order $order): void
    {
        $this->order = $this->getOrderService()->findWithRelations($order);
        $this->orderStatus = $order->order_status;
    }

    public function updateStatus(): void
    {
        $this->validate(['orderStatus' => 'required|in:pending,processing,shipped,completed,cancelled']);

        $this->getOrderService()->updateStatus($this->order, $this->orderStatus);
        $this->order->refresh();
        session()->flash('success', 'Order status updated to ' . ucfirst($this->orderStatus) . '.');
    }

    public function render(): \Illuminate\View\View
    {
        return view('components.admin.order.show.show')
            ->layout('layouts.admin', ['title' => 'Order ' . $this->order->invoice_number]);
    }
};