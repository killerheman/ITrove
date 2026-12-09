@extends('user.includes.master')

@section('meta_title', 'ITrove Bill - Smart Cloud GST Invoicing & Accounting Software')
@section('meta_keywords', 'itrove bill, cloud gst billing software india, e-invoicing software, e-way bill generation, whatsapp invoice software, small business accounting software, tally alternative cloud')
@section('meta_description', 'ITrove Bill is an intuitive, compliant cloud GST invoicing and accounting platform by Innovation Trove. 15-second invoices, automated WhatsApp reminders, UPI QR, and direct E-Way bills. Visit itrovebill.com.')
@section('title', 'ITrove Bill - Smart Cloud Billing & Accounting')

@section('content')
<!-- Page Header Banner -->
<section class="page-title centred" style="background: linear-gradient(135deg, #000140 0%, #000279 100%);">
    <div class="pattern-layer" style="background-image: url({{ asset('frontend/assets/images/shape/shape-87.png') }}); opacity: 0.15;"></div>
    <div class="auto-container">
        <div class="content-box">
            <span class="badge badge-pill px-3 py-2 mb-3" style="background: rgba(255,255,255,0.16); color: #ffffff; font-size: 11px; font-weight: 700; letter-spacing: 1px; text-transform: uppercase; border: 1px solid rgba(255,255,255,0.24);">
                FLAGSHIP FINTECH &bull; CLOUD ACCOUNTING SUITE
            </span>
            <h1 style="font-size: 42px; font-weight: 800; color: #ffffff; margin-bottom: 10px;">ITrove Bill</h1>
            <p style="color: #e2e8f0; font-size: 18px; max-width: 750px; margin: 0 auto 20px;">
                The Effortless GST Invoicing, E-Way Bill &amp; Financial Ledger Platform for Modern Indian Enterprises &amp; Global Agencies.
            </p>
            <ul class="bread-crumb clearfix">
                <li><a href="{{ route('home') }}" style="color: #cbd5e1;">Home</a></li>
                <li><a href="{{ route('products.index') }}" style="color: #cbd5e1;">Products</a></li>
                <li style="color: #fb9506;">ITrove Bill</li>
            </ul>
        </div>
    </div>
</section>

