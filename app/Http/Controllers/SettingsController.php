<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\AppSetting;

class SettingsController extends Controller
{
    public function toggleOvertime(Request $request)
    {
        AppSetting::set('overtime_enabled', (bool)$request->boolean('enabled'));
        return response()->json(['ok' => true, 'enabled' => (bool)$request->boolean('enabled')]);
    }
}
