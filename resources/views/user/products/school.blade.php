@extends('user.includes.master')

@section('meta_title', 'ITrove School - Complete School Management System (Laravel Admin & Flutter Apps)')
@section('meta_keywords', 'itrove school, eschool flutter app, virtual school management system, school erp flutter laravel, student parent teacher app, online exam school software, school fee payment app')
@section('meta_description', 'ITrove School is a complete virtual school management ERP powered by Laravel web admin and native Flutter mobile apps for Students, Parents, and Teachers. Includes online exams, attendance, fees, timetable, and school website.')
@section('title', 'ITrove School - School ERP & Flutter Mobile Ecosystem')

@section('content')
<!-- Page Header Banner -->
<section class="page-title centred" style="background: linear-gradient(135deg, #000140 0%, #000279 100%);">
    <div class="pattern-layer" style="background-image: url({{ asset('frontend/assets/images/shape/shape-87.png') }}); opacity: 0.15;"></div>
    <div class="auto-container">
        <div class="content-box">
            <span class="badge badge-pill px-3 py-2 mb-3" style="background: rgba(255,255,255,0.16); color: #ffffff; font-size: 11px; font-weight: 700; letter-spacing: 1px; text-transform: uppercase; border: 1px solid rgba(255,255,255,0.24);">
                CROSS-PLATFORM EDUCATION ECOSYSTEM &bull; LARAVEL &bull; FLUTTER APPS
            </span>
            <h1 style="font-size: 42px; font-weight: 800; color: #ffffff; margin-bottom: 12px;">ITrove School</h1>
            <p style="color: #e2e8f0; font-size: 18px; max-width: 820px; margin: 0 auto 20px; line-height: 28px;">
                Virtual School Management System with Powerful <strong>Laravel Admin Panel</strong>, Integrated <strong>School Website</strong>, and 3 Dedicated Native <strong>Flutter Mobile Apps</strong> for Students, Parents, and Teachers.
            </p>
            <ul class="bread-crumb clearfix">
                <li><a href="{{ route('home') }}" style="color: #cbd5e1;">Home</a></li>
                <li><a href="{{ route('products.index') }}" style="color: #cbd5e1;">Products</a></li>
                <li style="color: #fb9506;">ITrove School</li>
            </ul>
        </div>
    </div>
</section>

<!-- Product Hero Showcase Strip with 3D Ecosystem Mockup -->
<section class="product-hero-strip py-5" style="background: #ffffff; border-bottom: 1px solid #e2e8f0;">
    <div class="auto-container">
        <div class="row align-items-center clearfix">
            <div class="col-lg-6 col-md-12 col-sm-12 mb-4 mb-lg-0">
                <div class="hero-content pr-lg-4">
                    <div class="d-flex align-items-center mb-3 flex-wrap">
                        <span class="badge px-3 py-1 font-weight-bold mr-2 mb-2" style="background: #000279; color: #ffffff; font-size: 12px;">
                            <i class="fas fa-graduation-cap mr-1"></i> COMPLETE SCHOOL SUITE
                        </span>
                        <span class="badge px-3 py-1 font-weight-bold mr-2 mb-2" style="background: #eef0ff; color: #000279; border: 1px solid rgba(0, 2, 121, 0.16); font-size: 12px;">
                            <i class="fas fa-mobile-alt mr-1"></i> 3 FLUTTER NATIVE APPS
                        </span>
                        <span class="badge px-3 py-1 font-weight-bold mb-2" style="background: #eef0ff; color: #000279; border: 1px solid rgba(0, 2, 121, 0.16); font-size: 12px;">
                            <i class="fab fa-laravel mr-1"></i> LARAVEL 10+ BACKEND
                        </span>
                    </div>

                    <h2 style="font-size: 32px; font-weight: 800; color: #0f172a; line-height: 1.3; margin-bottom: 18px;">
                        Connect Administrators, Teachers, Students &amp; Parents into One Seamless Digital Campus
                    </h2>

                    <p style="font-size: 16px; line-height: 27px; color: #475569; margin-bottom: 22px;">
                        <strong>ITrove School</strong> is an enterprise-grade virtual school operating system. It merges a responsive Laravel web dashboard for school administrators with high-performance Flutter mobile applications for Android and iOS. Manage admissions, fee collection, timed online exams, attendance, homework, timetables, and teacher-parent communication effortlessly.
                    </p>

                    <div class="row mb-4">
                        <div class="col-sm-6 mb-3">
                            <div class="d-flex align-items-start">
                                <div class="icon-circle mr-3" style="width: 36px; height: 36px; border-radius: 50%; background: #eef0ff; color: #000279; display: flex; align-items: center; justify-content: center; font-size: 16px; flex-shrink: 0;">
                                    <i class="fas fa-laptop-code"></i>
                                </div>
                                <div>
                                    <h5 style="font-size: 15px; font-weight: 700; color: #1e293b; margin-bottom: 2px;">Web Admin + CMS Portal</h5>
                                    <p style="font-size: 13px; color: #64748b; margin: 0; line-height: 18px;">Full control over classes, fees, staff, exams, and public school website.</p>
                                </div>
                            </div>
                        </div>

                        <div class="col-sm-6 mb-3">
                            <div class="d-flex align-items-start">
                                <div class="icon-circle mr-3" style="width: 36px; height: 36px; border-radius: 50%; background: #eef0ff; color: #000279; display: flex; align-items: center; justify-content: center; font-size: 16px; flex-shrink: 0;">
                                    <i class="fas fa-users"></i>
                                </div>
                                <div>
                                    <h5 style="font-size: 15px; font-weight: 700; color: #1e293b; margin-bottom: 2px;">Multi-Child Parent App</h5>
                                    <p style="font-size: 13px; color: #64748b; margin: 0; line-height: 18px;">Parents switch between siblings in 1 tap to track attendance &amp; pay fees.</p>
                                </div>
                            </div>
                        </div>

                        <div class="col-sm-6 mb-3">
                            <div class="d-flex align-items-start">
                                <div class="icon-circle mr-3" style="width: 36px; height: 36px; border-radius: 50%; background: #eef0ff; color: #000279; display: flex; align-items: center; justify-content: center; font-size: 16px; flex-shrink: 0;">
                                    <i class="fas fa-stopwatch"></i>
                                </div>
                                <div>
                                    <h5 style="font-size: 15px; font-weight: 700; color: #1e293b; margin-bottom: 2px;">Online Timed Exams</h5>
                                    <p style="font-size: 13px; color: #64748b; margin: 0; line-height: 18px;">Randomized MCQs, secure exam passwords, and instant automated grading.</p>
                                </div>
                            </div>
                        </div>

                        <div class="col-sm-6 mb-3">
                            <div class="d-flex align-items-start">
                                <div class="icon-circle mr-3" style="width: 36px; height: 36px; border-radius: 50%; background: #eef0ff; color: #000279; display: flex; align-items: center; justify-content: center; font-size: 16px; flex-shrink: 0;">
                                    <i class="fas fa-bell"></i>
                                </div>
                                <div>
                                    <h5 style="font-size: 15px; font-weight: 700; color: #1e293b; margin-bottom: 2px;">Firebase Realtime Alerts</h5>
                                    <p style="font-size: 13px; color: #64748b; margin: 0; line-height: 18px;">Instant push notifications for homework, attendance, results &amp; circulars.</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Direct Action Buttons -->
                    <div class="d-flex align-items-center flex-wrap pt-2">
                        <a href="https://itroveschool.com/" target="_blank" rel="noopener noreferrer" class="theme-btn btn-ten mr-3 mb-2" style="padding: 12px 28px; font-size: 15px;">
                            Launch itroveschool.com <i class="fas fa-external-link-alt ml-1"></i>
                        </a>
                        <a href="{{ route('get-quote') }}" class="btn mb-2 font-weight-bold" style="padding: 11px 24px; font-size: 15px; border-radius: 8px; border: 2px solid #000279; color: #000279; background: transparent;">
                            Request Live Demo &amp; APKs <i class="fas fa-mobile-alt ml-1"></i>
                        </a>
                    </div>
                </div>
            </div>

            <!-- 3D Ecosystem Graphic Preview -->
            <div class="col-lg-6 col-md-12 col-sm-12">
                <div class="product-visual-card shadow-lg rounded" style="border: 1px solid #cbd5e1; background: #ffffff; overflow: hidden; position: relative;">
                    <div class="mockup-header px-4 py-2 d-flex align-items-center justify-content-between" style="background: #000279; color: #ffffff;">
                        <div class="d-flex align-items-center">
                            <span class="badge badge-pill mr-2" style="font-size: 10px; background: rgba(255,255,255,0.16); color: #ffffff; border: 1px solid rgba(255,255,255,0.24);">CONNECTED ECOSYSTEM</span>
                            <span style="font-size: 13px; font-weight: 600; letter-spacing: 0.5px;">itroveschool.com &bull; Web Admin + Flutter Apps</span>
                        </div>
                        <div style="font-size: 12px; color: #cbd5e1;">
                            <i class="fab fa-apple mr-1"></i> iOS &bull; <i class="fab fa-android mr-1"></i> Android
                        </div>
                    </div>
                    <img src="{{ asset('frontend/assets/images/products/eschool-ecosystem.jpg') }}" alt="ITrove School Cross-Platform Flutter & Laravel Ecosystem" style="width: 100%; height: auto; display: block;">
                    <div class="mockup-footer p-3 text-center" style="background: #f8fafc; border-top: 1px solid #e2e8f0;">
                        <span style="font-size: 13px; color: #475569; font-weight: 600;">
                            <i class="fas fa-check-circle mr-1" style="color: #000279;"></i> Unified MySQL Database with High-Speed RESTful APIs
                        </span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Quick Stats Strip -->
