<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\ArtistProfileRequest;
use App\Models\ArtistProfile;
use App\Support\HandlesUploads;

class ArtistProfileController extends Controller
{
    use HandlesUploads;

    public function edit()
    {
        return view('admin.profile.edit', [
            'profile' => ArtistProfile::current(),
        ]);
    }

    public function update(ArtistProfileRequest $request)
    {
        $profile = ArtistProfile::current();
        $data = $request->validated();
        $data['hero_image'] = $this->storeUpload($request, 'hero_image', 'artist', $profile->hero_image);
        $data['portrait_image'] = $this->storeUpload($request, 'portrait_image', 'artist', $profile->portrait_image);

        $profile->update($data);

        return redirect()->route('admin.profile.edit')->with('success', 'Artist profile updated.');
    }
}