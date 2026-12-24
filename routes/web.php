<?php

use App\Models\Contact;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    $allContacts = Contact::all();
    return view('welcome', ['contacts' => $allContacts]);
});

Route::get('/contact', function () {
    return view('contact');
});

Route::post('/contact', function (Request $request) {
    $validated = $request->validate([
        'name' => ['required', 'string', 'max:100'],
        'email' => ['required', 'email', 'unique:contacts,email'],
    ]);

    $contact = Contact::create($validated);

    return redirect('/')
        ->with('success', "Thank you, {$contact->name}! You will receive updates at {$contact->email}.");
});