<section class="py-4" style="background: #000140; color: #ffffff;">
    <div class="auto-container">
        <div class="row text-center clearfix">
            <div class="col-lg-3 col-md-6 col-sm-6 mb-3 mb-lg-0">
                <div class="metric-item">
                    <h3 style="font-size: 36px; font-weight: 800; color: #ffffff; margin-bottom: 2px;">3 Apps</h3>
                    <p style="color: #cbd5e1; font-size: 14px; margin: 0;">Student, Parent &amp; Teacher Native Apps</p>
                </div>
            </div>
            <div class="col-lg-3 col-md-6 col-sm-6 mb-3 mb-lg-0">
                <div class="metric-item">
                    <h3 style="font-size: 36px; font-weight: 800; color: #ffffff; margin-bottom: 2px;">100%</h3>
                    <p style="color: #cbd5e1; font-size: 14px; margin: 0;">Online &amp; Offline Exam Automation</p>
                </div>
            </div>
            <div class="col-lg-3 col-md-6 col-sm-6 mb-3 mb-lg-0">
                <div class="metric-item">
                    <h3 style="font-size: 36px; font-weight: 800; color: #ffffff; margin-bottom: 2px;">6+</h3>
                    <p style="color: #cbd5e1; font-size: 14px; margin: 0;">Payment Gateways Integrated</p>
                </div>
            </div>
            <div class="col-lg-3 col-md-6 col-sm-6">
                <div class="metric-item">
                    <h3 style="font-size: 36px; font-weight: 800; color: #ffffff; margin-bottom: 2px;">Multi-Lingual</h3>
                    <p style="color: #cbd5e1; font-size: 14px; margin: 0;">English, Hindi, Arabic, Gujarati &amp; More</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- The 4 Core Pillars of ITrove School -->
