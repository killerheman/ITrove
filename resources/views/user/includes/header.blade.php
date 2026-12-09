<!-- main header -->
<style>
    /* Sleek, compact, full-width navbar */
    .header-style-six .header-lower {
        background: #3b0764 !important;
        border-bottom: 1px solid rgba(255, 255, 255, 0.08);
        box-shadow: 0 2px 14px rgba(0, 0, 0, 0.16);
    }
    .header-style-six .header-lower:before,
    .header-style-six .header-lower:after {
        display: none !important;
    }
    .header-style-six .header-lower .logo-box {
        padding: 12px 0px !important;
    }
    .header-style-six .header-lower .logo-box .logo img {
        max-height: 38px !important;
        width: auto !important;
    }
    .header-style-six .header-lower .main-menu .navigation > li {
        margin: 0px 10px !important;
        padding: 19px 0px !important;
    }
    .header-style-six .main-menu .navigation > li > a {
        font-size: 14px !important;
        font-weight: 500 !important;
        line-height: 24px !important;
        padding-right: 13px !important;
        letter-spacing: 0.2px;
    }
    .header-style-six .main-menu .navigation > li.dropdown > a:before {
        right: 0px !important;
        font-size: 11px !important;
    }
    .header-style-six .nav-right-content {
        margin-left: 16px !important;
        padding: 13px 0px !important;
    }
    .header-style-six .nav-right-content .btn-box .theme-btn,
    .sticky-header .nav-right-content .btn-box .theme-btn {
        padding: 8px 20px !important;
        font-size: 13.5px !important;
        font-weight: 600 !important;
        line-height: 20px !important;
        border-radius: 6px !important;
        box-shadow: 0 2px 8px rgba(251, 149, 6, 0.25) !important;
    }
    /* Compact, crisp sticky header */
    .fixed-header .sticky-header {
        opacity: 1 !important;
        background: #3b0764 !important;
        border-bottom: 1px solid rgba(255, 255, 255, 0.08);
        box-shadow: 0 4px 18px rgba(0, 0, 0, 0.22) !important;
    }
    .sticky-header .sticky-logo {
        padding: 11px 0px !important;
    }
    .sticky-header .sticky-logo img {
        max-height: 36px !important;
        width: auto !important;
    }
    .sticky-header .main-menu .navigation > li {
        margin: 0px 10px !important;
        padding: 17px 0px !important;
        font-weight: 500 !important;
    }
    .sticky-header .main-menu .navigation > li > a {
        font-size: 14px !important;
        font-weight: 500 !important;
        line-height: 24px !important;
        color: #ffffff !important;
    }
    .sticky-header .nav-right-content {
        margin-left: 16px !important;
        padding: 11px 0px !important;
    }
    @media (max-width: 1199px) {
        .header-style-six .menu-area .mobile-nav-toggler {
            margin-top: 12px !important;
        }
    }
