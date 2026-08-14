<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Opportune - HR Home</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Fraunces:opsz,wght@9..144,600;9..144,700&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
    <script src="assets/js/nav.js" defer></script>
</head>
<body>
    <header class="site-header">
        <div class="header-inner">
            <a href="finalhomepage.php" class="logo">
                <span class="logo-mark">O</span>
                Opportune
            </a>
            <button class="nav-toggle" aria-label="Toggle menu" aria-expanded="false">
                <span></span><span></span><span></span>
            </button>
            <nav class="main-nav">
                <ul>
                    <li><a href="finalhomepage.php" class="nav-link is-active">Home</a></li>
                    <li><a href="postinternship.php" class="nav-link">Post internship</a></li>
                    <li><a href="viewrequests.php" class="nav-link">View requests</a></li>
                    <li><a href="veiwpostedinternships.php" class="nav-link">Posted roles</a></li>
                    <li><a href="#contact-section" class="nav-link">Contact</a></li>
                    <li><a href="myaccount.php" class="nav-link">My Account</a></li>
                    <li><a href="logout.php" class="nav-link nav-link-cta">Log out</a></li>
                </ul>
            </nav>
        </div>
    </header>

    <section id="home" class="hero">
        <div class="hero-inner">
            <span class="eyebrow">HR workspace</span>
            <h1>Post roles. Review talent. Hire interns.</h1>
            <p>Share internship openings with students and manage incoming applications from one dashboard.</p>
            <div class="hero-actions">
                <a href="postinternship.php" class="btn">Post an internship</a>
                <a href="viewrequests.php" class="btn btn-secondary">Review requests</a>
            </div>
        </div>
    </section>

    <div class="stats">
        <div class="stat">
            <strong>Post</strong>
            <span>Publish a new internship</span>
        </div>
        <div class="stat">
            <strong>Review</strong>
            <span>Accept or reject applicants</span>
        </div>
        <div class="stat">
            <strong>Track</strong>
            <span>See every role you have posted</span>
        </div>
    </div>

    <main>
        <section id="why-opportune" class="section">
            <div class="container">
                <h2 class="section-title">Why teams use Opportune</h2>
                <p class="section-sub">A simple pipeline from posting a role to hiring an intern.</p>
                <div class="benefits">
                    <div class="benefit-card">
                        <div class="benefit-icon">
                            <svg width="22" height="22" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M3 21V8l9-5 9 5v13"/><path d="M9 21v-8h6v8"/></svg>
                        </div>
                        <h3>Industry-leading partners</h3>
                        <p>We work exclusively with reputable companies that offer meaningful internship experiences, not just busy work.</p>
                    </div>
                    <div class="benefit-card">
                        <div class="benefit-icon teal">
                            <svg width="22" height="22" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M12 20h9"/><path d="M16.5 3.5a2.1 2.1 0 0 1 3 3L7 19l-4 1 1-4Z"/></svg>
                        </div>
                        <h3>Career coaching</h3>
                        <p>Students get guidance on resumes and interviews so you receive stronger applications.</p>
                    </div>
                    <div class="benefit-card">
                        <div class="benefit-icon">
                            <svg width="22" height="22" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><path d="M2 12h20M12 2a15 15 0 0 1 0 20M12 2a15 15 0 0 0 0 20"/></svg>
                        </div>
                        <h3>Diverse opportunities</h3>
                        <p>From tech startups to Fortune 500 companies across all major industries worldwide.</p>
                    </div>
                    <div class="benefit-card">
                        <div class="benefit-icon teal">
                            <svg width="22" height="22" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"/><path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"/></svg>
                        </div>
                        <h3>Academic credit</h3>
                        <p>Many programs qualify for college credit through our university partnerships.</p>
                    </div>
                    <div class="benefit-card">
                        <div class="benefit-icon">
                            <svg width="22" height="22" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87M16 3.13a4 4 0 0 1 0 7.75"/></svg>
                        </div>
                        <h3>Global network</h3>
                        <p>Opportunities available in 20+ countries with relocation assistance when needed.</p>
                    </div>
                    <div class="benefit-card">
                        <div class="benefit-icon teal">
                            <svg width="22" height="22" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M12 20V10"/><path d="M18 20V4"/><path d="M6 20v-4"/></svg>
                        </div>
                        <h3>Proven success</h3>
                        <p>82% of our interns receive full-time offers or strong professional recommendations.</p>
                    </div>
                </div>
            </div>
        </section>
    </main>

    <section id="contact-section" class="section contact-wrap">
        <div class="container contact-grid">
            <div class="contact-info">
                <span class="eyebrow">Contact</span>
                <h2>Get in touch</h2>
                <p>Need help posting a role or reviewing applicants? Reach the Opportune team.</p>
                <div class="info-pill">
                    <span>Email</span>
                    opportune@icloud.com
                </div>
                <div class="info-pill">
                    <span>Phone</span>
                    +20 158 543 4211
                </div>
            </div>
            <form class="card contact-form">
                <input type="text" placeholder="What's your name?" required>
                <input type="text" placeholder="Phone">
                <input type="email" placeholder="Your email address" required>
                <textarea rows="5" placeholder="How can we help you?" required></textarea>
                <button type="submit" class="btn btn-block">Send message</button>
            </form>
        </div>
    </section>

    <footer class="site-footer">
        <div class="footer-grid">
            <div class="footer-brand">
                <a href="finalhomepage.php" class="logo" style="color:#fff">
                    <span class="logo-mark">O</span>
                    Opportune
                </a>
                <p>Helping HR teams hire interns who are ready to contribute.</p>
            </div>
            <div>
                <h3>For HR</h3>
                <ul>
                    <li><a href="postinternship.php">Post internships</a></li>
                    <li><a href="viewrequests.php">View requests</a></li>
                    <li><a href="veiwpostedinternships.php">Posted roles</a></li>
                </ul>
            </div>
            <div>
                <h3>Account</h3>
                <ul>
                    <li><a href="myaccount.php">My account</a></li>
                    <li><a href="logout.php">Log out</a></li>
                </ul>
            </div>
            <div>
                <h3>Support</h3>
                <ul>
                    <li><a href="#contact-section">Contact</a></li>
                    <li><a href="#why-opportune">About Opportune</a></li>
                </ul>
            </div>
        </div>
        <div class="footer-bottom">
            <div>© 2026 Opportune Internships</div>
            <div class="legal-links">
                <a href="#">Privacy Policy</a>
                <a href="#">Terms of Service</a>
            </div>
        </div>
    </footer>
</body>
</html>
