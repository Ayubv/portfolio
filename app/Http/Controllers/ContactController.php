<?php

namespace App\Http\Controllers;

use App\Models\Contact;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ContactController extends Controller
{


public function index()
{
    $users = Contact::where('user_id', Auth::id())
        ->orderBy('created_at', 'desc')
        ->paginate(10);
        //return  $users;
    return   view('profile.contacts',compact('users'));

}


 // Admin can see all messages
    public function allContacts()
    {
        $contacts = Contact::orderBy('created_at', 'desc')
            ->paginate(10);

            //return  $contacts ;


        return view('layouts.admin.contacts', compact('contacts'));
    }





    public function store(Request $request)
    {
        // ✅ If user is not logged in — redirect to login
        if (!Auth::check()) {
            return redirect()->route('login')->with('error', 'Please login to send a message.');
        }

        // ✅ Validate input
        $validated = $request->validate([
            'name' => 'required|string|max:100',
            'email' => 'required|email|max:150',
            'phone' => 'required|string|max:20',
            'message' => 'required|string|max:1000',
        ]);

        // ✅ Save contact message
        Contact::create([
            'user_id' => Auth::id(),
            'name'    => $validated['name'],
            'email'   => $validated['email'],
            'phone'   => $validated['phone'],
            'message' => $validated['message'],
        ]);

        // ✅ Redirect with success
        return back()->with('success', 'Your message has been sent successfully!');
    }
}
