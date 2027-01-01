<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\View\View;
use Throwable;

class SupportController extends Controller
{
    public function show(): View
    {
        return view('support.index');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email:rfc', 'max:255'],
            'subject' => ['required', 'string', 'max:150'],
            'message' => ['required', 'string', 'min:10', 'max:5000'],
        ]);

        $recipient = config('mail.support.address');

        if (!$recipient) {
            return back()
                ->withInput()
                ->withErrors([
                    'support' => 'The support contact is not configured yet. Please try again later.',
                ]);
        }

        try {
            Mail::raw(
                "SafeRoute Nepal support request\n\n"
                . "Name: {$validated['name']}\n"
                . "Email: {$validated['email']}\n"
                . "Subject: {$validated['subject']}\n\n"
                . "Message:\n{$validated['message']}",
                function ($mail) use ($recipient, $validated) {
                    $mail->to($recipient)
                        ->replyTo($validated['email'], $validated['name'])
                        ->subject('[SafeRoute Nepal Support] ' . $validated['subject']);
                }
            );
        } catch (Throwable $exception) {
            report($exception);

            return back()
                ->withInput()
                ->withErrors([
                    'support' => 'We could not send your message right now. Please try again later.',
                ]);
        }

        return redirect()
            ->route('support.show')
            ->with('success', 'Your message has been sent. The SafeRoute Nepal team will review it.');
    }
}
