<?php

namespace App\Http\Controllers;

use App\Http\Requests\UpdateInquiryStatusRequest;
use App\Models\Inquiry;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class InquiryController extends Controller
{
    public function index(): View
    {
        $inquiries = Inquiry::query()
            ->latest()
            ->paginate(15);

        return view('inquiries.index', compact('inquiries'));
    }

    public function show(Inquiry $inquiry): View
    {
        $inquiry->load('items');

        return view('inquiries.show', compact('inquiry'));
    }

    public function updateStatus(UpdateInquiryStatusRequest $request, Inquiry $inquiry): RedirectResponse
    {
        $inquiry->update([
            'status' => $request->validated('status'),
            'handled_by' => $request->user()->id,
        ]);

        return redirect()
            ->route('inquiries.show', $inquiry)
            ->with('success', 'Inquiry status updated.');
    }

    public function downloadAttachment(Inquiry $inquiry): StreamedResponse
    {
        abort_if($inquiry->attachment_path === null, 404);
        abort_unless(Storage::disk('private')->exists($inquiry->attachment_path), 404);

        return Storage::disk('private')->download(
            $inquiry->attachment_path,
            'inquiry-'.$inquiry->inquiry_number.'.'.pathinfo($inquiry->attachment_path, PATHINFO_EXTENSION)
        );
    }
}