<section class="py-5" style="background: #f8fafc; border-bottom: 1px solid #e2e8f0;">
    <div class="auto-container">
        <div class="sec-title style-two centred mb-5">
            <h5 style="color: #000279; font-size: 12px; font-weight: 800; letter-spacing: 1.5px; text-transform: uppercase;">THE 4 PILLARS</h5>
            <h2 style="font-size: 34px; font-weight: 800; color: #0f172a; margin-bottom: 10px;">The Complete Cross-Platform Architecture</h2>
            <div class="divider" style="background-image: url({{ asset('frontend/assets/images/icons/divider-1.png') }});"></div>
            <p style="max-width: 800px; margin: 0 auto; color: #64748b; font-size: 15.5px; line-height: 26px;">
                Unlike traditional single-web portals, <strong>ITrove School</strong> empowers every user with purpose-built interfaces tailored specifically to their everyday responsibilities.
            </p>
        </div>

        <div class="row clearfix">
            <!-- Pillar 1: Student App -->
            <div class="col-lg-6 col-md-12 col-sm-12 mb-4">
                <div class="p-4 rounded shadow-sm bg-white h-100" style="border: 1px solid #e2e8f0; border-left: 5px solid #000279;">
                    <div class="d-flex align-items-center mb-3">
                        <div style="width: 48px; height: 48px; border-radius: 10px; background: #eef0ff; color: #000279; display: flex; align-items: center; justify-content: center; font-size: 22px;" class="mr-3">
                            <i class="fas fa-user-graduate"></i>
                        </div>
                        <div>
                            <span class="badge px-2 py-1" style="font-size: 10px; background: #000279; color: #ffffff;">FLUTTER NATIVE APP</span>
                            <h4 style="font-size: 20px; font-weight: 800; color: #0f172a; margin: 0;">1. Student Mobile App (Android &amp; iOS)</h4>
                        </div>
                    </div>
                    <p style="font-size: 14px; color: #64748b; line-height: 23px; margin-bottom: 15px;">
                        Gives students complete visibility into their academic life right from their smartphone. Intuitive modern UI with smooth transitions and offline caching.
                    </p>
                    <ul style="font-size: 13.5px; color: #334155; line-height: 24px; padding-left: 18px; list-style: disc;">
                        <li><strong>Daily Attendance Calendar:</strong> View full monthly attendance with color-coded present, absent, and holiday days.</li>
                        <li><strong>Online Timed Exams:</strong> Take tests with active countdown timers, randomized MCQs, and immediate result scoring.</li>
                        <li><strong>Homework &amp; Assignments:</strong> Download teacher attachments, upload completed homework, and view teacher marks.</li>
                        <li><strong>Exam Results &amp; Report Cards:</strong> Instant view of offline exam marks, grades, and comprehensive performance trends.</li>
                        <li><strong>Class Timetable:</strong> Daily and weekly subject periods with teacher name and lecture timings.</li>
                        <li><strong>Digital Study Materials:</strong> Download lesson PDFs, revision notes, and watch embedded video lectures.</li>
                        <li><strong>Leave Requests:</strong> Submit leave requests to class teachers directly with reason and date range.</li>
                    </ul>
                </div>
            </div>

            <!-- Pillar 2: Parent App -->
            <div class="col-lg-6 col-md-12 col-sm-12 mb-4">
                <div class="p-4 rounded shadow-sm bg-white h-100" style="border: 1px solid #e2e8f0; border-left: 5px solid #000279;">
                    <div class="d-flex align-items-center mb-3">
                        <div style="width: 48px; height: 48px; border-radius: 10px; background: #eef0ff; color: #000279; display: flex; align-items: center; justify-content: center; font-size: 22px;" class="mr-3">
                            <i class="fas fa-user-friends"></i>
                        </div>
                        <div>
                            <span class="badge px-2 py-1" style="font-size: 10px; background: #000279; color: #ffffff;">FLUTTER NATIVE APP</span>
                            <h4 style="font-size: 20px; font-weight: 800; color: #0f172a; margin: 0;">2. Parent Mobile App (Android &amp; iOS)</h4>
                        </div>
                    </div>
                    <p style="font-size: 14px; color: #64748b; line-height: 23px; margin-bottom: 15px;">
                        Bridges the home-school communication gap. Parents stay constantly updated on their child's safety, homework, and fee dues.
                    </p>
                    <ul style="font-size: 13.5px; color: #334155; line-height: 24px; padding-left: 18px; list-style: disc;">
                        <li><strong>1-Tap Multi-Child Switching:</strong> Parents with 2 or more children in different classes easily toggle between student profiles.</li>
                        <li><strong>Real-Time Absent Alerts:</strong> Receive immediate Firebase push notifications if a child is marked absent or tardy.</li>
                        <li><strong>Online Fee Payment:</strong> Clear tuition, admission, or bus fees directly in the app via credit card, UPI, or net banking.</li>
                        <li><strong>Track Homework Submissions:</strong> Verify whether daily homework assignments have been completed and submitted.</li>
                        <li><strong>Direct Chat with Teachers:</strong> Secure in-app messaging to discuss child progress with class and subject teachers.</li>
                        <li><strong>Exam Schedules &amp; Report Cards:</strong> Download printable PDF report cards and view semester ranking.</li>
                        <li><strong>School Announcements &amp; Events:</strong> Keep track of parent-teacher meetings, sports days, and public holidays.</li>
                    </ul>
                </div>
            </div>

            <!-- Pillar 3: Teacher & Staff App -->
            <div class="col-lg-6 col-md-12 col-sm-12 mb-4">
                <div class="p-4 rounded shadow-sm bg-white h-100" style="border: 1px solid #e2e8f0; border-left: 5px solid #000279;">
                    <div class="d-flex align-items-center mb-3">
                        <div style="width: 48px; height: 48px; border-radius: 10px; background: #eef0ff; color: #000279; display: flex; align-items: center; justify-content: center; font-size: 22px;" class="mr-3">
                            <i class="fas fa-chalkboard-teacher"></i>
                        </div>
                        <div>
                            <span class="badge px-2 py-1" style="font-size: 10px; background: #000279; color: #ffffff;">FLUTTER NATIVE APP</span>
                            <h4 style="font-size: 20px; font-weight: 800; color: #0f172a; margin: 0;">3. Teacher &amp; Staff App (Android &amp; iOS)</h4>
                        </div>
                    </div>
                    <p style="font-size: 14px; color: #64748b; line-height: 23px; margin-bottom: 15px;">
                        Eliminates classroom paperwork so teachers can focus on pedagogy. Manage classroom tasks in seconds right from a smartphone.
                    </p>
                    <ul style="font-size: 13.5px; color: #334155; line-height: 24px; padding-left: 18px; list-style: disc;">
                        <li><strong>Rapid Class Attendance:</strong> Mark student check-ins (Present, Absent, Half-Day) in under 30 seconds with 1 tap.</li>
                        <li><strong>Assign Homework &amp; Tasks:</strong> Create homework with attachments, instructions, and due dates on the move.</li>
                        <li><strong>Grade Assignments:</strong> Review student homework submissions and provide evaluation grades and remarks.</li>
                        <li><strong>Offline Exam Marks Entry:</strong> Enter offline test marks directly into the system without paper spreadsheets.</li>
                        <li><strong>Personal Teaching Timetable:</strong> Always know upcoming lecture periods, assigned sections, and classroom numbers.</li>
                        <li><strong>Staff Leave Requests:</strong> Apply for casual, medical, or maternity leave and monitor principal approvals.</li>
                        <li><strong>Communicate with Guardians:</strong> Answer parent queries and broadcast section-specific reminders.</li>
                    </ul>
                </div>
            </div>

            <!-- Pillar 4: Laravel Admin Panel & School Website -->
            <div class="col-lg-6 col-md-12 col-sm-12 mb-4">
                <div class="p-4 rounded shadow-sm bg-white h-100" style="border: 1px solid #e2e8f0; border-left: 5px solid #000279;">
                    <div class="d-flex align-items-center mb-3">
                        <div style="width: 48px; height: 48px; border-radius: 10px; background: #eef0ff; color: #000279; display: flex; align-items: center; justify-content: center; font-size: 22px;" class="mr-3">
                            <i class="fab fa-laravel"></i>
                        </div>
                        <div>
                            <span class="badge px-2 py-1" style="font-size: 10px; background: #000279; color: #ffffff;">LARAVEL WEB BACKEND</span>
                            <h4 style="font-size: 20px; font-weight: 800; color: #0f172a; margin: 0;">4. Laravel Web Admin &amp; School CMS</h4>
                        </div>
                    </div>
                    <p style="font-size: 14px; color: #64748b; line-height: 23px; margin-bottom: 15px;">
                        The institutional nerve center. High-security Laravel dashboard giving super admins and principals total administrative supremacy.
                    </p>
                    <ul style="font-size: 13.5px; color: #334155; line-height: 24px; padding-left: 18px; list-style: disc;">
                        <li><strong>Academic Setup:</strong> Configure Mediums (English, Hindi), Shifts (Morning/Afternoon), Streams, Classes &amp; Sections.</li>
                        <li><strong>Student Promotion Engine:</strong> Single-click batch promotion of passing students to the next session year.</li>
                        <li><strong>Bulk ID Card Generator:</strong> Auto-generate professional student and staff ID cards with barcodes and photos.</li>
                        <li><strong>Certificate Engine:</strong> Generate Transfer Certificates (TC), Character Certificates, and Bonafide letters.</li>
                        <li><strong>Comprehensive Fee Engine:</strong> Configure fee types, due dates, late fines, offline cash logs, and refunds.</li>
                        <li><strong>Public School CMS:</strong> Complete website builder with hero sliders, photo gallery, teachers list, and admission forms.</li>
                        <li><strong>Multi-Tenancy Support:</strong> Easily manage multi-branch school groups or regional educational trusts.</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Visual Showcase: Mobile Apps & Online Exam in Action -->
