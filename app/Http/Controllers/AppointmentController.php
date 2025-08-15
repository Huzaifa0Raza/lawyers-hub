<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\Appointment;


class AppointmentController extends Controller
{
    public function store(Request $request)
    {
        $validated = $request->validate([
            'lawyer' => 'required|string',
            'category' => 'required|string',
            'name' => 'required|string|max:255',
            'email' => 'required|email',
            'phone' => 'required',
            'date' => 'required|date',
            'time' => 'required',
            'message' => 'nullable|string',
        ]);

        Appointment::create($validated);

        return redirect()->back()->with('success', 'Appointment booked successfully!');
    }
}
