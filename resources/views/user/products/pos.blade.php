@extends('user.includes.master')

@section('meta_title', 'ITrove POS - High-Speed Touch Point of Sale & Inventory Software')
@section('meta_keywords', 'itrove pos, cloud point of sale software, retail billing software, restaurant pos software, thermal printer billing, kot restaurant software, offline pos india')
@section('meta_description', 'ITrove POS is an ultra-fast, touch-friendly cloud Point of Sale (POS) and inventory system by Innovation Trove. 5-second checkouts, 100% offline mode, KOT, and WhatsApp bills. Visit itrovepos.com.')
@section('title', 'ITrove POS - Touch Point of Sale')

@section('content')
<!-- Page Header Banner -->
<section class="page-title centred" style="background: linear-gradient(135deg, #000140 0%, #000279 100%);">
    <div class="pattern-layer" style="background-image: url({{ asset('frontend/assets/images/shape/shape-87.png') }}); opacity: 0.15;"></div>
    <div class="auto-container">
        <div class="content-box">
            <span class="badge badge-pill px-3 py-2 mb-3" style="background: rgba(255,255,255,0.16); color: #ffffff; font-size: 11px; font-weight: 700; letter-spacing: 1px; text-transform: uppercase; border: 1px solid rgba(255,255,255,0.24);">
                FLAGSHIP RETAIL &amp; RESTAURANT TECHNOLOGY
            </span>
            <h1 style="font-size: 42px; font-weight: 800; color: #ffffff; margin-bottom: 10px;">ITrove POS</h1>
            <p style="color: #e2e8f0; font-size: 18px; max-width: 750px; margin: 0 auto 20px;">
                Lightning-Fast Touchscreen Point of Sale, Smart Inventory &amp; Multi-Outlet Engine for Retailers &amp; Food Businesses.
            </p>
            <ul class="bread-crumb clearfix">
                <li><a href="{{ route('home') }}" style="color: #cbd5e1;">Home</a></li>
                <li><a href="{{ route('products.index') }}" style="color: #cbd5e1;">Products</a></li>
                <li style="color: #fb9506;">ITrove POS</li>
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
                            <i class="fas fa-store mr-1"></i> RETAIL &amp; RESTAURANT
                        </span>
                        <span class="badge px-3 py-1 font-weight-bold mr-2 mb-2" style="background: #eef0ff; color: #000279; border: 1px solid rgba(0, 2, 121, 0.16); font-size: 12px;">
                            <i class="fas fa-bolt mr-1"></i> &lt; 5 SEC CHECKOUT
                        </span>
                        <span class="badge px-3 py-1 font-weight-bold mb-2" style="background: #eef0ff; color: #000279; border: 1px solid rgba(0, 2, 121, 0.16); font-size: 12px;">
                            <i class="fas fa-wifi mr-1"></i> 100% OFFLINE READY
                        </span>
                    </div>

                    <h2 style="font-size: 32px; font-weight: 800; color: #0f172a; line-height: 1.3; margin-bottom: 18px;">
                        Eliminate Queue Delays, Prevent Stock Theft, &amp; Supercharge Store Sales
                    </h2>

                    <p style="font-size: 16px; line-height: 27px; color: #475569; margin-bottom: 25px;">
                        <strong>ITrove POS</strong> is engineered for high-transaction speed and ruthless reliability. Whether you run a bustling supermarket, clothing boutique, cafe, bakery, or multi-outlet restaurant chain, experience continuous billing even when your internet connection drops.
                    </p>

                    <div class="row mb-4">
                        <div class="col-sm-6 mb-3">
                            <div class="d-flex align-items-start">
                                <div class="icon-circle mr-3" style="width: 36px; height: 36px; border-radius: 50%; background: #eef0ff; color: #000279; display: flex; align-items: center; justify-content: center; font-size: 16px; flex-shrink: 0;">
                                    <i class="fas fa-barcode"></i>
                                </div>
                                <div>
                                    <h5 style="font-size: 15px; font-weight: 700; color: #1e293b; margin-bottom: 2px;">Instant Barcode Scanning</h5>
                                    <p style="font-size: 13px; color: #64748b; margin: 0; line-height: 18px;">Rapid 1D/2D wireless and USB barcode scan support.</p>
                                </div>
                            </div>
                        </div>

                        <div class="col-sm-6 mb-3">
                            <div class="d-flex align-items-start">
                                <div class="icon-circle mr-3" style="width: 36px; height: 36px; border-radius: 50%; background: #eef0ff; color: #000279; display: flex; align-items: center; justify-content: center; font-size: 16px; flex-shrink: 0;">
                                    <i class="fas fa-shield-alt"></i>
                                </div>
                                <div>
                                    <h5 style="font-size: 15px; font-weight: 700; color: #1e293b; margin-bottom: 2px;">Zero Offline Downtime</h5>
                                    <p style="font-size: 13px; color: #64748b; margin: 0; line-height: 18px;">Keep billing during internet outages. Autosyncs to cloud.</p>
                                </div>
                            </div>
                        </div>

                        <div class="col-sm-6 mb-3">
                            <div class="d-flex align-items-start">
                                <div class="icon-circle mr-3" style="width: 36px; height: 36px; border-radius: 50%; background: #eef0ff; color: #000279; display: flex; align-items: center; justify-content: center; font-size: 16px; flex-shrink: 0;">
                                    <i class="fas fa-utensils"></i>
                                </div>
                                <div>
                                    <h5 style="font-size: 15px; font-weight: 700; color: #1e293b; margin-bottom: 2px;">Kitchen KOT &amp; Tables</h5>
                                    <p style="font-size: 13px; color: #64748b; margin: 0; line-height: 18px;">Send orders directly to kitchen displays and split checks.</p>
                                </div>
                            </div>
                        </div>

                        <div class="col-sm-6 mb-3">
                            <div class="d-flex align-items-start">
                                <div class="icon-circle mr-3" style="width: 36px; height: 36px; border-radius: 50%; background: #eef0ff; color: #000279; display: flex; align-items: center; justify-content: center; font-size: 16px; flex-shrink: 0;">
                                    <i class="fas fa-print"></i>
                                </div>
                                <div>
                                    <h5 style="font-size: 15px; font-weight: 700; color: #1e293b; margin-bottom: 2px;">Thermal &amp; WhatsApp Bills</h5>
                                    <p style="font-size: 13px; color: #64748b; margin: 0; line-height: 18px;">2-inch/3-inch receipt printing + paperless WhatsApp slips.</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Direct Actions -->
                    <div class="d-flex align-items-center flex-wrap pt-2">
                        <a href="https://itrovepos.com/" target="_blank" rel="noopener noreferrer" class="theme-btn btn-ten mr-3 mb-2" style="padding: 12px 28px; font-size: 15px;">
                            Launch itrovepos.com <i class="fas fa-external-link-alt ml-1"></i>
                        </a>
                        <a href="{{ route('get-quote') }}" class="btn mb-2 font-weight-bold" style="padding: 11px 24px; font-size: 15px; border-radius: 8px; border: 2px solid #000279; color: #000279; background: transparent;">
                            Request Live POS Demo <i class="fas fa-cash-register ml-1"></i>
                        </a>
                    </div>
                </div>
            </div>

            <!-- Graphic Preview -->
            <div class="col-lg-6 col-md-12 col-sm-12">
                <div class="product-visual-card shadow-lg rounded" style="border: 1px solid #cbd5e1; background: #0f172a; overflow: hidden; position: relative;">
                    <div class="mockup-header px-4 py-2 d-flex align-items-center justify-content-between" style="background: #000279; color: #ffffff;">
                        <div class="d-flex align-items-center">
                            <span class="badge badge-pill mr-2" style="font-size: 10px; font-weight: 800; background: rgba(255,255,255,0.16); color: #ffffff; border: 1px solid rgba(255,255,255,0.24);">ACTIVE TERMINAL</span>
                            <span style="font-size: 13px; font-weight: 600; letter-spacing: 0.5px;">itrovepos.com &bull; Counter #01 (Supermarket Mode)</span>
                        </div>
                        <div style="font-size: 12px; color: #cbd5e1;">
                            <i class="fas fa-check-circle mr-1"></i> Auto-Synced
                        </div>
                    </div>
                    <img src="{{ asset('frontend/assets/images/products/pos-terminal-mockup.svg') }}" alt="ITrove POS Terminal UI Mockup" style="width: 100%; height: auto; display: block;">
                    <div class="mockup-footer p-3 text-center" style="background: #f8fafc; border-top: 1px solid #e2e8f0;">
                        <span style="font-size: 13px; color: #475569; font-weight: 600;">
                            <i class="fas fa-desktop mr-1" style="color: #000279;"></i> Compatible with Touch POS, Sunmi, Android POS, Windows &amp; iPad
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
                    <h3 style="font-size: 36px; font-weight: 800; color: #ffffff; margin-bottom: 2px;">&lt; 5s</h3>
                    <p style="color: #cbd5e1; font-size: 14px; margin: 0;">Average Checkout Duration</p>
                </div>
            </div>
            <div class="col-lg-3 col-md-6 col-sm-6 mb-3 mb-lg-0">
                <div class="metric-item">
                    <h3 style="font-size: 36px; font-weight: 800; color: #ffffff; margin-bottom: 2px;">100%</h3>
                    <p style="color: #cbd5e1; font-size: 14px; margin: 0;">Offline Sales Resiliency</p>
                </div>
            </div>
            <div class="col-lg-3 col-md-6 col-sm-6 mb-3 mb-lg-0">
                <div class="metric-item">
                    <h3 style="font-size: 36px; font-weight: 800; color: #ffffff; margin-bottom: 2px;">0%</h3>
                    <p style="color: #cbd5e1; font-size: 14px; margin: 0;">Stock Pilferage Discrepancy</p>
                </div>
            </div>
            <div class="col-lg-3 col-md-6 col-sm-6">
                <div class="metric-item">
                    <h3 style="font-size: 36px; font-weight: 800; color: #ffffff; margin-bottom: 2px;">99.9%</h3>
                    <p style="color: #cbd5e1; font-size: 14px; margin: 0;">Cloud Sync Reliability</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Deep Dive Core Modules Grid -->
