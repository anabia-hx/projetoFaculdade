<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\SettingsShippingCost;
use App\Http\Requests\ShippingCostsFormRequest;
use App\Models\Settings;

class ShippingCostController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $shippingCosts = SettingsShippingCost::orderBy('min_value_threshold')->get();
        return view('settings.shipping-costs.index', compact('shippingCosts'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('settings.shipping-costs.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(ShippingCostsFormRequest $request)
    {
        SettingsShippingCost::create($request->validated());

        return redirect()->route('settings.shipping-costs.index')
            ->with('message', 'Shipping cost created successfully!');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(SettingsShippingCost $shippingCost)
    {

        return view('settings.shipping-costs.edit', compact('shippingCost'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(ShippingCostsFormRequest $request, SettingsShippingCost $shippingCost)
    {
        $shippingCost->update($request->validated());
        // If the shipping cost is custom, update the custom field
        if ($shippingCost->is_custom) {
            $shippingCost->custom_value = $request->input('custom_value');
            $shippingCost->save();
        }

        return redirect()->route('settings.shipping-costs.index')
            ->with('message', 'Shipping cost updated successfully!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(SettingsShippingCost $shippingCost)
    {
        $shippingCost->delete();


        return redirect()->route('settings.shipping-costs.index')
            ->with('message', 'Shipping cost deleted successfully!');
    }
}
