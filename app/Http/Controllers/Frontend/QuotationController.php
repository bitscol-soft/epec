<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Mail\QuotationMail;
use App\Mail\QuotationAutoReplyMail;
use App\Models\Quotation;
use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;

class QuotationController extends Controller
{
    public function index()
    {
        $services = \App\Models\Service::orderBy('name')->get();

        return view('frontend.get-quotation', compact('services'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|min:2|max:120',
            'company' => 'nullable|string|max:150',
            'email' => 'required|email|max:150',
            'phone' => 'required|string|min:6|max:30',
            'service' => 'nullable|string|max:150',
            'project' => 'nullable|string|max:200',
            'location' => 'nullable|string|max:200',
            'size' => 'nullable|string|max:100',
            'message' => 'required|string|min:10',
            'attachment' => 'nullable|file|max:10240|mimes:pdf,jpg,jpeg,png,dwg,zip',
        ]);

        $attachmentPath = null;
        if ($request->hasFile('attachment')) {
            $file = $request->file('attachment');
            $attachmentPath = 'quotations/' . now()->format('YmdHis') . '_' . Str::slug(pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME)) . '.' . $file->getClientOriginalExtension();
            $file->storeAs('quotations', basename($attachmentPath), 'local');
        }

        $nextId = (int) (Quotation::max('id') ?? 0) + 1;
        $reference = 'EPEC-RFQ-' . now()->year . '-' . str_pad((string) $nextId, 4, '0', STR_PAD_LEFT);

        $quotation = Quotation::create(array_merge($validated, [
            'reference' => $reference,
            'attachment' => $attachmentPath,
        ]));

        // Notify sales (configured address; mail failure never loses the enquiry).
        $notify = optional(Setting::where('option', 'notification-email')->first())->value
            ?? optional(Setting::where('option', 'email')->first())->value
            ?? config('mail.from.address');
        if ($notify) {
            try {
                Mail::to($notify)->send(new QuotationMail($quotation));
            } catch (\Throwable $e) {
                Log::warning('Quotation mail failed: ' . $e->getMessage(), ['quotation_id' => $quotation->id]);
            }
        // Auto-reply to the customer with their reference number (never loses the enquiry if it fails).
        try {
            Mail::to($quotation->email)->send(new QuotationAutoReplyMail($quotation));
        } catch (\Throwable $e) {
            Log::warning('Quotation auto-reply mail failed: ' . $e->getMessage(), ['quotation_id' => $quotation->id]);
        }
        }

        return redirect()->route('quotation.index')
            ->with('quotation_ref', $quotation->reference)
            ->with('quotation_name', $quotation->name);
    }
}
