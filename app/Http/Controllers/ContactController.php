<?php

namespace App\Http\Controllers;

use App\Models\Contact;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use RealRashid\SweetAlert\Facades\Alert;

class ContactController extends Controller
{
    public function contactPage()
    {
        return view('user.contact.contactPage');
    }

    public function contact(Request $request)
    {
        $this->checkValidation($request);
        Contact::create([
            'user_id' => Auth::user()->id,
            'title' => $request->title,
            'message' => $request->message,
        ]);

        Cache::forget('admin_contacts_inbox');

        Alert::success('Message Sent!','Message has been sent Successfully!');
        return to_route('contact#page');
    }

    public function checkValidation($request)
    {
        $request->validate([
            'title' => ['required'],
            'message' => 'required'
        ]);
    }
}
