<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use App\Models\ContactMessage;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class ContactController extends Controller
{
    public function create(): View
    {
        return view('front.contact');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'min:2', 'max:100'],
            'email' => ['required', 'email:rfc,dns', 'max:255'],
            'subject' => ['required', 'string', 'min:3', 'max:200'],
            'message' => ['required', 'string', 'min:10', 'max:5000'],
            'website' => ['nullable', 'max:0'], // honeypot: must stay empty
        ], [
            'website.max' => 'Invalid submission.',
        ]);

        // Extra spam guard: reject obvious link dumps and repeated identical messages.
        if (preg_match_all('#https?://#i', $validated['message']) > 2) {
            return back()->withInput()->withErrors(['message' => 'Please remove excessive links from your message.']);
        }
        $duplicate = ContactMessage::where('email', $validated['email'])
            ->where('message', $validated['message'])
            ->where('created_at', '>=', now()->subDay())->exists();
        if ($duplicate) {
            return back()->with('success', 'Your message has already been received. Thank you.');
        }

        ContactMessage::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'subject' => $validated['subject'],
            'message' => $validated['message'],
            'status' => 'UNREAD',
            'ip' => $request->ip(),
            'user_agent' => mb_substr((string) $request->userAgent(), 0, 500),
        ]);

        return redirect()->route('contact.create')->with('success', 'Thank you. Your message has been received.');
    }
}
