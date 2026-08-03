<?php

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\Order;
use App\Services\OrderService;

new class extends Component
{
    use WithPagination;

    public string $search = '';
    public string $filterStatus = '';

    protected function getOrderService(): OrderService
    {
        return app(OrderService::class);
    }

    public function updatedSearch(): void { $this->resetPage(); }
    public function updatedFilterStatus(): void { $this->resetPage(); }

    public function render(): \Illuminate\View\View
    {
        $orders = $this->getOrderService()->getPaginated(
            15,
            $this->search ?: null,
            $this->filterStatus ?: null,
        );

        return view('components.admin.order.index.index', compact('orders'))
            ->layout('layouts.admin', ['title' => 'Orders']);
    }
};