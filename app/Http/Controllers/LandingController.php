<?php

namespace App\Http\Controllers;

use App\Models\SystemSetting;

class LandingController extends Controller
{
    public function index()
    {
        $settings = SystemSetting::whereNull('school_id')
            ->pluck('setting_value', 'setting_key');

        return view('dashboard', compact('settings'));
    }
}