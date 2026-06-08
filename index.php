<?php
// ============================================================
// index.php - Home / Landing Page
// ============================================================
require_once 'includes/config.php';

$pageTitle = 'Home';

// Redirect if already logged in
if (isLoggedIn()) {
    redirect(SITE_URL . '/dashboard.php');
}

include 'includes/header.php';
?>

<!-- NAVBAR -->
<nav class="navbar" id="mainNavbar">
    <div class="navbar-inner">
        <a href="<?php echo SITE_URL; ?>/index.php" class="navbar-logo">
            <span class="logo-icon"><i class="fas fa-graduation-cap"></i></span>
            Acad<span class="accent">Guide</span>
        </a>
        <ul class="navbar-nav" id="navMenu">
            <li><a href="#home" class="active">Home</a></li>
            <li><a href="#features">Features</a></li>
            <li><a href="#about">About</a></li>
            <li><a href="#contact">Contact</a></li>
        </ul>
        <div class="navbar-actions">
            <a href="<?php echo SITE_URL; ?>/login.php" class="btn btn-outline">Login</a>
            <a href="<?php echo SITE_URL; ?>/signup.php" class="btn btn-primary">Get Started</a>
        </div>
        <button class="nav-hamburger" id="hamburger"><i class="fas fa-bars"></i></button>
    </div>
</nav>

<!-- HERO SECTION -->
<section class="hero" id="home">
    <div class="hero-bg"></div>
    <div class="hero-bg-grid"></div>
    <div class="hero-orb hero-orb-1"></div>
    <div class="hero-orb hero-orb-2"></div>

    <div class="container">
        <div class="hero-content">
            <div class="hero-text">
                <div class="hero-badge">
                    <i class="fas fa-star"></i>
                    Pakistan's #1 Academic Guidance Platform
                </div>
                <h1 class="hero-title">
                    Discover Your<br>
                    <span class="highlight">Ideal Career</span><br>
                    Path Today
                </h1>
                <p class="hero-desc">
                    AcadGuide uses intelligent recommendation algorithms to match your subjects, interests, and academic background to the perfect university program — helping students in Pakistan make confident decisions.
                </p>
                <div class="hero-actions">
                    <a href="<?php echo SITE_URL; ?>/signup.php" class="btn btn-primary btn-lg">
                        <i class="fas fa-rocket"></i> Start Your Journey
                    </a>
                    <a href="#features" class="btn btn-outline btn-lg">
                        <i class="fas fa-play-circle"></i> Learn More
                    </a>
                </div>
                <div class="hero-stats">
                    <div class="stat-item">
                        <div class="stat-num">5,000<span class="accent">+</span></div>
                        <div class="stat-label">Students Guided</div>
                    </div>
                    <div class="stat-item">
                        <div class="stat-num">50<span class="accent">+</span></div>
                        <div class="stat-label">Career Paths</div>
                    </div>
                    <div class="stat-item">
                        <div class="stat-num">98<span class="accent">%</span></div>
                        <div class="stat-label">Satisfaction Rate</div>
                    </div>
                </div>
            </div>

            <div class="hero-visual">
                <div class="hero-card-stack">
                    <div class="hero-card">
                        <div class="hero-card-icon red"><i class="fas fa-brain"></i></div>
                        <h4>Smart Recommendations</h4>
                        <p>AI-powered matching for your profile</p>
                    </div>
                    <div class="hero-card">
                        <div class="hero-card-icon blue"><i class="fas fa-map-signs"></i></div>
                        <h4>Career Roadmap</h4>
                        <p>Step-by-step path to your dream career</p>
                    </div>
                    <div class="hero-card">
                        <div class="hero-card-icon gold"><i class="fas fa-university"></i></div>
                        <h4>University Matching</h4>
                        <p>Top universities for your chosen field</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- FEATURES SECTION -->
<section class="section" id="features">
    <div class="container">
        <div class="section-header">
            <span class="section-tag">What We Offer</span>
            <h2 class="section-title">Everything You Need to<br>Make the Right Choice</h2>
            <p class="section-sub">From subject analysis to career mapping, AcadGuide gives you the tools and insights to confidently choose your academic path.</p>
        </div>
        <div class="features-grid">
            <div class="feature-card">
                <div class="feature-icon"><i class="fas fa-brain"></i></div>
                <h3>Smart Recommendation Engine</h3>
                <p>Our algorithm analyses your favorite subjects, area of interest, and matric background to recommend the most compatible degree programs.</p>
            </div>
            <div class="feature-card">
                <div class="feature-icon"><i class="fas fa-chart-bar"></i></div>
                <h3>Compatibility Scoring</h3>
                <p>Get a detailed compatibility score showing exactly how well each recommended field matches your academic profile and interests.</p>
            </div>
            <div class="feature-card">
                <div class="feature-icon"><i class="fas fa-road"></i></div>
                <h3>Career Roadmap</h3>
                <p>Visualize your complete academic and professional journey — from Matric to senior positions — in a clear, step-by-step timeline.</p>
            </div>
            <div class="feature-card">
                <div class="feature-icon"><i class="fas fa-university"></i></div>
                <h3>University Suggestions</h3>
                <p>Discover top universities in Pakistan offering your recommended programs, complete with location and available courses.</p>
            </div>
            <div class="feature-card">
                <div class="feature-icon"><i class="fas fa-user-graduate"></i></div>
                <h3>Personalized Dashboard</h3>
                <p>Your own personal dashboard where you can fill the guidance form, view recommendations, and track your academic planning progress.</p>
            </div>
            <div class="feature-card">
                <div class="feature-icon"><i class="fas fa-shield-alt"></i></div>
                <h3>Secure & Private</h3>
                <p>Your data is encrypted and securely stored. Your academic profile and guidance results are visible only to you.</p>
            </div>
        </div>
    </div>
