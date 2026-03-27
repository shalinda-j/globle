<?php

namespace App\Http\Controllers;

use App\Http\Requests\ContactRequest;
use App\Mail\ContactFormSubmitted;
use App\Models\SiteSetting;
use App\Models\ContactSubmission;
use Illuminate\Support\Facades\Mail;

class ContactController extends Controller
{
    public function index()
    {
        $settings = SiteSetting::first();
        return view('contact', compact('settings'));
    }

    public function submit(ContactRequest $request)
    {
        $data = $request->validated();
        if (empty($data['message'])) {
            $data['message'] = 'Request for free consultation';
        }
        $submission = ContactSubmission::create($data);

        // Send email notification
        $settings = SiteSetting::first();
        if ($settings && $settings->email) {
            Mail::to($settings->email)->send(new ContactFormSubmitted($submission));
        }

        return redirect()->back()->with('success', 'Thank you for your message. We will get back to you soon!');
    }
}