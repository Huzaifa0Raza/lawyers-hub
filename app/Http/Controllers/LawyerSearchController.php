<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Lawyer;

class LawyerSearchController extends Controller
{
    // Show the Find a Lawyer page
    public function index(Request $request)
    {
        $query = $request->input('query');
        $lawyers = collect(); // Empty by default

        if ($query) {
            $lawyers = Lawyer::where('name', 'like', "%$query%")
                            ->orWhere('specialty', 'like', "%$query%")
                            ->get();
        }

        return view('find-lawyer', compact('lawyers', 'query'));
    }

    // Optional: Redirect directly to profile if exact match is found
    public function search(Request $request)
    {
        $name = $request->input('name');
        $specialty = $request->input('specialty');

        $lawyer = Lawyer::where('name', 'like', "%$name%")
                        ->where('specialty', $specialty)
                        ->first();

                        if ($lawyer) {
                            // ✅ Redirect to profile page
                            return redirect()->route('lawyers.show', $lawyer->id);
                        }
                
                        // ❌ Lawyer not found — show back same view with error
                        return redirect()->back()->with('error', 'Lawyer not found.');
                    }
}

