<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Page;
use App\Models\Message;
use App\Models\Setting;
use App\Mail\ContactMail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class NewsController extends Controller
{
    public function index(Request $request)
    {
        $articles = Page::where('parent', 'news')
            ->where('is_active', 1)
            ->when($request->filled('q'), function ($w) use ($request) {
                $q = '%' . $request->input('q') . '%';
                $w->where(function ($x) use ($q) {
                    $x->where('title', 'like', $q)->orWhere('sub_title', 'like', $q);
                });
            })
            ->latest()
            ->paginate(9)
            ->withQueryString();

        return view('frontend.news', compact('articles'));
    }

    public function careers()
    {
        return view('frontend.careers');
    }

    public function applyJob(Request $request)
    {
        $v = $request->validate([
            'name' => 'required|string|min:2|max:120',
            'email' => 'required|email|max:150',
            'phone' => 'required|string|min:6|max:30',
            'position' => 'required|string|max:120',
            'message' => 'nullable|string|max:2000',
            'cv' => 'nullable|file|mimes:pdf,doc,docx|max:5120',
        ]);

        $cvName = null;
        if ($request->hasFile('cv')) {
            $cvName = $request->file('cv')->store('applications', 'local');
        }

        $data = [
            'name' => $v['name'],
            'email' => $v['email'],
            'phone' => $v['phone'],
            'message' => "[Job Application]\nPosition: {$v['position']}\nNote: " . ($v['message'] ?? '—') . "\nCV: " . ($cvName ?? 'none'),
        ];

        // Save first — the application must survive even if mail delivery fails.
        Message::create($data);

        $notify = optional(Setting::where('option', 'notification-email')->first())->value
            ?? optional(Setting::where('option', 'email')->first())->value
            ?? config('mail.from.address');
        if ($notify) {
            try {
                Mail::to($notify)->send(new ContactMail($data));
            } catch (\Throwable $e) {
                Log::warning('Job application mail failed: ' . $e->getMessage());
            }
        }

        return redirect()->route('careers.index')->withSuccess('Application received — our HR team will contact shortlisted candidates.');
    }
}