<section class="py-5" style="background: #ffffff; border-bottom: 1px solid #e2e8f0;">
    <div class="auto-container">
        <div class="row align-items-center clearfix">
            <div class="col-lg-6 col-md-12 col-sm-12 mb-4 mb-lg-0">
                <div class="pr-lg-4">
                    <span class="badge badge-pill font-weight-bold px-3 py-1 mb-2" style="font-size: 11px; background: #eef0ff; color: #000279; border: 1px solid rgba(0, 2, 121, 0.16);">
                        HIGH-FPS FLUTTER UI
                    </span>
                    <h2 style="font-size: 32px; font-weight: 800; color: #0f172a; margin-bottom: 15px; line-height: 1.3;">
                        Fast Teacher Attendance &amp; Interactive Online Examination Engine
                    </h2>
                    <p style="font-size: 15.5px; color: #475569; line-height: 26px; margin-bottom: 20px;">
                        Experience the fluid responsiveness of Flutter native code. The <strong>Teacher App</strong> allows rapid roll-call with single-tap Present/Absent switches, while the <strong>Student App</strong> provides a secure, timed online assessment portal with automatic question shuffling and instant result tabulation.
                    </p>
                    <div class="row">
                        <div class="col-sm-6 mb-3">
                            <div class="p-3 bg-light rounded border">
                                <h5 style="font-size: 15px; font-weight: 700; color: #1e293b; margin-bottom: 4px;">
                                    <i class="fas fa-check-circle mr-1" style="color: #000279;"></i> Quick Roll-Call
                                </h5>
                                <p style="font-size: 13px; color: #64748b; margin: 0;">Teachers mark 40+ students in seconds with bulk present defaults.</p>
                            </div>
                        </div>
                        <div class="col-sm-6 mb-3">
                            <div class="p-3 bg-light rounded border">
                                <h5 style="font-size: 15px; font-weight: 700; color: #1e293b; margin-bottom: 4px;">
                                    <i class="fas fa-stopwatch mr-1" style="color: #000279;"></i> Timed Online Tests
                                </h5>
                                <p style="font-size: 13px; color: #64748b; margin: 0;">Auto-submit upon timer expiry with anti-cheating test passwords.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-6 col-md-12 col-sm-12">
                <div class="rounded shadow-lg overflow-hidden border" style="background: #0f172a;">
                    <img src="{{ asset('frontend/assets/images/products/eschool-mobile-apps.jpg') }}" alt="ITrove School Teacher Attendance and Student Online Exam Flutter Apps" style="width: 100%; height: auto; display: block;">
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Visual Showcase: Laravel Desktop Admin Command Center -->
<section class="py-5" style="background: #f8fafc; border-bottom: 1px solid #e2e8f0;">
    <div class="auto-container">
        <div class="row align-items-center clearfix flex-lg-row-reverse">
            <div class="col-lg-6 col-md-12 col-sm-12 mb-4 mb-lg-0">
                <div class="pl-lg-4">
                    <span class="badge badge-pill font-weight-bold px-3 py-1 mb-2" style="font-size: 11px; background: #000279; color: #ffffff;">
                        ENTERPRISE WEB DESKTOP
                    </span>
                    <h2 style="font-size: 32px; font-weight: 800; color: #0f172a; margin-bottom: 15px; line-height: 1.3;">
                        Real-Time Admissions, Fee Analytics &amp; Timetable Master Console
                    </h2>
                    <p style="font-size: 15.5px; color: #475569; line-height: 26px; margin-bottom: 20px;">
                        Manage high volumes of institutional data with zero clutter. The web console features instant search filters, graphical fee collection trends, conflict-free timetable generators, and single-click CSV/Excel bulk imports and exports.
                    </p>
                    <div class="row">
                        <div class="col-sm-6 mb-3">
                            <div class="p-3 bg-white rounded border shadow-sm">
                                <h5 style="font-size: 15px; font-weight: 700; color: #1e293b; margin-bottom: 4px;">
                                    <i class="fas fa-chart-line mr-1" style="color: #000279;"></i> Revenue &amp; Dues
                                </h5>
                                <p style="font-size: 13px; color: #64748b; margin: 0;">Monitor daily collections vs pending dues across all class sections.</p>
                            </div>
                        </div>
                        <div class="col-sm-6 mb-3">
                            <div class="p-3 bg-white rounded border shadow-sm">
                                <h5 style="font-size: 15px; font-weight: 700; color: #1e293b; margin-bottom: 4px;">
                                    <i class="fas fa-calendar-alt mr-1" style="color: #000279;"></i> Clash-Free Timetables
                                </h5>
                                <p style="font-size: 13px; color: #64748b; margin: 0;">Automated period scheduling preventing teacher and room double-booking.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-6 col-md-12 col-sm-12">
                <div class="rounded shadow-lg overflow-hidden border" style="background: #ffffff;">
                    <img src="{{ asset('frontend/assets/images/products/eschool-admin-dashboard.jpg') }}" alt="ITrove School Laravel Admin Web Dashboard Monitor" style="width: 100%; height: auto; display: block;">
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Deep Dive: 12 Comprehensive Product Modules -->
<section class="py-5" style="background: #ffffff;">
    <div class="auto-container">
        <div class="sec-title style-two centred mb-5">
            <h5 style="color: #000279; font-size: 12px; font-weight: 800; letter-spacing: 1.5px; text-transform: uppercase;">COMPLETE CAPABILITIES</h5>
            <h2 style="font-size: 34px; font-weight: 800; color: #0f172a; margin-bottom: 10px;">12 In-Depth Modules Engineered for Excellence</h2>
            <div class="divider" style="background-image: url({{ asset('frontend/assets/images/icons/divider-1.png') }});"></div>
            <p style="max-width: 800px; margin: 0 auto; color: #64748b; font-size: 15px;">
                Everything required to operate an agile, transparent, and technology-driven educational institution.
            </p>
        </div>

        <div class="row clearfix">
            <!-- Module 1 -->
            <div class="col-lg-4 col-md-6 col-sm-12 mb-4">
                <div class="p-4 rounded shadow-sm bg-white h-100 border border-top-4" style="border-top-color: #000279 !important; border-top-width: 4px;">
                    <div class="d-flex align-items-center mb-3">
                        <div style="width: 42px; height: 42px; border-radius: 8px; background: #eef0ff; color: #000279; display: flex; align-items: center; justify-content: center; font-size: 18px;" class="mr-3">
                            <i class="fas fa-sitemap"></i>
                        </div>
                        <h4 style="font-size: 17px; font-weight: 700; color: #0f172a; margin: 0;">Mediums, Shifts &amp; Streams</h4>
                    </div>
                    <p style="font-size: 13.5px; color: #64748b; line-height: 22px; margin-bottom: 12px;">
                        Configure multi-medium campuses (English, Hindi, Regional), separate class shifts (Morning, Afternoon, Evening), and senior secondary streams (Science, Commerce, Arts).
                    </p>
                    <ul style="font-size: 13px; color: #334155; line-height: 20px; padding-left: 16px; list-style: disc;">
                        <li>Multi-language medium setup</li>
                        <li>Shift timing definitions &amp; class allocation</li>
                        <li>Stream-wise elective subject assignment</li>
                    </ul>
                </div>
            </div>

            <!-- Module 2 -->
            <div class="col-lg-4 col-md-6 col-sm-12 mb-4">
                <div class="p-4 rounded shadow-sm bg-white h-100 border border-top-4" style="border-top-color: #000279 !important; border-top-width: 4px;">
                    <div class="d-flex align-items-center mb-3">
                        <div style="width: 42px; height: 42px; border-radius: 8px; background: #eef0ff; color: #000279; display: flex; align-items: center; justify-content: center; font-size: 18px;" class="mr-3">
                            <i class="fas fa-user-plus"></i>
                        </div>
                        <h4 style="font-size: 17px; font-weight: 700; color: #0f172a; margin: 0;">Student Admissions &amp; SIS</h4>
                    </div>
                    <p style="font-size: 13.5px; color: #64748b; line-height: 22px; margin-bottom: 12px;">
                        Complete lifecycle management. Digital inquiry capture, document uploading, parent/guardian profiles, caste/category categorization, and bulk student promotions.
                    </p>
                    <ul style="font-size: 13px; color: #334155; line-height: 20px; padding-left: 16px; list-style: disc;">
                        <li>Online admission forms on school portal</li>
                        <li>Single-click batch session promotion</li>
                        <li>Student roll number &amp; section allocation</li>
                    </ul>
                </div>
            </div>

            <!-- Module 3 -->
            <div class="col-lg-4 col-md-6 col-sm-12 mb-4">
                <div class="p-4 rounded shadow-sm bg-white h-100 border border-top-4" style="border-top-color: #000279 !important; border-top-width: 4px;">
                    <div class="d-flex align-items-center mb-3">
                        <div style="width: 42px; height: 42px; border-radius: 8px; background: #eef0ff; color: #000279; display: flex; align-items: center; justify-content: center; font-size: 18px;" class="mr-3">
                            <i class="fas fa-laptop-code"></i>
                        </div>
                        <h4 style="font-size: 17px; font-weight: 700; color: #0f172a; margin: 0;">Online Examination Engine</h4>
                    </div>
                    <p style="font-size: 13.5px; color: #64748b; line-height: 22px; margin-bottom: 12px;">
                        Empower students to take timed examinations on mobile apps. Create question banks with MCQs, true/false, and subjective questions with automatic grading.
                    </p>
                    <ul style="font-size: 13px; color: #334155; line-height: 20px; padding-left: 16px; list-style: disc;">
                        <li>Countdown timer with auto-submit</li>
                        <li>Randomized question shuffling per student</li>
                        <li>Instant automated scoring &amp; answer analysis</li>
                    </ul>
                </div>
            </div>

            <!-- Module 4 -->
            <div class="col-lg-4 col-md-6 col-sm-12 mb-4">
                <div class="p-4 rounded shadow-sm bg-white h-100 border border-top-4" style="border-top-color: #000279 !important; border-top-width: 4px;">
                    <div class="d-flex align-items-center mb-3">
                        <div style="width: 42px; height: 42px; border-radius: 8px; background: #eef0ff; color: #000279; display: flex; align-items: center; justify-content: center; font-size: 18px;" class="mr-3">
                            <i class="fas fa-file-alt"></i>
                        </div>
                        <h4 style="font-size: 17px; font-weight: 700; color: #0f172a; margin: 0;">Offline Exams &amp; Report Cards</h4>
                    </div>
                    <p style="font-size: 13.5px; color: #64748b; line-height: 22px; margin-bottom: 12px;">
                        Manage term exams, unit tests, and semester boards. Create timetable schedules, enter marks via teacher app/web, and print customized academic report cards.
                    </p>
                    <ul style="font-size: 13px; color: #334155; line-height: 20px; padding-left: 16px; list-style: disc;">
                        <li>Master tabulation sheet generation</li>
                        <li>Custom grading scales (Percentage, GPA, CBSE)</li>
                        <li>Digital PDF report card downloads for parents</li>
                    </ul>
                </div>
            </div>

            <!-- Module 5 -->
            <div class="col-lg-4 col-md-6 col-sm-12 mb-4">
                <div class="p-4 rounded shadow-sm bg-white h-100 border border-top-4" style="border-top-color: #000279 !important; border-top-width: 4px;">
                    <div class="d-flex align-items-center mb-3">
                        <div style="width: 42px; height: 42px; border-radius: 8px; background: #eef0ff; color: #000279; display: flex; align-items: center; justify-content: center; font-size: 18px;" class="mr-3">
                            <i class="fas fa-credit-card"></i>
                        </div>
                        <h4 style="font-size: 17px; font-weight: 700; color: #0f172a; margin: 0;">Smart Fees &amp; Multi-Gateways</h4>
                    </div>
                    <p style="font-size: 13.5px; color: #64748b; line-height: 22px; margin-bottom: 12px;">
                        Configure class-wise fee structures, installment due dates, and concessions. Integrated with Razorpay, Stripe, Paystack, Flutterwave, Cashfree, and PayPal.
                    </p>
                    <ul style="font-size: 13px; color: #334155; line-height: 20px; padding-left: 16px; list-style: disc;">
                        <li>Instant online fee payment via parent app</li>
                        <li>Cash, cheque &amp; bank draft counter collection</li>
                        <li>Automated printable tax invoices &amp; receipts</li>
                    </ul>
                </div>
            </div>

            <!-- Module 6 -->
            <div class="col-lg-4 col-md-6 col-sm-12 mb-4">
                <div class="p-4 rounded shadow-sm bg-white h-100 border border-top-4" style="border-top-color: #000279 !important; border-top-width: 4px;">
                    <div class="d-flex align-items-center mb-3">
                        <div style="width: 42px; height: 42px; border-radius: 8px; background: #eef0ff; color: #000279; display: flex; align-items: center; justify-content: center; font-size: 18px;" class="mr-3">
                            <i class="fas fa-user-check"></i>
                        </div>
                        <h4 style="font-size: 17px; font-weight: 700; color: #0f172a; margin: 0;">Attendance &amp; Leave Sync</h4>
                    </div>
                    <p style="font-size: 13.5px; color: #64748b; line-height: 22px; margin-bottom: 12px;">
                        Track student and teacher attendance daily. Teachers mark check-ins on mobile in 30 seconds. Seamless integration with leave applications prevents double entry.
                    </p>
                    <ul style="font-size: 13px; color: #334155; line-height: 20px; padding-left: 16px; list-style: disc;">
                        <li>Monthly percentage &amp; absent tracking</li>
                        <li>Automated push alert to parent if child absent</li>
                        <li>Teacher &amp; staff leave approval workflows</li>
                    </ul>
                </div>
            </div>

            <!-- Module 7 -->
            <div class="col-lg-4 col-md-6 col-sm-12 mb-4">
                <div class="p-4 rounded shadow-sm bg-white h-100 border border-top-4" style="border-top-color: #000279 !important; border-top-width: 4px;">
                    <div class="d-flex align-items-center mb-3">
                        <div style="width: 42px; height: 42px; border-radius: 8px; background: #eef0ff; color: #000279; display: flex; align-items: center; justify-content: center; font-size: 18px;" class="mr-3">
                            <i class="fas fa-tasks"></i>
                        </div>
                        <h4 style="font-size: 17px; font-weight: 700; color: #0f172a; margin: 0;">Homework &amp; Assignments</h4>
                    </div>
                    <p style="font-size: 13.5px; color: #64748b; line-height: 22px; margin-bottom: 12px;">
                        Paperless homework cycle. Teachers post daily homework with PDF/image attachments; students submit digital files directly via mobile app for grading.
                    </p>
                    <ul style="font-size: 13px; color: #334155; line-height: 20px; padding-left: 16px; list-style: disc;">
                        <li>Homework submission deadline tracking</li>
                        <li>Teacher evaluation marks &amp; audio/text feedback</li>
                        <li>Parents can monitor incomplete homework</li>
                    </ul>
                </div>
            </div>

            <!-- Module 8 -->
            <div class="col-lg-4 col-md-6 col-sm-12 mb-4">
                <div class="p-4 rounded shadow-sm bg-white h-100 border border-top-4" style="border-top-color: #000279 !important; border-top-width: 4px;">
                    <div class="d-flex align-items-center mb-3">
                        <div style="width: 42px; height: 42px; border-radius: 8px; background: #eef0ff; color: #000279; display: flex; align-items: center; justify-content: center; font-size: 18px;" class="mr-3">
                            <i class="fas fa-calendar-alt"></i>
                        </div>
                        <h4 style="font-size: 17px; font-weight: 700; color: #0f172a; margin: 0;">Timetable Master Engine</h4>
                    </div>
                    <p style="font-size: 13.5px; color: #64748b; line-height: 22px; margin-bottom: 12px;">
                        Interactive timetable builder with period durations, break slots, and automatic conflict detection. Teachers and students view their personalized schedule on their app.
                    </p>
                    <ul style="font-size: 13px; color: #334155; line-height: 20px; padding-left: 16px; list-style: disc;">
                        <li>Zero-overlap algorithm for teachers &amp; rooms</li>
                        <li>Class &amp; teacher personalized schedule view</li>
                        <li>Substitute proxy teacher assignments</li>
                    </ul>
                </div>
            </div>

            <!-- Module 9 -->
            <div class="col-lg-4 col-md-6 col-sm-12 mb-4">
                <div class="p-4 rounded shadow-sm bg-white h-100 border border-top-4" style="border-top-color: #000279 !important; border-top-width: 4px;">
                    <div class="d-flex align-items-center mb-3">
                        <div style="width: 42px; height: 42px; border-radius: 8px; background: #eef0ff; color: #000279; display: flex; align-items: center; justify-content: center; font-size: 18px;" class="mr-3">
                            <i class="fas fa-book-open"></i>
                        </div>
                        <h4 style="font-size: 17px; font-weight: 700; color: #0f172a; margin: 0;">Lesson Plans &amp; Study Materials</h4>
                    </div>
                    <p style="font-size: 13.5px; color: #64748b; line-height: 22px; margin-bottom: 12px;">
                        Centralized digital learning hub. Teachers upload chapter-wise syllabus, PDF notes, reference files, and YouTube/Vimeo video links for home revision.
                    </p>
                    <ul style="font-size: 13px; color: #334155; line-height: 20px; padding-left: 16px; list-style: disc;">
                        <li>Chapter-wise organized digital files</li>
                        <li>Embedded educational video streaming</li>
                        <li>Accessible 24/7 on student &amp; parent apps</li>
                    </ul>
                </div>
            </div>

            <!-- Module 10 -->
            <div class="col-lg-4 col-md-6 col-sm-12 mb-4">
                <div class="p-4 rounded shadow-sm bg-white h-100 border border-top-4" style="border-top-color: #000279 !important; border-top-width: 4px;">
                    <div class="d-flex align-items-center mb-3">
                        <div style="width: 42px; height: 42px; border-radius: 8px; background: #eef0ff; color: #000279; display: flex; align-items: center; justify-content: center; font-size: 18px;" class="mr-3">
                            <i class="fas fa-id-card"></i>
                        </div>
                        <h4 style="font-size: 17px; font-weight: 700; color: #0f172a; margin: 0;">ID Card &amp; Certificate Generator</h4>
                    </div>
                    <p style="font-size: 13.5px; color: #64748b; line-height: 22px; margin-bottom: 12px;">
                        Built-in design studio to generate student and staff identity cards in bulk. Issue official Transfer Certificates (TC), Character Certificates, and Bonafide letters.
                    </p>
                    <ul style="font-size: 13px; color: #334155; line-height: 20px; padding-left: 16px; list-style: disc;">
                        <li>Bulk printable ID cards with barcodes/QR</li>
                        <li>Transfer Certificate (TC) generator</li>
                        <li>Character &amp; Bonafide certificate templates</li>
                    </ul>
                </div>
            </div>

            <!-- Module 11 -->
            <div class="col-lg-4 col-md-6 col-sm-12 mb-4">
                <div class="p-4 rounded shadow-sm bg-white h-100 border border-top-4" style="border-top-color: #000279 !important; border-top-width: 4px;">
                    <div class="d-flex align-items-center mb-3">
                        <div style="width: 42px; height: 42px; border-radius: 8px; background: #eef0ff; color: #000279; display: flex; align-items: center; justify-content: center; font-size: 18px;" class="mr-3">
                            <i class="fas fa-bus-alt"></i>
                        </div>
                        <h4 style="font-size: 17px; font-weight: 700; color: #0f172a; margin: 0;">Transportation &amp; Bus Fleet</h4>
                    </div>
                    <p style="font-size: 13.5px; color: #64748b; line-height: 22px; margin-bottom: 12px;">
                        Manage institutional transport routes, bus registration numbers, driver details, and stop-wise fee mapping. Parents view allocated bus details on their apps.
                    </p>
                    <ul style="font-size: 13px; color: #334155; line-height: 20px; padding-left: 16px; list-style: disc;">
                        <li>Route &amp; pickup/drop stop management</li>
                        <li>Driver &amp; vehicle documents validity tracker</li>
                        <li>Stop-wise transport fee allocation</li>
                    </ul>
                </div>
            </div>

            <!-- Module 12 -->
            <div class="col-lg-4 col-md-6 col-sm-12 mb-4">
                <div class="p-4 rounded shadow-sm bg-white h-100 border border-top-4" style="border-top-color: #000279 !important; border-top-width: 4px;">
                    <div class="d-flex align-items-center mb-3">
                        <div style="width: 42px; height: 42px; border-radius: 8px; background: #eef0ff; color: #000279; display: flex; align-items: center; justify-content: center; font-size: 18px;" class="mr-3">
                            <i class="fas fa-globe"></i>
                        </div>
                        <h4 style="font-size: 17px; font-weight: 700; color: #0f172a; margin: 0;">Integrated School Website (CMS)</h4>
                    </div>
                    <p style="font-size: 13.5px; color: #64748b; line-height: 22px; margin-bottom: 12px;">
                        Comes bundled with a modern, responsive public school website. Showcase school history, leadership, photo/video events gallery, teacher directory, and online inquiries.
                    </p>
                    <ul style="font-size: 13px; color: #334155; line-height: 20px; padding-left: 16px; list-style: disc;">
                        <li>Dynamic home hero banner sliders</li>
                        <li>Photo &amp; video events gallery</li>
                        <li>Public online admission inquiry form</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Technology Stack & Production Architecture -->
