<?php

namespace App\Livewire\Admin\Order;

use App\Models\Order;
use App\Services\OrderService;
use Livewire\Component;

class Show extends Component
{
    public Order $order;
    public $orderStatus = '';
    public $trackingNumber = '';
    
    private \App\Services\WhatsAppService $whatsApp;

    public function mount(Order $order, OrderService $service)
    {
        $this->order = $service->findWithRelations($order);
        $this->orderStatus = $this->order->order_status;
        $this->trackingNumber = $this->order->tracking_number ?? '';
    }

    public function updateStatus(OrderService $service)
    {
        $this->validate([
            'orderStatus' => 'required|in:pending,processing,shipped,completed,cancelled',
        ]);

        // If status is shipped, require tracking number
        if ($this->orderStatus === 'shipped') {
            $this->validate([
                'trackingNumber' => 'required|string|min:3',
            ], [
                'trackingNumber.required' => 'Nomor resi wajib diisi saat status Shipped.',
                'trackingNumber.min' => 'Nomor resi tidak valid.',
            ]);
        }

        $previousStatus = $this->order->order_status;

        $service->updateStatus($this->order, $this->orderStatus);

        // Save tracking number if provided
        if (!empty($this->trackingNumber)) {
            $this->order->tracking_number = $this->trackingNumber;
            $this->order->save();
        }



        $this->order->refresh();

        // Send WhatsApp notification when status changes to shipped
        if ($previousStatus !== 'shipped' && $this->orderStatus === 'shipped') {
            app(\App\Services\WhatsAppService::class)->sendShippedNotification($this->order);
        }

        session()->flash('success', 'Status pesanan berhasil diperbarui.');
    }

    public function render()
    {
        return view('components.admin.order.show.show');
    }
}
