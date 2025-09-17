<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Qubify CRM - All-in-One CRM to Run Your Entire Business</title>
    
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Font Awesome Icons -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@200..800&display=swap" rel="stylesheet">    
    <!-- AOS Animation Library -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/aos/2.3.4/aos.css" rel="stylesheet">
    <!-- Add these before closing </head> tag -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.carousel.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.theme.default.min.css">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/owl.carousel.min.js"></script>
    <link rel="stylesheet" href="<?php echo base_url('assets/css/style.css'); ?>">

</head>
<body>
    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg fixed-top">
        <div class="container">
            <a class="navbar-brand" href="#home">
                <img src="<?php echo base_url('assets/images/crmlogo.png'); ?>" alt="logo">
            </a>
            
            <!-- Desktop Navigation -->
            <div class="navbar-nav ms-auto d-none d-lg-flex align-items-center">
                <a class="nav-link" href="#home">Home</a>
                <a class="nav-link" href="#overview">Overview</a>
                <a class="nav-link" href="#capabilities">Features</a>
                <a class="nav-link" href="#testimonials">Reviews</a>
                <a class="nav-link" href="#contact">Contact</a>
                <?php if (session()->get('user_id') || session()->get('logged_in')): ?>
                    <a class="nav-link" href="<?php echo base_url('/index.php/signin/sign_out') ?>">Sign-Out</a>
                <?php else: ?>
                    <a class="nav-link" href="<?php echo base_url('/index.php/signin') ?>">Sign-In</a>
                <?php endif; ?>
                <a class="btn btn-primary ms-3" href="#cta">Start Free Trial</a>
            </div>
            
            <!-- Mobile Menu Toggle -->
            <button class="mobile-menu-toggle" id="mobileMenuToggle">
                <div class="hamburger">
                    <span></span>
                    <span></span>
                    <span></span>
                </div>
            </button>
        </div>
    </nav>

    <!-- Off-Canvas Menu -->
    <div class="offcanvas-overlay" id="offcanvasOverlay"></div>
    <div class="offcanvas-menu" id="offcanvasMenu">
        <!-- Off-Canvas Header -->
        <div class="offcanvas-header">
            <a class="offcanvas-brand" href="#home">
                <img src="<?php echo base_url('assets/images/crmlogo.png'); ?>" alt="logo">
            </a>
            <button class="offcanvas-close" id="offcanvasClose">
                <i class="fas fa-times"></i>
            </button>
        </div>

        <!-- Off-Canvas Body -->
        <div class="offcanvas-body">
            <!-- Navigation Links -->
            <ul class="offcanvas-nav">
                <li class="offcanvas-nav-item">
                    <a class="offcanvas-nav-link" href="#home">
                        <i class="fas fa-home me-3"></i>Home
                    </a>
                </li>
                <li class="offcanvas-nav-item">
                    <a class="offcanvas-nav-link" href="#overview">
                        <i class="fas fa-eye me-3"></i>Overview
                    </a>
                </li>
                <li class="offcanvas-nav-item">
                    <a class="offcanvas-nav-link" href="#capabilities">
                        <i class="fas fa-star me-3"></i>Features
                    </a>
                </li>
                <li class="offcanvas-nav-item">
                    <a class="offcanvas-nav-link" href="#testimonials">
                        <i class="fas fa-comments me-3"></i>Reviews
                    </a>
                </li>
                <li class="offcanvas-nav-item">
                    <a class="offcanvas-nav-link" href="#contact">
                        <i class="fas fa-envelope me-3"></i>Contact
                    </a>
                </li>
                <?php if (session()->get('user_id') || session()->get('logged_in')): ?>
                    <li class="offcanvas-nav-item">
                        <a class="offcanvas-nav-link" href="<?php echo base_url('/index.php/signin/sign_out') ?>">
                            Sign-Out
                        </a>
                    </li>
                <?php else: ?>
                    <li class="offcanvas-nav-item">
                        <a class="offcanvas-nav-link" href="<?php echo base_url('/index.php/signin') ?>">
                            Sign-In
                        </a>
                    </li>
                <?php endif; ?>
            </ul>

            <!-- Action Buttons -->
            <div class="offcanvas-buttons">
                <a class="offcanvas-btn offcanvas-btn-primary" href="#cta">
                    <i class="fas fa-rocket me-2"></i>Start Free Trial
                </a>
                <a class="offcanvas-btn offcanvas-btn-outline" href="#demo">
                    <i class="fas fa-play me-2"></i>Watch Demo
                </a>
            </div>
        </div>

        <!-- Off-Canvas Footer -->
        <div class="offcanvas-footer">
            <div class="offcanvas-social">
                <a class="offcanvas-social-link" href="#" aria-label="Facebook">
                    <i class="fab fa-facebook-f"></i>
                </a>
                <a class="offcanvas-social-link" href="#" aria-label="Twitter">
                    <i class="fab fa-twitter"></i>
                </a>
                <a class="offcanvas-social-link" href="#" aria-label="LinkedIn">
                    <i class="fab fa-linkedin-in"></i>
                </a>
                <a class="offcanvas-social-link" href="#" aria-label="Instagram">
                    <i class="fab fa-instagram"></i>
                </a>
            </div>
            <p class="offcanvas-footer-text">© 2025 Qubify CRM. All rights reserved.</p>
        </div>
    </div>

    <!-- Hero Section -->
    <section id="home" class="hero-section">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-12">
                    <div class="hero-content" data-aos="fade-up">
                        <h1 class="hero-title">All-in-One CRM to Run Your Entire Business</h1>
                        <p class="hero-subtitle">Qubify CRM combines client management, invoicing, projects, HR, and support into one smart platform that works beautifully across desktop, mobile, and tablet.</p>
                        <div class="hero-buttons">
                            <a href="#cta" class="btn btn-outline-light btn-lg">
                                <i class="fas fa-rocket me-2"></i>Start Free Trial
                            </a>
                            <a href="#overview" class="btn btn-outline-light btn-lg">
                                <i class="fas fa-calendar-check me-2"></i>Schedule a Demo
                            </a>
                        </div>
                        <!-- <div class="hero-badge">
                            One dashboard. Total visibility. Built for teams of 5 to 500+.
                        </div> -->
                    </div>
                </div>
                <div class="col-lg-12">
                    <!-- <div class="hero-dashboard" data-aos="fade-left" data-aos-delay="200">
                        <div class="dashboard-mockup">
                            <div class="dashboard-header">
                                <div>
                                    <div class="dashboard-title">Qubify Dashboard</div>
                                    <div class="dashboard-subtitle">Complete business overview</div>
                                </div>
                            </div>
                            
                            <div class="dashboard-grid">
                                <div class="dashboard-card">
                                    <div class="dashboard-card-title">Active Clients</div>
                                    <div class="dashboard-card-value">247</div>
                                </div>
                                <div class="dashboard-card">
                                    <div class="dashboard-card-title">Open Projects</div>
                                    <div class="dashboard-card-value">56</div>
                                </div>
                                <div class="dashboard-card">
                                    <div class="dashboard-card-title">Monthly Revenue</div>
                                    <div class="dashboard-card-value">$89K</div>
                                </div>
                                <div class="dashboard-card">
                                    <div class="dashboard-card-title">Team Members</div>
                                    <div class="dashboard-card-value">24</div>
                                </div>
                            </div>
                            
                            <div class="dashboard-chart">
                                <div class="chart-bar" style="--height: 60px; height: 60px;"></div>
                                <div class="chart-bar" style="--height: 80px; height: 80px;"></div>
                                <div class="chart-bar" style="--height: 45px; height: 45px;"></div>
                                <div class="chart-bar" style="--height: 95px; height: 95px;"></div>
                                <div class="chart-bar" style="--height: 70px; height: 70px;"></div>
                                <div class="chart-bar" style="--height: 110px; height: 110px;"></div>
                                <div class="chart-bar" style="--height: 85px; height: 85px;"></div>
                                <div class="chart-bar" style="--height: 120px; height: 120px;"></div>
                            </div>
                        </div>
                    </div> -->
                    <figure><img src="<?php echo base_url('assets/images/ban-image-2.png'); ?>" alt=""></figure>
                </div>
            </div>
        </div>
    </section>

    <!-- Overview Section -->
    <section id="overview" class="overview-section section-padding">
        <div class="container">
            <div class="overview-content" data-aos="fade-up">
                <h2>What is Qubify CRM? <span>Your Business. Fully Connected.</span></h2>
                <p>Tired of juggling multiple tools for leads, billing, and task management? Qubify CRM centralizes everything into one seamless interface. Built to scale, easy to use, and powered by automation, it helps your team do more—with less effort.</p>
                <p>You'll manage leads, track projects, send invoices, run HR operations, and support clients without ever leaving the platform. It's fast, flexible, and ready for anything.</p>
            </div>
        </div>
    </section>

    <!-- Core Capabilities Section -->
    <section id="capabilities" class="capabilities-section section-padding">
        <div class="container">
            <div class="section-title" data-aos="fade-up">
                <h2>Core Capabilities</h2>
                <p>Everything you need to run your business efficiently, all in one powerful platform.</p>
            </div>
            
            <!-- CRM & Lead Management -->
            <div class="capability-item" data-aos="fade-up" data-aos-delay="100">
                <div class="capability-content">
                    <div class="capability-text col-sm-5">
                        <h3>
                            <div class="capability-icon">
                                <i class="fas fa-users"></i>
                            </div>
                            CRM & Lead Management
                        </h3>
                        <p>Organize unlimited clients, track leads, and convert them with a single click. Each client profile includes notes, activity history, assigned team members, and secure file uploads. Use custom tags and filters to segment your database and keep everything searchable.</p>
                    </div>
                    <div class="capability-visual col-sm-7">
                        <figure><img src="<?php echo base_url('assets/images/lead-management.png'); ?>" alt=""></figure>
                    </div>
                </div>
            </div>

            <!-- Proforma Invoicing & Billing -->
            <div class="capability-item" data-aos="fade-up" data-aos-delay="200">
                <div class="capability-content">
                    <div class="capability-visual col-sm-7">
                        <figure><img src="<?php echo base_url('assets/images/invoice-billing.png'); ?>" alt=""></figure>
                    </div>
                    <div class="capability-text col-sm-5">
                        <h3>
                            <div class="capability-icon">
                                <i class="fas fa-file-invoice-dollar"></i>
                            </div>
                            Proforma Invoicing & Billing
                        </h3>
                        <p>Send branded quotes, invoices, and receipts in seconds. You can convert estimates into projects or recurring invoices automatically. Built-in support for PayPal, Stripe, Paytm, and multi-currency payments makes it ideal for global teams. Dues and transactions are tracked in real time.</p>
                    </div>
                </div>
            </div>

            <!-- HR & Team Management -->
            <div class="capability-item" data-aos="fade-up" data-aos-delay="300">
                <div class="capability-content">
                    <div class="capability-text col-sm-5">
                        <h3>
                            <div class="capability-icon">
                                <i class="fas fa-user-tie"></i>
                            </div>
                            HR & Team Management
                        </h3>
                        <p>Monitor employee attendance with time cards and IP-restricted check-ins. HR teams can post internal announcements, approve leave requests, assign user roles, and generate productivity reports without needing a separate HR platform.</p>
                    </div>
                    <div class="capability-visual col-sm-7">
                        <figure><img src="<?php echo base_url('assets/images/hr-team-management.png'); ?>" alt=""></figure>
                    </div>
                </div>
            </div>

            <!-- Project & Task Tracking -->
            <div class="capability-item" data-aos="fade-up" data-aos-delay="400">
                <div class="capability-content">
                    <div class="capability-visual col-sm-7">
                        <figure><img src="<?php echo base_url('assets/images/project-management.png'); ?>" alt=""></figure>
                    </div>
                    <div class="capability-text col-sm-5">
                        <h3>
                            <div class="capability-icon">
                                <i class="fas fa-tasks"></i>
                            </div>
                            Project & Task Tracking
                        </h3>
                        <p>From deadlines to deliverables, everything is mapped inside Qubify. Create projects, assign tasks, and monitor progress with built-in time tracking and status updates. Use checklists, recurring tasks, and priority markers to keep everything on track. Team collaboration happens directly within each task.</p>
                    </div>
                </div>
            </div>

            <!-- Team Chat & Support Desk -->
            <div class="capability-item" data-aos="fade-up" data-aos-delay="500">
                <div class="capability-content">
                    <div class="capability-text col-sm-5">
                        <h3>
                            <div class="capability-icon">
                                <i class="fas fa-comments"></i>
                            </div>
                            Team Chat & Support Desk
                        </h3>
                        <p>Built-in communication tools let your team chat internally or with clients in real time. Announcements, shared calendars, and personal to-do lists keep everyone aligned. For customer issues, Qubify includes a full helpdesk with ticket management, file sharing, and both public and internal knowledge bases.</p>
                    </div>
                    <div class="capability-visual col-sm-7">
                        <figure>
                            <img src="<?php echo base_url('assets/images/support-desk.png'); ?>" alt="">
                        </figure>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Why Teams Trust Section -->
    <section id="trust" class="trust-section section-padding">
        <div class="container">
            <div class="section-title" data-aos="fade-up">
                <h2>Why Teams Trust Qubify CRM</h2>
                <p>Built for efficiency, designed for growth, trusted by thousands of teams worldwide.</p>
            </div>
            
            <div class="trust-grid">
                <div class="col-sm-3">
                    <div class="trust-card" data-aos="fade-up" data-aos-delay="100">
                        <div class="trust-icon">
                            <i class="fas fa-layer-group"></i>
                        </div>
                        <h4>Everything In One Place</h4>
                        <p>From client records and tasks to invoices and time logs, everything is connected. No switching between tools. No data silos.</p>
                    </div>
                </div>
                
                <div class="col-sm-3">
                    <div class="trust-card" data-aos="fade-up" data-aos-delay="200">
                        <div class="trust-icon">
                            <i class="fas fa-bolt"></i>
                        </div>
                        <h4>Faster Operations</h4>
                        <p>Automations handle tasks like invoice reminders, leave approvals, and recurring projects. That means less admin and more action.</p>
                    </div>
                </div>
                
                <div class="col-sm-3">
                    <div class="trust-card" data-aos="fade-up" data-aos-delay="300">
                        <div class="trust-icon">
                            <i class="fas fa-sync-alt"></i>
                        </div>
                        <h4>Real-Time Collaboration</h4>
                        <p>Whether you're on-site or remote, your team sees the same live updates—projects, chats, support tickets, and more.</p>
                    </div>
                </div>
                
                <div class="col-sm-3">
                    <div class="trust-card" data-aos="fade-up" data-aos-delay="400">
                        <div class="trust-icon">
                            <i class="fas fa-expand-arrows-alt"></i>
                        </div>
                        <h4>Built for Scale</h4>
                        <p>Qubify works just as well for five-person teams as it does for 500-user enterprises. Add modules, customize permissions, and grow without switching platforms.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Use Cases Section -->
    <section id="use-cases" class="use-cases-section section-padding">
        <div class="container">
            <div class="section-title" data-aos="fade-up">
                <h2>Who It's For</h2>
                <p>Qubify CRM is perfect for teams that want speed, clarity, and control.</p>
            </div>
            
            <div class="use-case-grid">
                <div class="col-sm-4">
                    <div class="use-case-card" data-aos="fade-up" data-aos-delay="100">
                        <img src="<?php echo base_url('assets/images/startup.png'); ?>" alt="">
                        <h4>Startups</h4>
                        <p>Looking to scale without adding overhead. Get all essential business tools in one platform from day one.</p>
                    </div>
                </div>
                
                <div class="col-sm-4">
                    <div class="use-case-card" data-aos="fade-up" data-aos-delay="200">
                        <img src="<?php echo base_url('assets/images/government.png'); ?>" alt="">
                        <h4>Agencies</h4>
                        <p>Managing multiple clients and invoices. Streamline client work, billing, and team coordination effortlessly.</p>
                    </div>
                </div>
                
                <div class="col-sm-4">
                    <div class="use-case-card" data-aos="fade-up" data-aos-delay="300">
                        <img src="<?php echo base_url('assets/images/teamwork.png'); ?>" alt="">
                        <h4>Remote Teams</h4>
                        <p>Working across time zones and tasks. Keep everyone connected and productive regardless of location.</p>
                    </div>
                </div>
                
                <div class="col-sm-4">
                    <div class="use-case-card" data-aos="fade-up" data-aos-delay="400">
                        <img src="<?php echo base_url('assets/images/clarification.png'); ?>" alt="">
                        <h4>Consultancies</h4>
                        <p>Juggling multiple projects and billing cycles. Manage complex workflows with ease and precision.</p>
                    </div>
                </div>
                
                <div class="col-sm-4">
                    <div class="use-case-card" data-aos="fade-up" data-aos-delay="500">
                        <img src="<?php echo base_url('assets/images/office-building.png'); ?>" alt="">
                        <h4>Enterprises</h4>
                        <p>Consolidating HR, billing, and CRM into one view. Scale efficiently without losing control or visibility.</p>
                    </div>
                </div>
            </div>
            
            <div class="text-center mt-5" data-aos="fade-up" data-aos-delay="600">
                <p class="lead text-muted">Each team gets exactly what they need—without extra tools or learning curves.</p>
            </div>
        </div>
    </section>

    <!-- Testimonials Section -->
    <section id="testimonials" class="testimonials-section section-padding">
        <div class="container">
            <div class="section-title" data-aos="fade-up">
                <h2>Real Results</h2>
                <p>See how teams are transforming their businesses with Qubify CRM.</p>
            </div>
            
            <div class="testimonials-owl owl-carousel owl-theme">
                <div class="testimonial-item">
                    <div class="testimonial-card">
                        <div class="testimonial-quote">
                            We replaced five tools with one. Qubify CRM lets us manage clients, projects, payroll, and support from the same place—and our team couldn't be happier.
                        </div>
                        <div class="testimonial-author">
                            <div class="testimonial-avatar">DR</div>
                            <div class="testimonial-info">
                                <h5>Deepika R.</h5>
                                <p>Operations Lead</p>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="testimonial-item">
                    <div class="testimonial-card">
                        <div class="testimonial-quote">
                            From quote to invoice to payment, everything is automated. We're faster, more accurate, and more professional across the board.
                        </div>
                        <div class="testimonial-author">
                            <div class="testimonial-avatar">HM</div>
                            <div class="testimonial-info">
                                <h5>Harsh M.</h5>
                                <p>Freelance Agency Owner</p>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="testimonial-item">
                    <div class="testimonial-card">
                        <div class="testimonial-quote">
                            It's the only CRM I've used that feels built for real teams. Even our HR uses it for leave tracking and productivity.
                        </div>
                        <div class="testimonial-author">
                            <div class="testimonial-avatar">NP</div>
                            <div class="testimonial-info">
                                <h5>Nisha P.</h5>
                                <p>Admin Manager</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="testimonial-item">
                    <div class="testimonial-card">
                        <div class="testimonial-quote">
                            The seamless integration across all modules has transformed our workflow. We've reduced operational overhead by 40% since switching to Qubify.
                        </div>
                        <div class="testimonial-author">
                            <div class="testimonial-avatar">RK</div>
                            <div class="testimonial-info">
                                <h5>Rohit K.</h5>
                                <p>CEO, TechStart Solutions</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="testimonial-item">
                    <div class="testimonial-card">
                        <div class="testimonial-quote">
                            Amazing customer support and intuitive interface. Our team was up and running within hours, not days.
                        </div>
                        <div class="testimonial-author">
                            <div class="testimonial-avatar">SA</div>
                            <div class="testimonial-info">
                                <h5>Sneha A.</h5>
                                <p>Project Manager</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section id="cta" class="cta-section ">
        <div class="container">
            <div class="row section-padding">
                <div class="cta-content" data-aos="fade-up">
                    <h2>Streamline Your Workflow. Simplify Your Stack.</h2>
                    <p>From the first lead to the final invoice, Qubify CRM keeps your team in sync and your business on track.</p>
                    <div class="cta-buttons">
                        <a href="#" class="btn btn-outline-light btn-lg">
                            <i class="fas fa-calendar-check me-2"></i>Schedule a Demo
                        </a>
                        <a href="#" class="btn btn-outline-light btn-lg">
                            <i class="fas fa-phone me-2"></i>Request a Call
                        </a>
                    </div>
                    <div class="cta-features">
                        <div class="cta-feature">
                            <i class="fas fa-tools"></i>
                            <span>Deployed in minutes</span>
                        </div>
                        <div class="cta-feature">
                            <i class="fas fa-mobile-alt"></i>
                            <span>Web, mobile & desktop access</span>
                        </div>
                        <div class="cta-feature">
                            <i class="fas fa-shield-alt"></i>
                            <span>Encrypted & role-based access control</span>
                        </div>
                        <div class="cta-feature">
                            <i class="fas fa-bullseye"></i>
                            <span>No bloat. Just smart business software.</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer id="contact" class="footer">
        <div class="container">
            <div class="row">
                <div class="col-lg-4 col-md-6 mb-4">
                    <div class="footer-brand">
                        <img src="<?php echo base_url('assets/images/crmlogo-white.png'); ?>" alt="">
                    </div>
                    <p class="footer-description">All-in-one business platform that combines CRM, project management, invoicing, HR, and support into one powerful solution. Built for teams that demand efficiency and growth.</p>
                    <div class="social-links">
                        <a href="#" class="social-link" aria-label="Facebook">
                            <i class="fab fa-facebook-f"></i>
                        </a>
                        <a href="#" class="social-link" aria-label="Twitter">
                            <i class="fab fa-twitter"></i>
                        </a>
                        <a href="#" class="social-link" aria-label="LinkedIn">
                            <i class="fab fa-linkedin-in"></i>
                        </a>
                        <a href="#" class="social-link" aria-label="Instagram">
                            <i class="fab fa-instagram"></i>
                        </a>
                        <a href="#" class="social-link" aria-label="YouTube">
                            <i class="fab fa-youtube"></i>
                        </a>
                    </div>
                </div>
                
                <div class="col-lg-2 col-md-6 mb-4">
                    <div class="footer-links">
                        <h5>Product</h5>
                        <ul>
                            <li><a href="#">CRM Features</a></li>
                            <li><a href="#">Project Management</a></li>
                            <li><a href="#">Invoicing & Billing</a></li>
                            <li><a href="#">HR Management</a></li>
                            <li><a href="#">Support Desk</a></li>
                            <li><a href="#">Mobile Apps</a></li>
                        </ul>
                    </div>
                </div>
                
                <div class="col-lg-2 col-md-6 mb-4">
                    <div class="footer-links">
                        <h5>Company</h5>
                        <ul>
                            <li><a href="#">About Us</a></li>
                            <li><a href="#">Careers</a></li>
                            <li><a href="#">Press</a></li>
                            <li><a href="#">Partners</a></li>
                            <li><a href="#">Contact</a></li>
                            <li><a href="#">Blog</a></li>
                        </ul>
                    </div>
                </div>
                
                <div class="col-lg-2 col-md-6 mb-4">
                    <div class="footer-links">
                        <h5>Support</h5>
                        <ul>
                            <li><a href="#">Help Center</a></li>
                            <li><a href="#">Documentation</a></li>
                            <li><a href="#">Community</a></li>
                            <li><a href="#">Status Page</a></li>
                            <li><a href="#">Training</a></li>
                            <li><a href="#">Webinars</a></li>
                        </ul>
                    </div>
                </div>
                
                <div class="col-lg-2 col-md-6 mb-4">
                    <div class="footer-links">
                        <h5>Stay Updated</h5>
                        <p style="color: var(--gray-400); font-size: 0.95rem; margin-bottom: 1rem;">Get the latest product updates and business insights.</p>
                        <!-- <div class="newsletter-form">
                            <input type="email" class="newsletter-input" placeholder="Enter your email" required>
                            <button class="newsletter-btn" type="submit">
                                <i class="fas fa-paper-plane"></i>
                            </button>
                        </div> -->
                        <p style="color: var(--gray-500); font-size: 0.85rem; margin-top: 0.75rem;">We respect your privacy. Unsubscribe anytime.</p>
                    </div>
                </div>
            </div>
            
            <div class="footer-bottom">
                <div class="row align-items-center">
                    <div class="col-md-6 text-center text-md-start mb-2 mb-md-0">
                        <p class="mb-0">&copy; 2025 Qubify CRM. All rights reserved. Built for modern businesses.</p>
                    </div>
                    <div class="col-md-6 text-center text-md-end">
                        <a href="#" class="me-3">Privacy Policy</a>
                        <a href="#" class="me-3">Terms of Service</a>
                        <a href="#" class="me-3">Cookie Settings</a>
                        <a href="#">Sitemap</a>
                    </div>
                </div>
            </div>
        </div>
    </footer>

    <!-- Bootstrap 5 JS -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/js/bootstrap.bundle.min.js"></script>
    
    <!-- AOS Animation JS -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/aos/2.3.4/aos.js"></script>


    <script>
         // Testimonials Owl Carousel - Add this to your existing script
            document.addEventListener('DOMContentLoaded', function() {
                // Wait for jQuery and Owl Carousel to be loaded
                if (typeof jQuery !== 'undefined' && jQuery.fn.owlCarousel) {
                    jQuery(document).ready(function($) {
                        $('.testimonials-owl').owlCarousel({
                            loop: true,
                            margin: 0,
                            nav: true,
                            dots: true,
                            autoplay: true,
                            autoplayTimeout: 6000,
                            autoplayHoverPause: true,
                            smartSpeed: 1000,
                            responsive: {
                                0: {
                                    items: 1
                                },
                                768: {
                                    items: 2
                                },
                                1200: {
                                    items: 3
                                }
                            }
                        });
                    });
                } else {
                    console.log('jQuery or Owl Carousel not loaded');
                }
            });
    </script>

    <script>
        // Initialize AOS (Animate On Scroll)
        AOS.init({
            duration: 1000,
            easing: 'ease-out-cubic',
            once: true,
            mirror: false,
            offset: 100
        });

        // Navbar scroll effect
        window.addEventListener('scroll', function() {
            const navbar = document.querySelector('.navbar');
            if (window.scrollY > 50) {
                navbar.classList.add('scrolled');
            } else {
                navbar.classList.remove('scrolled');
            }
        });

        // Off-Canvas Menu Functionality
        const mobileMenuToggle = document.getElementById('mobileMenuToggle');
        const offcanvasMenu = document.getElementById('offcanvasMenu');
        const offcanvasOverlay = document.getElementById('offcanvasOverlay');
        const offcanvasClose = document.getElementById('offcanvasClose');
        const offcanvasNavLinks = document.querySelectorAll('.offcanvas-nav-link');

        // Open off-canvas menu
        function openOffcanvas() {
            offcanvasMenu.classList.add('active');
            offcanvasOverlay.classList.add('active');
            mobileMenuToggle.classList.add('active');
            document.body.style.overflow = 'hidden';
        }

        // Close off-canvas menu
        function closeOffcanvas() {
            offcanvasMenu.classList.remove('active');
            offcanvasOverlay.classList.remove('active');
            mobileMenuToggle.classList.remove('active');
            document.body.style.overflow = '';
        }

        // Event listeners
        mobileMenuToggle.addEventListener('click', function() {
            if (offcanvasMenu.classList.contains('active')) {
                closeOffcanvas();
            } else {
                openOffcanvas();
            }
        });

        offcanvasClose.addEventListener('click', closeOffcanvas);
        offcanvasOverlay.addEventListener('click', closeOffcanvas);

        // Close menu when clicking on navigation links
        offcanvasNavLinks.forEach(link => {
            link.addEventListener('click', function() {
                closeOffcanvas();
                
                // Smooth scroll to target
                const targetId = this.getAttribute('href');
                if (targetId.startsWith('#')) {
                    const targetElement = document.querySelector(targetId);
                    if (targetElement) {
                        setTimeout(() => {
                            const offsetTop = targetElement.offsetTop - 100;
                            window.scrollTo({
                                top: offsetTop,
                                behavior: 'smooth'
                            });
                        }, 300);
                    }
                }
            });
        });

        // Close menu on window resize if screen becomes larger
        window.addEventListener('resize', function() {
            if (window.innerWidth >= 992) {
                closeOffcanvas();
            }
        });

        // Smooth scrolling for all anchor links
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                if (!this.classList.contains('offcanvas-nav-link')) {
                    e.preventDefault();
                    const target = document.querySelector(this.getAttribute('href'));
                    if (target) {
                        const offsetTop = target.offsetTop - 100;
                        window.scrollTo({
                            top: offsetTop,
                            behavior: 'smooth'
                        });
                    }
                }
            });
        });

        // Enhanced button effects
        document.querySelectorAll('.btn, .offcanvas-btn').forEach(button => {
            button.addEventListener('click', function(e) {
                if (this.href && this.href.includes('#')) {
                    return; // Don't animate anchor links
                }
                
                e.preventDefault();
                
                const originalHTML = this.innerHTML;
                const rect = this.getBoundingClientRect();
                
                // Create ripple effect
                const ripple = document.createElement('span');
                ripple.style.cssText = `
                    position: absolute;
                    border-radius: 50%;
                    background: rgba(255, 255, 255, 0.6);
                    transform: scale(0);
                    animation: ripple 0.6s ease-out;
                    left: ${e.clientX - rect.left - 10}px;
                    top: ${e.clientY - rect.top - 10}px;
                    width: 20px;
                    height: 20px;
                `;
                
                this.style.position = 'relative';
                this.style.overflow = 'hidden';
                this.appendChild(ripple);
                
                // Loading state
                this.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Loading...';
                this.disabled = true;
                this.style.transform = 'scale(0.98)';
                
                setTimeout(() => {
                    this.innerHTML = originalHTML;
                    this.disabled = false;
                    this.style.transform = '';
                    ripple.remove();
                }, 2000);
            });
        });

        // Add CSS for ripple animation
        const rippleStyle = document.createElement('style');
        rippleStyle.textContent = `
            @keyframes ripple {
                to {
                    transform: scale(4);
                    opacity: 0;
                }
            }
        `;
        document.head.appendChild(rippleStyle);

        // Keyboard accessibility
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape' && offcanvasMenu.classList.contains('active')) {
                closeOffcanvas();
            }
        });

        // Performance optimization
        let ticking = false;
        function updateNavbar() {
            const navbar = document.querySelector('.navbar');
            if (window.scrollY > 50) {
                navbar.classList.add('scrolled');
            } else {
                navbar.classList.remove('scrolled');
            }
            ticking = false;
        }

        window.addEventListener('scroll', function() {
            if (!ticking) {
                requestAnimationFrame(updateNavbar);
                ticking = true;
            }
        });
    </script>


</body>
</html>