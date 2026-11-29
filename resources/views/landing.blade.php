<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ila Anju Foods - Catering &amp; Lechon Belly in Southern Leyte</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/tokens.css') }}">
    <link rel="stylesheet" href="{{ asset('css/landing.css') }}">
</head>
<body id="top">
<a href="#main-content" class="skip-link">Skip to main content</a>

<header class="site-header" id="siteHeader">
    <div class="site-header-inner">
        <a href="#top" class="brand-cluster">
            <img src="{{ asset('images/ilaanju.jpg') }}" alt="Ila Anju Foods logo" width="46" height="46" class="brand-logo-disc">
            <span class="brand-text-group">
                <span class="brand-title">Ila Anju Foods</span>
                <span class="brand-subtitle">Sogod, Southern Leyte</span>
            </span>
        </a>

        <button
            type="button"
            class="mobile-menu-toggle"
            id="landingMenuToggle"
            aria-expanded="false"
            aria-controls="landingPrimaryNav"
        >
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true">
                <line x1="3" y1="6" x2="21" y2="6"></line>
                <line x1="3" y1="12" x2="21" y2="12"></line>
                <line x1="3" y1="18" x2="21" y2="18"></line>
            </svg>
            <span>Menu</span>
        </button>

        <nav class="site-nav" id="landingPrimaryNav" aria-label="Primary">
            <a href="#signature-trays" class="nav-text-link">Menu Trays</a>
            <a href="#booking-flow" class="nav-text-link">How Ordering Works</a>
            <a href="#visit-us" class="nav-text-link">Kitchen &amp; Hours</a>

            <div class="nav-auth-group">
                @auth
                    <a href="{{ auth()->user()->homePath() }}" class="btn-primary-brand">Go to My Portal</a>
                @else
                    <a href="{{ route('login') }}" class="btn-secondary-outline">Sign In</a>
                    <a href="{{ route('register') }}" class="btn-primary-brand">Create Account</a>
                @endauth
            </div>
        </nav>
    </div>
</header>

