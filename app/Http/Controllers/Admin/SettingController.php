<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class SettingController extends Controller
{
    public function index()
    {
        $settings = \App\Models\Setting::all()->groupBy('group');
        return view('admin.settings.index', compact('settings'));
    }

    public function update(Request $request)
    {
        $data = $request->except(['_token']);

        foreach ($data as $key => $values) {
            $setting = \App\Models\Setting::where('key', $key)->first();

            if ($request->hasFile($key)) {
                $file = $request->file($key);
                $path = $file->store('settings', 'public');

                \App\Models\Setting::updateOrCreate(
                    ['key' => $key],
                    [
                        'value_id' => $path,
                        'value_en' => $path,
                        'type' => 'image'
                    ]
                );
            } elseif (is_array($values)) {
                \App\Models\Setting::updateOrCreate(
                    ['key' => $key],
                    [
                        'value_id' => $values['id'] ?? null,
                        'value_en' => $values['en'] ?? null,
                    ]
                );
            }
        }

        return redirect()->back()->with('success', 'Settings updated successfully.');
    }
}
