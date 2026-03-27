<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class NewsletterController extends Controller
{
    /**
     * Handle the newsletter subscription request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function subscribe(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
        ]);

        // Place holder for newsletter subscription logic
        // In a real application, you would save this to a database or send to a service like Mailchimp

        return back()->with('success', 'Thank you for subscribing to our newsletter!');
    }
}