<section class="py-5" style="background: #000140; color: #ffffff;">
    <div class="auto-container">
        <div class="sec-title style-two centred mb-5">
            <h5 style="color: #fb9506 !important; font-size: 12px; font-weight: 800; letter-spacing: 1.5px; text-transform: uppercase;">TECHNICAL EXCELLENCE</h5>
            <h2 style="font-size: 32px; font-weight: 800; color: #ffffff; margin-bottom: 8px;">Built on Proven Enterprise Technologies</h2>
            <div class="divider" style="background-image: url({{ asset('frontend/assets/images/icons/divider-2.png') }});"></div>
            <p style="max-width: 750px; margin: 0 auto; color: #cbd5e1; font-size: 15px;">
                Engineered for speed, high concurrent mobile traffic, and seamless multi-branch scaling.
            </p>
        </div>

        <div class="row clearfix text-center">
            <div class="col-lg-3 col-md-6 col-sm-6 mb-4">
                <div class="p-4 rounded border h-100" style="background: rgba(255,255,255,0.06); border-color: rgba(255,255,255,0.14) !important;">
                    <div class="mb-3" style="font-size: 38px; color: #ffffff;"><i class="fab fa-laravel"></i></div>
                    <h5 style="font-weight: 800; color: #ffffff; font-size: 18px; margin-bottom: 8px;">Laravel 10 / 11</h5>
                    <p style="font-size: 13px; color: #cbd5e1; margin: 0; line-height: 20px;">
                        PHP 8.2+, MVC pattern, Eloquent ORM, high-security middleware, and robust RESTful API endpoints.
                    </p>
                </div>
            </div>

            <div class="col-lg-3 col-md-6 col-sm-6 mb-4">
                <div class="p-4 rounded border h-100" style="background: rgba(255,255,255,0.06); border-color: rgba(255,255,255,0.14) !important;">
                    <div class="mb-3" style="font-size: 38px; color: #ffffff;"><i class="fas fa-mobile-alt"></i></div>
                    <h5 style="font-weight: 800; color: #ffffff; font-size: 18px; margin-bottom: 8px;">Flutter (Dart)</h5>
                    <p style="font-size: 13px; color: #cbd5e1; margin: 0; line-height: 20px;">
                        Native 60fps compilation for Android and iOS with shared codebase for rapid feature updates.
                    </p>
                </div>
            </div>

            <div class="col-lg-3 col-md-6 col-sm-6 mb-4">
                <div class="p-4 rounded border h-100" style="background: rgba(255,255,255,0.06); border-color: rgba(255,255,255,0.14) !important;">
                    <div class="mb-3" style="font-size: 38px; color: #ffffff;"><i class="fas fa-fire"></i></div>
                    <h5 style="font-weight: 800; color: #ffffff; font-size: 18px; margin-bottom: 8px;">Firebase Cloud (FCM)</h5>
                    <p style="font-size: 13px; color: #cbd5e1; margin: 0; line-height: 20px;">
                        Sub-second push notifications across all mobile devices for urgent circulars and attendance.
                    </p>
                </div>
            </div>

            <div class="col-lg-3 col-md-6 col-sm-6 mb-4">
                <div class="p-4 rounded border h-100" style="background: rgba(255,255,255,0.06); border-color: rgba(255,255,255,0.14) !important;">
                    <div class="mb-3" style="font-size: 38px; color: #ffffff;"><i class="fas fa-database"></i></div>
                    <h5 style="font-weight: 800; color: #ffffff; font-size: 18px; margin-bottom: 8px;">MySQL &amp; REST APIs</h5>
                    <p style="font-size: 13px; color: #cbd5e1; margin: 0; line-height: 20px;">
                        Optimized database indexing, automatic daily backups, and encrypted token authentication.
                    </p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Role-Based Access Matrix -->
