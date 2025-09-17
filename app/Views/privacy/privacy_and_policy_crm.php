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
	<link rel="stylesheet"
		href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.theme.default.min.css">
	<script src="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/owl.carousel.min.js"></script>
	<link rel="stylesheet" href="<?php echo base_url('assets/css/style.css'); ?>">

	<style>
		:root {
			--primary: #1976d2;
			--accent: #1de9b6;
			--bg: #f4f8fb;
			--glass: rgba(255, 255, 255, 0.92);
			--glass-dark: rgba(26, 34, 43, 0.93);
			--card-radius: 22px;
			--card-shadow: 0 8px 32px 0 rgba(25, 118, 210, 0.10), 0 2px 8px #1de9b62a;
			--border: #e0eafc99;
		}

		<blade media|%20(prefers-color-scheme%3A%20dark)%20%7B%0D> :root {
			--bg: linear-gradient(135deg, #162237 70%, #232b3c 100%);
			--glass: var(--glass-dark);
			--card-shadow: 0 8px 32px 0 #1117, 0 2px 8px #1de9b625;
			--border: #343c4c;
		}}

		body {
			color-scheme: dark;
		}
		.privacy-box {padding: 110px 0 80px; position: relative;}

		body {
			min-height: 100vh;
			margin: 0;
			background: #fff;
			color: #17223a;
			transition: background 0.4s;
			padding: 0;
		}

		.card {
			background: var(--glass);
			border-radius: var(--card-radius);
			box-shadow: var(--card-shadow);
			border: 1.2px solid var(--border);
			padding: 44px 38px 32px 38px;
			position: relative;
			overflow: hidden;
			z-index: 1;
			animation: fadeInUp 1.2s cubic-bezier(.27, 1.04, .58, 1);
			backdrop-filter: blur(14px);
		}

		<blade media|%20(max-width%3A%20600px)%20%7B%0D>.card {
			padding: 20vw 5vw 9vw 5vw;
			margin: 14px 0;
		}
		}

		<blade keyframes|%20fadeInUp%20%7B%0D>from {
			opacity: 0;
			transform: translateY(38px);
		}

		to {
			opacity: 1;
			transform: none;
		}
		}

		.header {
			display: flex;
			align-items: center;
			gap: 16px;
			margin-bottom: 32px;
		}

		.logo-img {
			width: 58px;
			height: 58px;
			border-radius: 16px;
			object-fit: contain;
			background: #fff;
			box-shadow: 0 2px 18px #1976d240;
			border: 1px solid #e0eafc55;
			animation: logoAnim 1.4s cubic-bezier(.24, 1.12, .49, 1);
		}

		<blade keyframes|%20logoAnim%20%7B%0D>0% {
			transform: scale(0.92) rotate(-10deg);
		}

		70% {
			transform: scale(1.05) rotate(3deg);
		}

		100% {
			transform: none;
		}
		}

		.titles {
			display: flex;
			flex-direction: column;
		}

		.app-title {
			font-size: 2.1rem;
			font-weight: 700;
			color: var(--primary);
			margin: 0 0 3px 0;
			letter-spacing: -1.2px;
			line-height: 1.2;
			text-shadow: 0 2px 8px #1976d222;
		}

		.company-name {
			font-size: 1.08rem;
			color: #338893;
			font-weight: 500;
			letter-spacing: 0.01em;
		}

		h1 {
			font-size: 1.6rem;
			margin: 20px 0 18px 0;
			background: linear-gradient(90deg, #1976d2 30%, #1de9b6 100%);
			background-clip: text;
			-webkit-background-clip: text;
			color: transparent;
			-webkit-text-fill-color: transparent;
			font-weight: 800;
			letter-spacing: -1.3px;
			text-shadow: 0 1.5px 4px #1976d226;
		}

		h2 {
			font-size: 1.18rem;
			margin: 29px 0 11px 0;
			color: var(--primary);
			font-weight: 600;
			letter-spacing: -0.1px;
			border-left: 4px solid var(--accent);
			padding-left: 13px;
			background: linear-gradient(90deg, #1976d2 50%, #1de9b6 100%);
			background-clip: text;
			-webkit-background-clip: text;
			color: transparent;
			-webkit-text-fill-color: transparent;
		}

		p,
		ul,
		li {
			font-size: 1.08rem;
			line-height: 1.66;
			color: #1c2331;
			margin: 0 0 13px 0;
		}

		<blade media|%20(prefers-color-scheme%3A%20dark)%20%7B%0D>p,
		ul,
		li {
			color: #e7eaee;
		}

		.company-name {
			color: #63c5cc;
		}
		}

		ul {
			padding-left: 26px;
			margin: 0 0 10px 0;
		}

		.glass-hr {
			border: none;
			border-top: 1px solid #e0eafc70;
			margin: 24px 0 28px 0;
		}

		.contact-box {
			background: #e8f5fecc;
			border-left: 5px solid var(--primary);
			border-radius: 13px;
			padding: 16px 22px 10px 24px;
			margin: 28px 0 0 0;
			box-shadow: 0 2px 18px #1de9b62a;
			font-size: 1.04rem;
		}

		<blade media|%20(prefers-color-scheme%3A%20dark)%20%7B%0D>.contact-box {
			background: #1b2a3661;
			border-left: 5px solid #1de9b6;
			color: #e0f6ff;
		}
		}

		.contact-box strong {
			color: var(--primary);
			font-weight: 700;
		}

		.address {
			color: #466;
			margin-bottom: 5px;
			line-height: 1.55;
		}

		<blade media|%20(prefers-color-scheme%3A%20dark)%20%7B%0D>.address {
			color: #b7ffd9;
		}
		}

		.contact-email {
			color: var(--primary);
			text-decoration: underline;
			font-weight: 600;
			font-size: 1.09rem;
			transition: color .18s;
			word-break: break-all;
		}

		.contact-email:hover {
			color: #0f999b;
		}

		.last-updated {
			margin-top: 34px;
			font-size: 0.98rem;
			color: #666c;
			text-align: center;
			letter-spacing: 0.02em;
			padding-bottom: 6px;
		}

		<blade media|%20(prefers-color-scheme%3A%20dark)%20%7B%0D>.last-updated {
			color: #98c8e6a0;
		}
		}

		/* animated accent shapes */
		.accent-float {
			position: absolute;
			z-index: 0;
			pointer-events: none;
			opacity: 0.18;
			filter: blur(1.3px);
			animation: floatAccent 6.4s cubic-bezier(.13, .93, .85, .98) infinite alternate;
		}

		.accent-float1 {
			top: -48px;
			left: -56px;
			width: 118px;
			height: 118px;
			background: radial-gradient(circle at 30% 35%, #1976d2c8 70%, transparent 100%);
			border-radius: 50%;
			animation-delay: 0s;
		}

		.accent-float2 {
			right: -46px;
			bottom: -32px;
			width: 90px;
			height: 90px;
			background: radial-gradient(circle at 70% 80%, #1de9b6b3 100%, transparent 100%);
			border-radius: 50%;
			opacity: 0.15;
			animation-delay: 2.3s;
		}

		<blade keyframes|%20floatAccent%20%7B%0D>from {
			transform: translateY(0) scale(1);
		}

		to {
			transform: translateY(-20px) scale(1.12);
		}
		}

		::-webkit-scrollbar {
			width: 8px;
			background: #e8f5fe44;
		}

		::-webkit-scrollbar-thumb {
			background: #1976d230;
			border-radius: 8px;
		}
	</style>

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


	<section class="privacy-box">
		<div class="container">
			<div class="row">

				<div class="card">
					<h1>Privacy Policy</h1>
					<p>
						<strong>Qubify CRM</strong> (“the App”, “we”, “our”, or “us”) is provided by <strong>Qubify
							Technologies Private Limited</strong>.
						We value your privacy and are committed to protecting your personal data. This Privacy Policy
						describes how we collect, use, disclose, and safeguard your information when you use our mobile
						application.
					</p>
					<hr class="glass-hr">
					<h2>1. Information We Collect</h2>
					<ul>
						<li><strong>Personal Information:</strong> such as your name, email address, phone number,
							company details, and other CRM-related data you provide.</li>
						<li><strong>Usage Data:</strong> details about how you use the App, including activity logs,
							device information, and IP address.</li>
						<li><strong>Location Data:</strong> if you grant permission, we may access your device’s
							location to enhance your CRM experience.</li>
					</ul>
					<h2>2. How We Use Your Information</h2>
					<ul>
						<li>To provide and maintain the App’s features and services.</li>
						<li>To improve user experience and customer support.</li>
						<li>To send important notifications, updates, and service information.</li>
						<li>To comply with legal and regulatory requirements.</li>
					</ul>
					<h2>3. Data Sharing &amp; Security</h2>
					<ul>
						<li>We <b>do not sell or rent</b> your personal information to third parties.</li>
						<li>Your information is shared only as necessary with trusted partners or service providers for
							app functionality.</li>
						<li>We use modern security measures to protect your data against unauthorized access.</li>
					</ul>
					<h2>4. User Rights</h2>
					<ul>
						<li>You can review, update, or delete your account information at any time.</li>
						<li>You may contact us to access or correct your data, or to request account deletion.</li>
					</ul>
					<h2>5. Children’s Privacy</h2>
					<p>
						Our app is intended for business users and is not directed at children under 16. We do not
						knowingly collect information from children.
					</p>
					<h2>6. Policy Updates</h2>
					<p>
						We may update this Privacy Policy from time to time. We will notify you of any material changes
						by updating the policy in the app and on our website.
					</p>
					<h2>7. Contact Us</h2>
					<div class="contact-box">
						<div class="address">
							<strong>Qubify Technologies Private Limited</strong><br>
							Office Space No. 242, 2nd Floor, Tricity Plaza,<br>
							Peermuchalla, Zirakpur, Tehsil Derabassi,<br>
							Distt S.a.s. Nagar, Zirakpur, Mohali, Rajpura,<br>
							Punjab, India, 140603.
						</div>
						<div>
							Email: <a class="contact-email"
								href="mailto:contact@qubifytech.com">contact@qubifytech.com</a>
						</div>
					</div>
					<div class="last-updated">
						Last updated: <span id="date">26 June 2025</span>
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
					<p class="footer-description">All-in-one business platform that combines CRM, project management,
						invoicing, HR, and support into one powerful solution. Built for teams that demand efficiency
						and growth.</p>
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
						<p style="color: var(--gray-400); font-size: 0.95rem; margin-bottom: 1rem;">Get the latest
							product updates and business insights.</p>
						<!-- <div class="newsletter-form">
                            <input type="email" class="newsletter-input" placeholder="Enter your email" required>
                            <button class="newsletter-btn" type="submit">
                                <i class="fas fa-paper-plane"></i>
                            </button>
                        </div> -->
						<p style="color: var(--gray-500); font-size: 0.85rem; margin-top: 0.75rem;">We respect your
							privacy. Unsubscribe anytime.</p>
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

	<script>
		// Set today's date
		document.getElementById('date').textContent = new Date().toLocaleDateString('en-IN', {
			year: 'numeric',
			month: 'long',
			day: 'numeric'
		});
	</script>
</body>

</html>