<!-- Product Hero Showcase Strip -->
<section class="product-hero-strip py-5" style="background: #ffffff; border-bottom: 1px solid #e2e8f0;">
    <div class="auto-container">
        <div class="row align-items-center clearfix">
            <div class="col-lg-6 col-md-12 col-sm-12 mb-4 mb-lg-0">
                <div class="hero-content pr-lg-4">
                    <div class="d-flex align-items-center mb-3 flex-wrap">
                        <span class="badge px-3 py-1 font-weight-bold mr-2 mb-2" style="background: #000279; color: #ffffff; font-size: 12px;">
                            <i class="fas fa-file-invoice mr-1"></i> GST &amp; ACCOUNTING
                        </span>
                        <span class="badge px-3 py-1 font-weight-bold mr-2 mb-2" style="background: #eef0ff; color: #000279; border: 1px solid rgba(0, 2, 121, 0.16); font-size: 12px;">
                            <i class="fas fa-qrcode mr-1"></i> DYNAMIC UPI QR
                        </span>
                        <span class="badge px-3 py-1 font-weight-bold mb-2" style="background: #eef0ff; color: #000279; border: 1px solid rgba(0, 2, 121, 0.16); font-size: 12px;">
                            <i class="fas fa-truck mr-1"></i> NIC E-WAY BILL READY
                        </span>
                    </div>

                    <h2 style="font-size: 32px; font-weight: 800; color: #0f172a; line-height: 1.3; margin-bottom: 18px;">
                        Create Invoices in 15 Seconds &amp; Collect Payments 3x Faster
                    </h2>

                    <p style="font-size: 16px; line-height: 27px; color: #475569; margin-bottom: 25px;">
                        <strong>ITrove Bill</strong> is designed to take the friction out of corporate accounting. Generate GST-compliant invoices with automatic tax rate calculation, dispatch WhatsApp reminders with embedded UPI QR codes, track overdue client balances, and generate government E-Way bills in one click.
                    </p>

                    <div class="row mb-4">
                        <div class="col-sm-6 mb-3">
                            <div class="d-flex align-items-start">
                                <div class="icon-circle mr-3" style="width: 36px; height: 36px; border-radius: 50%; background: #eef0ff; color: #000279; display: flex; align-items: center; justify-content: center; font-size: 16px; flex-shrink: 0;">
                                    <i class="fas fa-receipt"></i>
                                </div>
                                <div>
                                    <h5 style="font-size: 15px; font-weight: 700; color: #1e293b; margin-bottom: 2px;">15-Sec GST Invoicing</h5>
                                    <p style="font-size: 13px; color: #64748b; margin: 0; line-height: 18px;">Auto CGST/SGST/IGST calculation based on customer state.</p>
                                </div>
                            </div>
                        </div>

                        <div class="col-sm-6 mb-3">
                            <div class="d-flex align-items-start">
                                <div class="icon-circle mr-3" style="width: 36px; height: 36px; border-radius: 50%; background: #eef0ff; color: #000279; display: flex; align-items: center; justify-content: center; font-size: 16px; flex-shrink: 0;">
                                    <i class="fab fa-whatsapp"></i>
                                </div>
                                <div>
                                    <h5 style="font-size: 15px; font-weight: 700; color: #1e293b; margin-bottom: 2px;">WhatsApp Pay Reminders</h5>
                                    <p style="font-size: 13px; color: #64748b; margin: 0; line-height: 18px;">Automated payment reminders with dynamic UPI QR codes.</p>
                                </div>
                            </div>
                        </div>

                        <div class="col-sm-6 mb-3">
                            <div class="d-flex align-items-start">
                                <div class="icon-circle mr-3" style="width: 36px; height: 36px; border-radius: 50%; background: #eef0ff; color: #000279; display: flex; align-items: center; justify-content: center; font-size: 16px; flex-shrink: 0;">
                                    <i class="fas fa-shield-alt"></i>
                                </div>
                                <div>
                                    <h5 style="font-size: 15px; font-weight: 700; color: #1e293b; margin-bottom: 2px;">Govt E-Way Bill &amp; IRN</h5>
                                    <p style="font-size: 13px; color: #64748b; margin: 0; line-height: 18px;">Direct NIC portal integration for single-click dispatch generation.</p>
                                </div>
                            </div>
                        </div>

                        <div class="col-sm-6 mb-3">
                            <div class="d-flex align-items-start">
                                <div class="icon-circle mr-3" style="width: 36px; height: 36px; border-radius: 50%; background: #eef0ff; color: #000279; display: flex; align-items: center; justify-content: center; font-size: 16px; flex-shrink: 0;">
                                    <i class="fas fa-globe"></i>
                                </div>
                                <div>
                                    <h5 style="font-size: 15px; font-weight: 700; color: #1e293b; margin-bottom: 2px;">Multi-Currency Ready</h5>
                                    <p style="font-size: 13px; color: #64748b; margin: 0; line-height: 18px;">Bill overseas clients in USD, EUR, GBP, AED with FIRC tracking.</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Direct Actions -->
                    <div class="d-flex align-items-center flex-wrap pt-2">
                        <a href="https://itrovebill.com/" target="_blank" rel="noopener noreferrer" class="theme-btn btn-ten mr-3 mb-2" style="padding: 12px 28px; font-size: 15px;">
                            Launch itrovebill.com <i class="fas fa-external-link-alt ml-1"></i>
                        </a>
                        <a href="{{ route('get-quote') }}" class="btn mb-2 font-weight-bold" style="padding: 11px 24px; font-size: 15px; border-radius: 8px; border: 2px solid #000279; color: #000279; background: transparent;">
                            Request Free Accounting Demo <i class="fas fa-chart-line ml-1"></i>
                        </a>
                    </div>
                </div>
            </div>

            <!-- Graphic Preview -->
            <div class="col-lg-6 col-md-12 col-sm-12">
                <div class="product-visual-card shadow-lg rounded" style="border: 1px solid #cbd5e1; background: #ffffff; overflow: hidden; position: relative;">
                    <div class="mockup-header px-4 py-2 d-flex align-items-center justify-content-between" style="background: #000279; color: #ffffff;">
                        <div class="d-flex align-items-center">
                            <span class="badge badge-pill mr-2" style="font-size: 10px; font-weight: 800; background: rgba(255,255,255,0.16); color: #ffffff; border: 1px solid rgba(255,255,255,0.24);">GST VERIFIED</span>
                            <span style="font-size: 13px; font-weight: 600; letter-spacing: 0.5px;">itrovebill.com &bull; Enterprise Tax Document Engine</span>
                        </div>
                        <div style="font-size: 12px; color: #cbd5e1;">
                            <i class="fas fa-check-double mr-1"></i> NIC API Connected
                        </div>
                    </div>
                    <img src="{{ asset('frontend/assets/images/products/bill-invoice-mockup.svg') }}" alt="ITrove Bill GST Invoice UI Mockup" style="width: 100%; height: auto; display: block;">
                    <div class="mockup-footer p-3 text-center" style="background: #f8fafc; border-top: 1px solid #e2e8f0;">
                        <span style="font-size: 13px; color: #475569; font-weight: 600;">
                            <i class="fas fa-file-pdf mr-1" style="color: #000279;"></i> High-Resolution Vector PDF Invoices with Dynamic UPI QR Code
                        </span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Quick Impact Metrics Strip -->
