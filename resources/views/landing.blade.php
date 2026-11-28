<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ILA ANJU FOODS - Catering &amp; Lechon Belly Services</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/landing.css') }}">
</head>
<body>

<div class="luxury-hero-viewport">
    <div class="motion-bg-container">
        <div class="motion-bg-asset"></div>
        <div class="luxury-dimming-overlay"></div>
    </div>

    <nav class="luxury-nav-strip" id="globalLuxuryNav">
        <div class="brand-cluster">
            <img src="{{ asset('images/ilaanju.jpg') }}" alt="Ila Anju Foods Logo" class="brand-logo-disc">
            <span class="brand-luxury-title">Ila Anju Foods</span>
        </div>
        <div class="auth-actions-group">
            <a href="{{ route('login') }}" class="luxury-link-item">Login</a>
            <a href="{{ route('register') }}" class="maroon-gold-btn">Register</a>
        </div>
    </nav>

    <div class="hero-typography-core">
        <h1 class="hero-main-title">Premium Catering &amp;<br>Lechon Belly Services</h1>
        <p class="hero-sub-caption">Serving celebrations, parties, and family milestones with traditional flavors across Southern Leyte.</p>
        <a href="{{ route('register') }}" class="luxury-cta-btn">
            <span>Begin Your Order</span>
            <svg viewBox="0 0 448 512" aria-hidden="true"><path d="M438.6 278.6c12.5-12.5 12.5-32.8 0-45.3l-160-160c-12.5-12.5-32.8-12.5-45.3 0s-12.5 32.8 0 45.3L338.8 224 32 224c-17.7 0-32 14.3-32 32s14.3 32 32 32l306.7 0L233.4 393.4c-12.5 12.5-12.5 32.8 0 45.3s32.8 12.5 45.3 0l160-160z"/></svg>
        </a>
    </div>
</div>

<section class="landing-section">
    <span class="section-mini-tag">Our Best Sellers</span>
    <h2 class="section-headline-title">Explore Popular Food Trays</h2>

    <div class="menu-showcase-grid">
        <article class="showcase-card">
            <div class="showcase-media">
                <img src="{{ asset('images/lechonbelly.jpg') }}" alt="Crispy Lechon Belly">
            </div>
            <div class="showcase-body">
                <h4>Crispy Lechon Belly</h4>
                <p>Slow-roasted juicy pork infused with aromatic local herbs under crispy, golden skin.</p>
                <div class="showcase-footer">
                    <span class="showcase-badge">Premium Feast</span>
                    <a href="{{ route('register') }}" class="maroon-gold-btn showcase-btn">Order Now</a>
                </div>
            </div>
        </article>

        <article class="showcase-card">
            <div class="showcase-media">
                <img src="{{ asset('images/pancitbilao.webp') }}" alt="Special Pancit Bilao">
            </div>
            <div class="showcase-body">
                <h4>Special Pancit Bilao</h4>
                <p>Traditional stir-fried noodles loaded with fresh vegetables, savory meats, and seafood.</p>
                <div class="showcase-footer">
                    <span class="showcase-badge">Crowd Favorite</span>
                    <a href="{{ route('register') }}" class="maroon-gold-btn showcase-btn">Order Now</a>
                </div>
            </div>
        </article>

        <article class="showcase-card">
            <div class="showcase-media">
                <img src="{{ asset('images/bilao.png') }}" alt="Premium Bilao">
            </div>
            <div class="showcase-body">
                <h4>Premium Bilao</h4>
                <p>Signature party bilao tray loaded with Filipino classics ready to serve at any gathering.</p>
                <div class="showcase-footer">
                    <span class="showcase-badge">Curated Menu</span>
                    <a href="{{ route('register') }}" class="maroon-gold-btn showcase-btn">Order Now</a>
                </div>
            </div>
        </article>
    </div>
</section>

<section class="landing-section landing-section-alt">
    <span class="section-mini-tag">Seamless Logistics</span>
    <h2 class="section-headline-title">How to Get Your Feast</h2>

    <div class="steps-row">
        <div class="step-card">
            <div class="step-badge">1</div>
            <h4>Choose Your Dishes</h4>
            <p>Explore our catering menu and build your personalized food basket online.</p>
        </div>

        <div class="step-card">
            <div class="step-badge">2</div>
            <h4>Secure Your Booking</h4>
            <p>Upload your GCash receipt to lock in your event date inside our kitchen queue.</p>
        </div>

        <div class="step-card">
            <div class="step-badge">3</div>
            <h4>Enjoy Your Feast</h4>
            <p>Follow order progress live from kitchen prep through verified rider delivery.</p>
        </div>
    </div>
</section>

