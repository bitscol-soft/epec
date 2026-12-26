<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Mail\ContactMail;
use App\Models\Contact;
use App\Models\Message;
use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class ContactController extends Controller
{
    public function index()
    {
        $settings = Setting::get();
        $address = $settings->where('option', '=', 'office-address')->first();
        $contacts = Contact::all();
        $email = $settings->where('option', '=', 'email')->first();
        $phone1 = $settings->where('option', '=', 'phone-1')->first();
        $locationMap = $settings->where('option', '=', 'google-location')->first();

        return view('frontend.contact', compact('address', 'email', 'phone1', 'locationMap', 'contacts'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|min:2|max:120',
            'email' => 'required|email|max:150',
            'phone' => 'required|string|min:6|max:30',
            'message' => 'required|string|min:2',
        ]);

        // Save first — the enquiry must survive even if mail delivery fails.
        Message::create($validated);

        $notify = optional(Setting::where('option', 'notification-email')->first())->value
            ?? optional(Setting::where('option', 'email')->first())->value
            ?? config('mail.from.address');
        if ($notify) {
            try {
                Mail::to($notify)->send(new ContactMail($validated));
            } catch (\Throwable $e) {
                Log::warning('Contact mail failed: ' . $e->getMessage());
            }
        }

        return redirect()->back()->withSuccess('Thank you — your message has been sent. We will reply within 1 working day.');
    }
}
