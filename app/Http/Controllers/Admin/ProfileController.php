<?php

namespace App\Http\Controllers\Admin;

use App\Models\User;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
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
        if (Hash::check($request->oldPassword, $currentLoginPassword)) {

            User::where('id', Auth::user()->id)->update([
                'password' => Hash::make($request->newPassword)
            ]);
            return to_route('adminHome');
        }
        return back();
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
            if (Auth::user()->profile != null) {
                if (file_exists(public_path('profile/' . Auth::user()->profile))) {
                    unlink(public_path('profile/' . Auth::user()->profile));
                }
            }
            $fileName = uniqid() . $request->file('image')->getClientOriginalName();
            $request->file('image')->move(public_path() . '/profile/', $fileName);

            $data['profile'] = $fileName;
        } else {
            $data['profile'] = Auth::user()->profile;
        }

        User::where('id', Auth::user()->id)->update($data);

        Alert::success('Account Update', 'Account Updated Successfully!');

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
        $validationRules = [
            'name' => 'required',
            'email' => 'required|unique:users,email,' . Auth::user()->id,
            'phone' => 'required|unique:users,phone,' . Auth::user()->id,
            'profile' => 'mimes:jpg,png,jpeg,svg,psd',
        ];
        $request->validate($validationRules);
    }
    private function validatePassword($request)
    {
        $validationRules = [
            'oldPassword' => 'required',
            'newPassword' => 'required|min:6|max:15',
            'confirmPassword' => 'required|same:newPassword|min:6|max:15',
        ];

        $validationMessages = [
            'confirmPassword.same' => 'Ty chr mhn ag lote ha',
        ];

        $request->validate($validationRules, $validationMessages);
    }
}
