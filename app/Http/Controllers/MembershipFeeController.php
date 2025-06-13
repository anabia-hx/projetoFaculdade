<?php

namespace App\Http\Controllers;

use App\Models\Settings;
use Illuminate\Http\Request;
use App\Http\Requests\MembershipFeeFormRequest;

class MembershipFeeController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $setting = Settings::first();
        return view('settings.membership-fees.index', compact('setting'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Settings $setting)
    {

        return view('settings.membership-fees.edit', compact('setting'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(MembershipFeeFormRequest $request, Settings $setting)
    {
        $setting->update($request->validated());

        return redirect()->route('settings.membership-fees.index')
            ->with('message', 'Membership fee updated successfully.');
    }
}