<section class="py-4" style="background: #000140; color: #ffffff;">
    <div class="auto-container">
        <div class="row text-center clearfix">
            <div class="col-lg-3 col-md-6 col-sm-6 mb-3 mb-lg-0">
                <div class="metric-item">
                    <h3 style="font-size: 36px; font-weight: 800; color: #ffffff; margin-bottom: 2px;">15s</h3>
                    <p style="color: #cbd5e1; font-size: 14px; margin: 0;">Average Invoice Creation Time</p>
                </div>
            </div>
            <div class="col-lg-3 col-md-6 col-sm-6 mb-3 mb-lg-0">
                <div class="metric-item">
                    <h3 style="font-size: 36px; font-weight: 800; color: #ffffff; margin-bottom: 2px;">3x</h3>
                    <p style="color: #cbd5e1; font-size: 14px; margin: 0;">Faster Receivables Collection</p>
                </div>
            </div>
            <div class="col-lg-3 col-md-6 col-sm-6 mb-3 mb-lg-0">
                <div class="metric-item">
                    <h3 style="font-size: 36px; font-weight: 800; color: #ffffff; margin-bottom: 2px;">100%</h3>
                    <p style="color: #cbd5e1; font-size: 14px; margin: 0;">GST Portal &amp; IRN Compliant</p>
                </div>
            </div>
            <div class="col-lg-3 col-md-6 col-sm-6">
                <div class="metric-item">
                    <h3 style="font-size: 36px; font-weight: 800; color: #ffffff; margin-bottom: 2px;">0%</h3>
                    <p style="color: #cbd5e1; font-size: 14px; margin: 0;">Manual Math Errors</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Deep Dive Core Modules Grid -->