<section class="py-5" style="background: #ffffff; border-bottom: 1px solid #e2e8f0;">
    <div class="auto-container">
        <div class="sec-title style-two centred mb-5">
            <h5 style="color: #000279; font-size: 12px; font-weight: 800; letter-spacing: 1.5px; text-transform: uppercase;">GOVERNANCE &amp; PERMISSIONS</h5>
            <h2 style="font-size: 32px; font-weight: 800; color: #0f172a; margin-bottom: 10px;">Role-Based Capability Matrix</h2>
            <div class="divider" style="background-image: url({{ asset('frontend/assets/images/icons/divider-1.png') }});"></div>
        </div>

        <div class="table-responsive shadow-sm rounded">
            <table class="table table-bordered table-striped mb-0 text-center" style="font-size: 14px;">
                <thead style="background: #000279; color: #ffffff;">
                    <tr>
                        <th class="text-left" style="width: 32%;">System Feature / Module</th>
                        <th style="width: 17%;">Super Admin / Principal</th>
                        <th style="width: 17%;">Teacher / Staff</th>
                        <th style="width: 17%;">Student</th>
                        <th style="width: 17%;">Parent / Guardian</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td class="text-left font-weight-bold">Academic Session &amp; Stream Setup</td>
                        <td><i class="fas fa-check-circle font-weight-bold" style="color: #000279;"></i> Full Control</td>
                        <td><i class="fas fa-times text-muted"></i></td>
                        <td><i class="fas fa-times text-muted"></i></td>
                        <td><i class="fas fa-times text-muted"></i></td>
                    </tr>
                    <tr>
                        <td class="text-left font-weight-bold">Daily Attendance Management</td>
                        <td><i class="fas fa-check-circle" style="color: #000279;"></i> View &amp; Override</td>
                        <td><i class="fas fa-check-circle" style="color: #000279;"></i> Mark on App</td>
                        <td><i class="fas fa-eye" style="color: #000279;"></i> View Only</td>
                        <td><i class="fas fa-bell" style="color: #000279;"></i> Instant Alerts</td>
                    </tr>
                    <tr>
                        <td class="text-left font-weight-bold">Homework &amp; Assignments</td>
                        <td><i class="fas fa-check-circle" style="color: #000279;"></i> Audit</td>
                        <td><i class="fas fa-plus-circle" style="color: #000279;"></i> Create &amp; Grade</td>
                        <td><i class="fas fa-upload" style="color: #000279;"></i> Submit Work</td>
                        <td><i class="fas fa-eye" style="color: #000279;"></i> Monitor Status</td>
                    </tr>
                    <tr>
                        <td class="text-left font-weight-bold">Online Timed Examinations</td>
                        <td><i class="fas fa-check-circle" style="color: #000279;"></i> Question Bank</td>
                        <td><i class="fas fa-plus-circle" style="color: #000279;"></i> Assign Exams</td>
                        <td><i class="fas fa-play-circle" style="color: #000279;"></i> Take Online Test</td>
                        <td><i class="fas fa-chart-bar" style="color: #000279;"></i> View Results</td>
                    </tr>
                    <tr>
                        <td class="text-left font-weight-bold">Fee Collection &amp; Payment</td>
                        <td><i class="fas fa-check-circle" style="color: #000279;"></i> Structure Slabs</td>
                        <td><i class="fas fa-times text-muted"></i></td>
                        <td><i class="fas fa-eye" style="color: #000279;"></i> View Due Amount</td>
                        <td><i class="fas fa-credit-card" style="color: #000279;"></i> Pay via App</td>
                    </tr>
                    <tr>
                        <td class="text-left font-weight-bold">Multi-Child Profile Switching</td>
                        <td><i class="fas fa-times text-muted"></i></td>
                        <td><i class="fas fa-times text-muted"></i></td>
                        <td><i class="fas fa-times text-muted"></i></td>
                        <td><i class="fas fa-check-circle" style="color: #000279;"></i> 1-Tap Toggle</td>
                    </tr>
                    <tr>
                        <td class="text-left font-weight-bold">ID Cards &amp; Certificates (TC)</td>
                        <td><i class="fas fa-check-circle" style="color: #000279;"></i> Bulk Generation</td>
                        <td><i class="fas fa-eye" style="color: #000279;"></i> Staff ID</td>
                        <td><i class="fas fa-eye" style="color: #000279;"></i> Digital ID</td>
                        <td><i class="fas fa-download" style="color: #000279;"></i> Download</td>
                    </tr>
                    <tr>
                        <td class="text-left font-weight-bold">Leave Application &amp; Approval</td>
                        <td><i class="fas fa-check-circle" style="color: #000279;"></i> Approve/Reject</td>
                        <td><i class="fas fa-paper-plane" style="color: #000279;"></i> Apply Leave</td>
                        <td><i class="fas fa-paper-plane" style="color: #000279;"></i> Apply Leave</td>
                        <td><i class="fas fa-paper-plane" style="color: #000279;"></i> Apply on Child Behalf</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</section>

