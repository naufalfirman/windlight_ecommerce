<?php

namespace App\Livewire\Admin\Order;

use App\Services\OrderService;
use Livewire\Component;
use Livewire\WithPagination;

class Index extends Component
{
    use WithPagination;

    public $search = '';
    public $filterStatus = '';

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function updatingFilterStatus()
    {
        $this->resetPage();
    }

    public function render(OrderService $service)
    {
        return view('components.admin.order.index.index', [
            'orders' => $service->getPaginated(10, $this->search, $this->filterStatus),
        ]);
    }
}
