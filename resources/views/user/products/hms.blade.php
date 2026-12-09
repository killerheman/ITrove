@extends('user.includes.master')

@section('meta_title', 'ITrove HMS - Cloud Hospital & Clinic Management Software')
@section('meta_keywords', 'itrove hms, hospital management software, clinic management system, OPD queue TV token, e-prescription software, pharmacy inventory billing, pathology lab software')
@section('meta_description', 'ITrove HMS is an all-in-one cloud hospital and clinic management system by Innovation Trove featuring Smart TV OPD tokens, multi-language e-prescriptions, pharmacy batch/expiry control, lab integration, and unified GST billing. Visit itrovehms.com.')
@section('title', 'ITrove HMS - Cloud Hospital & Clinic Management')

@section('content')
<!-- Page Header Banner -->
<section class="page-title centred" style="background: linear-gradient(135deg, #000140 0%, #000279 100%);">
    <div class="pattern-layer" style="background-image: url({{ asset('frontend/assets/images/shape/shape-87.png') }}); opacity: 0.15;"></div>
    <div class="auto-container">
        <div class="content-box">
            <span class="badge badge-pill px-3 py-2 mb-3" style="background: rgba(255,255,255,0.16); color: #ffffff; font-size: 11px; font-weight: 700; letter-spacing: 1px; text-transform: uppercase; border: 1px solid rgba(255,255,255,0.24);">
                FLAGSHIP HEALTHCARE &bull; HOSPITAL &amp; CLINIC ERP
            </span>
            <h1 style="font-size: 42px; font-weight: 800; color: #ffffff; margin-bottom: 10px;">ITrove HMS</h1>
            <p style="color: #e2e8f0; font-size: 18px; max-width: 780px; margin: 0 auto 20px;">
                Cloud Hospital &amp; Clinic Management Platform Unifying OPD Queues, Doctor E-Prescriptions, Diagnostic Labs, Pharmacy Stock &amp; GST Billing.
            </p>
            <ul class="bread-crumb clearfix">
                <li><a href="{{ route('home') }}" style="color: #cbd5e1;">Home</a></li>
                <li><a href="{{ route('products.index') }}" style="color: #cbd5e1;">Products</a></li>
                <li style="color: #fb9506;">ITrove HMS</li>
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
                            <i class="fas fa-hospital-alt mr-1"></i> HOSPITAL &amp; CLINIC SUITE
                        </span>
                        <span class="badge px-3 py-1 font-weight-bold mr-2 mb-2" style="background: #eef0ff; color: #000279; border: 1px solid rgba(0, 2, 121, 0.16); font-size: 12px;">
                            <i class="fas fa-tv mr-1"></i> OPD SMART TV TOKENS
                        </span>
                        <span class="badge px-3 py-1 font-weight-bold mb-2" style="background: #eef0ff; color: #000279; border: 1px solid rgba(0, 2, 121, 0.16); font-size: 12px;">
                            <i class="fas fa-pills mr-1"></i> PHARMACY &amp; LAB READY
                        </span>
                    </div>

                    <h2 style="font-size: 32px; font-weight: 800; color: #0f172a; line-height: 1.3; margin-bottom: 18px;">
                        Streamline Patient Care from Reception Token to Pharmacy &amp; Lab Billing
                    </h2>

                    <p style="font-size: 16px; line-height: 27px; color: #475569; margin-bottom: 25px;">
                        <strong>ITrove HMS</strong> connects your front-desk reception, doctor consultation cabins, diagnostic pathology lab, and in-house pharmacy on one fast cloud platform. Eliminate manual registers, broadcast live waiting-room token displays on Smart TVs, issue multi-language e-prescriptions, and generate unified GST bills from any browser.
                    </p>

                    <div class="row mb-4">
                        <div class="col-sm-6 mb-3">
                            <div class="d-flex align-items-start">
                                <div class="icon-circle mr-3" style="width: 36px; height: 36px; border-radius: 50%; background: #eef0ff; color: #000279; display: flex; align-items: center; justify-content: center; font-size: 16px; flex-shrink: 0;">
                                    <i class="fas fa-tv"></i>
                                </div>
                                <div>
                                    <h5 style="font-size: 15px; font-weight: 700; color: #1e293b; margin-bottom: 2px;">OPD Queue &amp; TV Tokens</h5>
                                    <p style="font-size: 13px; color: #64748b; margin: 0; line-height: 18px;">Real-time waiting-room token TV screens &amp; WhatsApp queue links.</p>
                                </div>
                            </div>
                        </div>

                        <div class="col-sm-6 mb-3">
                            <div class="d-flex align-items-start">
                                <div class="icon-circle mr-3" style="width: 36px; height: 36px; border-radius: 50%; background: #eef0ff; color: #000279; display: flex; align-items: center; justify-content: center; font-size: 16px; flex-shrink: 0;">
                                    <i class="fas fa-file-medical"></i>
                                </div>
                                <div>
                                    <h5 style="font-size: 15px; font-weight: 700; color: #1e293b; margin-bottom: 2px;">Doctor E-Prescriptions</h5>
                                    <p style="font-size: 13px; color: #64748b; margin: 0; line-height: 18px;">Multi-language Rx writing with dosage layouts &amp; patient history.</p>
                                </div>
                            </div>
                        </div>

                        <div class="col-sm-6 mb-3">
                            <div class="d-flex align-items-start">
                                <div class="icon-circle mr-3" style="width: 36px; height: 36px; border-radius: 50%; background: #eef0ff; color: #000279; display: flex; align-items: center; justify-content: center; font-size: 16px; flex-shrink: 0;">
                                    <i class="fas fa-capsules"></i>
                                </div>
                                <div>
                                    <h5 style="font-size: 15px; font-weight: 700; color: #1e293b; margin-bottom: 2px;">Pharmacy Batch &amp; Expiry</h5>
                                    <p style="font-size: 13px; color: #64748b; margin: 0; line-height: 18px;">Prescription-linked counter billing with MRP, batch &amp; expiry alerts.</p>
                                </div>
                            </div>
                        </div>

                        <div class="col-sm-6 mb-3">
                            <div class="d-flex align-items-start">
                                <div class="icon-circle mr-3" style="width: 36px; height: 36px; border-radius: 50%; background: #eef0ff; color: #000279; display: flex; align-items: center; justify-content: center; font-size: 16px; flex-shrink: 0;">
                                    <i class="fas fa-vials"></i>
                                </div>
                                <div>
                                    <h5 style="font-size: 15px; font-weight: 700; color: #1e293b; margin-bottom: 2px;">Lab &amp; Unified GST Bills</h5>
                                    <p style="font-size: 13px; color: #64748b; margin: 0; line-height: 18px;">Combine consults, lab panels &amp; medicines into one GST invoice.</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Direct Actions -->
                    <div class="d-flex align-items-center flex-wrap pt-2">
                        <a href="https://itrovehms.com/" target="_blank" rel="noopener noreferrer" class="theme-btn btn-ten mr-3 mb-2" style="padding: 12px 28px; font-size: 15px;">
                            Launch itrovehms.com <i class="fas fa-external-link-alt ml-1"></i>
                        </a>
                        <a href="{{ route('get-quote') }}" class="btn mb-2 font-weight-bold" style="padding: 11px 24px; font-size: 15px; border-radius: 8px; border: 2px solid #000279; color: #000279; background: transparent;">
                            Request Live HMS Demo <i class="fas fa-stethoscope ml-1"></i>
                        </a>
                    </div>
                </div>
            </div>

            <!-- Graphic Preview -->
            <div class="col-lg-6 col-md-12 col-sm-12">
                <div class="product-visual-card shadow-lg rounded" style="border: 1px solid #cbd5e1; background: #ffffff; overflow: hidden; position: relative;">
                    <div class="mockup-header px-4 py-2 d-flex align-items-center justify-content-between" style="background: #000279; color: #ffffff;">
                        <div class="d-flex align-items-center">
                            <span class="badge badge-pill mr-2" style="font-size: 10px; font-weight: 800; background: rgba(255,255,255,0.16); color: #ffffff; border: 1px solid rgba(255,255,255,0.24);">CLOUD HMS</span>
                            <span style="font-size: 13px; font-weight: 600; letter-spacing: 0.5px;">itrovehms.com &bull; Clinical &amp; Pharmacy Command</span>
                        </div>
                        <div style="font-size: 12px; color: #cbd5e1;">
                            <i class="fas fa-check-circle mr-1"></i> OPD &bull; Lab &bull; Pharmacy
                        </div>
                    </div>
                    <img src="{{ asset('frontend/assets/images/products/hms-dashboard-mockup.svg') }}" alt="ITrove HMS Hospital Management UI Mockup" style="width: 100%; height: auto; display: block;">
                    <div class="mockup-footer p-3 text-center" style="background: #f8fafc; border-top: 1px solid #e2e8f0;">
                        <span style="font-size: 13px; color: #475569; font-weight: 600;">
                            <i class="fas fa-laptop-medical mr-1" style="color: #000279;"></i> Browser-Based Cloud HMS for Desktops, Tablets &amp; Waiting-Room Smart TVs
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
                    <h3 style="font-size: 36px; font-weight: 800; color: #ffffff; margin-bottom: 2px;">Live TV</h3>
                    <p style="color: #cbd5e1; font-size: 14px; margin: 0;">Real-Time OPD Token Queue Displays</p>
                </div>
            </div>
            <div class="col-lg-3 col-md-6 col-sm-6 mb-3 mb-lg-0">
                <div class="metric-item">
                    <h3 style="font-size: 36px; font-weight: 800; color: #ffffff; margin-bottom: 2px;">Multi-Lang</h3>
                    <p style="color: #cbd5e1; font-size: 14px; margin: 0;">Digital E-Prescriptions &amp; Dosages</p>
                </div>
            </div>
            <div class="col-lg-3 col-md-6 col-sm-6 mb-3 mb-lg-0">
                <div class="metric-item">
                    <h3 style="font-size: 36px; font-weight: 800; color: #ffffff; margin-bottom: 2px;">100%</h3>
                    <p style="color: #cbd5e1; font-size: 14px; margin: 0;">Batch, MRP &amp; Expiry Stock Control</p>
                </div>
            </div>
            <div class="col-lg-3 col-md-6 col-sm-6">
                <div class="metric-item">
                    <h3 style="font-size: 36px; font-weight: 800; color: #ffffff; margin-bottom: 2px;">1-Click</h3>
                    <p style="color: #cbd5e1; font-size: 14px; margin: 0;">Consult, Lab &amp; Pharmacy GST Billing</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Deep Dive Core Modules Grid -->
