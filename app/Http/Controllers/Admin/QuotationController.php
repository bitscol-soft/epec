<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Quotation;
use Illuminate\Support\Facades\Storage;

class QuotationController extends Controller
{
    public function index()
    {
        $quotations = Quotation::latest()->paginate(20);

        return view('admin.quotation.index', compact('quotations'));
    }

    public function show(int $id)
    {
        $quotation = Quotation::findOrFail($id);
        if (!$quotation->is_read) {
            $quotation->update(['is_read' => true]);
        }

        return view('admin.quotation.show', compact('quotation'));
    }

    public function readComplete(int $id)
    {
        $quotation = Quotation::findOrFail($id);
        $quotation->update(['is_read' => true]);

        return redirect()->route('admin.quotation.index')->withSuccess('Quotation marked as read');
    }

    public function markImportant(int $id)
    {
        $quotation = Quotation::findOrFail($id);
        $quotation->update(['is_important' => !$quotation->is_important]);

        return redirect()->route('admin.quotation.index')->withSuccess('Quotation updated');
    }

    public function download(int $id)
    {
        $quotation = Quotation::findOrFail($id);
        abort_if(!$quotation->attachment || !Storage::disk('local')->exists($quotation->attachment), 404);

        return Storage::disk('local')->download($quotation->attachment);
    }

    public function destroy(int $id)
    {
        $quotation = Quotation::findOrFail($id);
        if ($quotation->attachment) {
            Storage::disk('local')->delete($quotation->attachment);
        }
        $quotation->delete();

        return redirect()->route('admin.quotation.index')->withSuccess('Quotation deleted');
    }
}
