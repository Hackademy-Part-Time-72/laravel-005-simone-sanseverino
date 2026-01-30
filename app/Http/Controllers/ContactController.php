<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use App\Mail\ContactMail;

class ContactController extends Controller
{
    public function showForm()
    {
        return view('contact');
    }

    public function submitForm(Request $request)
    {
        $request ->validate([
            'email' => 'required|email',
            'message' => 'required|min:5',
        ]);

        $data = [
            'email' => $request -> email,
            'message' => $request -> message,
        ];

        Mail::to('stefano_gissi@zucchina.com')->send(new ContactMail($data));

        return redirect()->back()-> with('success', 'Il tuo messaggio è stato inviato con successo!');
        }
}
