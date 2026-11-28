<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CHMSU Business Affairs Office | Information System</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/styles.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" integrity="sha512-iecdLmaskl7CVkqkXNQ/ZH/XLlvWZOJyj7Yy7tcenmpD1ypASozpmT/E0iPtmFIB46ZmdtAc9eNBvH0H/ZpiBw==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <style>
        :root {
            --bao-forest: #07552F;
            --bao-forest-deep: #064323;
            --bao-green-secondary: #176B3B;
            --bao-green-subtle: #EAF2EC;
            --bao-white: #FFFFFF;
            --bao-navy: #172B4D;
            --bao-muted: #64748B;
            --bao-blue: #2446A5;
            --bao-blue-hover: #1D3A8A;
            --bao-border: #E2E8F0;
        }

        html {
            scroll-behavior: smooth;
        }

        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            color: var(--bao-navy);
            background-color: var(--bao-white);
            line-height: 1.6;
            -webkit-font-smoothing: antialiased;
        }

        h1, h2, h3, h4, .font-heading {
            font-family: 'Plus Jakarta Sans', 'Inter', sans-serif;
        }

        /* Navbar */
        .bao-navbar {
            background-color: var(--bao-white);
            border-bottom: 1px solid var(--bao-border);
            transition: box-shadow 0.25s ease, border-color 0.25s ease;
        }

        .bao-navbar.scrolled {
            box-shadow: 0 4px 20px rgba(23, 43, 77, 0.08);
            border-bottom-color: transparent;
        }

        .nav-link {
            color: var(--bao-navy);
            font-size: 0.9375rem;
            font-weight: 500;
            position: relative;
            transition: color 0.2s ease;
        }

        .nav-link:hover {
            color: var(--bao-forest);
        }

        .nav-link::after {
            content: '';
            position: absolute;
            left: 0;
            bottom: -4px;
            width: 0;
            height: 2px;
            background-color: var(--bao-forest);
            transition: width 0.2s ease;
        }

        .nav-link:hover::after {
            width: 100%;
        }

        /* Buttons */
        .btn-bao-login {
            color: var(--bao-navy);
            border: 1px solid #CBD5E1;
            background-color: var(--bao-white);
            transition: all 0.2s ease;
        }

        .btn-bao-login:hover {
            border-color: var(--bao-forest);
            color: var(--bao-forest);
            background-color: var(--bao-green-subtle);
        }

        .btn-bao-register {
            background-color: var(--bao-blue);
            color: var(--bao-white);
            border: 1px solid var(--bao-blue);
            transition: background-color 0.2s ease, transform 0.15s ease, box-shadow 0.2s ease;
        }

        .btn-bao-register:hover {
            background-color: var(--bao-blue-hover);
            box-shadow: 0 4px 12px rgba(36, 70, 165, 0.24);
        }

        .btn-hero-primary {
            background-color: var(--bao-white);
            color: var(--bao-forest-deep);
            transition: all 0.2s ease;
        }

        .btn-hero-primary:hover {
            background-color: var(--bao-green-subtle);
            transform: translateY(-1px);
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.18);
        }

        .btn-hero-secondary {
            background-color: transparent;
            color: var(--bao-white);
            border: 1px solid rgba(255, 255, 255, 0.55);
            transition: all 0.2s ease;
        }

        .btn-hero-secondary:hover {
            background-color: rgba(255, 255, 255, 0.12);
            border-color: var(--bao-white);
        }

        /* Hero Section */
        .hero-section {
            position: relative;
            background-color: var(--bao-forest-deep);
            background-image: url('image/ChamsuBackround.jpg');
            background-size: cover;
            background-position: center;
            overflow: hidden;
        }

        .hero-overlay {
            position: absolute;
            inset: 0;
            background: linear-gradient(
                115deg,
                rgba(6, 67, 35, 0.93) 0%,
                rgba(7, 85, 47, 0.86) 55%,
                rgba(6, 67, 35, 0.80) 100%
            );
            z-index: 1;
        }

        .hero-content {
            position: relative;
            z-index: 2;
        }

        .hero-panel {
            background-color: rgba(255, 255, 255, 0.98);
            border: 1px solid rgba(255, 255, 255, 0.2);
            border-radius: 8px;
            box-shadow: 0 20px 45px rgba(6, 67, 35, 0.32);
        }

        /* Service Cards */
        .service-card {
            background-color: var(--bao-white);
            border: 1px solid var(--bao-border);
            border-radius: 8px;
            transition: border-color 0.2s ease, box-shadow 0.2s ease, transform 0.2s ease;
            display: flex;
            flex-direction: column;
            height: 100%;
        }

        .service-card:hover {
            border-color: var(--bao-green-secondary);
            box-shadow: 0 12px 28px rgba(23, 43, 77, 0.08);
            transform: translateY(-2px);
        }

        .service-icon-box {
            width: 48px;
            height: 48px;
            border-radius: 6px;
            background-color: var(--bao-green-subtle);
            color: var(--bao-forest);
            display: flex;
            align-items: center;
            justify-content: center;
            transition: background-color 0.2s ease, color 0.2s ease;
        }

        .service-card:hover .service-icon-box {
            background-color: var(--bao-forest);
            color: var(--bao-white);
        }

        /* Announcement Cards */
        .announcement-card {
            background-color: var(--bao-white);
            border: 1px solid var(--bao-border);
            border-top: 3px solid var(--bao-forest);
            border-radius: 8px;
            transition: box-shadow 0.2s ease, transform 0.2s ease;
            display: flex;
            flex-direction: column;
            height: 100%;
        }

        .announcement-card:hover {
            box-shadow: 0 10px 24px rgba(23, 43, 77, 0.07);
            transform: translateY(-2px);
        }

        /* Footer */
        .bao-footer {
            background-color: var(--bao-forest-deep);
            color: var(--bao-white);
            border-top: 4px solid var(--bao-forest);
        }

        /* Utility text/bg classes for exact palette */
        .text-navy { color: var(--bao-navy); }
        .text-muted { color: var(--bao-muted); }
        .text-forest { color: var(--bao-forest); }
        .bg-subtle-green { background-color: var(--bao-green-subtle); }
        .border-bao { border-color: var(--bao-border); }
    </style>
