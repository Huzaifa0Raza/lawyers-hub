<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ContactController extends Controller
{
    public function submit(Request $request)
    {
        // You can save to DB or send email here

        return redirect()->route('home')->with('success', 'Message sent successfully!');
    }

}