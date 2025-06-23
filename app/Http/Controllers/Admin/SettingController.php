<?php

namespace App\Http\Controllers\Admin;
use App\Models\Setting;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class SettingController extends Controller
{
     public function edit()
    {
        $setting = Setting::firstOrCreate(['id' => 1], ['theme' => 'light']);
        return view('admin.theme.edit', compact('setting'));
    }

    public function update(Request $request)
    {
        $request->validate([
            'theme' => 'required|in:light,dark',
        ]);

        Setting::updateOrCreate(['id' => 1], ['theme' => $request->theme]);

        return redirect()->back()->with('success', 'Theme updated successfully.');
    }
}
