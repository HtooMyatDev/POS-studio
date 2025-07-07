<?php

namespace App\Http\Controllers\User;

use App\Models\User;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use RealRashid\SweetAlert\Facades\Alert;

class ProfileController extends Controller
{
    public function detail()
    {
        $userData = User::select('name', 'nickname', 'email', 'phone', 'address', 'role')
            ->where('id', Auth::user()->id)
            ->get();

        return view('user.profile.detail', compact('userData'));
    }

    public function editPage()
    {
        return view('user.profile.edit');
    }

    public function edit(Request $request)
    {
        // $this->checkUserAccountValidation($request);
        $userData = $this->getUserData($request);


        if ($request->hasFile('image')) {

            if (Auth::user()->profile != null) {
                if (file_exists(public_path('profile/' . Auth::user()->profile))) {
                    unlink(public_path('profile/' . Auth::user()->profile));
                }
            }
            $fileName = uniqid() . $request->file('image')->getClientOriginalName();

            $request->file('image')->move(public_path() . '/profile/', $fileName);
            $userData['profile'] = $fileName;
        } else {
            $userData['profile'] = Auth::user()->profile;
        }

        User::where('id', Auth::user()->id)->update($userData);
        return to_route('profile#detail');
    }

    public function changePassPage()
    {

        return view('user.profile.changePassword');
    }

    public function changePassword(Request $request)
    {
        $this->validatePassword($request);
        if ($request->oldPassword) {
            if (!(Hash::check($request->oldPassword, Auth::user()->password))) {
                return back();
            }
        }

        User::where('id', Auth::user()->id)->update([
            'password' => Hash::make($request->newPassword)
        ]);

        Alert::success('Password Changed', 'Password has been changed succesfully!');
        return to_route('profile#detail');
    }

    private function validatePassword($request)
    {
        $validationRules = [
            'newPassword' => 'required',
            'confirmPassword' => 'required|same:newPassword'
        ];


        if(Auth::user()->password != null){
            $validationRules['oldPassword'] = 'required';
        }

        $request->validate($validationRules);
    }
    private function checkUserAccountValidation($request)
    {
        $validationRules = [
            'name=' => 'required',
            'email' => 'required|unique:users,email,' . Auth::user()->id,
            'phone' => 'required|numeric|unique:users,phone,' . Auth::user()->id,
            'address' => 'required',
            'profile' => 'mimes:jpg,png,jpeg,svg,psd'
        ];

        $request->validate($validationRules);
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
