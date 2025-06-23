<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\ThemeSetting; // ✅ Required

class ThemeSettingController extends Controller
{
    public function index()
    {
        $themeSetting = ThemeSetting::first();

        if (!$themeSetting) {
            $themeSetting = ThemeSetting::create(['mode' => 'light']);
        }

        return view('admin.theme.index', compact('themeSetting'));
    }

    public function update(Request $request)
    {
        $request->validate([
            'mode' => 'required|in:light,dark',
        ]);

        $themeSetting = ThemeSetting::first();
        if (!$themeSetting) {
            $themeSetting = new ThemeSetting();
        }

        $themeSetting->mode = $request->mode;
        $themeSetting->save();

        return redirect()->route('admin.theme.index')->with('success', 'Theme updated successfully!');
    }

    // public function edit($id)
    // {
    //     $themeSetting = ThemeSetting::findOrFail($id);
    //     return view('admin.theme.edit', compact('themeSetting'));
    // }
}
