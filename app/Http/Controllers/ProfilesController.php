<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ProfilesController extends Controller
{
    public function myProfile($id){
        if (Auth::id() !== (int) $id && Auth::user()->role !== 'admin') {
            abort(403);
        }
        $profile = User::findOrFail($id);

        if(Auth::user()->role == 'admin'){
            return view('Profile.profile_admin', compact('profile'));
        }else{
            return view('Profile.profile_customer', compact('profile'));
        }
    }

    public function updateProfileView($id)
    {
        $profile = User::findOrFail($id);
        return view('Profile.profile_admin', compact('profile'));
    }

    public function updateProfileLogic($id, Request $request)
    {
        if (Auth::id() !== (int) $id && Auth::user()->role !== 'admin') {
            abort(403);
        }
        $request->validate([
            'name' => 'required|min:3',
            'email' => 'required|email|unique:users,email,' . $id,
        ]);

        $profile = User::findOrFail($id);
        $profile->name = $request->name;
        $profile->email = $request->email;
        $profile->save();

        $routeName = Auth::user()->role === 'admin' ? 'profile_admin' : 'profile_customer';

        return redirect()->route($routeName, ['id' => $profile->id])->with('success', 'Profile updated successfully!');
    }


}
