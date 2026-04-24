<?php

namespace App\Http\Controllers;

use App\Models\Chirp;
use Illuminate\Http\Request;

class ChirpController extends Controller
{
    public function index()
    {
        $chirps = Chirp::with('user')
            ->latest()
            ->take(50) // Limit to 50 most recent chirps
            ->get();

        return view('home', [
            'chirps' => $chirps,
        ]);
    }

    public function store(Request $request)
    {
        // Validate the request + custom messages (STEP 6)
        $validated = $request->validate(
            [
                'message' => 'required|string|max:255',
            ],
            [
                'message.required' => 'Please write something to chirp!',
                'message.max' => 'Chirps must be 255 characters or less.',
            ]
        );

        // Create the chirp
        Chirp::create([
            'message' => $validated['message'],
            'user_id' => null,
        ]);

        // Redirect back with success message
        return redirect('/')->with('success', 'Your chirp has been posted!');
    }

    // ✅ STEP 4: EDIT
    public function edit(Chirp $chirp)
    {
        return view('chirps.edit', compact('chirp'));
    }

    // ✅ STEP 4: UPDATE
    public function update(Request $request, Chirp $chirp)
    {
        $validated = $request->validate([
            'message' => 'required|string|max:255',
        ]);

        $chirp->update($validated);

        return redirect('/')->with('success', 'Chirp updated!');
    }

    // ✅ STEP 4: DELETE
    public function destroy(Chirp $chirp)
    {
        $chirp->delete();

        return redirect('/')->with('success', 'Chirp deleted!');
    }
}