<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Profile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class ProfileController extends Controller
{
    public function index()
    {
        $Profile = Profile::findOrFail(session('user_id'));
        return view('myprofile', compact('Profile'));
    }

    public function update(Request $request, $id)
    {
     $Profile = Profile::findOrFail($id);

     $request->validate([
        'name' => 'required|string|max:255',
        'username' => [
            'required',
            'string',
            'max:255',
            Rule::unique('profile')->ignore($Profile->id),
        ],
        'email' => [
            'required',
            'email',
            'max:255',
            Rule::unique('profile')->ignore($Profile->id),
        ],
        'contact_number' => 'nullable|string|max:20',
        'address' => 'nullable|string|max:255',

        'current_password' => 'nullable|required_with:new_password',
        'new_password' => 'nullable|string|min:6|confirmed',
    ]);

    $Profile->update([
        'name' => $request->name,
        'email' => $request->email,
        'username' => $request->username,
        'contact_number' => $request->contact_number,
        'address' => $request->address,
    ]);

    if ($request->filled('new_password')) {
        if (! Hash::check($request->current_password, $Profile->password)) {
            return back()
                ->withErrors(['current_password' => 'Current password is incorrect.'])
                ->withInput();
        }

        $Profile->update([
            'password' => Hash::make($request->new_password),
        ]);
    }

    return redirect()
        ->route('myprofile')
        ->with('success', 'Profile updated successfully.');
    }
}
