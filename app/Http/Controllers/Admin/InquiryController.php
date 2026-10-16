<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\contact;
use App\Models\Enquiry;
use App\Models\Lead;
use Illuminate\Http\Request;
use Carbon\Carbon;

class InquiryController extends Controller
{
    public function index(Request $request)
    {
        $tab = $request->get('tab', 'all');

        $contactsQuery = contact::latest();
        $quotesQuery = Enquiry::latest();

        // Search filter if provided
        if ($request->filled('search')) {
            $search = $request->search;
            $contactsQuery->where(function($q) use ($search) {
                $q->where('name', 'LIKE', "%{$search}%")
                  ->orWhere('email', 'LIKE', "%{$search}%")
                  ->orWhere('phone', 'LIKE', "%{$search}%")
                  ->orWhere('subject', 'LIKE', "%{$search}%")
                  ->orWhere('message', 'LIKE', "%{$search}%");
            });

            $quotesQuery->where(function($q) use ($search) {
                $q->where('name', 'LIKE', "%{$search}%")
                  ->orWhere('email', 'LIKE', "%{$search}%")
                  ->orWhere('phone', 'LIKE', "%{$search}%")
                  ->orWhere('service', 'LIKE', "%{$search}%")
                  ->orWhere('description', 'LIKE', "%{$search}%");
            });
        }

        $contacts = $contactsQuery->paginate(15, ['*'], 'contacts_page')->withQueryString();
        $quotes = $quotesQuery->paginate(15, ['*'], 'quotes_page')->withQueryString();

        $stats = [
            'total_contacts' => contact::count(),
            'total_quotes' => Enquiry::count(),
            'total_all' => contact::count() + Enquiry::count(),
            'today_contacts' => contact::whereDate('created_at', Carbon::today())->count(),
            'today_quotes' => Enquiry::whereDate('created_at', Carbon::today())->count(),
        ];

        return view('admin.inquiries.index', compact('contacts', 'quotes', 'stats', 'tab'));
    }

    public function deleteContact($id)
    {
        $contact = contact::findOrFail($id);
        $contact->delete();

        return redirect()->back()->with('success', 'Contact inquiry deleted successfully.');
    }

    public function deleteQuote($id)
    {
        $quote = Enquiry::findOrFail($id);
        $quote->delete();

        return redirect()->back()->with('success', 'Project quote inquiry deleted successfully.');
    }
}
