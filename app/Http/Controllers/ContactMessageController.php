<?php

namespace App\Http\Controllers;

use App\Mail\ContactMessageReceived;
use App\Models\ContactMessage;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Throwable;

class ContactMessageController extends Controller
{
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validateWithBag('contact', [
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:255'],
            'phone' => ['required', 'string', 'max:40'],
            'message' => ['required', 'string', 'max:3000'],
        ]);

        $contactMessage = ContactMessage::create($validated);
        $recipient = 'neluwasana4@gmail.com';

        try {
            Mail::to($recipient)->send(new ContactMessageReceived(
                name: $validated['name'],
                email: $validated['email'],
                phone: $validated['phone'],
                contactMessage: $validated['message'],
            ));
        } catch (Throwable $exception) {
            Log::error('Failed to email a contact message.', [
                'contact_message_id' => $contactMessage->id,
                'recipient' => $recipient,
                'exception' => $exception,
            ]);

            return redirect()->to(route('home').'#contact')
                ->with('contact_warning', 'Your message was saved, but we could not email our team. Please call us to make sure they receive it.');
        }

        return redirect()->to(route('home').'#contact')
            ->with('contact_success', 'Thanks for your message. Our team will get back to you soon.');
    }
}
