<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SystemSetting;
use Illuminate\Http\Request;

class SettingController extends Controller
{
    public function index()
    {
        $settings = SystemSetting::where('school_id', null)
            ->orderBy('setting_group')
            ->orderBy('setting_key')
            ->get()
            ->groupBy('setting_group');

        return view('admin.settings.index', compact('settings'));
    }

    public function update(Request $request)
    {
        $request->validate([
            'settings' => ['required', 'array'],
            'settings.*' => ['nullable', 'string', 'max:5000'],
        ]);

        foreach ($request->settings as $key => $value) {
            $setting = SystemSetting::where('setting_key', $key)
                ->whereNull('school_id')
                ->firstOrFail();

            $setting->update([
                'setting_value' => $value,
                'updated_by' => auth()->id(),
            ]);
        }

        return redirect()
            ->route('admin.settings.index')
            ->with('success', 'Pengaturan berhasil diperbarui.');
    }
}
