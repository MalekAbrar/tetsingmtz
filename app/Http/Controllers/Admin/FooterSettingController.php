<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\FooterSetting;

class FooterSettingController extends Controller
{
    /**
     * Show the footer edit form.
     */
    public function edit()
    {
        $footer = FooterSetting::first();
        return view('admin.footer.edit', compact('footer'));
    }

    /**
     * Update or create footer settings.
     */
public function update(Request $request)
{
    $data = $request->validate([
        'company_info'     => 'nullable|string',
        'facebook_link'    => 'nullable|url',
        'twitter_link'     => 'nullable|url',
        'instagram_link'   => 'nullable|url',
        'linkedin_link'    => 'nullable|url',
        'company_logo'     => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        'map_embed'        => 'nullable|string',
        'quick_links_labels' => 'nullable|array',
        'quick_links_urls'   => 'nullable|array',
    ]);

    // Handle logo upload
    if ($request->hasFile('company_logo')) {
        $data['company_logo'] = $request->file('company_logo')->store('footer', 'public');
    }

    // Handle quick_links (Label => URL associative array)
    $labels = $request->input('quick_links_labels');
    $urls   = $request->input('quick_links_urls');

    $quickLinks = [];

    if ($labels && $urls) {
        foreach ($labels as $i => $label) {
            $url = $urls[$i] ?? null;
            if (!empty($label) && !empty($url)) {
                $quickLinks[$label] = $url;
            }
        }
    }

    $data['quick_links'] = $quickLinks;

    // Save or update the footer record
    FooterSetting::updateOrCreate(['id' => 1], $data);

    return back()->with('success', 'Footer updated successfully!');
}

}
