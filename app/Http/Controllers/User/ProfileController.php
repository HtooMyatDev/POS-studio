<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use RealRashid\SweetAlert\Facades\Alert;

class ProfileController extends Controller
{
    public function detail()
    {
        return view('user.profile.detail');
    }

    public function editPage()
    {
        return view('user.profile.edit');
    }

    public function edit(Request $request)
    {
        $this->checkUserAccountValidation($request);
        $userData = $this->getUserData($request);

        if ($request->hasFile('image')) {
            if (Auth::user()->profile && file_exists(public_path('profile/' . Auth::user()->profile))) {
                unlink(public_path('profile/' . Auth::user()->profile));
            }
            $fileName = uniqid() . $request->file('image')->getClientOriginalName();
            $request->file('image')->move(public_path('profile'), $fileName);
            $userData['profile'] = $fileName;
        } else {
            $userData['profile'] = Auth::user()->profile;
        }

        User::where('id', Auth::id())->update($userData);
        Alert::success('Profile Updated', 'Your profile has been updated successfully.');

        return to_route('profile#detail');
    }

    public function changePassPage()
    {
        return view('user.profile.changePassword');
    }

    public function changePassword(Request $request)
    {
        $this->validatePassword($request);

        if (Auth::user()->password !== null) {
            if (! Hash::check($request->oldPassword, Auth::user()->password)) {
                return back()->withErrors(['oldPassword' => 'The current password is incorrect.']);
            }
        }

        User::where('id', Auth::id())->update([
            'password' => Hash::make($request->newPassword),
        ]);

        Alert::success('Password Changed', 'Password has been changed successfully.');

        return to_route('profile#detail');
    }

    private function validatePassword($request)
    {
        $validationRules = [
            'newPassword' => 'required|min:6|max:64',
            'confirmPassword' => 'required|same:newPassword',
        ];

        if (Auth::user()->password !== null) {
            $validationRules['oldPassword'] = 'required';
        }

        $request->validate($validationRules);
    }

    private function checkUserAccountValidation($request)
    {
        $request->validate([
            'name' => 'required|string|max:100',
            'email' => 'required|email|unique:users,email,' . Auth::id(),
            'phone' => 'nullable|string|max:30|unique:users,phone,' . Auth::id(),
            'address' => 'nullable|string|max:255',
            'image' => 'nullable|image|mimes:jpg,png,jpeg,webp|max:2048',
        ]);
    }

    private function getUserData($request)
    {
        return [
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
            'address' => $request->address,
        ];
    }
}
