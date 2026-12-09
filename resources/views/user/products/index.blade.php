@extends('user.includes.master')

@section('meta_title', 'Flagship Software Products & SaaS Platforms | Innovation Trove™')
@section('meta_keywords', 'itrove school, itrove pos, itrove bill, school erp software, cloud point of sale india, gst invoicing software, saas platforms innovation trove')
@section('meta_description', 'Explore Innovation Trove’s proprietary software products: ITrove School (Campus ERP), ITrove POS (Retail & Restaurant Billing), and ITrove Bill (Cloud GST Invoicing). Engineered for speed and scale.')
@section('title', 'Flagship Software Products')

@section('content')
<!-- Page Title -->
<section class="page-title centred">
    <div class="pattern-layer" style="background-image: url({{ asset('frontend/assets/images/shape/shape-87.png') }});"></div>
    <div class="auto-container">
        <div class="content-box">
            <span class="badge badge-pill px-3 py-2 mb-3" style="background: rgba(255,255,255,0.18); color: #ffffff; font-size: 11px; font-weight: 700; letter-spacing: 1px; text-transform: uppercase;">
                PROPRIETARY SOFTWARE SUITE
            </span>
            <h1>Flagship Products &amp; SaaS Platforms</h1>
            <ul class="bread-crumb clearfix">
                <li><a href="{{ route('home') }}">Home</a></li>
                <li>Products</li>
            </ul>
        </div>
    </div>
</section>
<!-- End Page Title -->

<!-- Products Overview Intro Strip -->
<section class="products-intro-strip py-4" style="background: #ffffff; border-bottom: 1px solid #edf2f7;">
    <div class="auto-container text-center">
        <p style="font-size: 17px; line-height: 28px; color: #475569; max-width: 860px; margin: 0 auto;">
            Engineered by <strong>Innovation Trove™</strong>, our ready-to-deploy cloud platforms empower schools, multi-location retailers, restaurants, and growing businesses with enterprise reliability, automated workflows, and modern web &amp; mobile interfaces.
        </p>
    </div>
</section>