</section>

<!-- ABOUT SECTION -->
<section class="section about-section" id="about">
    <div class="container">
        <div class="about-content">
            <div class="about-visual">
                <div class="about-main-card">
                    <h3><i class="fas fa-list-check" style="color:var(--accent);margin-right:10px;"></i>How It Works</h3>
                    <div class="step-list">
                        <div class="step-item">
                            <div class="step-num">01</div>
                            <span>Create your free student account</span>
                        </div>
                        <div class="step-item">
                            <div class="step-num">02</div>
                            <span>Fill in your academic guidance form</span>
                        </div>
                        <div class="step-item">
                            <div class="step-num">03</div>
                            <span>Get your compatibility score instantly</span>
                        </div>
                        <div class="step-item">
                            <div class="step-num">04</div>
                            <span>View recommended degree programs</span>
                        </div>
                        <div class="step-item">
                            <div class="step-num">05</div>
                            <span>Explore your career roadmap</span>
                        </div>
                        <div class="step-item">
                            <div class="step-num">06</div>
                            <span>Find matching universities near you</span>
                        </div>
                    </div>
                </div>
            </div>

            <div class="about-text">
                <div class="section-header">
                    <span class="section-tag">About AcadGuide</span>
                    <h2 class="section-title">Empowering Pakistani Students with Data-Driven Guidance</h2>
                    <p class="section-sub">We understand how difficult it is to choose the right academic field after Matric or Intermediate. AcadGuide was built to eliminate that confusion.</p>
                </div>
                <ul class="about-list">
                    <li><i class="fas fa-check-circle"></i> Analyzes subjects, interests, and matric background together</li>
                    <li><i class="fas fa-check-circle"></i> Covers all major academic fields in Pakistan</li>
                    <li><i class="fas fa-check-circle"></i> Provides honest compatibility scores with explanations</li>
                    <li><i class="fas fa-check-circle"></i> Shows realistic career roadmaps with timelines</li>
                    <li><i class="fas fa-check-circle"></i> Lists universities with programs tailored to your field</li>
                    <li><i class="fas fa-check-circle"></i> Completely free for all Pakistani students</li>
                </ul>
                <a href="<?php echo SITE_URL; ?>/signup.php" class="btn btn-primary">
                    <i class="fas fa-user-plus"></i> Create Free Account
                </a>
            </div>
        </div>
    </div>
</section>

<!-- CONTACT SECTION -->
<section class="section" id="contact">
    <div class="container">
        <div class="section-header">
            <span class="section-tag">Get in Touch</span>
            <h2 class="section-title">Have Questions? We're Here to Help</h2>
            <p class="section-sub">Reach out to our academic guidance team. We respond within 24 hours.</p>
        </div>
        <div class="contact-grid">
            <div class="contact-info">
                <div class="contact-info-card">
                    <div class="contact-icon"><i class="fas fa-map-marker-alt"></i></div>
                    <div class="contact-detail">
                        <h4>Our Location</h4>
                        <p>Karachi, Sindh, Pakistan</p>
                    </div>
                </div>
                <div class="contact-info-card">
                    <div class="contact-icon"><i class="fas fa-envelope"></i></div>
                    <div class="contact-detail">
                        <h4>Email Us</h4>
                        <p>info@acadguide.pk</p>
                    </div>
                </div>
                <div class="contact-info-card">
                    <div class="contact-icon"><i class="fas fa-phone"></i></div>
                    <div class="contact-detail">
                        <h4>Call Us</h4>
                        <p>+92 300 1234567</p>
                    </div>
                </div>
                <div class="contact-info-card">
                    <div class="contact-icon"><i class="fas fa-clock"></i></div>
                    <div class="contact-detail">
                        <h4>Working Hours</h4>
                        <p>Monday to Saturday: 9AM – 6PM</p>
                    </div>
                </div>
            </div>

            <div class="contact-form-wrap">
                <h3 style="color:var(--text-white);font-size:1.25rem;font-weight:700;margin-bottom:24px;">Send Us a Message</h3>
                <form id="contactForm" onsubmit="return handleContact(event);">
                    <div class="form-row">
                        <div class="form-group">
                            <label>Your Name</label>
                            <div class="input-icon-wrap">
                                <i class="fas fa-user"></i>
                                <input type="text" class="form-control" placeholder="Full Name" required>
                            </div>
                        </div>
                        <div class="form-group">
                            <label>Email Address</label>
                            <div class="input-icon-wrap">
                                <i class="fas fa-envelope"></i>
                                <input type="email" class="form-control" placeholder="you@email.com" required>
                            </div>
                        </div>
                    </div>
                    <div class="form-group">
                        <label>Subject</label>
                        <div class="input-icon-wrap">
                            <i class="fas fa-tag"></i>
                            <input type="text" class="form-control" placeholder="How can we help?">
                        </div>
                    </div>
                    <div class="form-group">
                        <label>Message</label>
                        <textarea class="form-control" placeholder="Write your message here..." required></textarea>
                    </div>
                    <button type="submit" class="btn btn-primary btn-block">
                        <i class="fas fa-paper-plane"></i> Send Message
                    </button>
                </form>
            </div>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>

<script>
function handleContact(e) {
    e.preventDefault();
    var btn = e.target.querySelector('button[type="submit"]');
    btn.innerHTML = '<i class="fas fa-check"></i> Message Sent!';
    btn.disabled = true;
    btn.style.background = 'linear-gradient(135deg,#2ecc71,#27ae60)';
    setTimeout(function() {
        btn.innerHTML = '<i class="fas fa-paper-plane"></i> Send Message';
        btn.disabled = false;
        btn.style.background = '';
        e.target.reset();
    }, 3000);
    return false;
}
</script>