</style>
<header class="main-header header-style-six">
    <!-- header-lower -->
    <div class="header-lower">
        <div class="auto-container">
            <div class="outer-box clearfix">
                <div class="logo-box pull-left">
                    <figure class="logo">
                        <a href="{{ route('home') }}">
                            <img src="{{ asset('frontend/assets/images/logo/logo1.png') }}" alt="Innovation Trove™" style="max-height: 38px; width: auto;">
                        </a>
                    </figure>
                </div>
                <div class="menu-area pull-right clearfix">
                    <!--Mobile Navigation Toggler-->
                    <div class="mobile-nav-toggler">
                        <i class="icon-bar"></i>
                        <i class="icon-bar"></i>
                        <i class="icon-bar"></i>
                    </div>
                    <nav class="main-menu navbar-expand-md navbar-light">
                        <div class="collapse navbar-collapse show clearfix" id="navbarSupportedContent">
                            <ul class="navigation clearfix">
                                <li class="{{ Request::is('/') ? 'current' : '' }}">
                                    <a href="{{ route('home') }}">Home</a>
                                </li>
                                <li class="{{ Request::is('about') ? 'current' : '' }}">
                                    <a href="{{ route('about') }}">About Us</a>
                                </li>
                                <li class="dropdown {{ Request::is('products*') ? 'current' : '' }}">
                                    <a href="{{ route('products.index') }}">Products</a>
                                    <ul style="min-width: 290px; box-shadow: 0 10px 30px rgba(0,0,0,0.15); border-radius: 8px;">
                                        <li><a href="{{ route('products.index') }}" style="font-weight: 600;"><i class="fas fa-th-large mr-2" style="color: #000279; font-size: 13px;"></i> All Products Suite</a></li>
                                        <li><a href="{{ route('products.school') }}"><i class="fas fa-graduation-cap mr-2" style="color: #000279; font-size: 13px;"></i> ITrove School <span class="badge badge-pill ml-1" style="font-size: 9px; vertical-align: middle; background: #eef0ff; color: #000279;">ERP</span></a></li>
                                        <li><a href="{{ route('products.pos') }}"><i class="fas fa-cash-register mr-2" style="color: #000279; font-size: 13px;"></i> ITrove POS <span class="badge badge-pill ml-1" style="font-size: 9px; vertical-align: middle; background: #eef0ff; color: #000279;">POS</span></a></li>
                                        <li><a href="{{ route('products.bill') }}"><i class="fas fa-file-invoice-dollar mr-2" style="color: #000279; font-size: 13px;"></i> ITrove Bill <span class="badge badge-pill ml-1" style="font-size: 9px; vertical-align: middle; background: #eef0ff; color: #000279;">GST</span></a></li>
                                        <li><a href="{{ route('products.hms') }}"><i class="fas fa-hospital-alt mr-2" style="color: #000279; font-size: 13px;"></i> ITrove HMS <span class="badge badge-pill ml-1" style="font-size: 9px; vertical-align: middle; background: #eef0ff; color: #000279;">HMS</span></a></li>
                                    </ul>
                                </li>
                                <li class="{{ Request::is('services') || Request::is('service-details*') ? 'current' : '' }}">
                                    <a href="{{ route('services') }}">Services</a>
                                </li>
                                <li class="{{ Request::is('works') || Request::is('project-details*') ? 'current' : '' }}">
                                    <a href="{{ route('works') }}">Works</a>
                                </li>
                                <li class="{{ Request::is('blog*') ? 'current' : '' }}">
                                    <a href="{{ route('blog') }}">Blog</a>
                                </li>
                                <li class="{{ Request::is('contact-us') ? 'current' : '' }}">
                                    <a href="{{ route('contact') }}">Contact</a>
                                </li>
                            </ul>
                        </div>
                    </nav>
                    <div class="nav-right-content clearfix">
                        <div class="btn-box">
                            <a href="{{ route('get-quote') }}" class="theme-btn btn-ten">Get a Quote</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!--sticky Header-->
    <div class="sticky-header">
        <div class="auto-container">
            <div class="outer-box clearfix">
                <figure class="sticky-logo pull-left">
                    <a href="{{ route('home') }}"><img src="{{ asset('frontend/assets/images/logo/logo6.png') }}" alt="Innovation Trove™" style="max-height: 36px; width: auto;"></a>
                </figure>
                <div class="menu-area pull-right clearfix">
                    <nav class="main-menu clearfix">
                        <!--Keep This Empty / Menu will come through Javascript-->
                    </nav>
                    <div class="nav-right-content clearfix">
                        <div class="btn-box">
                            <a href="{{ route('get-quote') }}" class="theme-btn btn-ten">Get a Quote</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</header>
<!-- main-header end -->

<!-- Mobile Menu  -->
<div class="mobile-menu">
    <div class="menu-backdrop"></div>
    <div class="close-btn"><i class="fas fa-times"></i></div>

    <nav class="menu-box">
        <div class="nav-logo">
            <a href="{{ route('home') }}">
                <img src="{{ asset('frontend/assets/images/logo/logo1.png') }}" alt="Innovation Trove™" title="Logo" style="max-height: 52px; width: auto;">
            </a>
        </div>
        <div class="menu-outer">
            <!--Here Menu Will Come Automatically Via Javascript / Same Menu as in Header-->
        </div>
        <div class="contact-info">
            <h4>Contact Info</h4>
            <ul>
                <li><i class="fas fa-map-marker-alt mr-2"></i> Jaigaon (HQ), Jalpaiguri, WB | Patna, Bihar</li>
                <li><i class="fas fa-phone mr-2"></i> <a href="tel:+919648061515">+91-9648061515</a> / <a href="tel:+97517126364">+975-17126364</a></li>
                <li><i class="far fa-envelope mr-2"></i> <a href="mailto:info@innovationtrove.in">info@innovationtrove.in</a></li>
            </ul>
        </div>
        <div class="social-links">
            <ul class="clearfix">
                <li><a href="https://x.com/InnovationTrove" target="_blank" rel="noopener noreferrer"><span class="fab fa-twitter"></span></a></li>
                <li><a href="https://www.facebook.com/profile.php?id=100089113158762" target="_blank" rel="noopener noreferrer"><span class="fab fa-facebook-square"></span></a></li>
                <li><a href="https://www.linkedin.com/company/innovation-trove-llp" target="_blank" rel="noopener noreferrer"><span class="fab fa-linkedin-in"></span></a></li>
                <li><a href="https://www.instagram.com/innovationtrove/" target="_blank" rel="noopener noreferrer"><span class="fab fa-instagram"></span></a></li>
            </ul>
        </div>
    </nav>
</div>
<!-- End Mobile Menu -->