<section class="py-5" style="background: #f8fafc;">
    <div class="auto-container">
        <div class="sec-title style-two centred mb-5">
            <h5 style="color: #000279; font-size: 12px; font-weight: 800; letter-spacing: 1.5px; text-transform: uppercase;">FINANCIAL CLOUD CAPABILITIES</h5>
            <h2 style="font-size: 34px; font-weight: 800; color: #0f172a; margin-bottom: 10px;">Everything Modern Businesses Need to Bill &amp; Reconcile</h2>
            <div class="divider" style="background-image: url({{ asset('frontend/assets/images/icons/divider-1.png') }});"></div>
            <p style="max-width: 750px; margin: 0 auto; color: #64748b; font-size: 15px;">
                Replace clunky legacy software with a beautiful, fast cloud experience built for founders, finance teams, and chartered accountants.
            </p>
        </div>

        <div class="row clearfix">
            <!-- Module 1 -->
            <div class="col-lg-4 col-md-6 col-sm-12 mb-4">
                <div class="module-card p-4 rounded shadow-sm bg-white h-100" style="border: 1px solid #e2e8f0; border-top: 4px solid #000279; transition: transform 0.2s ease;">
                    <div class="d-flex align-items-center mb-3">
                        <div style="width: 44px; height: 44px; border-radius: 8px; background: #eef0ff; color: #000279; display: flex; align-items: center; justify-content: center; font-size: 20px;" class="mr-3">
                            <i class="fas fa-file-invoice"></i>
                        </div>
                        <h4 style="font-size: 18px; font-weight: 700; color: #0f172a; margin: 0;">GST-Compliant Invoicing</h4>
                    </div>
                    <p style="font-size: 14px; color: #64748b; line-height: 22px; margin-bottom: 15px;">
                        Create beautiful, branded tax invoices with customizable headers, authorized signatory stamps, bank details, and automated HSN/SAC code lookup.
                    </p>
                    <ul style="font-size: 13px; color: #334155; line-height: 22px; padding-left: 18px; list-style: disc;">
                        <li>Intra-state (CGST + SGST) vs Inter-state (IGST) auto detection</li>
                        <li>Reverse Charge Mechanism (RCM) support</li>
                        <li>Automated round-off and amount in words</li>
                    </ul>
                </div>
            </div>

            <!-- Module 2 -->
            <div class="col-lg-4 col-md-6 col-sm-12 mb-4">
                <div class="module-card p-4 rounded shadow-sm bg-white h-100" style="border: 1px solid #e2e8f0; border-top: 4px solid #000279; transition: transform 0.2s ease;">
                    <div class="d-flex align-items-center mb-3">
                        <div style="width: 44px; height: 44px; border-radius: 8px; background: #eef0ff; color: #000279; display: flex; align-items: center; justify-content: center; font-size: 20px;" class="mr-3">
                            <i class="fas fa-qrcode"></i>
                        </div>
                        <h4 style="font-size: 18px; font-weight: 700; color: #0f172a; margin: 0;">Dynamic UPI QR Code on Invoices</h4>
                    </div>
                    <p style="font-size: 14px; color: #64748b; line-height: 22px; margin-bottom: 15px;">
                        Every generated invoice PDF carries a dynamic UPI QR code with the exact invoice balance pre-filled. Clients simply scan via GPay, PhonePe, or Paytm to pay immediately.
                    </p>
                    <ul style="font-size: 13px; color: #334155; line-height: 22px; padding-left: 18px; list-style: disc;">
                        <li>Zero payment gateway commission option</li>
                        <li>Instant bank settlement directly to your account</li>
                        <li>Auto-reconciliation upon transaction confirmation</li>
                    </ul>
                </div>
            </div>

            <!-- Module 3 -->
            <div class="col-lg-4 col-md-6 col-sm-12 mb-4">
                <div class="module-card p-4 rounded shadow-sm bg-white h-100" style="border: 1px solid #e2e8f0; border-top: 4px solid #000279; transition: transform 0.2s ease;">
                    <div class="d-flex align-items-center mb-3">
                        <div style="width: 44px; height: 44px; border-radius: 8px; background: #eef0ff; color: #000279; display: flex; align-items: center; justify-content: center; font-size: 20px;" class="mr-3">
                            <i class="fas fa-truck-loading"></i>
                        </div>
                        <h4 style="font-size: 18px; font-weight: 700; color: #0f172a; margin: 0;">NIC E-Way Bill &amp; E-Invoicing (IRN)</h4>
                    </div>
                    <p style="font-size: 14px; color: #64748b; line-height: 22px; margin-bottom: 15px;">
                        Never login to separate government portals again. Generate valid 12-digit E-Way Bill numbers and IRN QR codes directly from your active invoice screen with 1 click.
                    </p>
                    <ul style="font-size: 13px; color: #334155; line-height: 22px; padding-left: 18px; list-style: disc;">
                        <li>Direct GSP integration with Govt. NIC portal</li>
                        <li>Vehicle number update &amp; validity extension</li>
                        <li>Print combined Invoice + E-Way Bill PDF</li>
                    </ul>
                </div>
            </div>

            <!-- Module 4 -->
            <div class="col-lg-4 col-md-6 col-sm-12 mb-4">
                <div class="module-card p-4 rounded shadow-sm bg-white h-100" style="border: 1px solid #e2e8f0; border-top: 4px solid #000279; transition: transform 0.2s ease;">
                    <div class="d-flex align-items-center mb-3">
                        <div style="width: 44px; height: 44px; border-radius: 8px; background: #eef0ff; color: #000279; display: flex; align-items: center; justify-content: center; font-size: 20px;" class="mr-3">
                            <i class="fas fa-book"></i>
                        </div>
                        <h4 style="font-size: 18px; font-weight: 700; color: #0f172a; margin: 0;">Party Ledgers &amp; Age-wise Aging</h4>
                    </div>
                    <p style="font-size: 14px; color: #64748b; line-height: 22px; margin-bottom: 15px;">
                        Maintain pristine account statements for every customer and vendor. Track 30-day, 60-day, and 90-day overdue receivables to protect company cash flow.
                    </p>
                    <ul style="font-size: 13px; color: #334155; line-height: 22px; padding-left: 18px; list-style: disc;">
                        <li>Single-click party account statement export</li>
                        <li>Credit limit warnings for high-risk accounts</li>
                        <li>Debit notes &amp; credit notes adjustment</li>
                    </ul>
                </div>
            </div>

            <!-- Module 5 -->
            <div class="col-lg-4 col-md-6 col-sm-12 mb-4">
                <div class="module-card p-4 rounded shadow-sm bg-white h-100" style="border: 1px solid #e2e8f0; border-top: 4px solid #000279; transition: transform 0.2s ease;">
                    <div class="d-flex align-items-center mb-3">
                        <div style="width: 44px; height: 44px; border-radius: 8px; background: #eef0ff; color: #000279; display: flex; align-items: center; justify-content: center; font-size: 20px;" class="mr-3">
                            <i class="fas fa-file-contract"></i>
                        </div>
                        <h4 style="font-size: 18px; font-weight: 700; color: #0f172a; margin: 0;">Quotations &amp; Delivery Challans</h4>
                    </div>
                    <p style="font-size: 14px; color: #64748b; line-height: 22px; margin-bottom: 15px;">
                        Send professional business estimates and proforma invoices. Once accepted by your client, convert them into final tax invoices with a single click.
                    </p>
                    <ul style="font-size: 13px; color: #334155; line-height: 22px; padding-left: 18px; list-style: disc;">
                        <li>1-click Quotation to Tax Invoice conversion</li>
                        <li>Delivery challans for goods dispatched on approval</li>
                        <li>Vendor Purchase Orders (PO) management</li>
                    </ul>
                </div>
            </div>

            <!-- Module 6 -->
            <div class="col-lg-4 col-md-6 col-sm-12 mb-4">
                <div class="module-card p-4 rounded shadow-sm bg-white h-100" style="border: 1px solid #e2e8f0; border-top: 4px solid #000279; transition: transform 0.2s ease;">
                    <div class="d-flex align-items-center mb-3">
                        <div style="width: 44px; height: 44px; border-radius: 8px; background: #eef0ff; color: #000279; display: flex; align-items: center; justify-content: center; font-size: 20px;" class="mr-3">
                            <i class="fas fa-calculator"></i>
                        </div>
                        <h4 style="font-size: 18px; font-weight: 700; color: #0f172a; margin: 0;">GSTR-1, GSTR-3B &amp; CA Reports</h4>
                    </div>
                    <p style="font-size: 14px; color: #64748b; line-height: 22px; margin-bottom: 15px;">
                        File taxes on time without sleepless nights. Export JSON and Excel files pre-formatted for direct upload into the GST offline tool or government portal.
                    </p>
                    <ul style="font-size: 13px; color: #334155; line-height: 22px; padding-left: 18px; list-style: disc;">
                        <li>GSTR-1 B2B, B2CL, B2CS table breakdown</li>
                        <li>Profit &amp; Loss (P&amp;L) and Balance Sheet summaries</li>
                        <li>Dedicated view-only login access for your CA</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- FAQs Section -->
