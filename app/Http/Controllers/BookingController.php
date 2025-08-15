<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class BookingController extends Controller
{
    public function submit(Request $request)
    {
        // Save booking or send email (you can customize this part)
        // Example log:
        \Log::info('New Booking:', $request->all());

        return back()->with('success', 'Your consultation has been booked successfully!');
    }
}

?>