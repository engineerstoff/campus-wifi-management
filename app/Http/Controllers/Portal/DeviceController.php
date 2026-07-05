<?php

namespace App\Http\Controllers\Portal;

use App\Http\Controllers\Controller;
use App\Models\RadiusAccount;
use App\Models\UserDevice;
use Illuminate\Http\Request;

class DeviceController extends Controller
{
    public function index()
    {
        $account = RadiusAccount::find(session('portal_auth'));
        $devices = UserDevice::where('radius_account_id', $account->id)
            ->latest()
            ->get();

        return view('portal.devices', compact('account', 'devices'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'mac_address' => 'required|string|max:17',
            'device_name' => 'nullable|string|max:255',
            'device_type' => 'nullable|string|max:255',
        ]);

        $account = RadiusAccount::find(session('portal_auth'));

        $exists = UserDevice::where('radius_account_id', $account->id)
            ->where('mac_address', $request->mac_address)
            ->exists();

        if ($exists) {
            return back()->with('error', 'Device with this MAC address is already registered.');
        }

        UserDevice::create([
            'radius_account_id' => $account->id,
            'mac_address' => $request->mac_address,
            'device_name' => $request->device_name,
            'device_type' => $request->device_type,
            'status' => 'pending',
        ]);

        return back()->with('success', 'Device registered. Awaiting approval.');
    }

    public function destroy($id)
    {
        $account = RadiusAccount::find(session('portal_auth'));
        UserDevice::where('radius_account_id', $account->id)
            ->findOrFail($id)
            ->delete();

        return back()->with('success', 'Device removed.');
    }
}