<section class="py-5" style="background: #f8fafc;">
    <div class="auto-container">
        <div class="sec-title style-two centred mb-5">
            <h5 style="color: #000279; font-size: 12px; font-weight: 800; letter-spacing: 1.5px; text-transform: uppercase;">ENTERPRISE RETAIL FEATURES</h5>
            <h2 style="font-size: 34px; font-weight: 800; color: #0f172a; margin-bottom: 10px;">Built for Intense Retail &amp; Food Service Environments</h2>
            <div class="divider" style="background-image: url({{ asset('frontend/assets/images/icons/divider-1.png') }});"></div>
            <p style="max-width: 750px; margin: 0 auto; color: #64748b; font-size: 15px;">
                Engineered with input from high-volume store owners and restaurateurs to maximize sales speed, inventory control, and customer retention.
            </p>
        </div>

        <div class="row clearfix">
            <!-- Module 1 -->
            <div class="col-lg-4 col-md-6 col-sm-12 mb-4">
                <div class="module-card p-4 rounded shadow-sm bg-white h-100" style="border: 1px solid #e2e8f0; border-top: 4px solid #000279; transition: transform 0.2s ease;">
                    <div class="d-flex align-items-center mb-3">
                        <div style="width: 44px; height: 44px; border-radius: 8px; background: #eef0ff; color: #000279; display: flex; align-items: center; justify-content: center; font-size: 20px;" class="mr-3">
                            <i class="fas fa-tachometer-alt"></i>
                        </div>
                        <h4 style="font-size: 18px; font-weight: 700; color: #0f172a; margin: 0;">High-Speed Touchscreen Billing</h4>
                    </div>
                    <p style="font-size: 14px; color: #64748b; line-height: 22px; margin-bottom: 15px;">
                        Quick-category tile grid, item search by name/SKU, and quick tender shortcuts make checkouts lightning-fast. Hold transactions and switch between multiple customers seamlessly.
                    </p>
                    <ul style="font-size: 13px; color: #334155; line-height: 22px; padding-left: 18px; list-style: disc;">
                        <li>Hold cart &amp; recall tickets anytime</li>
                        <li>Multi-tender split: Cash, Card, UPI QR</li>
                        <li>Custom item discounts &amp; cart coupons</li>
                    </ul>
                </div>
            </div>

            <!-- Module 2 -->
            <div class="col-lg-4 col-md-6 col-sm-12 mb-4">
                <div class="module-card p-4 rounded shadow-sm bg-white h-100" style="border: 1px solid #e2e8f0; border-top: 4px solid #000279; transition: transform 0.2s ease;">
                    <div class="d-flex align-items-center mb-3">
                        <div style="width: 44px; height: 44px; border-radius: 8px; background: #eef0ff; color: #000279; display: flex; align-items: center; justify-content: center; font-size: 20px;" class="mr-3">
                            <i class="fas fa-boxes"></i>
                        </div>
                        <h4 style="font-size: 18px; font-weight: 700; color: #0f172a; margin: 0;">Multi-Store Inventory &amp; Expiry</h4>
                    </div>
                    <p style="font-size: 14px; color: #64748b; line-height: 22px; margin-bottom: 15px;">
                        Track inventory levels across central warehouses and retail branches in real-time. Manage batch numbers, manufacturing dates, and receive automated alerts before goods expire.
                    </p>
                    <ul style="font-size: 13px; color: #334155; line-height: 22px; padding-left: 18px; list-style: disc;">
                        <li>Batch &amp; Expiry tracking with FIFO/FEFO</li>
                        <li>Automated low-stock threshold purchase alerts</li>
                        <li>Inter-branch stock transfer orders &amp; audits</li>
                    </ul>
                </div>
            </div>

            <!-- Module 3 -->
            <div class="col-lg-4 col-md-6 col-sm-12 mb-4">
                <div class="module-card p-4 rounded shadow-sm bg-white h-100" style="border: 1px solid #e2e8f0; border-top: 4px solid #000279; transition: transform 0.2s ease;">
                    <div class="d-flex align-items-center mb-3">
                        <div style="width: 44px; height: 44px; border-radius: 8px; background: #eef0ff; color: #000279; display: flex; align-items: center; justify-content: center; font-size: 20px;" class="mr-3">
                            <i class="fas fa-utensils"></i>
                        </div>
                        <h4 style="font-size: 18px; font-weight: 700; color: #0f172a; margin: 0;">Restaurant KOT &amp; Table Orders</h4>
                    </div>
                    <p style="font-size: 14px; color: #64748b; line-height: 22px; margin-bottom: 15px;">
                        Full restaurant operating system. Map visual dining table layouts, send instant kitchen order tickets (KOT) to chef printers, support item modifiers (e.g. less spicy, no onions), and split bills.
                    </p>
                    <ul style="font-size: 13px; color: #334155; line-height: 22px; padding-left: 18px; list-style: disc;">
                        <li>Floor map with occupied/vacant table colors</li>
                        <li>Kitchen Display System (KDS) &amp; thermal KOT</li>
                        <li>Takeaway, Dine-in &amp; Online delivery modes</li>
                    </ul>
                </div>
            </div>

            <!-- Module 4 -->
            <div class="col-lg-4 col-md-6 col-sm-12 mb-4">
                <div class="module-card p-4 rounded shadow-sm bg-white h-100" style="border: 1px solid #e2e8f0; border-top: 4px solid #000279; transition: transform 0.2s ease;">
                    <div class="d-flex align-items-center mb-3">
                        <div style="width: 44px; height: 44px; border-radius: 8px; background: #eef0ff; color: #000279; display: flex; align-items: center; justify-content: center; font-size: 20px;" class="mr-3">
                            <i class="fab fa-whatsapp"></i>
                        </div>
                        <h4 style="font-size: 18px; font-weight: 700; color: #0f172a; margin: 0;">WhatsApp Digital Receipts</h4>
                    </div>
                    <p style="font-size: 14px; color: #64748b; line-height: 22px; margin-bottom: 15px;">
                        Save paper and impress modern shoppers. Send customized digital invoices directly to the customer's WhatsApp along with reward points earned and upcoming festival discount vouchers.
                    </p>
                    <ul style="font-size: 13px; color: #334155; line-height: 22px; padding-left: 18px; list-style: disc;">
                        <li>Zero thermal paper cost option</li>
                        <li>Automated WhatsApp delivery with store logo</li>
                        <li>Build a repeat customer mobile database</li>
                    </ul>
                </div>
            </div>

            <!-- Module 5 -->
            <div class="col-lg-4 col-md-6 col-sm-12 mb-4">
                <div class="module-card p-4 rounded shadow-sm bg-white h-100" style="border: 1px solid #e2e8f0; border-top: 4px solid #000279; transition: transform 0.2s ease;">
                    <div class="d-flex align-items-center mb-3">
                        <div style="width: 44px; height: 44px; border-radius: 8px; background: #eef0ff; color: #000279; display: flex; align-items: center; justify-content: center; font-size: 20px;" class="mr-3">
                            <i class="fas fa-heart"></i>
                        </div>
                        <h4 style="font-size: 18px; font-weight: 700; color: #0f172a; margin: 0;">Customer Loyalty &amp; CRM</h4>
                    </div>
                    <p style="font-size: 14px; color: #64748b; line-height: 22px; margin-bottom: 15px;">
                        Reward loyal shoppers with cashback points, tier levels (Silver, Gold, Platinum), and automated birthday discount promotions. View customer purchase histories in one tap.
                    </p>
                    <ul style="font-size: 13px; color: #334155; line-height: 22px; padding-left: 18px; list-style: disc;">
                        <li>Automated points earning &amp; redemption at checkout</li>
                        <li>Customer purchase habit analytics</li>
                        <li>Targeted SMS / WhatsApp promotion blasts</li>
                    </ul>
                </div>
            </div>

            <!-- Module 6 -->
            <div class="col-lg-4 col-md-6 col-sm-12 mb-4">
                <div class="module-card p-4 rounded shadow-sm bg-white h-100" style="border: 1px solid #e2e8f0; border-top: 4px solid #000279; transition: transform 0.2s ease;">
                    <div class="d-flex align-items-center mb-3">
                        <div style="width: 44px; height: 44px; border-radius: 8px; background: #eef0ff; color: #000279; display: flex; align-items: center; justify-content: center; font-size: 20px;" class="mr-3">
                            <i class="fas fa-chart-pie"></i>
                        </div>
                        <h4 style="font-size: 18px; font-weight: 700; color: #0f172a; margin: 0;">Real-Time Mobile HQ Reports</h4>
                    </div>
                    <p style="font-size: 14px; color: #64748b; line-height: 22px; margin-bottom: 15px;">
                        Business owners can monitor live gross sales, gross margins, cash in drawer, top-selling items, and cashier discrepancies from their mobile phones anytime, from anywhere in the world.
                    </p>
                    <ul style="font-size: 13px; color: #334155; line-height: 22px; padding-left: 18px; list-style: disc;">
                        <li>End of day (X/Z Report) cash reconciliation</li>
                        <li>Gross profit and net margin calculations</li>
                        <li>Cashier register open/close shift tracking</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Hardware Compatibility Grid -->
