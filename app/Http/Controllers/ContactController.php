<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Inquiry;

class ContactController extends Controller
{
    public function send(Request $request)
    {
        $validated = $request->validate([
            'name'           => 'required|string|max:255',
            'email'          => 'required|email|max:255',
            'message'        => 'required|string',
            'saved_projects' => 'nullable|string',
        ]);

        // Parse saved project titles into a clean array
        $savedArray = [];
        if (!empty($validated['saved_projects'])) {
            $savedArray = array_values(
                array_filter(
                    array_map('trim', explode(',', $validated['saved_projects']))
                )
            );
        }

        // Save inquiry to DB — visible in admin panel under Inquiries
        Inquiry::create([
            'name'           => $validated['name'],
            'email'          => $validated['email'],
            'message'        => $validated['message'],
            'saved_projects' => $savedArray,
            'status'         => 'new',
        ]);

        return back()->with('success', 'Message sent! We will be in touch within 24–48 hours.');
    }
}