<section class="py-5" style="background: #ffffff; border-bottom: 1px solid #e2e8f0;">
    <div class="auto-container">
        <div class="sec-title style-two centred mb-5">
            <h5 style="color: #000279; font-size: 12px; font-weight: 800; letter-spacing: 1.5px; text-transform: uppercase;">FREQUENTLY ASKED QUESTIONS</h5>
            <h2 style="font-size: 32px; font-weight: 800; color: #0f172a; margin-bottom: 10px;">Got Questions About ITrove Bill?</h2>
            <div class="divider" style="background-image: url({{ asset('frontend/assets/images/icons/divider-1.png') }});"></div>
        </div>

        <div class="row justify-content-center">
            <div class="col-lg-9 col-md-12">
                <div class="accordion" id="billFaqAccordion">
                    <div class="card mb-3 border-0 shadow-sm" style="border-radius: 8px; overflow: hidden;">
                        <div class="card-header bg-white p-3" id="headingBillOne">
                            <h5 class="mb-0">
                                <button class="btn btn-link text-left text-dark font-weight-bold w-100 d-flex justify-content-between align-items-center" type="button" data-toggle="collapse" data-target="#collapseBillOne" aria-expanded="true" aria-controls="collapseBillOne" style="font-size: 16px; text-decoration: none;">
                                    <span>Is ITrove Bill 100% compliant with the latest Indian GST amendments?</span>
                                    <i class="fas fa-chevron-down text-muted"></i>
                                </button>
                            </h5>
                        </div>
                        <div id="collapseBillOne" class="collapse show" aria-labelledby="headingBillOne" data-parent="#billFaqAccordion">
                            <div class="card-body pt-0 text-muted" style="font-size: 14.5px; line-height: 24px;">
                                Yes! ITrove Bill is continuously maintained to strictly follow the latest CBIC (Central Board of Indirect Taxes and Customs) rules, including mandatory HSN/SAC length requirements, dynamic UPI QR code mandates for B2C invoices, and e-invoicing thresholds.
                            </div>
                        </div>
                    </div>

                    <div class="card mb-3 border-0 shadow-sm" style="border-radius: 8px; overflow: hidden;">
                        <div class="card-header bg-white p-3" id="headingBillTwo">
                            <h5 class="mb-0">
                                <button class="btn btn-link text-left text-dark font-weight-bold w-100 d-flex justify-content-between align-items-center collapsed" type="button" data-toggle="collapse" data-target="#collapseBillTwo" aria-expanded="false" aria-controls="collapseBillTwo" style="font-size: 16px; text-decoration: none;">
                                    <span>Can I bill international clients in foreign currencies like USD, EUR, or GBP?</span>
                                    <i class="fas fa-chevron-down text-muted"></i>
                                </button>
                            </h5>
                        </div>
                        <div id="collapseBillTwo" class="collapse" aria-labelledby="headingBillTwo" data-parent="#billFaqAccordion">
                            <div class="card-body pt-0 text-muted" style="font-size: 14.5px; line-height: 24px;">
                                Yes! ITrove Bill provides multi-currency export invoicing. You can create invoices in USD, EUR, GBP, AED, or CAD with custom exchange rates, LUT (Letter of Undertaking) declaration details, and export shipping bills for zero-rated GST compliance.
                            </div>
                        </div>
                    </div>

                    <div class="card mb-3 border-0 shadow-sm" style="border-radius: 8px; overflow: hidden;">
                        <div class="card-header bg-white p-3" id="headingBillThree">
                            <h5 class="mb-0">
                                <button class="btn btn-link text-left text-dark font-weight-bold w-100 d-flex justify-content-between align-items-center collapsed" type="button" data-toggle="collapse" data-target="#collapseBillThree" aria-expanded="false" aria-controls="collapseBillThree" style="font-size: 16px; text-decoration: none;">
                                    <span>Can my chartered accountant (CA) access my account to prepare tax returns?</span>
                                    <i class="fas fa-chevron-down text-muted"></i>
                                </button>
                            </h5>
                        </div>
                        <div id="collapseBillThree" class="collapse" aria-labelledby="headingBillThree" data-parent="#billFaqAccordion">
                            <div class="card-body pt-0 text-muted" style="font-size: 14.5px; line-height: 24px;">
                                Yes! You can invite your CA or external tax consultant with a free "Auditor Role". They can view sales ledgers, purchase ledgers, and download GSTR-1 and GSTR-3B Excel/JSON reports without the ability to edit invoices or modify bank credentials.
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Direct CTA Banner -->
<section class="py-5" style="background: linear-gradient(135deg, #000140 0%, #000279 100%); color: #ffffff;">
    <div class="auto-container text-center py-4">
        <span class="badge badge-pill px-3 py-2 mb-3" style="background: rgba(255,255,255,0.16); color: #ffffff; font-size: 11px; font-weight: 700; letter-spacing: 1px; border: 1px solid rgba(255,255,255,0.24);">
            ELEVATE YOUR BUSINESS INVOICING
        </span>
        <h2 style="font-size: 34px; font-weight: 800; color: #ffffff; margin-bottom: 15px;">
            Ready to Experience ITrove Bill Live?
        </h2>
        <p style="font-size: 16px; color: #cbd5e1; max-width: 650px; margin: 0 auto 30px;">
            Visit our live platform at <strong class="text-white">itrovebill.com</strong> or schedule a free 1-on-1 walkthrough with our financial software experts.
        </p>
        <div class="d-flex justify-content-center flex-wrap">
            <a href="https://itrovebill.com/" target="_blank" rel="noopener noreferrer" class="theme-btn btn-ten mr-3 mb-2" style="padding: 12px 30px;">
                Visit itrovebill.com <i class="fas fa-external-link-alt ml-1"></i>
            </a>
            <a href="{{ route('get-quote') }}" class="btn btn-outline-light mb-2 font-weight-bold" style="padding: 11px 26px; font-size: 15px; border-radius: 8px;">
                Schedule Free Demo
            </a>
        </div>
    </div>
</section>

@endsection
