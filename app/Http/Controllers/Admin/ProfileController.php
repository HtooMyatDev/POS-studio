<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use RealRashid\SweetAlert\Facades\Alert;

class ProfileController extends Controller
{
    public function changePasswordPage()
    {
        return view('admin.profile.changePassword');
    }

    public function changePassword(Request $request)
    {
        $this->validatePassword($request);

        $currentLoginPassword = Auth::user()->password;
        if (! Hash::check($request->oldPassword, $currentLoginPassword)) {
            return back()->withErrors(['oldPassword' => 'The current password is incorrect.']);
        }

        User::where('id', Auth::id())->update([
            'password' => Hash::make($request->newPassword),
        ]);

        Alert::success('Password Changed', 'Your password has been updated.');

        return to_route('adminHome');
    }

    public function profile()
    {
        return view('admin.profile.accountProfile');
    }

    public function edit()
    {
        return view('admin.profile.editProfile');
    }

    public function update(Request $request)
    {
        $this->checkProfileValidation($request);
        $data = $this->requestProfileData($request);

        if ($request->hasFile('image')) {
            if (Auth::user()->profile && file_exists(public_path('profile/' . Auth::user()->profile))) {
                unlink(public_path('profile/' . Auth::user()->profile));
            }
            $fileName = uniqid() . $request->file('image')->getClientOriginalName();
            $request->file('image')->move(public_path('profile'), $fileName);
            $data['profile'] = $fileName;
        } else {
            $data['profile'] = Auth::user()->profile;
        }

        User::where('id', Auth::id())->update($data);

        Alert::success('Account Updated', 'Your profile has been updated successfully.');

        return to_route('accountProfile');
    }

    private function requestProfileData($request)
    {
        return [
            'name' => $request->name,
            'phone' => $request->phone,
            'email' => $request->email,
            'address' => $request->address,
        ];
    }

    private function checkProfileValidation($request)
    {
        $request->validate([
            'name' => 'required|string|max:100',
            'email' => 'required|email|unique:users,email,' . Auth::id(),
            'phone' => 'nullable|string|max:30|unique:users,phone,' . Auth::id(),
            'address' => 'nullable|string|max:255',
            'image' => 'nullable|image|mimes:jpg,png,jpeg,webp|max:2048',
        ]);
    }

    private function validatePassword($request)
    {
        $request->validate([
            'oldPassword' => 'required',
            'newPassword' => 'required|min:6|max:64',
            'confirmPassword' => 'required|same:newPassword',
        ], [
            'confirmPassword.same' => 'The confirmation password does not match.',
        ]);
    }
}