<main id="main-content" tabindex="-1">
    <section class="hero-band">
        <div class="hero-grid">
            <div class="hero-copy">
                <p class="hero-kicker">Sogod Kitchen &amp; Catering Reservations</p>
                <h1 class="hero-title">Freshly Roasted Lechon Belly &amp; Party Food Trays</h1>
                <p class="hero-lead">
                    Reserve slow-roasted lechon belly, pancit bilao, and family party trays cooked fresh to schedule in Brgy. Zone V, Sogod for store pickup or local delivery across Southern Leyte.
                </p>

                <div class="hero-actions">
                    <a href="{{ auth()->check() ? auth()->user()->homePath() : route('register') }}" class="btn-hero-primary">
                        Order Food Trays
                    </a>
                    <a href="{{ route('login') }}" class="btn-hero-secondary">
                        Customer Sign In
                    </a>
                </div>

                <dl class="hero-facts">
                    <div class="hero-fact-item">
                        <dt>Pickup Location</dt>
                        <dd>Brgy. Zone V, Sogod</dd>
                    </div>
                    <div class="hero-fact-item">
                        <dt>Booking Policy</dt>
                        <dd>Live Kitchen Slots &amp; GCash Reservation</dd>
                    </div>
                    <div class="hero-fact-item">
                        <dt>Delivery Fee</dt>
                        <dd>Paid Cash to Local Rider</dd>
                    </div>
                </dl>
            </div>

            <div class="hero-media">
                <figure class="hero-frame">
                    <img
                        src="{{ asset('images/lechon.webp') }}"
                        alt="Crispy golden roasted lechon belly prepared by Ila Anju Foods"
                        width="960"
                        height="720"
                        fetchpriority="high"
                        class="hero-feature-img"
                    >
                    <figcaption class="hero-caption">
                        Cooked per scheduled slot so trays leave our kitchen hot for your gathering.
                    </figcaption>
                </figure>
            </div>
        </div>
    </section>

    <section class="trays-band" id="signature-trays" aria-labelledby="traysHeading">
        <div class="section-container">
            <div class="section-header-split">
                <div>
                    <p class="section-kicker">House Specialties</p>
                    <h2 class="section-title" id="traysHeading">Popular Catering Trays</h2>
                </div>
                <p class="section-lead">
                    View full serving sizes and live item availability once signed in to the customer menu.
                </p>
            </div>

            <div class="trays-showcase">
                <article class="tray-card tray-card-featured">
                    <div class="tray-media">
                        <img
                            src="{{ asset('images/lechonbelly.jpg') }}"
                            alt="Slow-roasted Crispy Lechon Belly with golden crackling skin"
                            width="800"
                            height="600"
                            loading="lazy"
                        >
                    </div>
                    <div class="tray-body">
                        <span class="tray-tag">Signature Roast</span>
                        <h3>Crispy Lechon Belly</h3>
                        <p>
                            Slow-roasted pork belly seasoned with aromatic herbs and lemongrass until tender inside with crisp, golden crackling skin.
                        </p>
                        <div class="tray-footer">
                            <span class="tray-meta">Centerpiece feast roast</span>
                            <a href="{{ auth()->check() ? auth()->user()->homePath() : route('register') }}" class="btn-secondary-brand">
                                Reserve This Tray
                            </a>
                        </div>
                    </div>
                </article>

                <div class="trays-secondary-stack">
                    <article class="tray-card tray-card-compact">
                        <div class="tray-media">
                            <img
                                src="{{ asset('images/pancitbilao.webp') }}"
                                alt="Special Pancit Bilao tray garnished for gatherings"
                                width="640"
                                height="480"
                                loading="lazy"
                            >
                        </div>
                        <div class="tray-body">
                            <span class="tray-tag">Noodle Bilao</span>
                            <h3>Special Pancit Bilao</h3>
                            <p>Stir-fried party noodles loaded with crisp vegetables, savory meats, and classic toppings.</p>
                            <div class="tray-footer">
                                <a href="{{ auth()->check() ? auth()->user()->homePath() : route('register') }}" class="btn-link-brand">
                                    Order Special Pancit
                                </a>
                            </div>
                        </div>
                    </article>

                    <article class="tray-card tray-card-compact">
                        <div class="tray-media">
                            <img
                                src="{{ asset('images/bilao.png') }}"
                                alt="Assorted Signature Party Bilao catering platter"
                                width="640"
                                height="480"
                                loading="lazy"
                            >
                        </div>
                        <div class="tray-body">
                            <span class="tray-tag">Group Platter</span>
                            <h3>Signature Party Bilao</h3>
                            <p>Ready-to-serve Filipino feast combinations portioned for birthdays, reunions, and office celebrations.</p>
                            <div class="tray-footer">
                                <a href="{{ auth()->check() ? auth()->user()->homePath() : route('register') }}" class="btn-link-brand">
                                    Book Party Bilao
                                </a>
                            </div>
                        </div>
                    </article>
                </div>
            </div>
        </div>
    </section>

    <section class="workflow-band" id="booking-flow" aria-labelledby="workflowHeading">
        <div class="section-container">
            <div class="section-header-centered">
                <p class="section-kicker">Direct Kitchen Queue</p>
                <h2 class="section-title" id="workflowHeading">How Reservation &amp; Delivery Work</h2>
                <p class="section-lead">
                    Every booking checks kitchen capacity for your event date before entering preparation.
                </p>
            </div>

            <ol class="workflow-timeline">
                <li class="workflow-step">
                    <span class="workflow-step-num" aria-hidden="true">01</span>
                    <h3>Choose Dishes &amp; Event Slot</h3>
                    <p>
                        Sign in to check live dish availability, browse tray serving sizes, and pick an open date at least {{ (int) config('ilaanju.rush_window_days', 2) + 1 }} days ahead.
                    </p>
                </li>
                <li class="workflow-step">
                    <span class="workflow-step-num" aria-hidden="true">02</span>
                    <h3>Pay Food Total via GCash</h3>
                    <p>
                        Send the food amount via GCash and upload your receipt slip. For delivery orders, the rider fee is settled separately in cash upon arrival.
                    </p>
                </li>
                <li class="workflow-step">
                    <span class="workflow-step-num" aria-hidden="true">03</span>
                    <h3>Track Kitchen Prep to Handover</h3>
                    <p>
                        Follow live progress from payment verification and kitchen prep to pickup readiness at Zone V or photo-confirmed rider drop-off.
                    </p>
                </li>
            </ol>
        </div>
    </section>

    <section class="hub-band" id="visit-us" aria-labelledby="hubHeading">
        <div class="section-container hub-grid">
            <div class="hub-details-card">
                <p class="section-kicker">Kitchen Hub &amp; Schedule</p>
                <h2 class="section-title" id="hubHeading">Visit or Call Our Sogod Kitchen</h2>
                <p class="hub-description">
                    Prefer to pick up hot trays directly or confirm a short-notice rush booking within {{ config('ilaanju.rush_window_days', 2) }} days? Reach our kitchen team directly.
                </p>

                <dl class="hub-info-list">
                    <div>
                        <dt>Pickup Address</dt>
                        <dd>{{ config('ilaanju.default_pickup_address') }}</dd>
                    </div>
                    <div>
                        <dt>Cooking Hours</dt>
                        <dd>Monday to Saturday, 8:00 AM to 5:00 PM (Sunday for advance reservations)</dd>
                    </div>
                    <div>
                        <dt>Kitchen Hotline</dt>
                        <dd>
                            <a href="tel:{{ preg_replace('/[^0-9+]/', '', (string) config('ilaanju.default_contact_number')) }}" class="hub-phone-link">
                                {{ config('ilaanju.default_contact_number') }}
                            </a>
                        </dd>
                    </div>
                </dl>
            </div>

            <div class="hub-policy-card">
                <h3>Good to Know Before Booking</h3>
                <ul class="hub-policy-list">
                    <li>
                        <strong>Food vs. Delivery Payment:</strong> Only the food subtotal is sent via GCash at checkout. Local delivery fees go directly to your assigned rider in cash.
                    </li>
                    <li>
                        <strong>Schedule Changes &amp; Cancellations:</strong> Self-service cancellations close {{ config('ilaanju.cancellation_lock_days', 5) }} days before your event date so ingredients can be prepared fresh.
                    </li>
                    <li>
                        <strong>Verified Receipts &amp; Refunds:</strong> If a selected date reaches kitchen capacity or you cancel in time, refunds and proof slips appear in your Order Tracker.
                    </li>
                </ul>

                <div class="hub-cta-row">
                    <a href="{{ auth()->check() ? auth()->user()->homePath() : route('register') }}" class="btn-primary-brand">
                        Start Your Reservation
                    </a>
                </div>
            </div>
        </div>
    </section>