</head>
<body class="antialiased">

    <!-- Navigation Bar -->
    <header id="mainNavbar" class="bao-navbar sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-20">
                <!-- Left: Logo & Office Name -->
                <a href="#home" class="flex items-center gap-3 group">
                    <img src="image/CHMSUWebLOGO.png" alt="CHMSU Official Seal" class="h-11 w-11 object-contain flex-shrink-0">
                    <div class="leading-tight">
                        <span class="block text-base sm:text-lg font-bold tracking-tight text-navy font-heading">CHMSU</span>
                        <span class="block text-xs sm:text-sm font-medium text-forest">Business Affairs Office</span>
                    </div>
                </a>

                <!-- Center: Desktop Navigation Links -->
                <nav class="hidden lg:flex items-center gap-8" aria-label="Primary Navigation">
                    <a href="#home" class="nav-link">Home</a>
                    <a href="#about" class="nav-link">About</a>
                    <a href="#services" class="nav-link">Services</a>
                    <a href="#announcements" class="nav-link">Announcements</a>
                    <a href="#contact" class="nav-link">Contact</a>
                </nav>

                <!-- Right: Auth Buttons + Mobile Toggle -->
                <div class="flex items-center gap-3">
                    <div class="hidden sm:flex items-center gap-3">
                        <a href="login.php" class="btn-bao-login px-4 py-2 rounded-md text-sm font-semibold">
                            Login
                        </a>
                        <a href="register.php" class="btn-bao-register px-4 py-2 rounded-md text-sm font-semibold">
                            Register
                        </a>
                    </div>
                    <button id="mobileMenuBtn" type="button" class="lg:hidden p-2 rounded-md text-navy hover:bg-gray-100 focus:outline-none" aria-label="Toggle navigation menu" aria-expanded="false">
                        <i class="fas fa-bars text-xl"></i>
                    </button>
                </div>
            </div>

            <!-- Mobile Navigation Drawer -->
            <div id="mobileMenu" class="hidden lg:hidden border-t border-bao py-4 space-y-2">
                <a href="#home" class="block px-3 py-2 rounded-md text-sm font-medium text-navy hover:bg-subtle-green hover:text-forest">Home</a>
                <a href="#about" class="block px-3 py-2 rounded-md text-sm font-medium text-navy hover:bg-subtle-green hover:text-forest">About</a>
                <a href="#services" class="block px-3 py-2 rounded-md text-sm font-medium text-navy hover:bg-subtle-green hover:text-forest">Services</a>
                <a href="#announcements" class="block px-3 py-2 rounded-md text-sm font-medium text-navy hover:bg-subtle-green hover:text-forest">Announcements</a>
                <a href="#contact" class="block px-3 py-2 rounded-md text-sm font-medium text-navy hover:bg-subtle-green hover:text-forest">Contact</a>
                <div class="pt-3 mt-3 border-t border-bao flex flex-col sm:hidden gap-2 px-3">
                    <a href="login.php" class="btn-bao-login text-center px-4 py-2.5 rounded-md text-sm font-semibold">Login</a>
                    <a href="register.php" class="btn-bao-register text-center px-4 py-2.5 rounded-md text-sm font-semibold">Register</a>
                </div>
            </div>
        </div>
    </header>

    <!-- Hero Section -->
    <section id="home" class="hero-section py-20 lg:py-28">
        <div class="hero-overlay"></div>
        <div class="hero-content max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-center">
                <!-- Left Column: Editorial Headline & CTAs -->
                <div class="lg:col-span-7 text-white">
                    <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded bg-white/10 border border-white/20 text-xs font-semibold uppercase tracking-wider text-white mb-6">
                        <span class="w-2 h-2 rounded-full bg-green-300"></span>
                        Carlos Hilado Memorial State University &bull; Talisay
                    </div>

                    <h1 class="text-4xl sm:text-5xl lg:text-6xl font-extrabold text-white tracking-tight leading-tight mb-6">
                        Business Affairs,<br class="hidden sm:inline"> Made Simpler.
                    </h1>

                    <p class="text-base sm:text-lg text-white/90 max-w-2xl mb-9 leading-relaxed">
                        Access university business services, submit requests, manage reservations, and stay informed through the CHMSU Business Affairs Office Information System.
                    </p>

                    <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-4">
                        <a href="login.php" class="btn-hero-primary px-7 py-3.5 rounded-md font-semibold text-sm sm:text-base inline-flex items-center justify-center gap-2">
                            Get Started <i class="fas fa-arrow-right text-xs"></i>
                        </a>
                        <a href="#services" class="btn-hero-secondary px-7 py-3.5 rounded-md font-semibold text-sm sm:text-base inline-flex items-center justify-center gap-2">
                            Explore Our Services
                        </a>
                    </div>

                    <!-- Institutional Trust Strip -->
                    <div class="mt-10 pt-8 border-t border-white/15 grid grid-cols-3 gap-6 max-w-xl">
                        <div>
                            <p class="text-xs uppercase tracking-wider text-white/70 font-medium">Portal Access</p>
                            <p class="text-sm sm:text-base font-semibold text-white mt-1">Students, Staff &amp; External</p>
                        </div>
                        <div>
                            <p class="text-xs uppercase tracking-wider text-white/70 font-medium">Request Status</p>
                            <p class="text-sm sm:text-base font-semibold text-white mt-1">Real-Time Tracking</p>
                        </div>
                        <div>
                            <p class="text-xs uppercase tracking-wider text-white/70 font-medium">Notifications</p>
                            <p class="text-sm sm:text-base font-semibold text-white mt-1">Automated Email Alerts</p>
                        </div>
                    </div>
                </div>

                <!-- Right Column: Institutional Digital Services Summary Card -->
                <div class="lg:col-span-5">
                    <div class="hero-panel p-6 sm:p-8">
                        <div class="flex items-center justify-between pb-4 mb-5 border-b border-bao">
                            <div class="flex items-center gap-3">
                                <div class="w-10 h-10 rounded-md bg-subtle-green flex items-center justify-center text-forest">
                                    <i class="fas fa-landmark text-lg"></i>
                                </div>
                                <div>
                                    <h2 class="text-base font-bold text-navy">BAO Digital Services</h2>
                                    <p class="text-xs text-muted">Unified University Operations Portal</p>
                                </div>
                            </div>
                            <span class="px-2.5 py-1 rounded text-xs font-semibold bg-subtle-green text-forest">
                                Online
                            </span>
                        </div>

                        <div class="space-y-4">
                            <a href="login.php" class="flex items-start gap-3.5 p-3 rounded-md border border-bao hover:border-green-700 hover:bg-gray-50 transition-colors">
                                <div class="w-9 h-9 rounded bg-subtle-green text-forest flex items-center justify-center flex-shrink-0 mt-0.5">
                                    <i class="fas fa-calendar-check text-sm"></i>
                                </div>
                                <div class="flex-1 min-w-0">
                                    <p class="text-sm font-semibold text-navy">Gymnasium &amp; Facility Booking</p>
                                    <p class="text-xs text-muted mt-0.5">Check real-time availability and submit event reservations.</p>
                                </div>
                                <i class="fas fa-chevron-right text-xs text-muted mt-2"></i>
                            </a>

                            <a href="login.php" class="flex items-start gap-3.5 p-3 rounded-md border border-bao hover:border-green-700 hover:bg-gray-50 transition-colors">
                                <div class="w-9 h-9 rounded bg-subtle-green text-forest flex items-center justify-center flex-shrink-0 mt-0.5">
                                    <i class="fas fa-bus text-sm"></i>
                                </div>
                                <div class="flex-1 min-w-0">
                                    <p class="text-sm font-semibold text-navy">University Bus Scheduling</p>
                                    <p class="text-xs text-muted mt-0.5">Schedule official trips with automated billing &amp; approval.</p>
                                </div>
                                <i class="fas fa-chevron-right text-xs text-muted mt-2"></i>
                            </a>

                            <a href="login.php" class="flex items-start gap-3.5 p-3 rounded-md border border-bao hover:border-green-700 hover:bg-gray-50 transition-colors">
                                <div class="w-9 h-9 rounded bg-subtle-green text-forest flex items-center justify-center flex-shrink-0 mt-0.5">
                                    <i class="fas fa-boxes text-sm"></i>
                                </div>
                                <div class="flex-1 min-w-0">
                                    <p class="text-sm font-semibold text-navy">School Inventory &amp; Orders</p>
                                    <p class="text-xs text-muted mt-0.5">Order uniforms, ID cords, and official university items.</p>
                                </div>
                                <i class="fas fa-chevron-right text-xs text-muted mt-2"></i>
                            </a>
                        </div>

                        <div class="mt-6 pt-5 border-t border-bao flex items-center justify-between text-xs text-muted">
                            <span><i class="far fa-clock mr-1.5 text-forest"></i>Mon &ndash; Fri, 8:00 AM &ndash; 5:00 PM</span>
                            <a href="register.php" class="font-semibold text-forest hover:underline">Create Account &rarr;</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Services Section -->
    <section id="services" class="py-20 lg:py-24 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="max-w-2xl mb-14">
                <span class="inline-block text-xs font-bold uppercase tracking-wider text-forest mb-2">System Features</span>
                <h2 class="text-3xl sm:text-4xl font-bold text-navy tracking-tight mb-4">Our Services</h2>
                <p class="text-base sm:text-lg text-muted">
                    Explore the services provided by the CHMSU Business Affairs Office.
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-7">
                <!-- Gym Reservations -->
                <article class="service-card p-7">
                    <div class="flex items-center justify-between mb-5">
                        <div class="service-icon-box">
                            <i class="fas fa-calendar-alt text-lg"></i>
                        </div>
                        <span class="text-xs font-semibold px-2.5 py-1 rounded bg-subtle-green text-forest">Facilities</span>
                    </div>
                    <h3 class="text-xl font-bold text-navy mb-3">Gym Reservations</h3>
                    <p class="text-sm text-muted leading-relaxed mb-6 flex-grow">
                        Book the gymnasium for events, practices, and activities. Students, staff, and external organizations can reserve the gym online with real-time availability.
                    </p>
                    <div class="pt-4 border-t border-bao">
                        <a href="login.php" class="inline-flex items-center gap-2 text-sm font-semibold text-forest hover:underline">
                            Book Now <i class="fas fa-arrow-right text-xs"></i>
                        </a>
                    </div>
                </article>

                <!-- Bus Scheduling -->
                <article class="service-card p-7">
                    <div class="flex items-center justify-between mb-5">
                        <div class="service-icon-box">
                            <i class="fas fa-bus text-lg"></i>
                        </div>
                        <span class="text-xs font-semibold px-2.5 py-1 rounded bg-subtle-green text-forest">Transportation</span>
                    </div>
                    <h3 class="text-xl font-bold text-navy mb-3">Bus Scheduling</h3>
                    <p class="text-sm text-muted leading-relaxed mb-6 flex-grow">
                        Reserve university buses for official trips and events. Staff can schedule bus usage through an intuitive interface with automatic billing.
                    </p>
                    <div class="pt-4 border-t border-bao">
                        <a href="login.php" class="inline-flex items-center gap-2 text-sm font-semibold text-forest hover:underline">
                            Schedule Now <i class="fas fa-arrow-right text-xs"></i>
                        </a>
                    </div>
                </article>

                <!-- Inventory Tracking -->
                <article class="service-card p-7">
                    <div class="flex items-center justify-between mb-5">
                        <div class="service-icon-box">
                            <i class="fas fa-box text-lg"></i>
                        </div>
                        <span class="text-xs font-semibold px-2.5 py-1 rounded bg-subtle-green text-forest">Merchandise</span>
                    </div>
                    <h3 class="text-xl font-bold text-navy mb-3">Inventory Tracking</h3>
                    <p class="text-sm text-muted leading-relaxed mb-6 flex-grow">
                        Manage school-related items like cords, PE uniforms, and logos. Track inventory levels and place orders through the digital system.
                    </p>
                    <div class="pt-4 border-t border-bao">
                        <a href="login.php" class="inline-flex items-center gap-2 text-sm font-semibold text-forest hover:underline">
                            View Inventory <i class="fas fa-arrow-right text-xs"></i>
                        </a>
                    </div>
                </article>

                <!-- Request Tracking -->
                <article class="service-card p-7">
                    <div class="flex items-center justify-between mb-5">
                        <div class="service-icon-box">
                            <i class="fas fa-clipboard-list text-lg"></i>
                        </div>
                        <span class="text-xs font-semibold px-2.5 py-1 rounded bg-subtle-green text-forest">Workflow</span>
                    </div>
                    <h3 class="text-xl font-bold text-navy mb-3">Request Tracking</h3>
                    <p class="text-sm text-muted leading-relaxed mb-6 flex-grow">
                        Submit and monitor the status of your requests. Receive real-time updates on approval status and automated notifications.
                    </p>
                    <div class="pt-4 border-t border-bao">
                        <a href="login.php" class="inline-flex items-center gap-2 text-sm font-semibold text-forest hover:underline">
                            Submit Request <i class="fas fa-arrow-right text-xs"></i>
                        </a>
                    </div>
                </article>

                <!-- External User Access -->
                <article class="service-card p-7">
                    <div class="flex items-center justify-between mb-5">
                        <div class="service-icon-box">
                            <i class="fas fa-building text-lg"></i>
                        </div>
                        <span class="text-xs font-semibold px-2.5 py-1 rounded bg-subtle-green text-forest">Community</span>
                    </div>
                    <h3 class="text-xl font-bold text-navy mb-3">External User Access</h3>
                    <p class="text-sm text-muted leading-relaxed mb-6 flex-grow">
                        Allow external organizations to book facilities. Schools and organizations can request to use the gymnasium for events.
                    </p>
                    <div class="pt-4 border-t border-bao">
                        <a href="register.php" class="inline-flex items-center gap-2 text-sm font-semibold text-forest hover:underline">
                            Register Organization <i class="fas fa-arrow-right text-xs"></i>
                        </a>
                    </div>
                </article>

                <!-- Automated Notifications -->
                <article class="service-card p-7">
                    <div class="flex items-center justify-between mb-5">
                        <div class="service-icon-box">
                            <i class="fas fa-bell text-lg"></i>
                        </div>
                        <span class="text-xs font-semibold px-2.5 py-1 rounded bg-subtle-green text-forest">Updates</span>
                    </div>
                    <h3 class="text-xl font-bold text-navy mb-3">Automated Notifications</h3>
                    <p class="text-sm text-muted leading-relaxed mb-6 flex-grow">
                        Get notified about request approvals, reservation confirmations, and other important updates automatically via email.
                    </p>
                    <div class="pt-4 border-t border-bao">
                        <a href="login.php" class="inline-flex items-center gap-2 text-sm font-semibold text-forest hover:underline">
                            Access Portal <i class="fas fa-arrow-right text-xs"></i>
                        </a>
                    </div>
                </article>
            </div>
        </div>
    </section>

    <!-- About the Office Section -->
    <section id="about" class="py-20 lg:py-24 bg-subtle-green">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-center">
                <!-- Left: Campus Photograph -->
                <div class="lg:col-span-6">
                    <div class="relative rounded-lg overflow-hidden border border-bao shadow-md bg-white">
                        <img src="image/ChamsuBackround.jpg" alt="Carlos Hilado Memorial State University Talisay Campus" class="w-full h-80 sm:h-96 object-cover">
                        <div class="p-4 bg-white border-t border-bao flex items-center justify-between">
                            <div>
                                <p class="text-sm font-bold text-navy">CHMSU Talisay Campus</p>
                                <p class="text-xs text-muted">Office of Business Affairs &amp; Auxiliary Services</p>
                            </div>
                            <span class="text-xs font-semibold px-2.5 py-1 rounded bg-subtle-green text-forest">Official Portal</span>
                        </div>
                    </div>
                </div>

                <!-- Right: Office Description -->
                <div class="lg:col-span-6">
                    <span class="inline-block text-xs font-bold uppercase tracking-wider text-forest mb-2">About the Office</span>
                    <h2 class="text-3xl sm:text-4xl font-bold text-navy tracking-tight mb-5">
                        Supporting University Operations with Transparency and Efficiency
                    </h2>
                    <p class="text-base text-muted leading-relaxed mb-5">
                        The <strong class="text-navy font-semibold">CHMSU Business Affairs Office (BAO)</strong> oversees auxiliary services, facility reservations, official university transportation, and school merchandise inventory at Carlos Hilado Memorial State University.
                    </p>
                    <p class="text-base text-muted leading-relaxed mb-7">
                        Through this centralized information system, students, faculty, staff, and external partner organizations can submit requests online, monitor approval progress in real time, and coordinate campus logistics without paperwork delays.
                    </p>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mb-8">
                        <div class="bg-white p-4 rounded-md border border-bao flex items-start gap-3">
                            <i class="fas fa-check-circle text-forest mt-1"></i>
                            <div>
                                <p class="text-sm font-bold text-navy">Fast &amp; Efficient</p>
                                <p class="text-xs text-muted mt-0.5">Streamlined processes for quick transactions</p>
                            </div>
                        </div>
                        <div class="bg-white p-4 rounded-md border border-bao flex items-start gap-3">
                            <i class="fas fa-shield-alt text-forest mt-1"></i>
                            <div>
                                <p class="text-sm font-bold text-navy">Secure &amp; Reliable</p>
                                <p class="text-xs text-muted mt-0.5">Role-based access and verified email OTP</p>
                            </div>
                        </div>
                    </div>

                    <a href="login.php" class="inline-flex items-center gap-2 text-sm font-semibold text-forest hover:underline">
                        Learn More &amp; Sign In to Portal <i class="fas fa-arrow-right text-xs"></i>
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- Announcements Section -->
    <section id="announcements" class="py-20 lg:py-24 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col md:flex-row md:items-end justify-between gap-4 mb-12">
                <div>
                    <span class="inline-block text-xs font-bold uppercase tracking-wider text-forest mb-2">Office Advisories</span>
                    <h2 class="text-3xl sm:text-4xl font-bold text-navy tracking-tight">Announcements</h2>
                </div>
                <p class="text-sm sm:text-base text-muted max-w-md">
                    Stay updated with official notices, facility reservation schedules, and BAO service advisories.
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-7">
                <!-- Announcement 1 -->
                <article class="announcement-card p-6">
                    <div class="flex items-center gap-2 text-xs font-medium text-muted mb-3">
                        <i class="far fa-calendar text-forest"></i>
                        <time datetime="2026-11-18">November 18, 2026</time>
                    </div>
                    <h3 class="text-lg font-bold text-navy mb-2.5 leading-snug">
                        Gymnasium &amp; Oval Reservation Guidelines for Academic Events
                    </h3>
                    <p class="text-sm text-muted leading-relaxed mb-5 flex-grow">
                        All student organizations, departments, and external groups are reminded to submit gymnasium and oval reservation requests at least seven (7) working days prior to the scheduled activity.
                    </p>
                    <button type="button" onclick="openAnnouncementModal(0)" class="inline-flex items-center gap-2 text-sm font-semibold text-forest hover:underline text-left">
                        Read More <i class="fas fa-arrow-right text-xs"></i>
                    </button>
                </article>

                <!-- Announcement 2 -->
                <article class="announcement-card p-6">
                    <div class="flex items-center gap-2 text-xs font-medium text-muted mb-3">
                        <i class="far fa-calendar text-forest"></i>
                        <time datetime="2026-11-10">November 10, 2026</time>
                    </div>
                    <h3 class="text-lg font-bold text-navy mb-2.5 leading-snug">
                        Updated University Bus Scheduling &amp; Trip Approval Process
                    </h3>
                    <p class="text-sm text-muted leading-relaxed mb-5 flex-grow">
                        Faculty and staff requesting official university bus transport can now track fuel estimates, driver assignments, and approval status directly through the BAO Information System.
                    </p>
                    <button type="button" onclick="openAnnouncementModal(1)" class="inline-flex items-center gap-2 text-sm font-semibold text-forest hover:underline text-left">
                        Read More <i class="fas fa-arrow-right text-xs"></i>
                    </button>
                </article>

                <!-- Announcement 3 -->
                <article class="announcement-card p-6">
                    <div class="flex items-center gap-2 text-xs font-medium text-muted mb-3">
                        <i class="far fa-calendar text-forest"></i>
                        <time datetime="2026-11-02">November 2, 2026</time>
                    </div>
                    <h3 class="text-lg font-bold text-navy mb-2.5 leading-snug">
                        Availability of PE Uniforms, ID Cords, and School Merchandise
                    </h3>
                    <p class="text-sm text-muted leading-relaxed mb-5 flex-grow">
                        New stocks of official CHMSU PE uniforms, student and faculty ID cords, and university logos are now available for online reservation and pickup at the Business Affairs Office.
                    </p>
                    <button type="button" onclick="openAnnouncementModal(2)" class="inline-flex items-center gap-2 text-sm font-semibold text-forest hover:underline text-left">
                        Read More <i class="fas fa-arrow-right text-xs"></i>
                    </button>
                </article>
            </div>
        </div>
    </section>

    <!-- Announcement Detail Modal -->
    <div id="announcementModal" class="fixed inset-0 z-50 hidden items-center justify-center bg-black/50 p-4" role="dialog" aria-modal="true" aria-labelledby="modalTitle">
        <div class="bg-white rounded-lg max-w-lg w-full border border-bao shadow-2xl overflow-hidden">
            <div class="px-6 py-4 border-b border-bao flex items-center justify-between bg-subtle-green">
                <span id="modalDate" class="text-xs font-semibold text-forest"></span>
                <button type="button" onclick="closeAnnouncementModal()" class="text-muted hover:text-navy p-1" aria-label="Close modal">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            <div class="p-6">
                <h3 id="modalTitle" class="text-xl font-bold text-navy mb-3"></h3>
                <p id="modalBody" class="text-sm text-muted leading-relaxed mb-6"></p>
                <div class="flex items-center justify-end gap-3 pt-4 border-t border-bao">
                    <button type="button" onclick="closeAnnouncementModal()" class="px-4 py-2 rounded-md text-sm font-semibold border border-bao text-navy hover:bg-gray-50">
                        Close
                    </button>
                    <a href="login.php" class="btn-bao-register px-4 py-2 rounded-md text-sm font-semibold">
                        Go to Portal
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <footer id="contact" class="bao-footer pt-16 pb-10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-12 gap-10 pb-12 border-b border-white/15">
                <!-- Branding & Office Info -->
                <div class="md:col-span-5">
                    <div class="flex items-center gap-3 mb-4">
                        <div class="bg-white rounded-full p-1.5 shadow-sm flex-shrink-0">
                            <img src="image/CHMSUWebLOGO.png" alt="CHMSU Logo" class="h-10 w-10 object-contain">
                        </div>
                        <div>
                            <h3 class="text-lg font-bold text-white leading-tight">Carlos Hilado Memorial State University</h3>
                            <p class="text-xs text-green-200 font-medium">Business Affairs Office Information System</p>
                        </div>
                    </div>
                    <p class="text-sm text-white/80 leading-relaxed max-w-md">
                        Dedicated to delivering streamlined facility reservations, official transportation scheduling, and transparent inventory management for the CHMSU community.
                    </p>
                </div>

                <!-- Quick Links -->
                <div class="md:col-span-3">
                    <h4 class="text-sm font-bold uppercase tracking-wider text-white mb-4">Quick Links</h4>
                    <ul class="space-y-2.5 text-sm">
                        <li><a href="#home" class="text-white/80 hover:text-white transition-colors">Home</a></li>
                        <li><a href="#about" class="text-white/80 hover:text-white transition-colors">About the Office</a></li>
                        <li><a href="#services" class="text-white/80 hover:text-white transition-colors">Our Services</a></li>
                        <li><a href="#announcements" class="text-white/80 hover:text-white transition-colors">Announcements</a></li>
                        <li><a href="login.php" class="text-white/80 hover:text-white transition-colors">Login</a></li>
                        <li><a href="register.php" class="text-white/80 hover:text-white transition-colors">Register</a></li>
                    </ul>
                </div>

                <!-- Contact Info -->
                <div class="md:col-span-4">
                    <h4 class="text-sm font-bold uppercase tracking-wider text-white mb-4">Contact Information</h4>
                    <ul class="space-y-3 text-sm text-white/80">
                        <li class="flex items-start gap-3">
                            <i class="fas fa-building mt-1 text-green-300"></i>
                            <span>Business Affairs Office, CHMSU Talisay Campus</span>
                        </li>
                        <li class="flex items-start gap-3">
                            <i class="fas fa-envelope mt-1 text-green-300"></i>
                            <span>bao@chmsu.edu.ph</span>
                        </li>
                        <li class="flex items-start gap-3">
                            <i class="fas fa-phone mt-1 text-green-300"></i>
                            <span>(123) 456-7890</span>
                        </li>
                        <li class="flex items-start gap-3">
                            <i class="far fa-clock mt-1 text-green-300"></i>
                            <span>Monday &ndash; Friday, 8:00 AM &ndash; 5:00 PM</span>
                        </li>
                    </ul>
                </div>
            </div>

            <div class="pt-8 flex flex-col sm:flex-row items-center justify-between gap-4 text-xs text-white/75">
                <p>&copy; <?php echo date("Y"); ?> Carlos Hilado Memorial State University. All rights reserved.</p>
                <p>Business Affairs Office Information System</p>
            </div>
        </div>
    </footer>

    <script>
        // Sticky navbar scroll elevation
        const navbar = document.getElementById('mainNavbar');
        window.addEventListener('scroll', () => {
            if (window.scrollY > 12) {
                navbar.classList.add('scrolled');
            } else {
                navbar.classList.remove('scrolled');
            }
        });

        // Mobile menu toggle
        const mobileMenuBtn = document.getElementById('mobileMenuBtn');
        const mobileMenu = document.getElementById('mobileMenu');
        if (mobileMenuBtn && mobileMenu) {
            mobileMenuBtn.addEventListener('click', () => {
                const isHidden = mobileMenu.classList.toggle('hidden');
                mobileMenuBtn.setAttribute('aria-expanded', String(!isHidden));
            });

            // Close mobile menu when clicking an anchor link
            mobileMenu.querySelectorAll('a[href^="#"]').forEach(link => {
                link.addEventListener('click', () => {
                    mobileMenu.classList.add('hidden');
                    mobileMenuBtn.setAttribute('aria-expanded', 'false');
                });
            });
        }

        // Announcement Modal Data & Controls
        const announcements = [
            {
                date: 'November 18, 2026',
                title: 'Gymnasium & Oval Reservation Guidelines for Academic Events',
                body: 'All student organizations, departments, and external groups are reminded to submit gymnasium and oval reservation requests at least seven (7) working days prior to the scheduled activity. Please upload your official endorsement letter through the portal when submitting your booking so the Business Affairs Office can review and confirm your schedule promptly.'
            },
            {
                date: 'November 10, 2026',
                title: 'Updated University Bus Scheduling & Trip Approval Process',
                body: 'Faculty and staff requesting official university bus transport can now track fuel estimates, driver assignments, and approval status directly through the BAO Information System. Ensure destination details, passenger count, and approved travel orders are attached to avoid scheduling delays.'
            },
            {
                date: 'November 2, 2026',
                title: 'Availability of PE Uniforms, ID Cords, and School Merchandise',
                body: 'New stocks of official CHMSU PE uniforms, student and faculty ID cords, and university logos are now available for online reservation and pickup at the Business Affairs Office. Log in to your student or staff account to check available sizes and place your order.'
            }
        ];

        const modal = document.getElementById('announcementModal');
        const modalDate = document.getElementById('modalDate');
        const modalTitle = document.getElementById('modalTitle');
        const modalBody = document.getElementById('modalBody');

        function openAnnouncementModal(index) {
            const item = announcements[index];
            if (!item || !modal) return;
            modalDate.textContent = item.date;
            modalTitle.textContent = item.title;
            modalBody.textContent = item.body;
            modal.classList.remove('hidden');
            modal.classList.add('flex');
        }

        function closeAnnouncementModal() {
            if (!modal) return;
            modal.classList.add('hidden');
            modal.classList.remove('flex');
        }

        if (modal) {
            modal.addEventListener('click', (e) => {
                if (e.target === modal) closeAnnouncementModal();
            });
            document.addEventListener('keydown', (e) => {
                if (e.key === 'Escape' && !modal.classList.contains('hidden')) {
                    closeAnnouncementModal();
                }
            });
        }
    </script>
</body>
</html>