<section class="py-5" style="background: #f8fafc;">
    <div class="auto-container">
        <div class="sec-title style-two centred mb-5">
            <h5 style="color: #000279; font-size: 12px; font-weight: 800; letter-spacing: 1.5px; text-transform: uppercase;">HEALTHCARE SUITE MODULES</h5>
            <h2 style="font-size: 34px; font-weight: 800; color: #0f172a; margin-bottom: 10px;">Built for Modern Clinics, Diagnostic Centers &amp; Hospitals</h2>
            <div class="divider" style="background-image: url({{ asset('frontend/assets/images/icons/divider-1.png') }});"></div>
            <p style="max-width: 750px; margin: 0 auto; color: #64748b; font-size: 15px;">
                Every clinical and administrative workflow connected seamlessly so doctors, receptionists, lab technicians, and pharmacists stay in sync.
            </p>
        </div>

        <div class="row clearfix">
            <!-- Module 1 -->
            <div class="col-lg-4 col-md-6 col-sm-12 mb-4">
                <div class="module-card p-4 rounded shadow-sm bg-white h-100" style="border: 1px solid #e2e8f0; border-top: 4px solid #000279; transition: transform 0.2s ease;">
                    <div class="d-flex align-items-center mb-3">
                        <div style="width: 44px; height: 44px; border-radius: 8px; background: #eef0ff; color: #000279; display: flex; align-items: center; justify-content: center; font-size: 20px;" class="mr-3">
                            <i class="fas fa-tv"></i>
                        </div>
                        <h4 style="font-size: 18px; font-weight: 700; color: #0f172a; margin: 0;">OPD Queue &amp; Smart TV Tokens</h4>
                    </div>
                    <p style="font-size: 14px; color: #64748b; line-height: 22px; margin-bottom: 15px;">
                        Eliminate waiting-room crowding with live digital token displays on Smart TVs, multi-doctor cabin queues, and live WhatsApp queue status links for patients.
                    </p>
                    <ul style="font-size: 13px; color: #334155; line-height: 22px; padding-left: 18px; list-style: disc;">
                        <li>Multi-doctor cabin queue synchronization</li>
                        <li>Full-screen Smart TV token announcement display</li>
                        <li>Live WhatsApp queue tracking link for patients</li>
                    </ul>
                </div>
            </div>

            <!-- Module 2 -->
            <div class="col-lg-4 col-md-6 col-sm-12 mb-4">
                <div class="module-card p-4 rounded shadow-sm bg-white h-100" style="border: 1px solid #e2e8f0; border-top: 4px solid #000279; transition: transform 0.2s ease;">
                    <div class="d-flex align-items-center mb-3">
                        <div style="width: 44px; height: 44px; border-radius: 8px; background: #eef0ff; color: #000279; display: flex; align-items: center; justify-content: center; font-size: 20px;" class="mr-3">
                            <i class="fas fa-user-md"></i>
                        </div>
                        <h4 style="font-size: 18px; font-weight: 700; color: #0f172a; margin: 0;">Doctor Desk &amp; E-Prescriptions</h4>
                    </div>
                    <p style="font-size: 14px; color: #64748b; line-height: 22px; margin-bottom: 15px;">
                        Fast digital prescription workspace supporting multiple languages, structured dosage frequency templates, chief complaints, vitals, and instant past-visit history.
                    </p>
                    <ul style="font-size: 13px; color: #334155; line-height: 22px; padding-left: 18px; list-style: disc;">
                        <li>Multi-language patient dosage instructions</li>
                        <li>1-click repeat prescriptions &amp; templates</li>
                        <li>Instant longitudinal patient visit history</li>
                    </ul>
                </div>
            </div>

            <!-- Module 3 -->
            <div class="col-lg-4 col-md-6 col-sm-12 mb-4">
                <div class="module-card p-4 rounded shadow-sm bg-white h-100" style="border: 1px solid #e2e8f0; border-top: 4px solid #000279; transition: transform 0.2s ease;">
                    <div class="d-flex align-items-center mb-3">
                        <div style="width: 44px; height: 44px; border-radius: 8px; background: #eef0ff; color: #000279; display: flex; align-items: center; justify-content: center; font-size: 20px;" class="mr-3">
                            <i class="fas fa-pills"></i>
                        </div>
                        <h4 style="font-size: 18px; font-weight: 700; color: #0f172a; margin: 0;">Pharmacy &amp; Stock Control</h4>
                    </div>
                    <p style="font-size: 14px; color: #64748b; line-height: 22px; margin-bottom: 15px;">
                        Connect your dispensary directly to doctor prescriptions for rapid counter checkout. Track medicines by batch number, MRP, purchase rate, and automated expiry alerts.
                    </p>
                    <ul style="font-size: 13px; color: #334155; line-height: 22px; padding-left: 18px; list-style: disc;">
                        <li>Prescription-linked zero-retyping counter billing</li>
                        <li>Batch, MRP &amp; near-expiry inventory alerts</li>
                        <li>Supplier purchase bills &amp; stock ledgers</li>
                    </ul>
                </div>
            </div>

            <!-- Module 4 -->
            <div class="col-lg-4 col-md-6 col-sm-12 mb-4">
                <div class="module-card p-4 rounded shadow-sm bg-white h-100" style="border: 1px solid #e2e8f0; border-top: 4px solid #000279; transition: transform 0.2s ease;">
                    <div class="d-flex align-items-center mb-3">
                        <div style="width: 44px; height: 44px; border-radius: 8px; background: #eef0ff; color: #000279; display: flex; align-items: center; justify-content: center; font-size: 20px;" class="mr-3">
                            <i class="fas fa-microscope"></i>
                        </div>
                        <h4 style="font-size: 18px; font-weight: 700; color: #0f172a; margin: 0;">Diagnostic Lab Integration</h4>
                    </div>
                    <p style="font-size: 14px; color: #64748b; line-height: 22px; margin-bottom: 15px;">
                        Manage pathology lab tests, test panels, and sample workflows cleanly. Lab orders prescribed by doctors flow straight to the lab desk without paper slips.
                    </p>
                    <ul style="font-size: 13px; color: #334155; line-height: 22px; padding-left: 18px; list-style: disc;">
                        <li>Configurable pathology tests &amp; diagnostic profiles</li>
                        <li>Direct doctor-to-lab requisition routing</li>
                        <li>Printable &amp; digital patient lab test summaries</li>
                    </ul>
                </div>
            </div>

            <!-- Module 5 -->
            <div class="col-lg-4 col-md-6 col-sm-12 mb-4">
                <div class="module-card p-4 rounded shadow-sm bg-white h-100" style="border: 1px solid #e2e8f0; border-top: 4px solid #000279; transition: transform 0.2s ease;">
                    <div class="d-flex align-items-center mb-3">
                        <div style="width: 44px; height: 44px; border-radius: 8px; background: #eef0ff; color: #000279; display: flex; align-items: center; justify-content: center; font-size: 20px;" class="mr-3">
                            <i class="fas fa-file-invoice-dollar"></i>
                        </div>
                        <h4 style="font-size: 18px; font-weight: 700; color: #0f172a; margin: 0;">Unified GST Billing &amp; Invoicing</h4>
                    </div>
                    <p style="font-size: 14px; color: #64748b; line-height: 22px; margin-bottom: 15px;">
                        Combine consultation fees, diagnostic lab charges, and pharmacy items into clean GST-compliant receipts supporting Cash, UPI, Cards, and Net Banking.
                    </p>
                    <ul style="font-size: 13px; color: #334155; line-height: 22px; padding-left: 18px; list-style: disc;">
                        <li>Combined OPD, Lab &amp; Pharmacy tax invoices</li>
                        <li>Multi-mode split payments (Cash, UPI, Card)</li>
                        <li>Daily collection &amp; shift closing reports</li>
                    </ul>
                </div>
            </div>

            <!-- Module 6 -->
            <div class="col-lg-4 col-md-6 col-sm-12 mb-4">
                <div class="module-card p-4 rounded shadow-sm bg-white h-100" style="border: 1px solid #e2e8f0; border-top: 4px solid #000279; transition: transform 0.2s ease;">
                    <div class="d-flex align-items-center mb-3">
                        <div style="width: 44px; height: 44px; border-radius: 8px; background: #eef0ff; color: #000279; display: flex; align-items: center; justify-content: center; font-size: 20px;" class="mr-3">
                            <i class="fas fa-cloud"></i>
                        </div>
                        <h4 style="font-size: 18px; font-weight: 700; color: #0f172a; margin: 0;">Cloud Access &amp; Role Security</h4>
                    </div>
                    <p style="font-size: 14px; color: #64748b; line-height: 22px; margin-bottom: 15px;">
                        Run your hospital or clinic from standard web browsers on PCs, laptops, tablets, or smartphones with dedicated logins for Admins, Doctors, Reception, Lab, and Pharmacy.
                    </p>
                    <ul style="font-size: 13px; color: #334155; line-height: 22px; padding-left: 18px; list-style: disc;">
                        <li>Zero heavy local server installation required</li>
                        <li>Role-based permissions for every department</li>
                        <li>Encrypted cloud backups &amp; 24/7 availability</li>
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
            <h2 style="font-size: 32px; font-weight: 800; color: #0f172a; margin-bottom: 10px;">Got Questions About ITrove HMS?</h2>
            <div class="divider" style="background-image: url({{ asset('frontend/assets/images/icons/divider-1.png') }});"></div>
        </div>

        <div class="row justify-content-center">
            <div class="col-lg-9 col-md-12">
                <div class="accordion" id="hmsFaqAccordion">
                    <div class="card mb-3 border-0 shadow-sm" style="border-radius: 8px; overflow: hidden;">
                        <div class="card-header bg-white p-3" id="headingHmsOne">
                            <h5 class="mb-0">
                                <button class="btn btn-link text-left text-dark font-weight-bold w-100 d-flex justify-content-between align-items-center" type="button" data-toggle="collapse" data-target="#collapseHmsOne" aria-expanded="true" aria-controls="collapseHmsOne" style="font-size: 16px; text-decoration: none;">
                                    <span>How does the OPD Smart TV Token &amp; WhatsApp queue system work?</span>
                                    <i class="fas fa-chevron-down text-muted"></i>
                                </button>
                            </h5>
                        </div>
                        <div id="collapseHmsOne" class="collapse show" aria-labelledby="headingHmsOne" data-parent="#hmsFaqAccordion">
                            <div class="card-body pt-0 text-muted" style="font-size: 14.5px; line-height: 24px;">
                                When reception registers a patient, ITrove HMS assigns a token number for that doctor's OPD queue and optionally sends a live WhatsApp queue link. Your waiting-area Smart TV displays the current and upcoming tokens in real time as the doctor advances patients.
                            </div>
                        </div>
                    </div>

                    <div class="card mb-3 border-0 shadow-sm" style="border-radius: 8px; overflow: hidden;">
                        <div class="card-header bg-white p-3" id="headingHmsTwo">
                            <h5 class="mb-0">
                                <button class="btn btn-link text-left text-dark font-weight-bold w-100 d-flex justify-content-between align-items-center collapsed" type="button" data-toggle="collapse" data-target="#collapseHmsTwo" aria-expanded="false" aria-controls="collapseHmsTwo" style="font-size: 16px; text-decoration: none;">
                                    <span>Are doctor prescriptions automatically synced to our pharmacy and lab?</span>
                                    <i class="fas fa-chevron-down text-muted"></i>
                                </button>
                            </h5>
                        </div>
                        <div id="collapseHmsTwo" class="collapse" aria-labelledby="headingHmsTwo" data-parent="#hmsFaqAccordion">
                            <div class="card-body pt-0 text-muted" style="font-size: 14.5px; line-height: 24px;">
                                Yes! Once a doctor saves an e-prescription, prescribed medicines appear directly on the pharmacy billing counter (with batch and expiry stock lookup) and diagnostic tests route immediately to the lab desk.
                            </div>
                        </div>
                    </div>

                    <div class="card mb-3 border-0 shadow-sm" style="border-radius: 8px; overflow: hidden;">
                        <div class="card-header bg-white p-3" id="headingHmsThree">
                            <h5 class="mb-0">
                                <button class="btn btn-link text-left text-dark font-weight-bold w-100 d-flex justify-content-between align-items-center collapsed" type="button" data-toggle="collapse" data-target="#collapseHmsThree" aria-expanded="false" aria-controls="collapseHmsThree" style="font-size: 16px; text-decoration: none;">
                                    <span>Do we need special hardware or local servers to run ITrove HMS?</span>
                                    <i class="fas fa-chevron-down text-muted"></i>
                                </button>
                            </h5>
                        </div>
                        <div id="collapseHmsThree" class="collapse" aria-labelledby="headingHmsThree" data-parent="#hmsFaqAccordion">
                            <div class="card-body pt-0 text-muted" style="font-size: 14.5px; line-height: 24px;">
                                No. ITrove HMS runs on a cloud subscription accessible from any modern web browser across Windows PCs, laptops, tablets, smartphones, and waiting-area Smart TVs.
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
            MODERNIZE YOUR HEALTHCARE PRACTICE
        </span>
        <h2 style="font-size: 34px; font-weight: 800; color: #ffffff; margin-bottom: 15px;">
            Ready to Launch ITrove HMS at Your Clinic or Hospital?
        </h2>
        <p style="font-size: 16px; color: #cbd5e1; max-width: 660px; margin: 0 auto 30px;">
            Visit our live platform at <strong class="text-white">itrovehms.com</strong> or book a guided product demonstration for your doctors and front-desk team.
        </p>
        <div class="d-flex justify-content-center flex-wrap">
            <a href="https://itrovehms.com/" target="_blank" rel="noopener noreferrer" class="theme-btn btn-ten mr-3 mb-2" style="padding: 12px 30px;">
                Visit itrovehms.com <i class="fas fa-external-link-alt ml-1"></i>
            </a>
            <a href="{{ route('get-quote') }}" class="btn btn-outline-light mb-2 font-weight-bold" style="padding: 11px 26px; font-size: 15px; border-radius: 8px;">
                Schedule Free Demo
            </a>
        </div>
    </div>
</section>

@endsection
