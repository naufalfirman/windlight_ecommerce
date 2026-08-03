<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Address;
use App\Services\RajaOngkirService;
use Illuminate\Http\Request;

class AddressController extends Controller
{
    public function __construct(protected RajaOngkirService $rajaOngkirService)
    {}

    public function index(Request $request)
    {
        $addresses = $request->user()->addresses()->get();
        return view('storefront.profile.addresses.index', compact('addresses'));
    }

    public function create()
    {
        $provinces = $this->rajaOngkirService->getProvinces();
        return view('storefront.profile.addresses.form', compact('provinces'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'recipient_name' => 'required|string|max:255',
            'phone' => 'required|string|max:20',
            'province' => 'required|string',
            'city' => 'required|string',
            'district' => 'nullable|string',
            'postal_code' => 'required|string|max:10',
            'address' => 'required|string',
        ]);

        $request->user()->addresses()->create($validated);

        return redirect()->route('addresses.index')->with('success', 'Address added successfully.');
    }

    public function edit(Address $address)
    {
        if ($address->user_id !== auth()->id()) {
            abort(403);
        }
        $provinces = $this->rajaOngkirService->getProvinces();
        return view('storefront.profile.addresses.form', compact('address', 'provinces'));
    }

    public function update(Request $request, Address $address)
    {
        if ($address->user_id !== auth()->id()) {
            abort(403);
        }

        $validated = $request->validate([
            'recipient_name' => 'required|string|max:255',
            'phone' => 'required|string|max:20',
            'province' => 'required|string',
            'city' => 'required|string',
            'district' => 'nullable|string',
            'postal_code' => 'required|string|max:10',
            'address' => 'required|string',
        ]);

        $address->update($validated);

        return redirect()->route('addresses.index')->with('success', 'Address updated successfully.');
    }

    public function destroy(Address $address)
    {
        if ($address->user_id !== auth()->id()) {
            abort(403);
        }

        $address->delete();

        return redirect()->route('addresses.index')->with('success', 'Address deleted successfully.');
    }
}