</main>

<footer class="landing-footer">
    <div class="landing-footer-grid">
        <div class="landing-footer-col">
            <h2 class="footer-brand-title">Ila Anju Foods</h2>
            <p>Serving roasted lechon belly and catering food trays across Sogod and Southern Leyte.</p>
            <div class="social-row">
                <a href="https://www.facebook.com/ilaanjufoods" target="_blank" rel="noopener noreferrer" aria-label="Ila Anju Foods Facebook Page" class="social-circle">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/></svg>
                </a>
                <a href="mailto:ilaanju0703@gmail.com" aria-label="Email Ila Anju Foods" class="social-circle">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="2" y="4" width="20" height="16" rx="2"/><path d="m22 7-10 7L2 7"/></svg>
                </a>
            </div>
        </div>

        <div class="landing-footer-col">
            <h3>Navigation</h3>
            <a href="#signature-trays">Menu Trays</a>
            <a href="#booking-flow">How Ordering Works</a>
            <a href="#visit-us">Kitchen &amp; Hours</a>
            <a href="{{ route('login') }}">Customer Sign In</a>
            <a href="{{ route('register') }}">Create Account</a>
        </div>

        <div class="landing-footer-col">
            <h3>Kitchen &amp; Support</h3>
            <p><strong>Hours:</strong> Mon to Sat, 8:00 AM to 5:00 PM</p>
            <p><strong>Hotline:</strong> {{ config('ilaanju.default_contact_number') }}</p>
            <p><strong>Location:</strong> Brgy. Zone V, Sogod, Southern Leyte</p>
        </div>
    </div>

    <div class="landing-footer-bottom">
        <p>&copy; {{ date('Y') }} Ila Anju Foods. All rights reserved.</p>
        <p class="origin-badge">Proudly Leyte&ntilde;o</p>
    </div>
</footer>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const header = document.getElementById('siteHeader');
        const menuToggle = document.getElementById('landingMenuToggle');
        const primaryNav = document.getElementById('landingPrimaryNav');

        window.addEventListener('scroll', function () {
            if (header) {
                header.classList.toggle('is-scrolled', window.scrollY > 24);
            }
        });

        if (menuToggle && primaryNav) {
            menuToggle.addEventListener('click', function () {
                const isOpen = primaryNav.classList.toggle('is-open');
                menuToggle.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
            });

            primaryNav.querySelectorAll('a').forEach(function (link) {
                link.addEventListener('click', function () {
                    primaryNav.classList.remove('is-open');
                    menuToggle.setAttribute('aria-expanded', 'false');
                });
            });

            document.addEventListener('keydown', function (event) {
                if (event.key === 'Escape' && primaryNav.classList.contains('is-open')) {
                    primaryNav.classList.remove('is-open');
                    menuToggle.setAttribute('aria-expanded', 'false');
                    menuToggle.focus();
                }
            });
        }
    });
</script>
</body>
</html>
