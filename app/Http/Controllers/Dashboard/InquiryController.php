<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\ContactInquiry;
use App\Services\AuditLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class InquiryController extends Controller
{
    public function index(): View
    {
        $inquiries = ContactInquiry::latest()->paginate(15);

        return view('dashboard.inquiries.index', compact('inquiries'));
    }

    public function destroy(ContactInquiry $inquiry): RedirectResponse
    {
        $email = $inquiry->email;
        $inquiry->delete();
        AuditLogger::log('inquiry.deleted', 'ContactInquiry', null, "Removed contact inquiry from {$email}.");

        return back()->with('success', 'Inquiry deleted.');
    }
}
