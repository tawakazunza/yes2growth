<?php

namespace App\Http\Controllers;

use App\Models\ContactMessage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class ContactController extends Controller
{
    public function submit(Request $request)
    {
        // 1. Validate the form data
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'service' => 'required|string|max:255',
            'message' => 'required|string',
        ]);

        // 2. Save the message to the database
        ContactMessage::create($validated);

        // 3. Send an email alert to yourself (Notice the "use ($validated)" here!)
        Mail::raw("New Contact Form Submission\n\nName: {$validated['name']}\nEmail: {$validated['email']}\nInterested In: {$validated['service']}\n\nMessage:\n{$validated['message']}", function ($mail) use ($validated) {
            $mail->to('hello@yes2growth.co.zw')
                 ->subject('New Lead: ' . $validated['service']);
        });

        // 4. Redirect back to the contact section with a success message
        return redirect('/#contact')->with('success', 'Thank you! Your message has been sent successfully.');
    }
}