<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Quotation;
use Illuminate\Http\Request;

class TrackController extends Controller
{
    public function index(Request $request)
    {
        $ref = strtoupper(trim((string) $request->query('ref', '')));
        $quotation = null;
        $searched = false;

        if ($ref !== '') {
            $searched = true;
            $quotation = Quotation::where('reference', $ref)->first();
        }

        return view('frontend.track-rfq', compact('ref', 'quotation', 'searched'));
    }
}
