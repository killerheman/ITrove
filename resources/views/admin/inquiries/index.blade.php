@extends('admin.includes.layout')

@section('title', 'Client Inquiries & Quote Requests | Innovation Trove')

@section('header-area')
<style>
    .inquiry-hero-banner {
        background: linear-gradient(135deg, #000279 0%, #2563eb 60%, #1e1b4b 100%);
        border-radius: 16px;
        color: #ffffff;
        padding: 28px 32px;
        margin-bottom: 25px;
        box-shadow: 0 10px 30px rgba(0, 2, 121, 0.2);
        position: relative;
        overflow: hidden;
    }
    .inquiry-hero-banner::after {
        content: '';
        position: absolute;
        right: -30px;
        top: -30px;
        width: 200px;
        height: 200px;
        background: rgba(255, 255, 255, 0.05);
        border-radius: 50%;
        pointer-events: none;
    }
    .stat-card-elevated {
        border: none;
        border-radius: 14px;
        box-shadow: 0 4px 18px rgba(0,0,0,0.05);
        transition: all 0.3s cubic-bezier(0.25, 0.8, 0.25, 1);
        background: #ffffff;
    }
    .stat-card-elevated:hover {
        transform: translateY(-4px);
        box-shadow: 0 12px 30px rgba(0,0,0,0.1);
    }
    .icon-shape {
        width: 48px;
        height: 48px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 12px;
    }
    .table-inquiry th {
        text-transform: uppercase;
        font-size: 0.78rem;
        letter-spacing: 0.5px;
        border-top: none !important;
        background: #f8fafc;
        color: #64748b;
        font-weight: 700;
    }
    .table-inquiry td {
        vertical-align: middle;
    }
    .nav-tabs .nav-link {
        font-weight: 600;
        font-size: 14.5px;
        border: none;
        padding: 12px 20px;
        color: #64748b;
        border-radius: 8px 8px 0 0;
    }
    .nav-tabs .nav-link.active {
        color: #000279;
        background: #ffffff;
        border-bottom: 3px solid #2563eb;
        font-weight: 700;
    }
</style>
@endsection

@section('content')
<div class="content-body">
    <!-- Hero Banner -->
    <div class="inquiry-hero-banner d-flex justify-content-between align-items-center flex-wrap">
        <div>
            <div class="d-flex align-items-center mb-1">
                <span class="badge badge-warning text-dark font-weight-bold px-2 py-1 mr-2" style="background: #fb9506; color: #fff !important; font-size: 11px;">
                    REAL-TIME INQUIRIES &amp; ESTIMATES
                </span>
                <span class="text-white-50" style="font-size: 13px;">Auto-synced with Email &amp; Lead CRM</span>
            </div>
            <h2 class="text-white font-weight-bold mb-1" style="font-size: 26px;">
                Client Inquiries &amp; Project Quote Requests
            </h2>
            <p class="mb-0 text-white-50" style="font-size: 14px; max-width: 700px;">
                Incoming inquiries submitted through <strong>/contact-us</strong> and <strong>/get-quote</strong>. Email notifications are dispatched to <strong>info@innovationtrove.in</strong> (CC: softpromani@gmail.com).
            </p>
        </div>
        <div class="mt-3 mt-lg-0">
            <a href="{{ route('admin.lead.index') }}" class="btn btn-success text-white shadow-sm font-weight-bold mr-2">
                <i class="feather icon-phone-call mr-1"></i> Open Lead CRM Pipeline
            </a>
            <a href="{{ route('home') }}" target="_blank" class="btn btn-outline-light font-weight-bold">
                <i class="feather icon-external-link mr-1"></i> View Website
            </a>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="feather icon-check-circle mr-1"></i> {{ session('success') }}
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
    @endif

    <!-- Metric Stat Cards -->
    <div class="row">
        <div class="col-xl-3 col-sm-6 col-12 mb-3">
            <div class="card stat-card-elevated h-100">
                <div class="card-body d-flex align-items-center">
                    <div class="icon-shape bg-light-primary text-primary mr-2">
                        <i class="feather icon-inbox font-medium-5"></i>
                    </div>
                    <div>
                        <h2 class="font-weight-bold mb-0 text-dark">{{ $stats['total_all'] }}</h2>
                        <small class="text-muted font-weight-bold text-uppercase">Total Inquiries</small>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-sm-6 col-12 mb-3">
            <div class="card stat-card-elevated h-100">
                <div class="card-body d-flex align-items-center">
                    <div class="icon-shape bg-light-success text-success mr-2">
                        <i class="feather icon-file-text font-medium-5"></i>
                    </div>
                    <div>
                        <h2 class="font-weight-bold mb-0 text-success">{{ $stats['total_quotes'] }}</h2>
                        <small class="text-muted font-weight-bold text-uppercase">Project Quotes (/get-quote)</small>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-sm-6 col-12 mb-3">
            <div class="card stat-card-elevated h-100">
                <div class="card-body d-flex align-items-center">
                    <div class="icon-shape bg-light-info text-info mr-2">
                        <i class="feather icon-mail font-medium-5"></i>
                    </div>
                    <div>
                        <h2 class="font-weight-bold mb-0 text-info">{{ $stats['total_contacts'] }}</h2>
                        <small class="text-muted font-weight-bold text-uppercase">Contact Messages (/contact-us)</small>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-sm-6 col-12 mb-3">
            <div class="card stat-card-elevated h-100">
                <div class="card-body d-flex align-items-center">
                    <div class="icon-shape bg-light-warning text-warning mr-2">
                        <i class="feather icon-clock font-medium-5"></i>
                    </div>
                    <div>
                        <h2 class="font-weight-bold mb-0 text-warning">{{ $stats['today_contacts'] + $stats['today_quotes'] }}</h2>
                        <small class="text-muted font-weight-bold text-uppercase">Submitted Today</small>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Search & Filters -->
    <div class="card shadow-sm border-0 mb-4" style="border-radius: 12px;">
        <div class="card-body p-3">
            <form method="GET" action="{{ route('admin.inquiries.index') }}" class="form-inline d-flex justify-content-between flex-wrap">
                <div class="d-flex align-items-center flex-grow-1 mr-2 mb-2 mb-md-0">
                    <div class="input-group w-100" style="max-width: 480px;">
                        <input type="text" name="search" class="form-control" placeholder="Search by client name, email, phone, or service..." value="{{ request('search') }}">
                        <div class="input-group-append">
                            <button class="btn btn-primary" type="submit">
                                <i class="feather icon-search mr-25"></i> Search
                            </button>
                        </div>
                    </div>
                </div>
                <div>
                    @if(request('search'))
                        <a href="{{ route('admin.inquiries.index') }}" class="btn btn-outline-danger btn-sm">
                            <i class="feather icon-x mr-25"></i> Clear Search
                        </a>
                    @endif
                </div>
            </form>
        </div>
    </div>

    <!-- Main Tabs Card -->
    <div class="card shadow-sm border-0" style="border-radius: 14px; overflow: hidden;">
        <div class="card-header bg-white border-bottom p-0">
            <ul class="nav nav-tabs pl-3 pt-2" id="inquiryTabs" role="tablist">
                <li class="nav-item">
                    <a class="nav-link {{ $tab === 'all' || !in_array($tab, ['quotes', 'contacts']) ? 'active' : '' }}" id="all-tab" data-toggle="tab" href="#allTab" role="tab">
                        <i class="feather icon-layers mr-1"></i> All Inquiries <span class="badge badge-light-primary ml-1">{{ $stats['total_all'] }}</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ $tab === 'quotes' ? 'active' : '' }}" id="quotes-tab" data-toggle="tab" href="#quotesTab" role="tab">
                        <i class="feather icon-file-text mr-1"></i> Project Quotes (/get-quote) <span class="badge badge-light-success ml-1">{{ $stats['total_quotes'] }}</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ $tab === 'contacts' ? 'active' : '' }}" id="contacts-tab" data-toggle="tab" href="#contactsTab" role="tab">
                        <i class="feather icon-mail mr-1"></i> Contact Messages (/contact-us) <span class="badge badge-light-info ml-1">{{ $stats['total_contacts'] }}</span>
                    </a>
                </li>
            </ul>
        </div>

        <div class="card-body p-0">
            <div class="tab-content" id="inquiryTabContent">
                <!-- TAB 1: ALL INQUIRIES (Quotes + Contacts) -->
                <div class="tab-pane fade {{ $tab === 'all' || !in_array($tab, ['quotes', 'contacts']) ? 'show active' : '' }}" id="allTab" role="tabpanel">
                    <div class="p-3 bg-light-primary border-bottom d-flex justify-content-between align-items-center">
                        <span class="font-weight-bold text-primary">
                            <i class="feather icon-info mr-1"></i> Showing incoming quote requests and contact inquiries in chronological order.
                        </span>
                        <small class="text-muted">Direct WhatsApp, Email &amp; Call quick actions available for each lead</small>
                    </div>

                    <div class="table-responsive">
                        <table class="table table-hover table-inquiry mb-0">
                            <thead>
                                <tr>
                                    <th>Client / Lead</th>
                                    <th>Type / Source</th>
                                    <th>Service / Subject</th>
                                    <th>Message / Requirements</th>
                                    <th>Received Date</th>
                                    <th class="text-center">Quick Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                {{-- Combine and sort latest 20 items --}}
                                @php
                                    $combined = collect();
                                    foreach($quotes as $q) {
                                        $combined->push((object)[
                                            'type' => 'quote',
                                            'id' => $q->id,
                                            'name' => $q->name,
                                            'email' => $q->email,
                                            'phone' => $q->phone,
                                            'topic' => $q->service ?? 'Project Estimate',
                                            'body' => $q->description,
                                            'created_at' => $q->created_at,
                                        ]);
                                    }
                                    foreach($contacts as $c) {
                                        $combined->push((object)[
                                            'type' => 'contact',
                                            'id' => $c->id,
                                            'name' => $c->name,
                                            'email' => $c->email,
                                            'phone' => $c->phone,
                                            'topic' => $c->subject ?? 'General Contact',
                                            'body' => $c->message,
                                            'created_at' => $c->created_at,
                                        ]);
                                    }
                                    $sortedCombined = $combined->sortByDesc('created_at');
                                @endphp

                                @forelse($sortedCombined as $item)
                                    @php
                                        $cleanPhone = preg_replace('/[^0-9]/', '', $item->phone ?? '');
                                        if (strlen($cleanPhone) === 10) {
                                            $cleanPhone = '91' . $cleanPhone;
                                        }
                                        $waText = rawurlencode("Hi {$item->name}, regarding your inquiry for {$item->topic} with Innovation Trove...");
                                        $waUrl = "https://wa.me/{$cleanPhone}?text={$waText}";
                                    @endphp
                                    <tr>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                <div class="avatar mr-2 bg-light-{{ $item->type === 'quote' ? 'success' : 'primary' }}" style="width: 38px; height: 38px; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-weight: 700;">
                                                    {{ strtoupper(substr($item->name, 0, 1)) }}
                                                </div>
                                                <div>
                                                    <div class="font-weight-bold text-dark" style="font-size: 14.5px;">{{ $item->name }}</div>
                                                    <small class="text-muted d-block">
                                                        <i class="feather icon-mail mr-25"></i>
                                                        <a href="mailto:{{ $item->email }}" class="text-muted">{{ $item->email }}</a>
                                                    </small>
                                                    <small class="text-muted d-block">
                                                        <i class="feather icon-phone mr-25"></i>
                                                        <a href="tel:{{ $item->phone }}" class="text-muted font-weight-semibold">{{ $item->phone }}</a>
                                                    </small>
                                                </div>
                                            </div>
                                        </td>
                                        <td>
                                            @if($item->type === 'quote')
                                                <span class="badge badge-light-success font-weight-bold p-1">
                                                    <i class="feather icon-file-text mr-25"></i> Project Quote
                                                </span>
                                                <small class="d-block text-muted mt-25">/get-quote</small>
                                            @else
                                                <span class="badge badge-light-primary font-weight-bold p-1">
                                                    <i class="feather icon-mail mr-25"></i> Contact Message
                                                </span>
                                                <small class="d-block text-muted mt-25">/contact-us</small>
                                            @endif
                                        </td>
                                        <td>
                                            <span class="font-weight-bold text-dark d-block">{{ $item->topic }}</span>
                                        </td>
                                        <td style="max-width: 320px;">
                                            <div class="text-muted" style="font-size: 13.5px; line-height: 20px;">
                                                {{ Str::limit($item->body, 90) }}
                                            </div>
                                            @if(strlen($item->body) > 90)
                                                <a href="javascript:void(0)" class="text-primary font-weight-semibold" data-toggle="modal" data-target="#msgModal-{{ $item->type }}-{{ $item->id }}" style="font-size: 12px;">
                                                    Read full message &rarr;
                                                </a>

                                                <!-- Full Message Modal -->
                                                <div class="modal fade" id="msgModal-{{ $item->type }}-{{ $item->id }}" tabindex="-1" role="dialog" aria-hidden="true">
                                                    <div class="modal-dialog modal-dialog-centered" role="document">
                                                        <div class="modal-content" style="border-radius: 12px; border: none;">
                                                            <div class="modal-header bg-light-primary">
                                                                <h5 class="modal-title font-weight-bold">
                                                                    {{ $item->type === 'quote' ? 'Project Quote Request' : 'Contact Message' }} — {{ $item->name }}
                                                                </h5>
                                                                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                                    <span aria-hidden="true">&times;</span>
                                                                </button>
                                                            </div>
                                                            <div class="modal-body p-4">
                                                                <div class="mb-3">
                                                                    <small class="text-muted d-block">Client Contact Details:</small>
                                                                    <strong>{{ $item->name }}</strong> &bull; <a href="mailto:{{ $item->email }}">{{ $item->email }}</a> &bull; <a href="tel:{{ $item->phone }}">{{ $item->phone }}</a>
                                                                </div>
                                                                <div class="mb-3">
                                                                    <small class="text-muted d-block">Requested Subject / Service:</small>
                                                                    <span class="badge badge-light-primary font-weight-bold" style="font-size: 13px;">{{ $item->topic }}</span>
                                                                </div>
                                                                <div class="p-3 bg-light rounded" style="font-size: 14px; line-height: 24px; color: #1e293b; white-space: pre-wrap;">{{ $item->body }}</div>
                                                            </div>
                                                            <div class="modal-footer bg-light">
                                                                @if(!empty($cleanPhone))
                                                                    <a href="{{ $waUrl }}" target="_blank" rel="noopener" class="btn btn-success btn-sm font-weight-bold">
                                                                        <i class="feather icon-message-circle mr-1"></i> WhatsApp Client
                                                                    </a>
                                                                @endif
                                                                <a href="mailto:{{ $item->email }}?subject=Regarding%20Your%20Inquiry%20with%20Innovation%20Trove" class="btn btn-primary btn-sm font-weight-bold">
                                                                    <i class="feather icon-mail mr-1"></i> Email Reply
                                                                </a>
                                                                <button type="button" class="btn btn-outline-secondary btn-sm" data-dismiss="modal">Close</button>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            @endif
                                        </td>
                                        <td>
                                            <span class="font-weight-bold text-dark d-block" style="font-size: 13px;">
                                                {{ $item->created_at ? $item->created_at->format('d M, Y') : 'Recent' }}
                                            </span>
                                            <small class="text-muted">
                                                {{ $item->created_at ? $item->created_at->format('h:i A') : '' }}
                                                ({{ $item->created_at ? $item->created_at->diffForHumans() : '' }})
                                            </small>
                                        </td>
                                        <td class="text-center">
                                            <div class="btn-group" role="group">
                                                @if(!empty($cleanPhone))
                                                    <a href="{{ $waUrl }}" target="_blank" rel="noopener" class="btn btn-sm btn-success px-2 font-weight-bold" title="Chat on WhatsApp">
                                                        <i class="feather icon-message-circle mr-25"></i> WhatsApp
                                                    </a>
                                                @endif
                                                <a href="mailto:{{ $item->email }}?subject=Regarding%20Your%20Inquiry%20with%20Innovation%20Trove" class="btn btn-sm btn-outline-primary px-2" title="Send Email">
                                                    <i class="feather icon-mail"></i>
                                                </a>
                                                <form action="{{ $item->type === 'quote' ? route('admin.inquiries.deleteQuote', $item->id) : route('admin.inquiries.deleteContact', $item->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure you want to delete this inquiry record?');">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-sm btn-outline-danger px-2" title="Delete">
                                                        <i class="feather icon-trash-2"></i>
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="text-center text-muted py-5">
                                            <i class="feather icon-inbox font-large-2 text-muted d-block mb-2"></i>
                                            <h5>No inquiries received yet</h5>
                                            <p class="mb-0">Whenever a user submits <strong>/contact-us</strong> or <strong>/get-quote</strong>, it will appear here immediately with email notifications.</p>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- TAB 2: PROJECT QUOTES (/get-quote) -->
                <div class="tab-pane fade {{ $tab === 'quotes' ? 'show active' : '' }}" id="quotesTab" role="tabpanel">
                    <div class="table-responsive">
                        <table class="table table-hover table-inquiry mb-0">
                            <thead>
                                <tr>
                                    <th>Client Name</th>
                                    <th>Service Needed</th>
                                    <th>Project Requirements</th>
                                    <th>Contact Details</th>
                                    <th>Date</th>
                                    <th class="text-center">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($quotes as $quote)
                                    @php
                                        $cleanPhone = preg_replace('/[^0-9]/', '', $quote->phone ?? '');
                                        if (strlen($cleanPhone) === 10) { $cleanPhone = '91' . $cleanPhone; }
                                        $waText = rawurlencode("Hi {$quote->name}, regarding your project quote request for {$quote->service} with Innovation Trove...");
                                        $waUrl = "https://wa.me/{$cleanPhone}?text={$waText}";
                                    @endphp
                                    <tr>
                                        <td>
                                            <div class="font-weight-bold text-dark">{{ $quote->name }}</div>
                                            <span class="badge badge-light-success font-weight-bold mt-25">Quote Lead</span>
                                        </td>
                                        <td>
                                            <span class="font-weight-bold text-primary">{{ $quote->service ?? 'Bespoke Software' }}</span>
                                        </td>
                                        <td style="max-width: 350px;">
                                            <div class="text-muted" style="font-size: 13.5px; line-height: 20px;">
                                                {{ Str::limit($quote->description, 110) }}
                                            </div>
                                        </td>
                                        <td>
                                            <a href="mailto:{{ $quote->email }}" class="d-block text-dark font-weight-semibold" style="font-size: 13px;">{{ $quote->email }}</a>
                                            <a href="tel:{{ $quote->phone }}" class="text-muted font-weight-semibold" style="font-size: 13px;">{{ $quote->phone }}</a>
                                        </td>
                                        <td>
                                            <small class="font-weight-bold d-block">{{ $quote->created_at ? $quote->created_at->format('d M, Y') : '' }}</small>
                                            <small class="text-muted">{{ $quote->created_at ? $quote->created_at->diffForHumans() : '' }}</small>
                                        </td>
                                        <td class="text-center">
                                            <div class="btn-group">
                                                @if(!empty($cleanPhone))
                                                    <a href="{{ $waUrl }}" target="_blank" rel="noopener" class="btn btn-sm btn-success px-2 font-weight-bold">
                                                        <i class="feather icon-message-circle mr-25"></i> WhatsApp
                                                    </a>
                                                @endif
                                                <a href="mailto:{{ $quote->email }}" class="btn btn-sm btn-outline-primary px-2">
                                                    <i class="feather icon-mail"></i>
                                                </a>
                                                <form action="{{ route('admin.inquiries.deleteQuote', $quote->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Delete this quote inquiry?');">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-sm btn-outline-danger px-2">
                                                        <i class="feather icon-trash-2"></i>
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="text-center text-muted py-4">No project quotes submitted yet.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    <div class="p-3">
                        {{ $quotes->links() }}
                    </div>
                </div>

                <!-- TAB 3: CONTACT MESSAGES (/contact-us) -->
                <div class="tab-pane fade {{ $tab === 'contacts' ? 'show active' : '' }}" id="contactsTab" role="tabpanel">
                    <div class="table-responsive">
                        <table class="table table-hover table-inquiry mb-0">
                            <thead>
                                <tr>
                                    <th>Sender Name</th>
                                    <th>Subject</th>
                                    <th>Message Body</th>
                                    <th>Contact Details</th>
                                    <th>Date</th>
                                    <th class="text-center">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($contacts as $contact)
                                    @php
                                        $cleanPhone = preg_replace('/[^0-9]/', '', $contact->phone ?? '');
                                        if (strlen($cleanPhone) === 10) { $cleanPhone = '91' . $cleanPhone; }
                                        $waText = rawurlencode("Hi {$contact->name}, regarding your message to Innovation Trove...");
                                        $waUrl = "https://wa.me/{$cleanPhone}?text={$waText}";
                                    @endphp
                                    <tr>
                                        <td>
                                            <div class="font-weight-bold text-dark">{{ $contact->name }}</div>
                                            <span class="badge badge-light-primary font-weight-bold mt-25">Contact Us</span>
                                        </td>
                                        <td>
                                            <span class="font-weight-bold text-dark">{{ $contact->subject ?? 'General Inquiry' }}</span>
                                        </td>
                                        <td style="max-width: 350px;">
                                            <div class="text-muted" style="font-size: 13.5px; line-height: 20px;">
                                                {{ Str::limit($contact->message, 110) }}
                                            </div>
                                        </td>
                                        <td>
                                            <a href="mailto:{{ $contact->email }}" class="d-block text-dark font-weight-semibold" style="font-size: 13px;">{{ $contact->email }}</a>
                                            <a href="tel:{{ $contact->phone }}" class="text-muted font-weight-semibold" style="font-size: 13px;">{{ $contact->phone }}</a>
                                        </td>
                                        <td>
                                            <small class="font-weight-bold d-block">{{ $contact->created_at ? $contact->created_at->format('d M, Y') : '' }}</small>
                                            <small class="text-muted">{{ $contact->created_at ? $contact->created_at->diffForHumans() : '' }}</small>
                                        </td>
                                        <td class="text-center">
                                            <div class="btn-group">
                                                @if(!empty($cleanPhone))
                                                    <a href="{{ $waUrl }}" target="_blank" rel="noopener" class="btn btn-sm btn-success px-2 font-weight-bold">
                                                        <i class="feather icon-message-circle mr-25"></i> WhatsApp
                                                    </a>
                                                @endif
                                                <a href="mailto:{{ $contact->email }}" class="btn btn-sm btn-outline-primary px-2">
                                                    <i class="feather icon-mail"></i>
                                                </a>
                                                <form action="{{ route('admin.inquiries.deleteContact', $contact->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Delete this contact message?');">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-sm btn-outline-danger px-2">
                                                        <i class="feather icon-trash-2"></i>
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="text-center text-muted py-4">No contact messages submitted yet.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    <div class="p-3">
                        {{ $contacts->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
