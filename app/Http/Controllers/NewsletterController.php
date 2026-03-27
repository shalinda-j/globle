<?php

namespace App\Http\Controllers;

use App\Models\NewsletterSubscriber;
use Illuminate\Http\Request;

class NewsletterController extends Controller
{
    public function subscribe(Request $request)
    {
        $request->validate([
            'email' => ['required', 'email', 'max:255'],
            'name' => ['nullable', 'string', 'max:255'],
        ]);

        $existing = NewsletterSubscriber::where('email', $request->email)->first();

        if ($existing) {
            if ($existing->status === 'unsubscribed') {
                $existing->update(['status' => 'active']);
                return back()->with('success', 'Welcome back! You have been re-subscribed to our newsletter.');
            }
            return back()->with('success', 'You are already subscribed to our newsletter!');
        }

        NewsletterSubscriber::create([
            'email' => $request->email,
            'name' => $request->name,
            'status' => 'active',
            'ip_address' => $request->ip(),
        ]);

        return back()->with('success', 'Thank you for subscribing! You will receive our latest updates.');
    }
}