<section class="py-5" style="background: #ffffff; border-bottom: 1px solid #e2e8f0;">
    <div class="auto-container">
        <div class="sec-title style-two centred mb-5">
            <h5 style="color: #000279; font-size: 12px; font-weight: 800; letter-spacing: 1.5px; text-transform: uppercase;">DEVICE FREEDOM</h5>
            <h2 style="font-size: 32px; font-weight: 800; color: #0f172a; margin-bottom: 10px;">Works with the Hardware You Already Own</h2>
            <div class="divider" style="background-image: url({{ asset('frontend/assets/images/icons/divider-1.png') }});"></div>
            <p style="max-width: 700px; margin: 0 auto; color: #64748b; font-size: 15px;">
                Zero expensive proprietary locks. ITrove POS runs smoothly across standard retail hardware.
            </p>
        </div>

        <div class="row clearfix text-center">
            <div class="col-lg-3 col-md-6 col-sm-6 mb-4">
                <div class="p-4 border rounded shadow-sm h-100 bg-light">
                    <div class="mb-3" style="font-size: 36px; color: #000279;"><i class="fas fa-desktop"></i></div>
                    <h5 style="font-weight: 700; color: #0f172a;">Windows PC &amp; All-in-One</h5>
                    <p style="font-size: 13px; color: #64748b; margin: 0;">Any Windows 10/11 desktop, laptop, or dual-screen touch terminal.</p>
                </div>
            </div>
            <div class="col-lg-3 col-md-6 col-sm-6 mb-4">
                <div class="p-4 border rounded shadow-sm h-100 bg-light">
                    <div class="mb-3" style="font-size: 36px; color: #000279;"><i class="fas fa-tablet-alt"></i></div>
                    <h5 style="font-weight: 700; color: #0f172a;">Android POS &amp; Sunmi</h5>
                    <p style="font-size: 13px; color: #64748b; margin: 0;">Dedicated handheld smart terminals (Sunmi, PineLabs, iMin, etc.).</p>
                </div>
            </div>
            <div class="col-lg-3 col-md-6 col-sm-6 mb-4">
                <div class="p-4 border rounded shadow-sm h-100 bg-light">
                    <div class="mb-3" style="font-size: 36px; color: #000279;"><i class="fas fa-print"></i></div>
                    <h5 style="font-weight: 700; color: #0f172a;">Thermal Printers</h5>
                    <p style="font-size: 13px; color: #64748b; margin: 0;">USB, Bluetooth, Wi-Fi, and LAN thermal receipt printers (2-inch &amp; 3-inch).</p>
                </div>
            </div>
            <div class="col-lg-3 col-md-6 col-sm-6 mb-4">
                <div class="p-4 border rounded shadow-sm h-100 bg-light">
                    <div class="mb-3" style="font-size: 36px; color: #000279;"><i class="fas fa-weight"></i></div>
                    <h5 style="font-weight: 700; color: #0f172a;">Weighing Scale &amp; Drawer</h5>
                    <p style="font-size: 13px; color: #64748b; margin: 0;">Electronic RS-232 weighing scale sync &amp; RJ11 cash drawer trigger.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- FAQs Section -->
