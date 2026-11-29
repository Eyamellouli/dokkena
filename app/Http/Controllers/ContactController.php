<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreContactRequest;
use App\Models\ContactMessage;
use Illuminate\Http\Request;

class ContactController extends Controller
{
    public function create()
    {
        return view('contact.create');
    }

    public function store(StoreContactRequest $request)
    {
        $message = ContactMessage::create($request->validated());

        // Post / Redirect / Get : les données envoyées passent par la session flash
        return to_route('contact.thanks')->with('contact', $message->only(['name', 'email', 'subject', 'message']));
    }

    public function thanks(Request $request)
    {
        $contact = $request->session()->get('contact');

        if ($contact === null) {
            return to_route('contact.create');
        }

        return view('contact.thanks', $contact);
    }
}
