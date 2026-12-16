<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AppSetting;
use Illuminate\Http\Request;

class SettingController extends Controller
{
    private array $groups = [
        'general',
        'order',
        'delivery',
        'payment',
        'notification',
        'security',
        'maintenance',
    ];

    public function index($group = 'general')
    {
        if (!in_array($group, $this->groups)) {
            abort(404);
        }

        $settings = AppSetting::where('group', $group)
            ->orderBy('id')
            ->get();

        return view('admin.settings.index', compact(
            'settings',
            'group'
        ));
    }

    public function update(Request $request, $group)
    {
        if (!in_array($group, $this->groups)) {
            abort(404);
        }

        $request->validate([
            'settings' => 'required|array',
            'settings.*' => 'nullable|string|max:10000',
        ]);

        $settings = AppSetting::where('group', $group)->get();

        foreach ($settings as $setting) {
            if ($request->has("settings.{$setting->key}")) {
                $setting->update([
                    'value' => $request->input("settings.{$setting->key}"),
                ]);
            }
        }

        return redirect()
            ->route('admin.settings.index', $group)
            ->with('success', 'Settings updated successfully!');
    }
}
