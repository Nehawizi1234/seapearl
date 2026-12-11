<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class SettingController extends Controller
{
    /**
     * Show Header content editor.
     */
    public function header()
    {
        $settings = Setting::whereIn('group', ['header', 'social'])
            ->pluck('value', 'key')
            ->toArray();

        return view('backend.pages.header', compact('settings'));
    }

    /**
     * Update Header content.
     */
    public function headerUpdate(Request $request)
    {
        // ===== Top Bar Fields =====
        Setting::set('header_phone',        $request->header_phone,        'header', 'text');
        Setting::set('header_email',        $request->header_email,        'header', 'text');
        Setting::set('header_address',      $request->header_address,      'header', 'text');
        Setting::set('header_welcome_text', $request->header_welcome_text, 'header', 'text');
        Setting::set('header_timing_text',  $request->header_timing_text,  'header', 'text');

        // ===== Social Links =====
        Setting::set('facebook_url',  $request->facebook_url,  'social', 'url');
        Setting::set('instagram_url', $request->instagram_url, 'social', 'url');
        Setting::set('youtube_url',   $request->youtube_url,   'social', 'url');
        Setting::set('telegram_url',  $request->telegram_url,  'social', 'url');

        // ===== Logo =====
        if ($request->hasFile('site_logo')) {
            $request->validate([
                'site_logo' => 'image|mimes:png,jpg,jpeg,webp,svg|max:2048',
            ]);

            $path = $request->file('site_logo')->store('uploads/settings', 'public');
            Setting::set('site_logo', $path, 'header', 'image');
        }

        // ===== CTA Button =====
        Setting::set('header_pay_text', $request->header_pay_text, 'header', 'text');
        Setting::set('header_pay_link', $request->header_pay_link, 'header', 'url');

        return back()->with('success', 'Header content updated successfully.');
    }

    /**
     * Show Footer content editor.
     */
    public function footer()
    {
        $settings = Setting::where('group', 'footer')
            ->pluck('value', 'key')
            ->toArray();

        // Social links bhi footer me dikhenge — header se reuse
        $social = Setting::where('group', 'social')
            ->pluck('value', 'key')
            ->toArray();

        $settings = array_merge($settings, $social);

        return view('backend.pages.footer', compact('settings'));
    }

    /**
     * Update Footer content.
     */
    public function footerUpdate(Request $request)
    {
        // ===== Newsletter =====
        Setting::set('footer_newsletter_title',       $request->footer_newsletter_title,       'footer', 'textarea');
        Setting::set('footer_newsletter_placeholder', $request->footer_newsletter_placeholder, 'footer', 'text');
        Setting::set('footer_newsletter_button',      $request->footer_newsletter_button,      'footer', 'text');

        // ===== About =====
        Setting::set('footer_about_text', $request->footer_about_text, 'footer', 'textarea');

        // ===== Logo =====
        if ($request->hasFile('footer_logo')) {
            $request->validate([
                'footer_logo' => 'image|mimes:png,jpg,jpeg,webp,svg|max:2048',
            ]);

            $path = $request->file('footer_logo')->store('uploads/settings', 'public');
            Setting::set('footer_logo', $path, 'footer', 'image');
        }

        // ===== Titles =====
        Setting::set('footer_quick_links_title', $request->footer_quick_links_title, 'footer', 'text');
        Setting::set('footer_info_title',        $request->footer_info_title,        'footer', 'text');

        // ===== Contact Info =====
        Setting::set('footer_phone_1', $request->footer_phone_1, 'footer', 'text');
        Setting::set('footer_phone_2', $request->footer_phone_2, 'footer', 'text');
        Setting::set('footer_email',   $request->footer_email,   'footer', 'text');
        Setting::set('footer_address', $request->footer_address, 'footer', 'textarea');

        // ===== Copyright =====
        Setting::set('footer_copyright', $request->footer_copyright, 'footer', 'text');

        // ===== Social (reuse from header group) =====
        Setting::set('facebook_url',  $request->facebook_url,  'social', 'url');
        Setting::set('instagram_url', $request->instagram_url, 'social', 'url');
        Setting::set('youtube_url',   $request->youtube_url,   'social', 'url');
        Setting::set('telegram_url',  $request->telegram_url,  'social', 'url');

        return back()->with('success', 'Footer content updated successfully.');
    }
}
