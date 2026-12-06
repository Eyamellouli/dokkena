<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreContactRequest;
use App\Models\ContactMessage;
use Illuminate\Http\Request;
use Illuminate\Routing\Attributes\Controllers\Middleware;

class ContactController extends Controller
{
    public function create()
    {
        return view('contact.create');
    }

    // ouvert à tous (pas besoin de compte), mais limité contre le spam : 3 messages par minute
    #[Middleware('throttle:3,1')]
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
