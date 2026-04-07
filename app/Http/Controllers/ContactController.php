<?php

namespace App\Http\Controllers;

use App\Models\ContactBericht;
use Illuminate\Http\Request;

class ContactController extends Controller
{
    // Contactpagina voor klanten
    public function index()
    {
        return view('contact.index');
    }

    // Bericht opslaan vanuit het contactformulier
    public function store(Request $request)
    {
        $request->validate([
            'naam'      => 'required|string|max:255',
            'email'     => 'required|email|max:255',
            'onderwerp' => 'required|string|max:255',
            'bericht'   => 'required|string',
        ]);

        ContactBericht::create($request->all());
        return redirect()->route('contact.index')->with('success', 'Bericht verstuurd!');
    }

    // Overzicht van berichten voor de eigenaar (achter auth)
    public function berichten()
    {
        $berichten = ContactBericht::latest()->get();
        return view('contact.berichten', compact('berichten'));
    }

    // Bericht als gelezen markeren
    public function gelezen(ContactBericht $contactBericht)
    {
        $contactBericht->update(['gelezen' => true]);
        return redirect()->route('contact.berichten')->with('success', 'Bericht gemarkeerd als gelezen.');
    }
}
