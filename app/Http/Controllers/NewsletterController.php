<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class NewsletterController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'email' => 'required|email'
        ]);

        Mail::raw(
            "Hello Admin,\n\n" .
            "We are pleased to inform you that a new user has successfully subscribed to the newsletter. " .
            "Please find the subscription details below for your reference.\n\n" .
            "Subscriber Email: {$request->email}\n" .
            "Date & Time: " . now()->format('d M Y, h:i A') . "\n\n" .
            "Regards,\n" .
            "Archakas Website",
            function ($message) {
                $message->to('archakasltd@gmail.com')
                    ->subject('New Newsletter Subscription');
            }
        );


        Mail::raw(
            "Hello $request->email,\n\n" .
            "Thank you for subscribing to the Archakas newsletter! \n\n" .
            "You’ll now receive updates, news, and important announcements directly to your inbox.\n\n" .
            "If you have any questions or wish to unsubscribe at any time, feel free to contact us.\n\n" .
            "Warm regards,\n" .
            "Archakas Website",
            function ($message) use ($request) {
                $message->to($request->email)
                    ->subject('Thank You for Subscribing!');
            }
        );



        return response('OK', 200);
    }
}
