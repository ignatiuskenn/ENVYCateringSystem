<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ILA ANJU FOODS - Premium Catering & Lechon Belly Services</title>
    
    <!-- Premium Serif & Sans Font Families Mapping -->
    <link rel="preconnect" href="https://googleapis.com">
    <link rel="preconnect" href="https://gstatic.com" crossorigin>
    <link href="https://googleapis.com/css2?family=Cinzel:wght@600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">

    <style>
        /* Modern CSS Baseline Reset Layer */
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Plus Jakarta Sans', sans-serif; }
        html, body { background: #0b0f19; color: #f8fafc; scroll-behavior: smooth; overflow-x: hidden; }

        /* Cinematic Ken Burns Smooth Motion Rig */
        .luxury-hero-viewport { position: relative; width: 100%; height: 100vh; display: flex; flex-direction: column; overflow: hidden; }
        .motion-bg-container { position: absolute; top: 0; left: 0; width: 100%; height: 100%; z-index: 1; overflow: hidden; }
        .motion-bg-asset { 
            width: 100%; height: 100%; 
            background: url("{{ asset('images/lechon.webp') }}") no-repeat center center; 
            background-size: cover;
            animation: kenBurnsCinematicRig 24s infinite alternate ease-in-out;
        }
        
        /* 🚀 OVERLAY BLEND REVISED: Smoothly fades into transparent white at the bottom to match your theme! */
        .luxury-dimming-overlay { 
            position: absolute; 
            top: 0; 
            left: 0; 
            width: 100%; 
            height: 100%; 
            background: linear-gradient(180deg, rgba(11,15,25,0.65) 0%, rgba(11,15,25,0.2) 60%, rgba(255,255,255,0) 100%); 
            z-index: 2; 
        }


        @keyframes kenBurnsCinematicRig {
            0% { transform: scale(1) translate(0, 0); }
            100% { transform: scale(1.12) translate(-1%, -1%); }
        }

        /* Floating Frost-Glass Premium Navbar */
        .luxury-nav-strip { position: fixed; top: 0; left: 0; width: 100%; display: flex; justify-content: space-between; align-items: center; padding: 16px 6%; background: rgba(11, 15, 25, 0.4); backdrop-filter: blur(12px); -webkit-backdrop-filter: blur(12px); border-bottom: 1px solid rgba(255, 255, 255, 0.07); z-index: 999; transition: all 0.3s; }
        .luxury-nav-strip.scrolled { padding: 12px 6%; background: rgba(11, 15, 25, 0.9); box-shadow: 0 4px 20px rgba(0,0,0,0.3); }
        .brand-cluster { display: flex; align-items: center; gap: 12px; }
        .brand-logo-disc { width: 44px; height: 44px; border-radius: 50%; border: 2px solid #800000; box-shadow: 0 0 10px rgba(128,0,0,0.3); object-fit: cover; }
        .brand-luxury-title { font-family: 'Cinzel', serif; font-size: 19px; color: #ffffff; letter-spacing: 1px; font-weight: 700; text-shadow: 0 2px 4px rgba(0,0,0,0.5); }
        .auth-actions-group { display: flex; align-items: center; gap: 24px; }
        .luxury-link-item { color: #e2e8f0; font-size: 14.5px; font-weight: 600; text-decoration: none; transition: color 0.2s; }
        .luxury-link-item:hover { color: #ff3b3b; }
        .maroon-gold-btn { background: #800000; color: #ffffff; padding: 10px 22px; font-size: 13.5px; font-weight: 700; border-radius: 8px; text-decoration: none; text-transform: uppercase; letter-spacing: 0.5px; border: 1px solid rgba(255,255,255,0.1); box-shadow: 0 4px 14px rgba(128, 0, 0, 0.3); transition: all 0.2s; }
        .maroon-gold-btn:hover { background: #a00000; transform: translateY(-1px); box-shadow: 0 6px 20px rgba(128, 0, 0, 0.5); }

        /* Cinematic Hero Copy Typography Layout */
        .hero-typography-core { position: relative; z-index: 10; margin: auto; text-align: center; max-width: 850px; padding: 0 24px; display: flex; flex-direction: column; align-items: center; justify-content: center; height: 100%; transform: translateY(20px); opacity: 0; animation: luxuryFadeUpEntrance 1s 0.3s forwards cubic-bezier(0.16, 1, 0.3, 1); }
        .hero-main-title { font-family: 'Cinzel', serif; font-size: clamp(2.2rem, 5vw, 4.2rem); font-weight: 700; line-height: 1.15; color: #ffffff; letter-spacing: -0.5px; margin-bottom: 16px; text-shadow: 0 4px 12px rgba(0,0,0,0.6); }
        .hero-sub-caption { font-size: clamp(14px, 2vw, 18px); color: #cbd5e1; font-weight: 400; max-width: 600px; margin: 0 auto 32px auto; line-height: 1.6; text-shadow: 0 2px 6px rgba(0,0,0,0.5); }
        .luxury-cta-btn { background: #800000; color: #ffffff; font-weight: 700; font-size: 15px; padding: 14px 40px; border-radius: 8px; text-decoration: none; text-transform: uppercase; letter-spacing: 1px; display: inline-flex; align-items: center; gap: 8px; box-shadow: 0 6px 24px rgba(128,0,0,0.4); border: 1px solid rgba(255,255,255,0.15); transition: all 0.2s cubic-bezier(0.16, 1, 0.3, 1); }
        .luxury-cta-btn:hover { background: #a00000; transform: translateY(-2px); box-shadow: 0 8px 30px rgba(128,0,0,0.6); }
        .luxury-cta-btn svg { width: 16px; height: 16px; fill: #ffffff; transition: transform 0.2s; }
        .luxury-cta-btn:hover svg { transform: translateX(3px); }

        @keyframes luxuryFadeUpEntrance {
            to { transform: translateY(0); opacity: 1; }
        }

        /* Section Pillars Layout Grids Styling */
        /* Updated White Aesthetic Grid Section Styling */
        .experience-section-grid { position: relative; z-index: 20; background: #ffffff; padding: 90px 6%; width: 100%; box-sizing: border-box; text-align: center; }
        .section-mini-tag { color: #800000; font-size: 12.5px; font-weight: 800; text-transform: uppercase; letter-spacing: 2px; display: block; margin-bottom: 8px; }
        .section-headline-title { font-family: 'Cinzel', serif; font-size: clamp(26px, 4vw, 34px); color: #1e293b; margin-bottom: 48px; font-weight: 700; letter-spacing: -0.5px; }
        
        .pillars-flex-matrix { display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 30px; width: 100%; max-width: 1200px; margin: 0 auto; }
        
        .luxury-card-pillar { background: #ffffff; border: 1px solid #e2e8f0; padding: 40px 30px; border-radius: 12px; text-align: left; box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05); transition: all 0.3s ease; }
        .luxury-card-pillar:hover { border-color: #800000; transform: translateY(-4px); box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1); }
        .pillar-avatar-badge { width: 48px; height: 48px; border-radius: 8px; background: rgba(128,0,0,0.08); border: 1px solid rgba(128,0,0,0.2); display: flex; align-items: center; justify-content: center; margin-bottom: 24px; color: #800000; }
        .pillar-card-title { font-family: 'Cinzel', serif; font-size: 17px; color: #1e293b; margin-bottom: 12px; font-weight: 700; letter-spacing: 0.5px; }
        .pillar-card-desc { font-size: 13.5px; color: #64748b; line-height: 1.6; }

    </style>
</head>
<body>

    <!-- Cinematic Viewport Screen Layer Wrapper Container -->
    <div class="luxury-hero-viewport">
        
        <!-- Active Background Motion Layers -->
        <div class="motion-bg-container">
            <div class="motion-bg-asset"></div>
            <div class="luxury-dimming-overlay"></div>
        </div>

        <!-- Float Top Menu Navigation Bar Header -->
        <nav class="luxury-nav-strip" id="globalLuxuryNav">
            <div class="brand-cluster">
                <img src="{{ asset('images/ilaanju.jpg') }}" alt="Ila Anju Foods Logo" class="brand-logo-disc">
                <h2 class="brand-luxury-title">Ila Anju Foods</h2>
            </div>
            <div class="auth-actions-group">
                <a href="{{ route('login') }}" class="luxury-link-item">Login</a>
                <a href="{{ route('register') }}" class="maroon-gold-btn">Register</a>
            </div>
        </nav>

        <!-- Centered Cinematic Title Frame Copy Row -->
        <div class="hero-typography-core">
            <h1 class="hero-main-title">Premium Catering &<br>Lechon Belly Services</h1>
            <p class="hero-sub-caption">Serving unforgettable celebrations, grand parties, and special family milestones with rich traditional flavors across Southern Leyte.</p>
            <a href="{{ route('register') }}" class="luxury-cta-btn">
                <span>Begin Your Order</span>
                <svg viewBox="0 0 448 512"><path d="M438.6 278.6c12.5-12.5 12.5-32.8 0-45.3l-160-160c-12.5-12.5-32.8-12.5-45.3 0s-12.5 32.8 0 45.3L338.8 224 32 224c-17.7 0-32 14.3-32 32s14.3 32 32 32l306.7 0L233.4 393.4c-12.5 12.5-12.5 32.8 0 45.3s32.8 12.5 45.3 0l160-160z"/></svg>
            </a>
        </div>

    </div>

    <!-- 🍕 SECTION 2: MODERN WHITE BEST SELLERS MENU GRID (UPGRADED WITH IMG TAG ASSETS) -->
    <section style="background: #ffffff; padding: 90px 6%; width: 100%; box-sizing: border-box; text-align: center; border-top: 1px solid #f1f5f9;">
        <span class="section-mini-tag" style="color: #800000; font-size: 12.5px; font-weight: 800; text-transform: uppercase; letter-spacing: 2px; display: block; margin-bottom: 8px;">Our Best Sellers</span>
        <h2 class="section-headline-title" style="font-family: 'Cinzel', serif; font-size: clamp(26px, 4vw, 34px); color: #1e293b; margin-bottom: 48px; font-weight: 700; letter-spacing: -0.5px;">Explore Popular Food Trays</h2>

        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 30px; width: 100%; max-width: 1200px; margin: 0 auto;">
            
            <!-- Luxury Product Card 1: Roasted Crispy Pork Lechon Belly -->
            <div style="background: #ffffff; border-radius: 16px; overflow: hidden; border: 1px solid #e2e8f0; text-align: left; box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05); transition: all 0.3s ease;" onmouseover="this.style.transform='translateY(-6px)'; this.style.boxShadow='0 20px 25px -5px rgba(0,0,0,0.1)';" onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 4px 6px -1px rgba(0,0,0,0.05)';">
                <!-- 🚀 IMAGE ASSET ALTERATION: Replaced inline background URL with a native HTML img tag inside an overflow-hidden wrapper -->
                <div style="width: 100%; height: 220px; position: relative; overflow: hidden;">
                    <img src="{{ asset('images/lechonbelly.jpg') }}" alt="Crispy Lechon Belly" style="width: 100%; height: 100%; object-fit: cover; display: block;">
                </div>
                <div style="padding: 24px; display: flex; flex-direction: column; gap: 8px;">
                    <h4 style="font-family: 'Cinzel', serif; color: #1e293b; font-size: 16px; margin: 0; font-weight: 700;">Crispy Lechon Belly</h4>
                    <p style="font-size: 13.5px; color: #64748b; margin: 0; line-height: 1.6; min-height: 60px;">Our signature dish. Slow-roasted juicy premium pork infused with aromatic local herbs under a layer of shatteringly crispy, golden skin.</p>
                    <div style="display: flex; justify-content: space-between; align-items: center; margin-top: 10px; border-top: 1px solid #f1f5f9; padding-top: 14px;">
                        <span style="color: #800000; font-size: 16px; font-weight: 700;">Premium Feast</span>
                        <a href="{{ route('register') }}" class="maroon-gold-btn" style="padding: 8px 18px; font-size: 12px; border-radius: 6px;">Order Now</a>
                    </div>
                </div>
            </div>

            <!-- Luxury Product Card 2: Special Festive Stir-Fried Noodles -->
            <div style="background: #ffffff; border-radius: 16px; overflow: hidden; border: 1px solid #e2e8f0; text-align: left; box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05); transition: all 0.3s ease;" onmouseover="this.style.transform='translateY(-6px)'; this.style.boxShadow='0 20px 25px -5px rgba(0,0,0,0.1)';" onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 4px 6px -1px rgba(0,0,0,0.05)';">
                <!-- 🚀 IMAGE ASSET ALTERATION: Replaced inline background URL with a native HTML img tag inside an overflow-hidden wrapper -->
                <div style="width: 100%; height: 220px; position: relative; overflow: hidden;">
                    <img src="{{ asset('images/pancitbilao.webp') }}" alt="Special Pancit Bilao" style="width: 100%; height: 100%; object-fit: cover; display: block;">
                </div>
                <div style="padding: 24px; display: flex; flex-direction: column; gap: 8px;">
                    <h4 style="font-family: 'Cinzel', serif; color: #1e293b; font-size: 16px; margin: 0; font-weight: 700;">Special Pancit Bilao</h4>
                    <p style="font-size: 13.5px; color: #64748b; margin: 0; line-height: 1.6; min-height: 60px;">Traditional stir-fried festive noodles loaded with fresh colorful vegetables, savory meats, and seafood toppers. Prepared fresh for sharing.</p>
                    <div style="display: flex; justify-content: space-between; align-items: center; margin-top: 10px; border-top: 1px solid #f1f5f9; padding-top: 14px;">
                        <span style="color: #800000; font-size: 16px; font-weight: 700;">Crowd Favorite</span>
                        <a href="{{ route('register') }}" class="maroon-gold-btn" style="padding: 8px 18px; font-size: 12px; border-radius: 6px;">Order Now</a>
                    </div>
                </div>
            </div>

            <!-- Luxury Product Card 3: Premium Gourmet Catering Trays -->
            <div style="background: #ffffff; border-radius: 16px; overflow: hidden; border: 1px solid #e2e8f0; text-align: left; box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05); transition: all 0.3s ease;" onmouseover="this.style.transform='translateY(-6px)'; this.style.boxShadow='0 20px 25px -5px rgba(0,0,0,0.1)';" onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 4px 6px -1px rgba(0,0,0,0.05)';">
                <!-- 🚀 IMAGE ASSET ALTERATION: Replaced inline background URL with a native HTML img tag inside an overflow-hidden wrapper -->
                <div style="width: 100%; height: 220px; position: relative; overflow: hidden;">
                    <img src="{{ asset('images/bilao.png') }}" alt="Premium Gourmet Trays" style="width: 100%; height: 100%; object-fit: cover; display: block;">
                </div>
                <div style="padding: 24px; display: flex; flex-direction: column; gap: 8px;">
                    <h4 style="font-family: 'Cinzel', serif; color: #1e293b; font-size: 16px; margin: 0; font-weight: 700;">Premium Bilao</h4>
                    <p style="font-size: 13.5px; color: #64748b; margin: 0; line-height: 1.6; min-height: 60px;">Our signature bilao tray, loaded with traditional Filipino favorites and savory party sides. Perfectly prepared and ready to serve at any gathering or celebration.</p>
                    <div style="display: flex; justify-content: space-between; align-items: center; margin-top: 10px; border-top: 1px solid #f1f5f9; padding-top: 14px;">
                        <span style="color: #800000; font-size: 16px; font-weight: 700;">Curated Menu</span>
                        <a href="{{ route('register') }}" class="maroon-gold-btn" style="padding: 8px 18px; font-size: 12px; border-radius: 6px;">Order Now</a>
                    </div>
                </div>
            </div>

        </div>
    </section>

    <!-- 🛵 SECTION 3: MINIMALIST WHITE STEP-BY-STEP WORKFLOW METRIC -->
    <section style="background: #f8fafc; padding: 90px 6%; width: 100%; box-sizing: border-box; text-align: center; border-top: 1px solid #e2e8f0;">
        <span class="section-mini-tag" style="color: #800000; font-size: 12.5px; font-weight: 800; text-transform: uppercase; letter-spacing: 2px; display: block; margin-bottom: 8px;">Seamless Logistics</span>
        <h2 class="section-headline-title" style="font-family: 'Cinzel', serif; font-size: clamp(26px, 4vw, 34px); color: #1e293b; margin-bottom: 54px; font-weight: 700; letter-spacing: -0.5px;">How to Get Your Feast</h2>

        <div style="display: flex; flex-wrap: wrap; justify-content: center; gap: 40px; width: 100%; max-width: 1100px; margin: 0 auto; position: relative;">
            
            <!-- Step Item Loop 1 -->
            <div style="flex: 1; min-width: 250px; max-width: 320px; display: flex; flex-direction: column; align-items: center; gap: 14px; position: relative;">
                <div style="width: 56px; height: 56px; border-radius: 50%; background: #800000; display: flex; align-items: center; justify-content: center; font-size: 18px; font-weight: bold; color: #ffffff; box-shadow: 0 4px 14px rgba(128,0,0,0.25); border: 2px solid #ffffff;">1</div>
                <h4 style="font-family: 'Cinzel', serif; color: #1e293b; font-size: 15.5px; margin: 6px 0 0 0; font-weight: 700; letter-spacing: 0.5px;">Choose Your Dishes</h4>
                <p style="font-size: 13.5px; color: #64748b; line-height: 1.6; margin: 0;">Explore our authentic catering menu and construct your personalized food basket online.</p>
            </div>

            <!-- Step Item Loop 2 -->
            <div style="flex: 1; min-width: 250px; max-width: 320px; display: flex; flex-direction: column; align-items: center; gap: 14px; position: relative;">
                <div style="width: 56px; height: 56px; border-radius: 50%; background: #800000; display: flex; align-items: center; justify-content: center; font-size: 18px; font-weight: bold; color: #ffffff; box-shadow: 0 4px 14px rgba(128,0,0,0.25); border: 2px solid #ffffff;">2</div>
                <h4 style="font-family: 'Cinzel', serif; color: #1e293b; font-size: 15.5px; margin: 6px 0 0 0; font-weight: 700; letter-spacing: 0.5px;">Secure Your Booking</h4>
                <p style="font-size: 13.5px; color: #64748b; line-height: 1.6; margin: 0;">Upload your GCash receipt to instantly lock in your event slot inside our kitchen queue dashboard.</p>
            </div>

            <!-- Step Item Loop 3 -->
            <div style="flex: 1; min-width: 250px; max-width: 320px; display: flex; flex-direction: column; align-items: center; gap: 14px; position: relative;">
                <div style="width: 56px; height: 56px; border-radius: 50%; background: #800000; display: flex; align-items: center; justify-content: center; font-size: 18px; font-weight: bold; color: #ffffff; box-shadow: 0 4px 14px rgba(128,0,0,0.25); border: 2px solid #ffffff;">3</div>
                <h4 style="font-family: 'Cinzel', serif; color: #1e293b; font-size: 15.5px; margin: 6px 0 0 0; font-weight: 700; letter-spacing: 0.5px;">Enjoy Your Feast</h4>
                <p style="font-size: 13.5px; color: #64748b; line-height: 1.6; margin: 0;">Track your assigned driver live on your dashboard map as they bring your hot food trays safely to you.</p>
            </div>

        </div>
    </section>

    <!-- 🍽️ THE LUXURY CULINARY EXPERIENCE GRID SECTION -->
    <section class="experience-section-grid">
        <span class="section-mini-tag">Crafted to Perfection</span>
        <h2 class="section-headline-title">Why Choose Ila Anju Foods</h2>

        <div class="pillars-flex-matrix">
            
            <!-- Pillar Card 1: Premium Ingredients Quality -->
            <div class="luxury-card-pillar">
                <div class="pillar-avatar-badge">
                    <svg style="width: 22px; height: 22px; fill: currentColor;" viewBox="0 0 448 512"><path d="M416 0C433.7 0 448 14.3 448 32v128c0 17.7-14.3 32-32 32H32c-17.7 0-32-14.3-32-32V32C0 14.3 14.3 0 32 0H416zM64 64c-17.7 0-32 14.3-32 32s14.3 32 32 32H384c17.7 0 32-14.3 32-32s-14.3-32-32-32H64zM0 256c0-17.7 14.3-32 32-32H416c17.7 0 32 14.3 32 32v192c0 17.7-14.3 32-32 32H32c-17.7 0-32-14.3-32-32V256zm64 64c-17.7 0-32 14.3-32 32s14.3 32 32 32H384c17.7 0 32-14.3 32-32s-14.3-32-32-32H64z"/></svg>
                </div>
                <h4 class="pillar-card-title">Premium Catering Quality</h4>
                <p class="pillar-card-desc">We use only premium ingredients, curated family recipe traditions, and gourmet presentation elements to design absolute five-star food trays for your valued guests.</p>
            </div>

            <!-- Pillar Card 2: Iconic Signature Lechon Belly Crispy Skin -->
            <div class="luxury-card-pillar">
                <div class="pillar-avatar-badge">
                    <svg style="width: 22px; height: 22px; fill: currentColor;" viewBox="0 0 448 512"><path d="M12.5 182.5c9.4-9.4 24.6-9.4 33.9 0L192 328.1l145.6-145.6c9.4-9.4 24.6-9.4 33.9 0s9.4 24.6 0 33.9l-162.6 162.6c-9.4 9.4-24.6 9.4-33.9 0L12.5 216.4c-9.4-9.4-9.4-24.6 0-33.9zM435.5 329.5c-9.4 9.4-24.6 9.4-33.9 0L256 183.9 110.4 329.5c-9.4 9.4-24.6 9.4-33.9 0s-9.4-24.6 0-33.9L239.1 133c9.4-9.4 24.6-9.4 33.9 0L435.5 295.6c9.4 9.4 9.4 24.6 0 33.9z"/></svg>
                </div>
                <h4 class="pillar-card-title">Crispy Lechon Belly</h4>
                <p class="pillar-card-desc">Our signature highlight. Enjoy roasted, golden-brown crispy skin layers combined with succulent, herb-infused pork belly roasted slowly to absolute perfection.</p>
            </div>

            <!-- Pillar Card 3: Seamless Local Southern Leyte Delivery Logistics -->
            <div class="luxury-card-pillar">
                <div class="pillar-avatar-badge">
                    <svg style="width: 22px; height: 22px; fill: currentColor;" viewBox="0 0 512 512"><path d="M336 0c-26.5 0-48 21.5-48 48v416c0 26.5 21.5 48 48 48h128c26.5 0 48-21.5 48-48V48c0-26.5-21.5-48-48-48H336zm48 320h32c8.8 0 16 7.2 16 16s-7.2 16-16 16H384c-8.8 0-16-7.2-16-16s7.2-16 16-16zm-48-128c0-17.7 14.3-32 32-32h64c17.7 0 32 14.3 32 32v64c0 17.7-14.3 32-32 32H400c-17.7 0-32-14.3-32-32v-64zm32 32v32h64v-32H384zM16 128c-8.8 0-16 7.2-16 16s7.2 16 16 16H160c8.8 0 16-7.2 16-16s-7.2-16-16-16H16zm0 128c-8.8 0-16 7.2-16 16s7.2 16 16 16H112c8.8 0 16-7.2 16-16s-7.2-16-16-16H16zm0 128c-8.8 0-16 7.2-16 16s7.2 16 16 16H208c8.8 0 16-7.2 16-16s-7.2-16-16-16H16z"/></svg>
                </div>
                <h4 class="pillar-card-title">Reliable Event Delivery</h4>
                <p class="pillar-card-desc">No hassle, no delays. Our dedicated tracking network handles routing across Southern Leyte towns so your food arrives freshly hot, secure, and ready to serve.</p>
            </div>

        </div>
    </section>

    <!-- 🏪 PREMIUM E-COMMERCE FOOTER SYSTEM -->
    <footer style="background: #f8fafc; border-top: 1px solid #e2e8f0; padding: 60px 6% 30px 6%; width: 100%; box-sizing: border-box; color: #334155; font-size: 13.5px; text-align: left;">
        <div style="max-width: 1200px; margin: 0 auto; display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 40px; padding-bottom: 40px; border-bottom: 1px solid #e2e8f0;">
            
            <!-- Column 1: Brand Summary (Facebook Logo Centering Fixed) -->
            <div style="display: flex; flex-direction: column; gap: 14px;">
                <h4 style="font-family: 'Cinzel', serif; color: #800000; font-size: 16px; margin: 0; font-weight: 700; letter-spacing: 0.5px;">Ila Anju Foods</h4>
                <p style="color: #64748b; line-height: 1.6; margin: 0;">Serving gourmet food trays and signature crispy roasted pork lechon belly across Southern Leyte towns. Making your family celebrations completely unforgettable.</p>
                
                <!-- 🚀 SOCIAL MEDIA & EMAIL LOGO LINKS CHANNELS -->
                <div style="display: flex; align-items: center; gap: 12px; margin-top: 4px;">
                    <!-- Facebook Page Link Icon Button -->
                    <a href="https://www.facebook.com/ilaanjufoods" target="_blank" title="Message our Facebook Page" style="width: 36px; height: 36px; border-radius: 50%; background: #e2e8f0; display: flex; align-items: center; justify-content: center; color: #1877f2; text-decoration: none; transition: all 0.2s;" onmouseover="this.style.background='#800000'; this.style.color='#ffffff';" onmouseout="this.style.background='#e2e8f0'; this.style.color='#1877f2';">
                        <svg style="width: 18px; height: 18px; fill: currentColor;" viewBox="0 0 24 24"><path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/></svg>
                    </a>

                    <!-- Direct Email Mailto Link Icon Button -->
                    <a href="mailto:ilaanju0703@gmail.com" title="Send us an email directly" style="width: 36px; height: 36px; border-radius: 50%; background: #e2e8f0; display: flex; align-items: center; justify-content: center; color: #475569; text-decoration: none; transition: all 0.2s;" onmouseover="this.style.background='#800000'; this.style.color='#ffffff';" onmouseout="this.style.background='#e2e8f0'; this.style.color='#475569';">
                        <svg style="width: 17px; height: 17px; fill: currentColor;" viewBox="0 0 512 512"><path d="M48 64C21.5 64 0 85.5 0 112c0 15.1 7.1 29.3 19.2 38.4L236.8 313.6c11.4 8.5 27 8.5 38.4 0L492.8 150.4c12.1-9.1 19.2-23.3 19.2-38.4c0-26.5-21.5-48-48-48H48zM0 176V384c0 35.3 28.7 64 64 64H448c35.3 0 64-28.7 64-64V176L294.4 339.2c-22.8 17.1-54 17.1-76.8 0L0 176z"/></svg>
                    </a>
                </div>
            </div>


            <!-- Column 2: Quick Links Navigation -->
            <div style="display: flex; flex-direction: column; gap: 14px;">
                <h4 style="font-family: 'Cinzel', serif; color: #1e293b; font-size: 14px; margin: 0; font-weight: 700; text-transform: uppercase; letter-spacing: 1px;">Quick Links</h4>
                <div style="display: flex; flex-direction: column; gap: 10px;">
                    <a href="{{ route('login') }}" style="color: #64748b; text-decoration: none; transition: color 0.2s;" onmouseover="this.style.color='#800000'" onmouseout="this.style.color='#64748b'">Customer Login</a>
                    <a href="{{ route('register') }}" style="color: #64748b; text-decoration: none; transition: color 0.2s;" onmouseover="this.style.color='#800000'" onmouseout="this.style.color='#64748b'">Create Account</a>
                    <a href="#globalLuxuryNav" style="color: #64748b; text-decoration: none; transition: color 0.2s;" onmouseover="this.style.color='#800000'" onmouseout="this.style.color='#64748b'">Back to Top</a>
                </div>
            </div>

            <!-- Column 3: Kitchen Operations Timeline -->
            <div style="display: flex; flex-direction: column; gap: 14px;">
                <h4 style="font-family: 'Cinzel', serif; color: #1e293b; font-size: 14px; margin: 0; font-weight: 700; text-transform: uppercase; letter-spacing: 1px;">Cooking Hours</h4>
                <div style="display: flex; flex-direction: column; gap: 8px; color: #64748b; line-height: 1.5;">
                    <div><span style="font-weight: 700; color: #475569;">Monday - Saturday:</span><br>8:00 AM - 5:00 PM</div>
                    <div><span style="font-weight: 700; color: #475569;">Sunday Reservations:</span><br>Advance bookings only</div>
                </div>
            </div>

            <!-- Column 4: Contact & Channels Support -->
            <div style="display: flex; flex-direction: column; gap: 14px;">
                <h4 style="font-family: 'Cinzel', serif; color: #1e293b; font-size: 14px; margin: 0; font-weight: 700; text-transform: uppercase; letter-spacing: 1px;">Get In Touch</h4>
                <div style="display: flex; flex-direction: column; gap: 10px; color: #64748b;">
                    <div style="display: flex; align-items: center; gap: 8px;">
                        <span>📞 Phone:</span>
                        <strong style="color: #475569;">0917-662-5430</strong>
                    </div>
                    <div style="display: flex; align-items: center; gap: 8px;">
                        <span>📍 Hub:</span>
                        <span style="color: #475569;">Sogod, Southern Leyte</span>
                    </div>
                    <p style="margin: 4px 0 0 0; font-size: 12px; color: #94a3b8; font-style: italic; line-height: 1.4;">For last-minute rush orders, call our hotlines directly.</p>
                </div>
            </div>

        </div>

        <!-- Bottom Copyright Row Bar -->
        <div style="max-width: 1200px; margin: 0 auto; padding-top: 30px; display: flex; flex-wrap: wrap; justify-content: space-between; align-items: center; gap: 16px; color: #94a3b8; font-size: 12.5px;">
            <p style="margin: 0;">&copy; {{ date('Y') }} Ila Anju Foods Premium Services. All rights reserved.</p>
            <p style="margin: 0; font-weight: 600; color: #cbd5e1; background: #800000; padding: 4px 12px; border-radius: 6px; font-size: 11px; text-transform: uppercase; letter-spacing: 0.5px;">🇵🇭 Proudly Leyteño</p>
        </div>
    </footer>

    <!-- =========================================================================
         🧠 INTERACTIVE SCROLL TRIGGER JAVASCRIPT ANIMATION HOOKS
         ========================================================================= -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const luxuryNavbar = document.getElementById('globalLuxuryNav');
            
            // Listen to browser vertical page scrolling values natively
            window.addEventListener('scroll', function() {
                if (window.scrollY > 40) {
                    // Activate dark glassmorphism styling layers
                    luxuryNavbar.classList.add('scrolled');
                } else {
                    // Revert back down to clean baseline semi-transparent layout views
                    luxuryNavbar.classList.remove('scrolled');
                }
            });
        });
    </script>
</body>
</html>