<!-- Product 1: ITrove School -->
<section class="product-showcase-section py-5" style="background: #f8fafc; border-bottom: 1px solid #e2e8f0;">
    <div class="auto-container">
        <div class="row align-items-center clearfix">
            <div class="col-lg-6 col-md-12 col-sm-12 content-column mb-4 mb-lg-0">
                <div class="product-card-content pr-lg-3">
                    <div class="d-flex align-items-center mb-2 flex-wrap">
                        <span class="badge px-3 py-1 font-weight-bold mr-2 mb-1" style="font-size: 11px; letter-spacing: 0.5px; background: #000279; color: #ffffff;">
                            LARAVEL ADMIN &bull; 3 FLUTTER NATIVE APPS
                        </span>
                        <span class="badge px-2 py-1 font-weight-bold mb-1" style="font-size: 11px; background: #eef0ff; color: #000279; border: 1px solid rgba(0, 2, 121, 0.16);">
                            LIVE &bull; PRODUCTION READY
                        </span>
                    </div>
                    <h2 style="font-size: 34px; font-weight: 800; color: #0f172a; line-height: 1.25; margin-bottom: 15px;">
                        ITrove School <span style="font-size: 20px; font-weight: 600; color: #64748b;">(Virtual School ERP &amp; Apps)</span>
                    </h2>
                    <p style="font-size: 15.5px; line-height: 26px; color: #475569; margin-bottom: 20px;">
                        The ultimate cross-platform school operating system. Complete with an enterprise <strong>Laravel web admin portal</strong>, an integrated <strong>school CMS website</strong>, and 3 high-performance native <strong>Flutter mobile apps</strong> for Students, Parents (with multi-child switching), and Teachers. Featuring timed online exams, attendance, fee gateways, homework, and timetable scheduling.
                    </p>

                    <!-- Feature Pills -->
                    <div class="d-flex flex-wrap mb-4">
                        <span class="tech-pill"><i class="fas fa-check-circle mr-1" style="color: #000279;"></i> 3 Flutter Mobile Apps (Student, Parent, Teacher)</span>
                        <span class="tech-pill"><i class="fas fa-check-circle mr-1" style="color: #000279;"></i> Timed Online Exams with Auto-Grading</span>
                        <span class="tech-pill"><i class="fas fa-check-circle mr-1" style="color: #000279;"></i> Multi-Child Profile Toggle for Parents</span>
                        <span class="tech-pill"><i class="fas fa-check-circle mr-1" style="color: #000279;"></i> Online Fees (Razorpay, Stripe, Paystack)</span>
                        <span class="tech-pill"><i class="fas fa-check-circle mr-1" style="color: #000279;"></i> Firebase Real-Time Push Notifications</span>
                        <span class="tech-pill"><i class="fas fa-check-circle mr-1" style="color: #000279;"></i> Bulk Student ID Cards &amp; TC Certificates</span>
                    </div>

                    <!-- CTA Buttons -->
                    <div class="d-flex align-items-center flex-wrap">
                        <a href="{{ route('products.school') }}" class="theme-btn btn-ten mr-3 mb-2" style="padding: 10px 24px; font-size: 14px;">
                            Explore Full eSchool Ecosystem <i class="fas fa-arrow-right ml-1"></i>
                        </a>
                        <a href="https://itroveschool.com/" target="_blank" rel="noopener noreferrer" class="btn mb-2 font-weight-bold" style="padding: 9px 20px; font-size: 14px; border-radius: 8px; border: 2px solid #000279; color: #000279; background: transparent;">
                            Launch itroveschool.com <i class="fas fa-external-link-alt ml-1"></i>
                        </a>
                    </div>
                </div>
            </div>

            <div class="col-lg-6 col-md-12 col-sm-12 image-column">
                <div class="product-preview-wrap shadow-lg rounded" style="border: 1px solid #cbd5e1; overflow: hidden; background: #ffffff; transition: transform 0.3s ease;">
                    <a href="{{ route('products.school') }}">
                        <img src="{{ asset('frontend/assets/images/products/eschool-ecosystem.jpg') }}" alt="ITrove School Flutter Apps and Laravel Admin Ecosystem" style="width: 100%; height: auto; display: block;">
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Product 2: ITrove POS -->
<section class="product-showcase-section py-5" style="background: #ffffff; border-bottom: 1px solid #e2e8f0;">
    <div class="auto-container">
        <div class="row align-items-center clearfix flex-lg-row-reverse">
            <div class="col-lg-6 col-md-12 col-sm-12 content-column mb-4 mb-lg-0">
                <div class="product-card-content pl-lg-3">
                    <div class="d-flex align-items-center mb-2 flex-wrap">
                        <span class="badge px-3 py-1 font-weight-bold mr-2 mb-1" style="font-size: 11px; letter-spacing: 0.5px; background: #000279; color: #ffffff;">
                            RETAIL &amp; RESTAURANT POS
                        </span>
                        <span class="badge px-2 py-1 font-weight-bold mb-1" style="font-size: 11px; background: #eef0ff; color: #000279; border: 1px solid rgba(0, 2, 121, 0.16);">
                            TRENDING PRODUCT
                        </span>
                    </div>
                    <h2 style="font-size: 34px; font-weight: 800; color: #0f172a; line-height: 1.25; margin-bottom: 15px;">
                        ITrove POS <span style="font-size: 20px; font-weight: 600; color: #64748b;">(Touchscreen Point of Sale)</span>
                    </h2>
                    <p style="font-size: 15.5px; line-height: 26px; color: #475569; margin-bottom: 20px;">
                        Ultra-responsive cloud point of sale engineered for supermarkets, retail chains, cafes, and multi-branch restaurants. Experience 5-second checkouts, thermal receipt printing, table layout management with kitchen display (KOT), automated low-stock warnings, and seamless offline operation with auto cloud synchronization.
                    </p>

                    <!-- Feature Pills -->
                    <div class="d-flex flex-wrap mb-4">
                        <span class="tech-pill"><i class="fas fa-check-circle mr-1" style="color: #000279;"></i> Lightning Touch Billing (&lt;5 Seconds)</span>
                        <span class="tech-pill"><i class="fas fa-check-circle mr-1" style="color: #000279;"></i> Works 100% Offline with Auto Sync</span>
                        <span class="tech-pill"><i class="fas fa-check-circle mr-1" style="color: #000279;"></i> Thermal Printer &amp; Barcode Scanner Ready</span>
                        <span class="tech-pill"><i class="fas fa-check-circle mr-1" style="color: #000279;"></i> Multi-Outlet Warehouse Inventory</span>
                        <span class="tech-pill"><i class="fas fa-check-circle mr-1" style="color: #000279;"></i> Restaurant KOT &amp; Table Orders</span>
                    </div>

                    <!-- CTA Buttons -->
                    <div class="d-flex align-items-center flex-wrap">
                        <a href="{{ route('products.pos') }}" class="theme-btn btn-ten mr-3 mb-2" style="padding: 10px 24px; font-size: 14px;">
                            Explore POS Capabilities <i class="fas fa-arrow-right ml-1"></i>
                        </a>
                        <a href="https://itrovepos.com/" target="_blank" rel="noopener noreferrer" class="btn mb-2 font-weight-bold" style="padding: 9px 20px; font-size: 14px; border-radius: 8px; border: 2px solid #000279; color: #000279; background: transparent;">
                            Launch itrovepos.com <i class="fas fa-external-link-alt ml-1"></i>
                        </a>
                    </div>
                </div>
            </div>

            <div class="col-lg-6 col-md-12 col-sm-12 image-column">
                <div class="product-preview-wrap shadow-lg rounded" style="border: 1px solid #cbd5e1; overflow: hidden; background: #0f172a; transition: transform 0.3s ease;">
                    <a href="{{ route('products.pos') }}">
                        <img src="{{ asset('frontend/assets/images/products/pos-terminal-mockup.svg') }}" alt="ITrove POS Terminal UI Preview" style="width: 100%; height: auto; display: block;">
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Product 3: ITrove Bill -->
<section class="product-showcase-section py-5" style="background: #f8fafc; border-bottom: 1px solid #e2e8f0;">
    <div class="auto-container">
        <div class="row align-items-center clearfix">
            <div class="col-lg-6 col-md-12 col-sm-12 content-column mb-4 mb-lg-0">
                <div class="product-card-content pr-lg-3">
                    <div class="d-flex align-items-center mb-2 flex-wrap">
                        <span class="badge px-3 py-1 font-weight-bold mr-2 mb-1" style="font-size: 11px; letter-spacing: 0.5px; background: #000279; color: #ffffff;">
                            GST INVOICING &amp; ACCOUNTING
                        </span>
                        <span class="badge px-2 py-1 font-weight-bold mb-1" style="font-size: 11px; background: #eef0ff; color: #000279; border: 1px solid rgba(0, 2, 121, 0.16);">
                            E-INVOICE &amp; E-WAY BILL READY
                        </span>
                    </div>
                    <h2 style="font-size: 34px; font-weight: 800; color: #0f172a; line-height: 1.25; margin-bottom: 15px;">
                        ITrove Bill <span style="font-size: 20px; font-weight: 600; color: #64748b;">(Smart Cloud Billing)</span>
                    </h2>
                    <p style="font-size: 15.5px; line-height: 26px; color: #475569; margin-bottom: 20px;">
                        The ultimate invoicing and accounting platform built for Indian SMBs, agencies, wholesalers, and exporters. Create professional GST-compliant invoices in under 15 seconds, generate direct NIC government E-Way bills, trigger automated WhatsApp payment reminders with UPI QR codes, and track vendor ledgers effortlessly.
                    </p>

                    <!-- Feature Pills -->
                    <div class="d-flex flex-wrap mb-4">
                        <span class="tech-pill"><i class="fas fa-check-circle mr-1" style="color: #000279;"></i> 15-Second GST Invoicing &amp; Quotations</span>
                        <span class="tech-pill"><i class="fas fa-check-circle mr-1" style="color: #000279;"></i> Automated WhatsApp Payment Reminders</span>
                        <span class="tech-pill"><i class="fas fa-check-circle mr-1" style="color: #000279;"></i> Direct Government E-Way Bill &amp; IRN</span>
                        <span class="tech-pill"><i class="fas fa-check-circle mr-1" style="color: #000279;"></i> Multi-Currency Billing (USD, GBP, EUR, INR)</span>
                        <span class="tech-pill"><i class="fas fa-check-circle mr-1" style="color: #000279;"></i> P&amp;L, Daybook &amp; Balance Sheet Reports</span>
                    </div>

                    <!-- CTA Buttons -->
                    <div class="d-flex align-items-center flex-wrap">
                        <a href="{{ route('products.bill') }}" class="theme-btn btn-ten mr-3 mb-2" style="padding: 10px 24px; font-size: 14px;">
                            Explore Billing Features <i class="fas fa-arrow-right ml-1"></i>
                        </a>
                        <a href="https://itrovebill.com/" target="_blank" rel="noopener noreferrer" class="btn mb-2 font-weight-bold" style="padding: 9px 20px; font-size: 14px; border-radius: 8px; border: 2px solid #000279; color: #000279; background: transparent;">
                            Launch itrovebill.com <i class="fas fa-external-link-alt ml-1"></i>
                        </a>
                    </div>
                </div>
            </div>

            <div class="col-lg-6 col-md-12 col-sm-12 image-column">
                <div class="product-preview-wrap shadow-lg rounded" style="border: 1px solid #cbd5e1; overflow: hidden; background: #ffffff; transition: transform 0.3s ease;">
                    <a href="{{ route('products.bill') }}">
                        <img src="{{ asset('frontend/assets/images/products/bill-invoice-mockup.svg') }}" alt="ITrove Bill GST Invoice UI Preview" style="width: 100%; height: auto; display: block;">
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Product 4: ITrove HMS -->
<section class="product-showcase-section py-5" style="background: #ffffff; border-bottom: 1px solid #e2e8f0;">
    <div class="auto-container">
        <div class="row align-items-center clearfix flex-lg-row-reverse">
            <div class="col-lg-6 col-md-12 col-sm-12 content-column mb-4 mb-lg-0">
                <div class="product-card-content pl-lg-3">
                    <div class="d-flex align-items-center mb-2 flex-wrap">
                        <span class="badge px-3 py-1 font-weight-bold mr-2 mb-1" style="font-size: 11px; letter-spacing: 0.5px; background: #000279; color: #ffffff;">
                            HOSPITAL &amp; CLINIC HMS
                        </span>
                        <span class="badge px-2 py-1 font-weight-bold mb-1" style="font-size: 11px; background: #eef0ff; color: #000279; border: 1px solid rgba(0, 2, 121, 0.16);">
                            OPD TV TOKENS &bull; PHARMACY &bull; LAB
                        </span>
                    </div>
                    <h2 style="font-size: 34px; font-weight: 800; color: #0f172a; line-height: 1.25; margin-bottom: 15px;">
                        ITrove HMS <span style="font-size: 20px; font-weight: 600; color: #64748b;">(Cloud Hospital &amp; Clinic ERP)</span>
                    </h2>
                    <p style="font-size: 15.5px; line-height: 26px; color: #475569; margin-bottom: 20px;">
                        All-in-one cloud hospital and clinic management platform uniting waiting-room OPD Smart TV token displays, multi-language doctor e-prescriptions, diagnostic lab orders, batch/expiry-tracked pharmacy stock, and unified GST billing from any browser.
                    </p>

                    <!-- Feature Pills -->
                    <div class="d-flex flex-wrap mb-4">
                        <span class="tech-pill"><i class="fas fa-check-circle mr-1" style="color: #000279;"></i> Real-Time OPD Queue &amp; Smart TV Tokens</span>
                        <span class="tech-pill"><i class="fas fa-check-circle mr-1" style="color: #000279;"></i> Multi-Language Doctor E-Prescriptions</span>
                        <span class="tech-pill"><i class="fas fa-check-circle mr-1" style="color: #000279;"></i> Pharmacy Batch, MRP &amp; Expiry Control</span>
                        <span class="tech-pill"><i class="fas fa-check-circle mr-1" style="color: #000279;"></i> Diagnostic Lab &amp; Pathology Workflows</span>
                        <span class="tech-pill"><i class="fas fa-check-circle mr-1" style="color: #000279;"></i> Unified Consult, Lab &amp; Pharmacy GST Billing</span>
                    </div>

                    <!-- CTA Buttons -->
                    <div class="d-flex align-items-center flex-wrap">
                        <a href="{{ route('products.hms') }}" class="theme-btn btn-ten mr-3 mb-2" style="padding: 10px 24px; font-size: 14px;">
                            Explore HMS Capabilities <i class="fas fa-arrow-right ml-1"></i>
                        </a>
                        <a href="https://itrovehms.com/" target="_blank" rel="noopener noreferrer" class="btn mb-2 font-weight-bold" style="padding: 9px 20px; font-size: 14px; border-radius: 8px; border: 2px solid #000279; color: #000279; background: transparent;">
                            Launch itrovehms.com <i class="fas fa-external-link-alt ml-1"></i>
                        </a>
                    </div>
                </div>
            </div>

            <div class="col-lg-6 col-md-12 col-sm-12 image-column">
                <div class="product-preview-wrap shadow-lg rounded" style="border: 1px solid #cbd5e1; overflow: hidden; background: #ffffff; transition: transform 0.3s ease;">
                    <a href="{{ route('products.hms') }}">
                        <img src="{{ asset('frontend/assets/images/products/hms-dashboard-mockup.svg') }}" alt="ITrove HMS Hospital Management UI Preview" style="width: 100%; height: auto; display: block;">
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Enterprise Deployment Models -->
<section class="deployment-models-section py-5" style="background: #ffffff;">
    <div class="auto-container">
        <div class="sec-title style-two centred mb-5">
            <h5 style="color: #fb9506; font-size: 12px; font-weight: 800; letter-spacing: 1.5px; text-transform: uppercase;">FLEXIBLE ARCHITECTURE</h5>
            <h2 style="font-size: 32px; font-weight: 800; color: #000279; margin-bottom: 8px;">Tailored Deployment Models for Growing Businesses</h2>
            <div class="divider" style="background-image: url({{ asset('frontend/assets/images/icons/divider-1.png') }});"></div>
            <p style="max-width: 750px; margin: 0 auto; color: #64748b; font-size: 15px;">
                Whether you prefer turnkey multi-tenant SaaS hosting or private on-premise cloud infrastructure, Innovation Trove™ adapts to your organizational requirements.
            </p>
        </div>

        <div class="row clearfix text-center">
            <div class="col-lg-4 col-md-6 col-sm-12 mb-4">
                <div class="p-4 rounded shadow-sm h-100 bg-white" style="border: 1px solid #e2e8f0; border-top: 4px solid #000279;">
                    <div class="icon mb-3" style="font-size: 34px; color: #000279;"><i class="fas fa-cloud"></i></div>
                    <h3 style="font-size: 19px; font-weight: 700; color: #0f172a; margin-bottom: 10px;">Managed Cloud SaaS</h3>
                    <p style="font-size: 14px; color: #64748b; line-height: 22px;">
                        Zero server headaches. Automatic daily backups, 99.9% uptime SLA, security patches, and instant access via any browser and mobile apps.
                    </p>
                </div>
            </div>

            <div class="col-lg-4 col-md-6 col-sm-12 mb-4">
                <div class="p-4 rounded shadow-sm h-100 bg-white" style="border: 1px solid #e2e8f0; border-top: 4px solid #000279;">
                    <div class="icon mb-3" style="font-size: 34px; color: #000279;"><i class="fas fa-server"></i></div>
                    <h3 style="font-size: 19px; font-weight: 700; color: #0f172a; margin-bottom: 10px;">Private Cloud Instance</h3>
                    <p style="font-size: 14px; color: #64748b; line-height: 22px;">
                        Dedicated AWS or DigitalOcean virtual private cloud (VPC) isolated solely for your organization with custom domain mapping and SSO integration.
                    </p>
                </div>
            </div>

            <div class="col-lg-4 col-md-6 col-sm-12 mb-4">
                <div class="p-4 rounded shadow-sm h-100 bg-white" style="border: 1px solid #e2e8f0; border-top: 4px solid #000279;">
                    <div class="icon mb-3" style="font-size: 34px; color: #000279;"><i class="fas fa-code-branch"></i></div>
                    <h3 style="font-size: 19px; font-weight: 700; color: #0f172a; margin-bottom: 10px;">Custom White-Label Build</h3>
                    <p style="font-size: 14px; color: #64748b; line-height: 22px;">
                        Have specific corporate workflows? We customize and white-label any product module to your exact business rules with full source code IP ownership.
                    </p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Call to Action Banner -->
<section class="py-5" style="background: linear-gradient(135deg, #000140 0%, #000279 100%); color: #ffffff;">
    <div class="auto-container text-center py-4">
        <h2 style="font-size: 32px; font-weight: 800; color: #ffffff; margin-bottom: 12px;">
            Ready to Accelerate Your Operations with Innovation Trove™?
        </h2>
        <p style="font-size: 16px; color: #cbd5e1; max-width: 700px; margin: 0 auto 25px;">
            Book a complimentary 30-minute interactive product demonstration with our senior product specialists.
        </p>
        <div class="d-flex justify-content-center flex-wrap">
            <a href="{{ route('get-quote') }}" class="theme-btn btn-ten mr-3 mb-2" style="background: #fb9506; color: #fff;">
                Schedule Interactive Demo
            </a>
            <a href="{{ route('contact') }}" class="theme-btn btn-seven mb-2" style="border: 2px solid #fff; color: #fff;">
                Speak with Solutions Team
            </a>
        </div>
    </div>
</section>

@endsection
