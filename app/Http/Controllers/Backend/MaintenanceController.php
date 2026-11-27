<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Http\Requests\UpdateMaintenanceRequest;
use App\Models\Setting;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class MaintenanceController extends Controller
{
    /**
     * Show the maintenance mode settings.
     */
    public function edit(): View
    {
        $setting = Setting::query()->firstOrFail();

        return view('backend.pages.maintenance.edit', compact('setting'));
    }

    /**
     * Update maintenance mode setting.
     */
    public function update(UpdateMaintenanceRequest $request): RedirectResponse
    {
        $setting = Setting::query()->firstOrFail();
        $setting->update([
            'maintenance_mode' => $request->boolean('maintenance_mode'),
        ]);

        $status = $setting->maintenance_mode ? 'enabled' : 'disabled';

        return redirect()->route('maintenance.edit')->with('toastr', [
            'type' => 'info',
            'title' => 'Info',
            'message' => "Maintenance mode {$status} successfully.",
        ]);
    }
}
