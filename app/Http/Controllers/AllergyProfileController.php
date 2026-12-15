<?php

namespace App\Http\Controllers;

use App\Models\AllergyProfile;
use Illuminate\Http\Request;

class AllergyProfileController extends Controller
{
    public function store(Request $request)
    {
        $request->user()->allergyProfiles()->create($request->validate(['allergen'=>'required|string|max:100','severity'=>'required|in:ringan,sedang,berat','notes'=>'nullable|string|max:500']));
        return back()->with('success','Alergi tersimpan untuk pemeriksaan menu.');
    }

    public function update(Request $request, AllergyProfile $allergyProfile)
    {
        abort_unless($request->user()->role === 'admin' || $request->user()->id === $allergyProfile->user_id, 403);
        $allergyProfile->update($request->validate(['allergen'=>'required|string|max:100','severity'=>'required|in:ringan,sedang,berat','notes'=>'nullable|string|max:500']));
        return back()->with('success', 'Profil alergi diperbarui.');
    }

    public function destroy(Request $request, AllergyProfile $allergyProfile)
    {
        abort_unless($request->user()->role === 'admin' || $request->user()->id === $allergyProfile->user_id,403); $allergyProfile->delete(); return back()->with('success','Data alergi dihapus.');
    }
}