<section class="py-5" style="background: #f8fafc;">
    <div class="auto-container">
        <div class="sec-title style-two centred mb-5">
            <h5 style="color: #000279; font-size: 12px; font-weight: 800; letter-spacing: 1.5px; text-transform: uppercase;">FREQUENTLY ASKED QUESTIONS</h5>
            <h2 style="font-size: 32px; font-weight: 800; color: #0f172a; margin-bottom: 10px;">Got Questions About ITrove POS?</h2>
            <div class="divider" style="background-image: url({{ asset('frontend/assets/images/icons/divider-1.png') }});"></div>
        </div>

        <div class="row justify-content-center">
            <div class="col-lg-9 col-md-12">
                <div class="accordion" id="posFaqAccordion">
                    <div class="card mb-3 border-0 shadow-sm" style="border-radius: 8px; overflow: hidden;">
                        <div class="card-header bg-white p-3" id="headingPosOne">
                            <h5 class="mb-0">
                                <button class="btn btn-link text-left text-dark font-weight-bold w-100 d-flex justify-content-between align-items-center" type="button" data-toggle="collapse" data-target="#collapsePosOne" aria-expanded="true" aria-controls="collapsePosOne" style="font-size: 16px; text-decoration: none;">
                                    <span>What happens if the internet goes down during busy store hours?</span>
                                    <i class="fas fa-chevron-down text-muted"></i>
                                </button>
                            </h5>
                        </div>
                        <div id="collapsePosOne" class="collapse show" aria-labelledby="headingPosOne" data-parent="#posFaqAccordion">
                            <div class="card-body pt-0 text-muted" style="font-size: 14.5px; line-height: 24px;">
                                You never stop billing! ITrove POS features local browser caching and background database indexing. You can scan barcodes, collect cash/card payments, print physical thermal receipts, and issue new orders offline. As soon as internet connectivity returns, all offline bills automatically sync to your cloud database in the background without duplicate billing.
                            </div>
                        </div>
                    </div>

                    <div class="card mb-3 border-0 shadow-sm" style="border-radius: 8px; overflow: hidden;">
                        <div class="card-header bg-white p-3" id="headingPosTwo">
                            <h5 class="mb-0">
                                <button class="btn btn-link text-left text-dark font-weight-bold w-100 d-flex justify-content-between align-items-center collapsed" type="button" data-toggle="collapse" data-target="#collapsePosTwo" aria-expanded="false" aria-controls="collapsePosTwo" style="font-size: 16px; text-decoration: none;">
                                    <span>Can ITrove POS handle restaurant KOT and table management?</span>
                                    <i class="fas fa-chevron-down text-muted"></i>
                                </button>
                            </h5>
                        </div>
                        <div id="collapsePosTwo" class="collapse" aria-labelledby="headingPosTwo" data-parent="#posFaqAccordion">
                            <div class="card-body pt-0 text-muted" style="font-size: 14.5px; line-height: 24px;">
                                Absolutely! ITrove POS includes a dedicated Restaurant Mode with visual table layouts, split-bill calculators, item kitchen modifiers, and Kitchen Order Ticket (KOT) routing to thermal kitchen printers or tablet Kitchen Display Systems (KDS).
                            </div>
                        </div>
                    </div>

                    <div class="card mb-3 border-0 shadow-sm" style="border-radius: 8px; overflow: hidden;">
                        <div class="card-header bg-white p-3" id="headingPosThree">
                            <h5 class="mb-0">
                                <button class="btn btn-link text-left text-dark font-weight-bold w-100 d-flex justify-content-between align-items-center collapsed" type="button" data-toggle="collapse" data-target="#collapsePosThree" aria-expanded="false" aria-controls="collapsePosThree" style="font-size: 16px; text-decoration: none;">
                                    <span>Can I manage multiple retail outlets from one master login?</span>
                                    <i class="fas fa-chevron-down text-muted"></i>
                                </button>
                            </h5>
                        </div>
                        <div id="collapsePosThree" class="collapse" aria-labelledby="headingPosThree" data-parent="#posFaqAccordion">
                            <div class="card-body pt-0 text-muted" style="font-size: 14.5px; line-height: 24px;">
                                Yes! Our multi-outlet central architecture allows store owners to view consolidated sales reports across 5, 20, or 100+ branches. You can set uniform prices or store-specific pricing, transfer inventory between outlets, and manage cashier employee rights centrally.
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
            START BILLING SMARTER
        </span>
        <h2 style="font-size: 34px; font-weight: 800; color: #ffffff; margin-bottom: 15px;">
            Ready to Upgrade Your Retail or Food Service Billing?
        </h2>
        <p style="font-size: 16px; color: #cbd5e1; max-width: 650px; margin: 0 auto 30px;">
            Visit our live platform at <strong class="text-white">itrovepos.com</strong> or schedule a live interactive terminal demonstration for your store staff.
        </p>
        <div class="d-flex justify-content-center flex-wrap">
            <a href="https://itrovepos.com/" target="_blank" rel="noopener noreferrer" class="theme-btn btn-ten mr-3 mb-2" style="padding: 12px 30px;">
                Visit itrovepos.com <i class="fas fa-external-link-alt ml-1"></i>
            </a>
            <a href="{{ route('get-quote') }}" class="btn btn-outline-light mb-2 font-weight-bold" style="padding: 11px 26px; font-size: 15px; border-radius: 8px;">
                Book Free Store Demo
            </a>
        </div>
    </div>
</section>

@endsection
