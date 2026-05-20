<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\WebsiteSettingRequest;
use App\Models\WebsiteSetting;

class WebsiteSettingController extends Controller
{
    public function edit()
    {
        $this->ensureDefaults();

        return view('admin.settings.edit', [
            'settings' => WebsiteSetting::orderBy('group')->orderBy('label')->get()->groupBy('group'),
        ]);
    }

    public function update(WebsiteSettingRequest $request)
    {
        foreach ($request->validated('settings') as $key => $value) {
            WebsiteSetting::where('key', $key)->update(['value' => $value]);
        }

        return redirect()->route('admin.settings.edit')->with('success', 'Website settings updated.');
    }

    private function ensureDefaults(): void
    {
        foreach ($this->defaults() as $key => $setting) {
            WebsiteSetting::firstOrCreate(['key' => $key], $setting);
        }
    }

    private function defaults(): array
    {
        return [
            'site_title' => ['label' => 'Site title', 'group' => 'general', 'type' => 'text', 'value' => 'Java Cristal Gaga'],
            'booking_email' => ['label' => 'Booking email', 'group' => 'contact', 'type' => 'email', 'value' => 'booking@javacristalgaga.com'],
            'whatsapp_link' => ['label' => 'WhatsApp link', 'group' => 'contact', 'type' => 'url', 'value' => 'https://wa.me/237600000000'],
            'instagram_url' => ['label' => 'Instagram URL', 'group' => 'social', 'type' => 'url', 'value' => 'https://instagram.com/'],
            'youtube_url' => ['label' => 'YouTube URL', 'group' => 'social', 'type' => 'url', 'value' => 'https://youtube.com/'],
            'facebook_url' => ['label' => 'Facebook URL', 'group' => 'social', 'type' => 'url', 'value' => 'https://facebook.com/'],
            'spotify_url' => ['label' => 'Spotify URL', 'group' => 'music', 'type' => 'url', 'value' => 'https://open.spotify.com/'],
            'apple_music_url' => ['label' => 'Apple Music URL', 'group' => 'music', 'type' => 'url', 'value' => 'https://music.apple.com/'],
        ];
    }
}