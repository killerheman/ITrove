@extends('admin.includes.layout')

@section('title', 'Dashboard')

@section('header-area')
    <link rel="stylesheet" type="text/css" href="{{ asset('backend/app-assets/css/pages/dashboard-analytics.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('backend/app-assets/css/pages/card-analytics.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
    <style>
        .stat-card { transition: all 0.3s ease; border: none; border-radius: 12px; }
        .stat-card:hover { transform: translateY(-4px); box-shadow: 0 8px 25px 0 rgba(0,0,0,0.08); }
        .stat-icon { width: 52px; height: 52px; display: flex; align-items: center; justify-content: center; border-radius: 12px; }
        .table-dashboard th { text-transform: uppercase; font-size: 0.78rem; letter-spacing: 0.5px; border-top: none !important; }
        .avatar-recent { width: 40px; height: 40px; border-radius: 50%; object-fit: cover; border: 2px solid #fff; box-shadow: 0 2px 4px rgba(0,0,0,0.1); }
        .welcome-banner {
            background: linear-gradient(135deg, #000279 0%, #171d9d 100%);
            border-radius: 14px;
            color: #ffffff;
            padding: 24px 30px;
            margin-bottom: 25px;
            box-shadow: 0 6px 20px rgba(0, 2, 121, 0.15);
        }
    </style>
@endsection

@section('content')
    <div class="content-body">
        <!-- Welcome Hero Banner -->
        <div class="welcome-banner d-flex justify-content-between align-items-center flex-wrap">
            <div>
                <h3 class="text-white font-weight-bold mb-1">
                    Innovation Trove Command Center
                </h3>
                <p class="mb-0 text-white-50" style="font-size: 14px;">
                    Manage your agency services, global portfolio case studies, blogs, client inquiries, and platform access.
                </p>
            </div>
            <div class="mt-2 mt-md-0">
                <a href="{{ route('admin.lead.index') }}" class="btn btn-success text-white mr-1 shadow-sm font-weight-bold">
                    <i class="feather icon-phone-call mr-1"></i> Lead CRM @if($stats['leads_today'] > 0) <span class="badge badge-danger ml-50">{{ $stats['leads_today'] }} Today</span> @endif
                </a>
                <a href="{{ route('admin.work.create') }}" class="btn btn-warning text-white mr-1 shadow-sm">
                    <i class="feather icon-plus mr-1"></i> Add Case Study
                </a>
                <a href="{{ route('home') }}" target="_blank" class="btn btn-outline-light">
                    <i class="feather icon-external-link mr-1"></i> Live Website
                </a>
            </div>
        </div>

        <!-- Primary Stats Row -->
        <div class="row">
            <div class="col-xl-3 col-md-6 col-12">
                <div class="card stat-card shadow-sm">
                    <div class="card-body d-flex align-items-center">
                        <div class="stat-icon bg-light-primary mr-2">
                            <i class="feather icon-layers text-primary font-medium-5"></i>
                        </div>
                        <div>
                            <h2 class="text-bold-700 mb-0" style="color: #000279;">{{ $stats['services'] }}</h2>
                            <p class="text-muted mb-0 font-weight-semibold">Active Services</p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-xl-3 col-md-6 col-12">
                <div class="card stat-card shadow-sm">
                    <div class="card-body d-flex align-items-center">
                        <div class="stat-icon bg-light-success mr-2">
                            <i class="feather icon-briefcase text-success font-medium-5"></i>
                        </div>
                        <div>
                            <h2 class="text-bold-700 mb-0" style="color: #28c76f;">{{ $stats['works'] }}</h2>
                            <p class="text-muted mb-0 font-weight-semibold">Portfolio Items</p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-xl-3 col-md-6 col-12">
                <div class="card stat-card shadow-sm">
                    <div class="card-body d-flex align-items-center">
                        <div class="stat-icon bg-light-warning mr-2">
                            <i class="feather icon-mail text-warning font-medium-5"></i>
                        </div>
                        <div>
                            <h2 class="text-bold-700 mb-0" style="color: #ff9f43;">{{ $stats['contacts'] ?? 0 }}</h2>
                            <p class="text-muted mb-0 font-weight-semibold">Client Inquiries</p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-xl-3 col-md-6 col-12">
                <div class="card stat-card shadow-sm">
                    <div class="card-body d-flex align-items-center">
                        <div class="stat-icon bg-light-info mr-2">
                            <i class="feather icon-file-text text-info font-medium-5"></i>
                        </div>
                        <div>
                            <h2 class="text-bold-700 mb-0" style="color: #00cfe8;">{{ $stats['blogs'] }}</h2>
                            <p class="text-muted mb-0 font-weight-semibold">Published Blogs</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Secondary Stats Row -->
        <div class="row">
            <div class="col-xl-4 col-md-4 col-12">
                <div class="card stat-card shadow-sm">
                    <div class="card-body d-flex align-items-center">
                        <div class="stat-icon bg-light-danger mr-2">
                            <i class="feather icon-users text-danger font-medium-5"></i>
                        </div>
                        <div>
                            <h2 class="text-bold-700 mb-0">{{ $stats['users'] }}</h2>
                            <p class="text-muted mb-0">System Administrators</p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-xl-4 col-md-4 col-12">
                <div class="card stat-card shadow-sm">
                    <div class="card-body d-flex align-items-center">
                        <div class="stat-icon bg-light-secondary mr-2">
                            <i class="feather icon-tag text-secondary font-medium-5"></i>
                        </div>
                        <div>
                            <h2 class="text-bold-700 mb-0">{{ $stats['pricing'] }}</h2>
                            <p class="text-muted mb-0">Pricing Tiers</p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-xl-4 col-md-4 col-12">
                <div class="card stat-card shadow-sm">
                    <div class="card-body d-flex align-items-center">
                        <div class="stat-icon bg-light-primary mr-2">
                            <i class="feather icon-award text-primary font-medium-5"></i>
                        </div>
                        <div>
                            <h2 class="text-bold-700 mb-0">{{ $stats['students'] }}</h2>
                            <p class="text-muted mb-0">Enrolled Students</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Lead CRM Quick View Section -->
        <div class="row">
            <div class="col-12">
                <div class="card shadow-sm" style="border-radius: 12px; border-left: 5px solid #25d366;">
                    <div class="card-header border-bottom d-flex justify-content-between align-items-center">
                        <h4 class="card-title mb-0" style="font-weight: 700; color: #000279;">
                            <i class="feather icon-phone-call mr-1 text-success"></i> WhatsApp & Ad Lead Enquiries
                        </h4>
                        <div>
                            <a href="{{ route('admin.lead.index', ['view' => 'today']) }}" class="badge badge-light-danger p-50 mr-1 font-weight-bold" style="font-size: 12px;">
                                📌 {{ $stats['leads_today'] }} Contact Today
                            </a>
                            <a href="{{ route('admin.lead.index') }}" class="btn btn-sm btn-primary waves-effect waves-light font-weight-bold">
                                View Lead Center <i class="feather icon-arrow-right ml-25"></i>
                            </a>
                        </div>
                    </div>
                    <div class="card-body pt-2 pb-0">
                        <div class="table-responsive">
                            <table class="table table-hover mb-0">
                                <thead>
                                    <tr>
                                        <th>Lead Name</th>
                                        <th>Campaign / Product</th>
                                        <th>Status</th>
                                        <th>Priority</th>
                                        <th>Next Contact Date</th>
                                        <th>Quick WhatsApp Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($recentLeads as $lead)
                                        <tr class="{{ $lead->isScheduledToday() ? 'table-warning' : ($lead->isOverdue() ? 'table-danger' : '') }}">
                                            <td>
                                                <div class="font-weight-bold text-dark">{{ $lead->name }}</div>
                                                <small class="text-muted"><i class="feather icon-phone mr-25"></i>{{ $lead->phone }}</small>
                                            </td>
                                            <td>
                                                <span class="badge badge-light-primary font-weight-bold">{{ $lead->product_campaign }}</span>
                                            </td>
                                            <td>
                                                <span class="badge {{ $lead->status_badge_class }}">{{ $lead->status }}</span>
                                            </td>
                                            <td>
                                                <span class="badge {{ $lead->priority_badge_class }}">{{ $lead->priority }}</span>
                                            </td>
                                            <td>
                                                @if($lead->next_followup_date)
                                                    <small class="font-weight-bold {{ $lead->isScheduledToday() ? 'text-danger' : '' }}">
                                                        {{ $lead->isScheduledToday() ? '📌 TODAY' : $lead->next_followup_date->format('d M, h:i A') }}
                                                    </small>
                                                @else
                                                    <small class="text-muted">Not set</small>
                                                @endif
                                            </td>
                                            <td>
                                                <a href="{{ $lead->whatsapp_url }}" target="_blank" rel="noopener" class="btn btn-xs btn-success font-weight-bold">
                                                    <i class="feather icon-message-circle mr-1"></i> Chat
                                                </a>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="6" class="text-center text-muted py-2">
                                                No leads added yet. <a href="{{ route('admin.lead.index') }}" class="font-weight-bold">Add first lead now</a>.
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Tables Section -->
        <div class="row">
            <!-- Recent Inquiries & Quotes -->
            <div class="col-lg-7 col-12">
                <div class="card shadow-sm" style="border-radius: 12px;">
                    <div class="card-header border-bottom d-flex justify-content-between align-items-center flex-wrap">
                        <div class="d-flex align-items-center">
                            <h4 class="card-title mb-0 mr-2" style="font-weight: 700; color: #1c2d52;">
                                <i class="feather icon-inbox mr-1 text-primary"></i> Client Inquiries &amp; Quotes
                            </h4>
                            <span class="badge badge-light-primary font-weight-bold">
                                {{ ($stats['contacts'] ?? 0) + ($stats['enquiries'] ?? 0) }} Total
                            </span>
                        </div>
                        <div class="mt-1 mt-sm-0">
                            <a href="{{ route('admin.inquiries.index') }}" class="btn btn-sm btn-primary font-weight-bold">
                                View Full Inquiries Hub <i class="feather icon-arrow-right ml-25"></i>
                            </a>
                        </div>
                    </div>
                    <div class="card-body pt-2">
                        <ul class="nav nav-tabs nav-fill mb-2" id="dashInquiryTabs" role="tablist">
                            <li class="nav-item">
                                <a class="nav-link active font-weight-bold" id="dash-contacts-tab" data-toggle="tab" href="#dashContacts" role="tab" style="font-size: 13px;">
                                    <i class="feather icon-mail mr-25"></i> Contact Messages ({{ count($recentContacts) }})
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link font-weight-bold" id="dash-quotes-tab" data-toggle="tab" href="#dashQuotes" role="tab" style="font-size: 13px;">
                                    <i class="feather icon-file-text mr-25"></i> Quote Requests ({{ count($recentEnquiries) }})
                                </a>
                            </li>
                        </ul>

                        <div class="tab-content" id="dashInquiryTabContent">
                            <!-- Contact Messages Tab -->
                            <div class="tab-pane fade show active" id="dashContacts" role="tabpanel">
                                <div class="table-responsive">
                                    <table class="table table-hover table-dashboard mb-0">
                                        <thead>
                                            <tr>
                                                <th>Sender</th>
                                                <th>Phone / WhatsApp</th>
                                                <th>Subject</th>
                                                <th>Date</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @forelse($recentContacts as $contact)
                                                @php
                                                    $cleanPhone = preg_replace('/[^0-9]/', '', $contact->phone ?? '');
                                                    if (strlen($cleanPhone) === 10) { $cleanPhone = '91' . $cleanPhone; }
                                                    $waText = rawurlencode("Hi {$contact->name}, regarding your inquiry with Innovation Trove...");
                                                    $waUrl = "https://wa.me/{$cleanPhone}?text={$waText}";
                                                @endphp
                                                <tr>
                                                    <td>
                                                        <div class="font-weight-bold text-dark">{{ $contact->name }}</div>
                                                        <small class="text-muted"><a href="mailto:{{ $contact->email }}" class="text-muted">{{ $contact->email }}</a></small>
                                                    </td>
                                                    <td>
                                                        <small class="font-weight-semibold d-block">{{ $contact->phone }}</small>
                                                        @if(!empty($cleanPhone))
                                                            <a href="{{ $waUrl }}" target="_blank" rel="noopener" class="badge badge-light-success font-weight-bold">
                                                                <i class="feather icon-message-circle mr-25"></i> WhatsApp
                                                            </a>
                                                        @endif
                                                    </td>
                                                    <td>
                                                        <span class="badge badge-light-info">{{ Str::limit($contact->subject ?? 'Inquiry', 18) }}</span>
                                                    </td>
                                                    <td>
                                                        <small class="text-muted">{{ $contact->created_at ? $contact->created_at->format('d M, Y') : 'Recent' }}</small>
                                                    </td>
                                                </tr>
                                            @empty
                                                <tr>
                                                    <td colspan="4" class="text-center text-muted py-3">
                                                        <i class="feather icon-check-circle text-success font-large-1 d-block mb-1"></i>
                                                        No contact messages submitted yet.
                                                    </td>
                                                </tr>
                                            @endforelse
                                        </tbody>
                                    </table>
                                </div>
                            </div>

                            <!-- Quote Requests Tab -->
                            <div class="tab-pane fade" id="dashQuotes" role="tabpanel">
                                <div class="table-responsive">
                                    <table class="table table-hover table-dashboard mb-0">
                                        <thead>
                                            <tr>
                                                <th>Client</th>
                                                <th>Service Needed</th>
                                                <th>Scope Snippet</th>
                                                <th>Action</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @forelse($recentEnquiries as $enquiry)
                                                @php
                                                    $cleanPhone = preg_replace('/[^0-9]/', '', $enquiry->phone ?? '');
                                                    if (strlen($cleanPhone) === 10) { $cleanPhone = '91' . $cleanPhone; }
                                                    $waText = rawurlencode("Hi {$enquiry->name}, regarding your project quote for {$enquiry->service} with Innovation Trove...");
                                                    $waUrl = "https://wa.me/{$cleanPhone}?text={$waText}";
                                                @endphp
                                                <tr>
                                                    <td>
                                                        <div class="font-weight-bold text-dark">{{ $enquiry->name }}</div>
                                                        <small class="text-muted">{{ $enquiry->email }}</small>
                                                    </td>
                                                    <td>
                                                        <span class="badge badge-light-success font-weight-bold">{{ $enquiry->service ?? 'Bespoke' }}</span>
                                                    </td>
                                                    <td style="max-width: 220px;">
                                                        <small class="text-muted d-block text-truncate">{{ Str::limit($enquiry->description, 50) }}</small>
                                                    </td>
                                                    <td>
                                                        @if(!empty($cleanPhone))
                                                            <a href="{{ $waUrl }}" target="_blank" rel="noopener" class="btn btn-xs btn-success font-weight-bold">
                                                                <i class="feather icon-message-circle mr-25"></i> WhatsApp
                                                            </a>
                                                        @endif
                                                    </td>
                                                </tr>
                                            @empty
                                                <tr>
                                                    <td colspan="4" class="text-center text-muted py-3">
                                                        <i class="feather icon-check-circle text-success font-large-1 d-block mb-1"></i>
                                                        No quote requests submitted yet.
                                                    </td>
                                                </tr>
                                            @endforelse
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Recent Work Highlights -->
            <div class="col-lg-5 col-12">
                <div class="card shadow-sm" style="border-radius: 12px;">
                    <div class="card-header border-bottom d-flex justify-content-between align-items-center">
                        <h4 class="card-title mb-0" style="font-weight: 700; color: #1c2d52;">
                            <i class="feather icon-star mr-1 text-warning"></i> Latest Portfolio Case Studies
                        </h4>
                        <a href="{{ route('admin.work.index') }}" class="btn btn-sm btn-outline-primary">Manage</a>
                    </div>
                    <div class="card-body pt-2">
                        <ul class="list-group list-group-flush">
                            @forelse($recentWorks as $work)
                                <li class="list-group-item d-flex align-items-center px-0 border-0 mb-1">
                                    <img src="{{ asset('storage/' . $work->image) }}" class="rounded mr-2" style="width: 48px; height: 48px; object-fit: cover; border: 1px solid #edf2f7;" onerror="this.src='{{ asset('frontend/assets/images/gallery/project-1.jpg') }}'">
                                    <div class="flex-grow-1" style="min-width: 0;">
                                        <div class="font-weight-bold text-truncate mb-0" style="font-size: 14px;">{{ $work->title }}</div>
                                        <small class="text-muted text-truncate d-block">{{ $work->technology }}</small>
                                    </div>
                                    <div class="badge badge-pill badge-light-primary ml-2">
                                        {{ $work->created_at ? $work->created_at->diffForHumans() : 'Active' }}
                                    </div>
                                </li>
                            @empty
                                <li class="list-group-item text-center text-muted py-2">No work items found</li>
                            @endforelse
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
