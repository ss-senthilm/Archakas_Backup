<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class ContactController extends Controller
{
    public function send(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email',
            'subject' => 'required|string|max:255',
            'message' => 'required|string',
        ]);

        try {
            Mail::html(
                "
    <p>Dear Archakas,</p>
    <p>A new inquiry has been received through the Archakas Contact Us page.</p>
            <h4>Customer Details:</h4>
            <p><b>Name:</b> {$validated['name']}</p>
            <p><b>Email:</b> {$validated['email']}</p>
            <p><b>Subject:</b> {$validated['subject']}</p>
            <p><b>Message:</b><br>{$validated['message']}</p>
            <p>Kindly review the above inquiry and take the necessary action.</p>
            <p>As per our standard communication process, the user has been informed that the response time is within 24–48 business hours.</p>
            <p>
        Best Regards,<br>
        <strong>Archakas System Notification</strong><br>
        <span style=\"color:#555;\">Official Website</span>
    </p>
            ",
                function ($mail) use ($validated) {
                    $mail->to('archakasltd@gmail.com')
                        ->from('archakasltd@gmail.com', $validated['name'] . ' <' . $validated['email'] . '>' . ' (Website)')
                        ->subject($validated['subject'])
                        ->replyTo($validated['email'], $validated['name']);
                }
            );

            Mail::html(
                "

    <p>Dear {$validated['name']},</p>

    <p>
        Thank you for contacting Archakas. We acknowledge receipt of your message and sincerely appreciate you taking the time to reach out to us. Our team will carefully review your inquiry and respond at the earliest possible opportunity. Please note that our standard response time is within 24–48 business hours.
    </p>

    <p>We value your trust in Archakas and look forward to assisting you.</p>

    <p>
        
        <strong>Your Query Information:</strong><br>
        {$validated['message']}
    </p>


    <p>
        Sincerely,<br>
        <strong>Archakas System Notification</strong><br>
        <span style=\"color:#555;\">Official Website</span>
    </p>
    ",
                function ($mail) use ($validated) {
                    $mail->to($validated['email'])
                        ->subject('Acknowledgement: ' . $validated['subject'])
                        ->from('archakasltd@gmail.com', 'Archakas Website');
                }
            );



            return response('OK', 200);

        } catch (\Exception $e) {
            return response('Mail sending failed', 500);
        }
    }
}
