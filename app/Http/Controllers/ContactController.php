<?php

namespace App\Http\Controllers;

use App\Mail\ContactMessage;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Throwable;

class ContactController extends Controller
{
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:255'],
            'message' => ['required', 'string', 'max:5000'],
            'plan' => ['nullable', 'string', 'max:255'],
            'honey' => ['prohibited'],
        ]);

        try {
            Mail::to(config('mail.contact.address'))->send(new ContactMessage(
                name: $validated['name'],
                email: $validated['email'],
                body: $validated['message'],
                plan: $validated['plan'] ?? null,
            ));
        } catch (Throwable $exception) {
            report($exception);

            return back()
                ->withInput()
                ->withErrors(['mail' => 'We could not send your message right now. Please try again shortly.']);
        }

        return redirect()
            ->to(route('home').'#contact')
            ->with('contact-success', 'Thank you! Your message has been sent. We’ll get back to you soon.');
    }
}