<section class="landing-section">
    <span class="section-mini-tag">Crafted with Care</span>
    <h2 class="section-headline-title">Why Choose Ila Anju Foods</h2>

    <div class="pillars-flex-matrix">
        <div class="luxury-card-pillar">
            <div class="pillar-avatar-badge" aria-hidden="true">
                <svg style="width: 22px; height: 22px; fill: currentColor;" viewBox="0 0 448 512"><path d="M416 0C433.7 0 448 14.3 448 32v128c0 17.7-14.3 32-32 32H32c-17.7 0-32-14.3-32-32V32C0 14.3 14.3 0 32 0H416zM64 64c-17.7 0-32 14.3-32 32s14.3 32 32 32H384c17.7 0 32-14.3 32-32s-14.3-32-32-32H64zM0 256c0-17.7 14.3-32 32-32H416c17.7 0 32 14.3 32 32v192c0 17.7-14.3 32-32 32H32c-17.7 0-32-14.3-32-32V256z"/></svg>
            </div>
            <h4 class="pillar-card-title">Catering Quality</h4>
            <p class="pillar-card-desc">Fresh ingredients, family recipe traditions, and presentation ready for your guests.</p>
        </div>

        <div class="luxury-card-pillar">
            <div class="pillar-avatar-badge" aria-hidden="true">
                <svg style="width: 22px; height: 22px; fill: currentColor;" viewBox="0 0 448 512"><path d="M12.5 182.5c9.4-9.4 24.6-9.4 33.9 0L192 328.1l145.6-145.6c9.4-9.4 24.6-9.4 33.9 0s9.4 24.6 0 33.9l-162.6 162.6c-9.4 9.4-24.6 9.4-33.9 0L12.5 216.4c-9.4-9.4-9.4-24.6 0-33.9z"/></svg>
            </div>
            <h4 class="pillar-card-title">Crispy Lechon Belly</h4>
            <p class="pillar-card-desc">Golden-brown crispy skin layered over herb-seasoned pork belly roasted fresh.</p>
        </div>

        <div class="luxury-card-pillar">
            <div class="pillar-avatar-badge" aria-hidden="true">
                <svg style="width: 22px; height: 22px; fill: currentColor;" viewBox="0 0 512 512"><path d="M336 0c-26.5 0-48 21.5-48 48v416c0 26.5 21.5 48 48 48h128c26.5 0 48-21.5 48-48V48c0-26.5-21.5-48-48-48H336zM16 128c-8.8 0-16 7.2-16 16s7.2 16 16 16H160c8.8 0 16-7.2 16-16s-7.2-16-16-16H16z"/></svg>
            </div>
            <h4 class="pillar-card-title">Reliable Event Delivery</h4>
            <p class="pillar-card-desc">Coordinated local Southern Leyte routes so your trays arrive hot and on schedule.</p>
        </div>
    </div>
</section>

<footer class="landing-footer">
    <div class="landing-footer-grid">
        <div class="landing-footer-col">
            <h4 style="color: #800000;">Ila Anju Foods</h4>
            <p>Serving gourmet food trays and crispy roasted lechon belly across Southern Leyte.</p>
            <div class="social-row">
                <a href="https://www.facebook.com/ilaanjufoods" target="_blank" rel="noopener" aria-label="Ila Anju Foods Facebook Page" class="social-circle">
                    <svg style="width: 18px; height: 18px; fill: currentColor;" viewBox="0 0 24 24" aria-hidden="true"><path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/></svg>
                </a>
                <a href="mailto:ilaanju0703@gmail.com" aria-label="Email Ila Anju Foods" class="social-circle">
                    <svg style="width: 17px; height: 17px; fill: currentColor;" viewBox="0 0 512 512" aria-hidden="true"><path d="M48 64C21.5 64 0 85.5 0 112c0 15.1 7.1 29.3 19.2 38.4L236.8 313.6c11.4 8.5 27 8.5 38.4 0L492.8 150.4c12.1-9.1 19.2-23.3 19.2-38.4c0-26.5-21.5-48-48-48H48zM0 176V384c0 35.3 28.7 64 64 64H448c35.3 0 64-28.7 64-64V176L294.4 339.2c-22.8 17.1-54 17.1-76.8 0L0 176z"/></svg>
                </a>
            </div>
        </div>

        <div class="landing-footer-col">
            <h4>Quick Links</h4>
            <a href="{{ route('login') }}">Customer Login</a>
            <a href="{{ route('register') }}">Create Account</a>
            <a href="#globalLuxuryNav">Back to Top</a>
        </div>

        <div class="landing-footer-col">
            <h4>Cooking Hours</h4>
            <p><strong>Monday - Saturday:</strong><br>8:00 AM - 5:00 PM</p>
            <p><strong>Sunday Reservations:</strong><br>Advance bookings only</p>
        </div>

        <div class="landing-footer-col">
            <h4>Get In Touch</h4>
            <p>Phone: <strong>{{ config('ilaanju.default_contact_number') }}</strong></p>
            <p>Hub: Sogod, Southern Leyte</p>
        </div>
    </div>

    <div class="landing-footer-bottom">
        <p>&copy; {{ date('Y') }} Ila Anju Foods. All rights reserved.</p>
        <p class="origin-badge">Proudly Leyteno</p>
    </div>
</footer>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const navbar = document.getElementById('globalLuxuryNav');
        window.addEventListener('scroll', function () {
            if (navbar) {
                navbar.classList.toggle('scrolled', window.scrollY > 40);
            }
        });
    });
</script>
</body>
</html>
