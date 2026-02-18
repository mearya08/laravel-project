<?php

namespace App\Http\Controllers;

use App\Models\ContactEnquiry;
use Illuminate\Http\Request;

class ContactController extends Controller
{
    public function show()
    {
        return view('user.contact');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'    => 'required|string|max:255',
            'phone'   => 'required|string|max:20',
            'email'   => 'required|email',
            'message' => 'required|string',
        ]);

        ContactEnquiry::create($request->only([
            'name',
            'phone',
            'email',
            'message',
        ]));

        return redirect() ->route('contact') ->with('success', 'Message sent successfully!');
    }
}