<!-- FAQs Section -->
<section class="py-5" style="background: #f8fafc;">
    <div class="auto-container">
        <div class="sec-title style-two centred mb-5">
            <h5 style="color: #000279; font-size: 12px; font-weight: 800; letter-spacing: 1.5px; text-transform: uppercase;">FREQUENTLY ASKED QUESTIONS</h5>
            <h2 style="font-size: 32px; font-weight: 800; color: #0f172a; margin-bottom: 10px;">Got Questions About ITrove School?</h2>
            <div class="divider" style="background-image: url({{ asset('frontend/assets/images/icons/divider-1.png') }});"></div>
        </div>

        <div class="row justify-content-center">
            <div class="col-lg-9 col-md-12">
                <div class="accordion" id="eschoolFaqAccordion">
                    <div class="card mb-3 border-0 shadow-sm" style="border-radius: 8px; overflow: hidden;">
                        <div class="card-header bg-white p-3" id="eschoolH1">
                            <h5 class="mb-0">
                                <button class="btn btn-link text-left text-dark font-weight-bold w-100 d-flex justify-content-between align-items-center" type="button" data-toggle="collapse" data-target="#eschoolC1" aria-expanded="true" aria-controls="eschoolC1" style="font-size: 16px; text-decoration: none;">
                                    <span>Are the Student, Parent, and Teacher mobile apps native Flutter apps?</span>
                                    <i class="fas fa-chevron-down text-muted"></i>
                                </button>
                            </h5>
                        </div>
                        <div id="eschoolC1" class="collapse show" aria-labelledby="eschoolH1" data-parent="#eschoolFaqAccordion">
                            <div class="card-body pt-0 text-muted" style="font-size: 14.5px; line-height: 24px;">
                                Yes! All three mobile applications are built on modern <strong>Flutter (Dart)</strong>. They compile directly into native ARM/x86 code for both Google Android (APK / Google Play Store) and Apple iOS (IPA / Apple App Store) with smooth 60fps animations, instant push notifications, and local offline caching.
                            </div>
                        </div>
                    </div>

                    <div class="card mb-3 border-0 shadow-sm" style="border-radius: 8px; overflow: hidden;">
                        <div class="card-header bg-white p-3" id="eschoolH2">
                            <h5 class="mb-0">
                                <button class="btn btn-link text-left text-dark font-weight-bold w-100 d-flex justify-content-between align-items-center collapsed" type="button" data-toggle="collapse" data-target="#eschoolC2" aria-expanded="false" aria-controls="eschoolC2" style="font-size: 16px; text-decoration: none;">
                                    <span>Can parents with multiple children in different classes manage them in one login?</span>
                                    <i class="fas fa-chevron-down text-muted"></i>
                                </button>
                            </h5>
                        </div>
                        <div id="eschoolC2" class="collapse" aria-labelledby="eschoolH2" data-parent="#eschoolFaqAccordion">
                            <div class="card-body pt-0 text-muted" style="font-size: 14.5px; line-height: 24px;">
                                Absolutely! The Parent App includes a built-in <strong>Multi-Child Toggle</strong>. Parents with two, three, or more children in different grades can seamlessly switch between their children's profiles with a single tap to view individual attendance, homework, report cards, and fee dues without logging out.
                            </div>
                        </div>
                    </div>

                    <div class="card mb-3 border-0 shadow-sm" style="border-radius: 8px; overflow: hidden;">
                        <div class="card-header bg-white p-3" id="eschoolH3">
                            <h5 class="mb-0">
                                <button class="btn btn-link text-left text-dark font-weight-bold w-100 d-flex justify-content-between align-items-center collapsed" type="button" data-toggle="collapse" data-target="#eschoolC3" aria-expanded="false" aria-controls="eschoolC3" style="font-size: 16px; text-decoration: none;">
                                    <span>How does the Online Examination module work?</span>
                                    <i class="fas fa-chevron-down text-muted"></i>
                                </button>
                            </h5>
                        </div>
                        <div id="eschoolC3" class="collapse" aria-labelledby="eschoolH3" data-parent="#eschoolFaqAccordion">
                            <div class="card-body pt-0 text-muted" style="font-size: 14.5px; line-height: 24px;">
                                Teachers or administrators create question banks in the Laravel admin with multiple-choice, true/false, or subjective questions. When scheduled, students enter the online exam portal on their Flutter app with a secure test password. A live countdown timer keeps track of duration, questions are randomly shuffled, and when the timer ends, tests auto-submit with instant scoring.
                            </div>
                        </div>
                    </div>

                    <div class="card mb-3 border-0 shadow-sm" style="border-radius: 8px; overflow: hidden;">
                        <div class="card-header bg-white p-3" id="eschoolH4">
                            <h5 class="mb-0">
                                <button class="btn btn-link text-left text-dark font-weight-bold w-100 d-flex justify-content-between align-items-center collapsed" type="button" data-toggle="collapse" data-target="#eschoolC4" aria-expanded="false" aria-controls="eschoolC4" style="font-size: 16px; text-decoration: none;">
                                    <span>Which payment gateways are supported for online school fees?</span>
                                    <i class="fas fa-chevron-down text-muted"></i>
                                </button>
                            </h5>
                        </div>
                        <div id="eschoolC4" class="collapse" aria-labelledby="eschoolH4" data-parent="#eschoolFaqAccordion">
                            <div class="card-body pt-0 text-muted" style="font-size: 14.5px; line-height: 24px;">
                                The platform natively supports top Indian and international gateways, including <strong>Razorpay, Stripe, Paystack, Flutterwave, Cashfree, and PayPal</strong>. Parents can clear dues via UPI (GPay, PhonePe), credit/debit cards, and net banking with instant digital fee receipt generation.
                            </div>
                        </div>
                    </div>

                    <div class="card mb-3 border-0 shadow-sm" style="border-radius: 8px; overflow: hidden;">
                        <div class="card-header bg-white p-3" id="eschoolH5">
                            <h5 class="mb-0">
                                <button class="btn btn-link text-left text-dark font-weight-bold w-100 d-flex justify-content-between align-items-center collapsed" type="button" data-toggle="collapse" data-target="#eschoolC5" aria-expanded="false" aria-controls="eschoolC5" style="font-size: 16px; text-decoration: none;">
                                    <span>Can we customize the branding, logo, colors, and school website?</span>
                                    <i class="fas fa-chevron-down text-muted"></i>
                                </button>
                            </h5>
                        </div>
                        <div id="eschoolC5" class="collapse" aria-labelledby="eschoolH5" data-parent="#eschoolFaqAccordion">
                            <div class="card-body pt-0 text-muted" style="font-size: 14.5px; line-height: 24px;">
                                Yes! Everything is 100% white-labeled. We configure your school logo, primary/secondary colors, school name, and domain URL across the web admin, public school CMS website, and all 3 Flutter mobile applications before deployment.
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
            EXPERIENCE THE FUTURE OF CAMPUS MANAGEMENT
        </span>
        <h2 style="font-size: 34px; font-weight: 800; color: #ffffff; margin-bottom: 15px;">
            Ready to Digitize Your School with ITrove School?
        </h2>
        <p style="font-size: 16px; color: #cbd5e1; max-width: 700px; margin: 0 auto 30px;">
            Visit our live platform at <strong class="text-white">itroveschool.com</strong> or schedule a live interactive demonstration with our software engineers.
        </p>
        <div class="d-flex justify-content-center flex-wrap">
            <a href="https://itroveschool.com/" target="_blank" rel="noopener noreferrer" class="theme-btn btn-ten mr-3 mb-2" style="padding: 12px 30px;">
                Visit itroveschool.com <i class="fas fa-external-link-alt ml-1"></i>
            </a>
            <a href="{{ route('get-quote') }}" class="btn btn-outline-light mb-2 font-weight-bold" style="padding: 11px 26px; font-size: 15px; border-radius: 8px;">
                Request Free Demo &amp; APKs
            </a>
        </div>
    </div>
</section>

@endsection
