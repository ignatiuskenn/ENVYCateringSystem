<!DOCTYPE html>
<html>
<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0">

    <title>ILA ANJU FOODS</title>

    <link
        rel="stylesheet"
        href="{{ asset('css/customer.css') }}">

</head>

<body>

<div class="customer-wrapper">
    
    <!-- DYNAMIC ALERTS WRAPPED WITH AN EXPLICIT TARGET CLASS NAME -->
    @if(session('success'))
        <div class="flash-alert-banner" style="background: #10b981; color: #ffffff; padding: 12px 16px; border-radius: 8px; font-size: 13.5px; font-weight: 700; margin-bottom: 16px; display: flex; align-items: center; gap: 8px; box-shadow: 0 4px 6px rgba(0,0,0,0.05); position: relative;">
            <span>{{ session('success') }}</span>
        </div>
    @endif

    @if(session('error'))
        <div class="flash-alert-banner" style="background: #ef4444; color: #ffffff; padding: 12px 16px; border-radius: 8px; font-size: 13.5px; font-weight: 700; margin-bottom: 16px; display: flex; align-items: center; gap: 8px; box-shadow: 0 4px 6px rgba(0,0,0,0.05); position: relative;">
            <span>{{ session('error') }}</span>
        </div>
    @endif

    @if($errors->any())
        <div class="flash-alert-banner" style="background: #fef2f2; border: 1.5px solid #fca5a5; color: #991b1b; padding: 12px 16px; border-radius: 8px; font-size: 13px; font-weight: 600; margin-bottom: 16px; box-sizing: border-box; width: 100%;">
            <span style="font-weight: 800; display: block; margin-bottom: 4px;">⚠️ Please fix the following errors:</span>
            <ul style="margin: 0; padding-left: 20px;">
                @foreach($errors->all() as $validationError)
                    <li>{{ $validationError }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <!-- HEADER -->

        <div class="customer-header">

        <div class="customer-header-inner">

            <div class="brand-area">

                <span class="brand-logo-ring">
                    <img
                        src="{{ asset('images/ilaanju.jpg') }}"
                        alt="Ila Anju Foods logo">
                </span>

                <span class="brand-copy">
                    <h2>ILA ANJU FOODS</h2>
                    <span class="brand-tagline">Catering &amp; Food House</span>
                </span>

            </div>

            <!-- 👤 STANDALONE NAVIGATION TERMINAL: DYNAMIC INITIAL AVATAR BUBBLE -->
            <button type="button" class="profile-btn profile-avatar" onclick="showCustomerTab('profile', this)" aria-label="Open profile">
                <span aria-hidden="true">{{ strtoupper(substr(auth()->user()->name, 0, 1)) }}</span>
            </button>

        </div>

    </div>

    <!-- =========================================================================
    👤 SECTION: STANDALONE CUSTOMER PROFILE MANAGEMENT DASHBOARD
    ========================================================================= -->
    <div id="profileScreen" class="customer-tab-panel" style="display: none; flex-direction: column; gap: 16px; width: 100%; max-width: 480px; margin: 0 auto; padding: 15px; box-sizing: border-box; text-align: left;">
        
        <div style="width: 100%; display: flex; justify-content: flex-start; margin-bottom: 4px;">
            <button type="button" onclick="showCustomerTab('menu')" style="background: none; border: none; cursor: pointer; display: flex; align-items: center; justify-content: center; padding: 6px; border-radius: 8px; color: #64748b; transition: all 0.2s ease;" onmouseover="this.style.color='#800000'; this.style.background='#f1f5f9';" onmouseout="this.style.color='#64748b'; this.style.background='none';">
                <svg xmlns="http://w3.org" viewBox="0 0 24 24" style="width: 22px; height: 22px; fill: none; stroke: currentColor; stroke-width: 2.5; stroke-linecap: round; stroke-linejoin: round;">
                    <line x1="19" y1="12" x2="5" y2="12"></line>
                    <polyline points="12 19 5 12 12 5"></polyline>
                </svg>
            </button>
        </div>
        
        <div style="background: #ffffff; border: 1px solid #e2e8f0; border-left: 6px solid #800000; padding: 16px; border-radius: 12px; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.01); display: flex; flex-direction: column; gap: 4px; box-sizing: border-box; width: 100%;">
            <span style="font-size: 11px; font-weight: 800; color: #800000; text-transform: uppercase; letter-spacing: 0.5px;">Account Profile</span>
            <h2 style="margin: 0; font-size: 18px; font-weight: 800; color: #1a202c;">{{ auth()->user()->name }}</h2>
            <span style="font-size: 12.5px; color: #64748b; font-family: monospace;">Username: {{ auth()->user()->email }}</span>
        </div>

        <!-- CARD A: PERSONAL INFO & CATERING LOCATION PARAMETERS -->
        <div style="background: #ffffff; border: 1px solid #e2e8f0; border-radius: 14px; padding: 20px; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.01); box-sizing: border-box; width: 100%; display: flex; flex-direction: column;">
            <h3 style="margin-top: 0; margin-bottom: 4px; font-size: 14.5px; color: #800000; font-weight: 800; text-transform: uppercase; letter-spacing: 0.5px;">Profile Details</h3>
            <p style="margin: 0 0 16px 0; font-size: 12px; color: #64748b; line-height: 1.4; font-weight: 500;">Update your name, mobile number, and default delivery address here.</p>
            
            <form method="POST" action="/customer/profile/update-identity" style="margin: 0; display: flex; flex-direction: column; gap: 12px; height: 100%;">
                @csrf
                <div style="display: flex; flex-direction: column; gap: 4px;">
                    <label style="font-size: 12px; font-weight: 700; color: #475569;">Your Name</label>
                    <input type="text" name="name" style="width:100%; padding:10px; border:1px solid #cbd5e1; border-radius:8px; font-size:13.5px; font-weight:600; box-sizing:border-box;" value="{{ auth()->user()->name }}" required autocomplete="off">
                </div>

                <div style="display: flex; flex-direction: column; gap: 4px;">
                    <label style="font-size: 12px; font-weight: 700; color: #475569;">Email Address</label>
                    <input type="email" name="email" style="width:100%; padding:10px; border:1px solid #cbd5e1; border-radius:8px; font-size:13.5px; font-weight:600; box-sizing:border-box;" value="{{ auth()->user()->email }}" required autocomplete="off">
                </div>

                <div style="display: flex; flex-direction: column; gap: 4px;">
                    <label style="font-size: 12px; font-weight: 700; color: #475569;">Contact Phone Number</label>
                    <input type="text" name="phone" style="width:100%; padding:10px; border:1px solid #cbd5e1; border-radius:8px; font-size:13.5px; font-weight:600; font-family:monospace; box-sizing:border-box;" value="{{ auth()->user()->phone ?? '' }}" placeholder="09123456789" required autocomplete="off">
                </div>

                <div style="display: flex; flex-direction: column; gap: 4px;">
                    <label style="font-size: 12px; font-weight: 700; color: #475569;">Default Delivery Address</label>
                    <input type="text" name="address" style="width:100%; padding:10px; border:1px solid #cbd5e1; border-radius:8px; font-size:13.5px; font-weight:600; box-sizing:border-box;" value="{{ auth()->user()->address ?? '' }}" placeholder="Street, Barangay, Municipality, Province" autocomplete="off">
                </div>

                <div style="display: flex; flex-direction: column; gap: 4px;">
                    <label style="font-size: 12px; font-weight: 700; color: #475569;">Saved Your Nearby Landmark</label>
                    <input type="text" name="landmark" style="width:100%; padding:10px; border:1px solid #cbd5e1; border-radius:8px; font-size:13.5px; font-weight:600; box-sizing:border-box;" value="{{ auth()->user()->landmark ?? '' }}" placeholder="e.g. Near Barangay Hall / Across School Gym" autocomplete="off">
                </div>

                <button type="submit" style="background: #800000; color: #ffffff; font-weight: 700; border: none; padding: 11px; border-radius: 8px; cursor: pointer; margin-top: 6px; font-size: 13px; transition: background 0.15s ease; width: 100%;">
                    Save Profile Info
                </button>
            </form>
        </div>

        <!-- CARD B: ACCOUNT SECURITY & PASSWORD UPDATES -->
        <div style="background: #ffffff; border: 1px solid #e2e8f0; border-radius: 14px; padding: 20px; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.01); box-sizing: border-box; width: 100%;">
            <h3 style="margin-top: 0; margin-bottom: 4px; font-size: 14.5px; color: #800000; font-weight: 800; text-transform: uppercase; letter-spacing: 0.5px;">Change Password</h3>
            <p style="margin: 0 0 16px 0; font-size: 12px; color: #64748b; line-height: 1.4; font-weight: 500;">Change your password here to keep your account safe.</p>
                
            <form method="POST" action="/customer/profile/update-password" style="margin: 0; display: flex; flex-direction: column; gap: 12px;">
                @csrf
                
                <!-- 1. CURRENT PASSWORD FIELD -->
                <div style="display: flex; flex-direction: column; gap: 4px; position: relative;">
                    <label style="font-size: 12px; font-weight: 700; color: #475569;">Current Password</label>
                    <div style="position: relative; display: flex; align-items: center; width: 100%;">
                        <input type="password" id="customer_current_password" name="current_password" style="width:100%; padding:10px 40px 10px 10px; border:1px solid #cbd5e1; border-radius:8px; font-size:13.5px; box-sizing:border-box;" placeholder="••••••••" required>
                        <button type="button" onclick="toggleCustomerPasswordVisibility('customer_current_password', this)" style="position: absolute; right: 12px; background: none; border: none; cursor: pointer; padding: 0; margin: 0; display: flex; align-items: center; justify-content: center; height: 100%;">
                            <svg class="slash-icon" xmlns="http://w3.org" viewBox="0 0 24 24" style="width: 17px; height: 17px; fill: none; stroke: #64748b; stroke-width: 2; stroke-linecap: round; stroke-linejoin: round; display: block;">
                                <path d="M9.88 9.88a3 3 0 1 0 4.24 4.24"></path>
                                <path d="M10.73 5.08A10.43 10.43 0 0 1 12 5c7 0 10 7 10 7a13.16 13.16 0 0 1-1.67 2.68"></path>
                                <path d="M6.61 6.61A13.52 13.52 0 0 0 2 12s3 7 10 7a9.74 9.74 0 0 0 5.39-1.61"></path>
                                <line x1="2" y1="2" x2="22" y2="22"></line>
                            </svg>
                            <svg class="open-icon" xmlns="http://w3.org" viewBox="0 0 24 24" style="width: 17px; height: 17px; fill: none; stroke: #64748b; stroke-width: 2; stroke-linecap: round; stroke-linejoin: round; display: none;">
                                <path d="M1 12s3-7 10-7 10 7 10 7-3 7-10 7-10-7-10-7z"></path>
                                <circle cx="12" cy="12" r="3"></circle>
                            </svg>
                        </button>
                    </div>
                </div>

                <!-- 2. NEW PASSWORD FIELD -->
                <div style="display: flex; flex-direction: column; gap: 4px; position: relative;">
                    <label style="font-size: 12px; font-weight: 700; color: #475569;">New Password</label>
                    <div style="position: relative; display: flex; align-items: center; width: 100%;">
                        <input type="password" id="customer_new_password" name="new_password" style="width:100%; padding:10px 40px 10px 10px; border:1px solid #cbd5e1; border-radius:8px; font-size:13.5px; box-sizing:border-box;" placeholder="Minimum 8 characters" required>
                        <button type="button" onclick="toggleCustomerPasswordVisibility('customer_new_password', this)" style="position: absolute; right: 12px; background: none; border: none; cursor: pointer; padding: 0; margin: 0; display: flex; align-items: center; justify-content: center; height: 100%;">
                            <svg class="slash-icon" xmlns="http://w3.org" viewBox="0 0 24 24" style="width: 17px; height: 17px; fill: none; stroke: #64748b; stroke-width: 2; stroke-linecap: round; stroke-linejoin: round; display: block;">
                                <path d="M9.88 9.88a3 3 0 1 0 4.24 4.24"></path>
                                <path d="M10.73 5.08A10.43 10.43 0 0 1 12 5c7 0 10 7 10 7a13.16 13.16 0 0 1-1.67 2.68"></path>
                                <path d="M6.61 6.61A13.52 13.52 0 0 0 2 12s3 7 10 7a9.74 9.74 0 0 0 5.39-1.61"></path>
                                <line x1="2" y1="2" x2="22" y2="22"></line>
                            </svg>
                            <svg class="open-icon" xmlns="http://w3.org" viewBox="0 0 24 24" style="width: 17px; height: 17px; fill: none; stroke: #64748b; stroke-width: 2; stroke-linecap: round; stroke-linejoin: round; display: none;">
                                <path d="M1 12s3-7 10-7 10 7 10 7-3 7-10 7-10-7-10-7z"></path>
                                <circle cx="12" cy="12" r="3"></circle>
                            </svg>
                        </button>
                    </div>
                </div>

                <!-- 3. CONFIRM NEW PASSWORD FIELD -->
                <div style="display: flex; flex-direction: column; gap: 4px; position: relative;">
                    <label style="font-size: 12px; font-weight: 700; color: #475569;">Confirm New Password</label>
                    <div style="position: relative; display: flex; align-items: center; width: 100%;">
                        <input type="password" id="customer_confirm_password" name="new_password_confirmation" style="width:100%; padding:10px 40px 10px 10px; border:1px solid #cbd5e1; border-radius:8px; font-size:13.5px; box-sizing:border-box;" placeholder="Re-type new password" required>
                        <button type="button" onclick="toggleCustomerPasswordVisibility('customer_confirm_password', this)" style="position: absolute; right: 12px; background: none; border: none; cursor: pointer; padding: 0; margin: 0; display: flex; align-items: center; justify-content: center; height: 100%;">
                            <svg class="slash-icon" xmlns="http://w3.org" viewBox="0 0 24 24" style="width: 17px; height: 17px; fill: none; stroke: #64748b; stroke-width: 2; stroke-linecap: round; stroke-linejoin: round; display: block;">
                                <path d="M9.88 9.88a3 3 0 1 0 4.24 4.24"></path>
                                <path d="M10.73 5.08A10.43 10.43 0 0 1 12 5c7 0 10 7 10 7a13.16 13.16 0 0 1-1.67 2.68"></path>
                                <path d="M6.61 6.61A13.52 13.52 0 0 0 2 12s3 7 10 7a9.74 9.74 0 0 0 5.39-1.61"></path>
                                <line x1="2" y1="2" x2="22" y2="22"></line>
                            </svg>
                            <svg class="open-icon" xmlns="http://w3.org" viewBox="0 0 24 24" style="width: 17px; height: 17px; fill: none; stroke: #64748b; stroke-width: 2; stroke-linecap: round; stroke-linejoin: round; display: none;">
                                <path d="M1 12s3-7 10-7 10 7 10 7-3 7-10 7-10-7-10-7z"></path>
                                <circle cx="12" cy="12" r="3"></circle>
                            </svg>
                        </button>
                    </div>
                </div>

                <button type="submit" style="background: #800000; color: #ffffff; font-weight: 700; border: none; padding: 11px; border-radius: 8px; cursor: pointer; margin-top: 6px; font-size: 13px; transition: background 0.15s ease; width: 100%;">
                    Update Password
                </button>
            </form>
        </div>

                <!-- STANDALONE COMPACT LOGOUT LANE BLOCK -->
        <div style="margin-top: 4px; margin-bottom: 80px; width: 100%; box-sizing: border-box;">
            <form method="POST" action="/logout" style="margin: 0; width: 100%;" onsubmit="return confirm('Are you sure you want to log out?')">
                @csrf
                <button type="submit" style="width: 100%; border: 1.5px solid #fca5a5; background: #fff5f5; color: #b91c1c; font-weight: 800; padding: 12px; border-radius: 10px; font-size: 13px; cursor: pointer; display: flex; align-items: center; justify-content: center; gap: 8px; box-sizing: border-box; transition: background 0.15s ease;">
                    <svg xmlns="http://w3.org" viewBox="0 0 512 512" style="width: 14px; height: 14px; fill: #b91c1c;">
                        <path d="M377.9 105.9L500.7 228.7c7.2 7.2 11.3 17.1 11.3 27.3s-4.1 20.1-11.3 27.3L377.9 406.1c-6.4 6.4-15 9.9-24 9.9c-18.7 0-33.9-15.2-33.9-33.9l0-62.1-128 0c-17.7 0-32-14.3-32-32l0-64c0-17.7 14.3-32 32-32l128 0 0-62.1c0-18.7 15.2-33.9 33.9-33.9c9 0 17.6 3.6 24 9.9zM160 96L96 96c-17.7 0-32 14.3-32 32l0 256c0 17.7 14.3 32 32 32l64 0c17.7 0 32 14.3 32 32s-14.3 32-32 32l-64 0c-53 0-96-43-96-96L0 128C0 75 43 32 96 32l64 0c17.7 0 32 14.3 32 32s-14.3 32-32 32l-64 0c-53 0-96-43-96-96L0 128C0 75 43 32 96 32l64 0c17.7 0 32 14.3 32 32s-14.3 32-32 32z"/>
                    </svg>
                    Logout
                </button>
            </form>
        </div>
    </div> <!-- Explicit closing tag for your main profileScreen envelope container -->

    <!-- MENU TAB -->

    <div id="menuScreen">

        <section class="storefront-intro" aria-labelledby="storefrontTitle">
            <div class="storefront-intro-copy">
                <span class="storefront-eyebrow">Fresh from our kitchen</span>
                <h1 id="storefrontTitle">Good food, made for sharing.</h1>
                <p>Browse our menu and find something everyone will love.</p>
            </div>
            <div class="storefront-item-count" aria-label="{{ $menuItems->count() }} menu items available">
                <strong>{{ $menuItems->count() }}</strong>
                <span>{{ \Illuminate\Support\Str::plural('dish', $menuItems->count()) }} to explore</span>
            </div>
        </section>

        <div class="customer-menu-tools">
            <div class="customer-search">
                <svg class="customer-search-icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" aria-hidden="true">
                    <circle cx="11" cy="11" r="7"></circle>
                    <path d="m20 20-4-4"></path>
                </svg>
                <input type="search" id="menuSearch" placeholder="Search dishes..." oninput="searchCustomerMenu()" aria-label="Search menu">
            </div>
            <div class="customer-menu-result-count" id="customerMenuResultCount" aria-live="polite">
                Showing {{ $menuItems->count() }} {{ \Illuminate\Support\Str::plural('dish', $menuItems->count()) }}
            </div>
        </div>

        <div class="category-tabs" role="group" aria-label="Filter menu by category">
            <button class="category-btn active" data-category="all" onclick="filterCustomerMenu('all',this)">
                All
            </button>
            @foreach($categories as $category)
                <button class="category-btn" data-category="{{ $category->slug }}" onclick="filterCustomerMenu('{{ $category->slug }}',this)">
                    {{ $category->name }}
                </button>
            @endforeach
        </div>

        <div class="customer-menu-list">
            @foreach($menuItems as $item)
                <div
                    class="customer-menu-card {{ !$item->status ? 'not-available' : '' }}"
                    data-category="{{ $item->category->slug }}"
                    data-name="{{ strtolower($item->name) }}"
                    onclick="openMenuDetail(
                        '{{ asset('storage/'.$item->image_path) }}',
                        '{{ addslashes($item->name) }}',
                        '{{ addslashes($item->capacity) }}',
                        `{!! nl2br(e($item->description)) !!}`,
                        '{{ number_format($item->price,2) }}',
                        '{{ $item->id }}',
                        '{{ $item->status }}'    
                    )">

                    <!-- Image container with explicit zoom mask controls -->
                    <div class="menu-card-img-container">
                        @if(!$item->status)
                            <div class="not-available-badge">NOT AVAILABLE</div>
                        @endif
                        <img src="{{ asset('storage/'.$item->image_path) }}" alt="{{ $item->name }}" class="food-display-photo">
                    </div>

                    <!-- Text metadata details row card body -->
                    <div class="customer-card-body">
                        <div class="card-meta-top">
                            <h3>{{ $item->name }}</h3>
                            <span class="customer-capacity">{{ $item->capacity }}</span>
                        </div>

                        <p class="menu-card-brief-desc">
                            {{ Str::limit($item->description, 45, '...') }}
                        </p>

                        <div class="card-meta-price-row">
                            <div class="customer-price">₱{{ number_format($item->price,2) }}</div>

                            @if($item->status)
                                <form method="POST" action="/cart/add/{{ $item->id }}" style="margin: 0; padding: 0;">
                                    @csrf
                                    <button type="submit" class="add-cart-btn" aria-label="Add {{ $item->name }} to cart" onclick="event.stopPropagation();">
                                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" aria-hidden="true">
                                            <path d="M12 5v14M5 12h14"></path>
                                        </svg>
                                        <span>Add</span>
                                    </button>
                                </form>
                            @else
                                <!-- Restored your preferred phrasing label here -->
                                <span class="sold-out-gray-text">Not Available</span>
                            @endif

                        </div>
                    </div>

                </div>
            @endforeach
        </div>
        <div class="customer-menu-empty" id="customerMenuEmpty" style="display: none;">
            <span class="customer-empty-icon" aria-hidden="true">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24">
                    <circle cx="11" cy="11" r="7"></circle>
                    <path d="m20 20-4-4"></path>
                </svg>
            </span>
            <h2>No dishes found</h2>
            <p>Try another search or choose a different category.</p>
        </div>

    </div>

    <!-- CHECKOUT TAB -->

    <!-- View Customer Checkout Screen (Batch 1: Notices, Event Details & Recipient Information) -->
    <div id="checkoutScreen" style="display:none;">
        <form method="POST" action="/customer/place-order" enctype="multipart/form-data" class="checkout-container">
            @csrf

            <!-- 🌐 DYNAMIC LIVE GLOBAL POLICY TERMS NOTICE CONSOLE -->
            <div class="checkout-important-notice-box" style="background: #fff7ed; border: 1px solid #ffedd5; border-radius: 12px; padding: 16px; text-align: left; box-sizing: border-box; width: 100%;">
                <h4 style="margin: 0 0 8px 0; font-size: 14px; color: #c2410c; font-weight: 700; display: flex; align-items: center; gap: 6px;">
                    <svg xmlns="http://w3.org" viewBox="0 0 512 512" style="width: 16px; height: 16px; fill: #c2410c; flex-shrink: 0;">
                        <path d="M256 32c14.2 0 27.3 7.5 34.5 19.8l216 368c7.3 12.4 7.3 27.7 .2 40.1S486.3 480 472 480L40 480c-14.3 0-27.6-7.7-34.7-20.1s-7-27.8 .3-40.1l216-368C228.7 39.5 241.8 32 256 32zm0 128c-13.3 0-24 10.7-24 24l0 112c0 13.3 10.7 24 24 24s24-10.7 24-24l0-112c0-13.3-10.7-24-24-24zm32 224a32 32 0 1 0 -64 0 32 32 0 1 0 64 0z"/>
                    </svg>
                    Important Notice
                </h4>

                @if(isset($setting) && !empty($setting->checkout_policy_notice))
                    <!-- 🚀 LIVE FIELD SYSTEM: Displays whatever you save inside your admin dashboard live -->
                    <p style="margin: 0; padding-left: 6px; font-size: 12.5px; color: #4b5563; line-height: 1.6; text-align: left; font-weight: 500; white-space: pre-line;">
                        {!! e($setting->checkout_policy_notice) !!}
                    </p>
                @else
                    <!-- 💡 SMART AUTOMATED FALLBACK SYSTEM: Active default view whenever the admin dashboard textbox field is empty -->
                    <ul style="margin: 0; padding-left: 20px; font-size: 12.5px; color: #4b5563; line-height: 1.6; text-align: left;">
                        
                        <li style="margin-top: 4px; color: #b45309;">
                            <strong>Payment Rule:</strong> Send <strong>food price only</strong> via GCash. Pay the delivery fee <strong>directly to the rider</strong> upon arrival.
                        </li>

                        <li style="margin-top: 4px;">
                            <strong>Refunds & Changes:</strong> Cancellations must be made <strong>5 days</strong> before the event. For urgent changes, call <strong>0917-662-5430</strong>.
                        </li>
                    </ul>
                @endif
            </div>

            <!-- Event Details Card Block Container (Upgraded with Capacity Warnings) -->
            <div class="checkout-main">
            <div class="checkout-card" style="text-align: left;">
                <h3>Event Details</h3>
                
                <div class="checkout-field-grid two-col">
                
                <div class="form-group" style="display: flex; flex-direction: column; gap: 6px; margin-bottom: 14px; position: relative; width: 100%;">
                    <label style="font-size: 13px; font-weight: 700; color: #374151;">Select Event Date</label>
                    <input type="date" name="pickup_date" id="checkoutEventDate" style="padding: 11px; border: 1px solid #cccccc; border-radius: 8px; font-size: 14px; width: 100%; box-sizing: border-box;" required onchange="checkDateCapacity(this.value)">

                    <!-- Dynamic Warning Notice Placeholder (Fades in dynamically via JavaScript) -->
                    <div id="calendarCapacityNotice" style="display: none; margin-top: 8px; background: #fffbeb; border: 1px solid #fde68a; border-radius: 8px; padding: 10px; box-sizing: border-box;">
                        <p style="margin: 0; font-size: 12.5px; color: #78350f; font-weight: 700; line-height: 1.4;">
                            ⚠️ Date is Full
                        </p>
                        <p style="margin: 2px 0 0 0; font-size: 11.5px; color: #b45309; line-height: 1.3;">
                            You can still book, but please wait for admin approval.
                        </p>
                    </div>
                </div>

                <div class="form-group" style="display: flex; flex-direction: column; gap: 6px; width: 100%;">
                    <label style="font-size: 13px; font-weight: 700; color: #374151;">Select Pickup/Delivery Time</label>
                    <input type="time" name="pickup_time" style="padding: 11px; border: 1px solid #cccccc; border-radius: 8px; font-size: 14px; width: 100%; box-sizing: border-box;" required>
                </div>
                </div>
            </div>

            <!-- Order Type Card Block Container -->
            <div class="checkout-card" style="text-align: left;">
                <h3>Order Type</h3>
                <div class="order-type-grid">
                    <label class="order-type-option" style="font-size: 14px; cursor: pointer; color: #374151; font-weight: 600;">
                        <!-- Added onclick action -->
                        <input type="radio" name="order_type" value="pickup" checked onclick="handleOrderTypeChange('pickup')"> <span>Store Pickup (Rizal St., Brgy. Zone V Sogod So. Leyte. Across Metrobank)</span>
                    </label>
                    <label class="order-type-option" style="font-size: 14px; cursor: pointer; color: #374151; font-weight: 600;">
                        <!-- Added onclick action -->
                        <input type="radio" name="order_type" value="delivery" onclick="handleOrderTypeChange('delivery')"> <span>Delivery</span>
                    </label>
                </div>
            </div>

            <!-- Recipient Information Card Block Container (SMART AUTOFILL READY) -->
            <div class="checkout-card" style="text-align: left;">
                <h3>Your Information</h3>
                
                <div class="checkout-field-grid two-col">
                <div class="form-group" style="margin-bottom: 12px;">
                    <label for="recipient_name" style="font-size: 13px; font-weight: 700; color: #374151; display: block; margin-bottom: 4px;">Full Name</label>
                    <input type="text" id="recipient_name" name="recipient_name" value="{{ auth()->user()->name }}" placeholder="e.g., Juan Dela Cruz" style="padding: 10px; border: 1px solid #cccccc; border-radius: 8px; font-size: 14px; width: 100%; box-sizing: border-box;" required>
                </div>

                <div class="form-group" style="margin-bottom: 12px;">
                    <label for="recipient_contact" style="font-size: 13px; font-weight: 700; color: #374151; display: block; margin-bottom: 4px;">Contact Number</label>
                    <input type="text" id="recipient_contact" name="recipient_contact" value="{{ auth()->user()->phone ?? '' }}" placeholder="e.g., 09171234567" style="padding: 10px; border: 1px solid #cccccc; border-radius: 8px; font-size: 14px; width: 100%; box-sizing: border-box;" required>
                </div>
                </div>

                <div class="form-group" style="margin-bottom: 12px;">
                    <label for="address" style="font-size: 13px; font-weight: 700; color: #374151; display: block; margin-bottom: 4px;">Complete Address</label>
                    <textarea id="address" name="address" placeholder="Street Name, Barangay, City, Province" style="padding: 10px; border: 1px solid #cccccc; border-radius: 8px; font-size: 14px; width: 100%; min-height: 60px; box-sizing: border-box; font-family: inherit;" required>{{ auth()->user()->address ?? '' }}</textarea>
                </div>

                <div class="form-group">
                    <label for="landmark" style="font-size: 13px; font-weight: 700; color: #374151; display: block; margin-bottom: 4px;">Landmark</label>
                    <input type="text" id="landmark" name="landmark" value="{{ auth()->user()->landmark ?? '' }}" placeholder="e.g., Near Sogod Central School / Blue House" style="padding: 10px; border: 1px solid #cccccc; border-radius: 8px; font-size: 14px; width: 100%; box-sizing: border-box;" required>
                </div>
            </div>

            <div class="checkout-card" style="text-align: left;">
                <h3>Delivery Area</h3>
                <select id="deliveryArea" name="delivery_area_id" onchange="updateDeliveryFee()" style="padding: 11px; border: 1px solid #cccccc; border-radius: 8px; font-size: 14px; width: 100%; background: #ffffff;" required>
                    <option value="">Select Area</option>
                    @foreach($deliveryAreas as $area)
                        <option value="{{ $area->id }}" data-fee="{{ $area->delivery_fee }}">
                            {{ $area->area_name }}
                        </option>
                    @endforeach
                </select>
            </div>
            </div>

            <aside class="checkout-side">
            <!-- Order Financial Summary Card Container -->
            <div class="checkout-card checkout-summary-card" style="text-align: left;">
                <h3>Order Summary</h3>
                <div class="summary-row" style="display: flex; justify-content: space-between; font-size: 14px; margin-bottom: 8px; color: #4b5563;">
                    <span>Food Total</span>
                    <strong>₱{{ number_format($cartTotal,2) }}</strong>
                </div>
                <div class="summary-row" style="display: flex; justify-content: space-between; font-size: 14px; margin-bottom: 8px; color: #4b5563;">
                    <span>Delivery Fee</span>
                    <strong id="deliveryFee">₱0.00</strong>
                </div>
                <div class="summary-row total" style="display: flex; justify-content: space-between; font-size: 16px; font-weight: 700; padding-top: 10px; border-top: 1px solid #e2e8f0; color: #800000;">
                    <span>Grand Total</span>
                    <span id="grandTotal">₱{{ number_format($cartTotal,2) }}</span>
                </div>
            </div>

            <!-- =========================================================================
                💳 MODERNIZED PREMIUM GCASH GATEWAY CONTAINER (INLINE STYLED FOR SAFETY)
                ========================================================================= -->
            <div class="checkout-card" style="text-align: left; background: #ffffff; padding: 18px; border-radius: 14px; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.01); border: 1px solid #e2e8f0; box-sizing: border-box; width: 100%;">
                <h3>GCash Payment</h3>
                
                @if($setting && $setting->gcash_qr_image)
                    <img src="{{ asset('storage/'.$setting->gcash_qr_image) }}" class="checkout-qr" style="max-width: 180px; display: block; margin: 0 auto 14px auto; border-radius: 10px; border: 1px solid #e2e8f0; padding: 4px; background: #ffffff;">
                @endif

                <div class="gcash-info" style="text-align: center; background: #f8fafc; border: 1px dashed #cbd5e1; padding: 14px; border-radius: 10px; margin-bottom: 16px; font-size: 14px; color: #1e293b; box-sizing: border-box;">
                    <span style="font-weight: 500; color: #475569; display: block; margin-bottom: 2px;">Account Name</span>
                    <strong style="font-size: 15px; color: #0f172a;">{{ $setting->gcash_name }}</strong>
                    <div style="margin-top: 6px; padding-top: 6px; border-top: 1px dashed #e2e8f0;">
                        <span style="font-weight: 700; color: #2563eb; font-size: 16px; font-family: monospace; letter-spacing: 0.5px;">{{ $setting->gcash_number }}</span>
                    </div>
                </div>

                <div class="form-group" style="display: flex; flex-direction: column; gap: 6px; margin-bottom: 16px; width: 100%; box-sizing: border-box;">
                    <label style="font-size: 12.5px; font-weight: 700; color: #475569; text-align: left; padding-left: 2px;">GCash Reference Number</label>
                    <input type="text" name="reference_number" style="width: 100%; padding: 12px 16px; border: 1.5px solid #cbd5e1; border-radius: 10px; font-size: 14px; font-weight: 600; color: #1e293b; outline: none; background: #ffffff; box-sizing: border-box;" placeholder="Type the 13-digit reference number" required autocomplete="off">
                </div>

                <div class="form-group" style="display: flex; flex-direction: column; gap: 6px; margin-bottom: 10px; width: 100%; box-sizing: border-box;">
                    <label style="font-size: 12.5px; font-weight: 700; color: #475569; text-align: left; padding-left: 2px;">Upload Payment Receipt</label>
                    
                    <div style="width: 100%; position: relative; box-sizing: border-box;">
                        <!-- Hidden standard raw browser button -->
                        <input type="file" name="receipt_image" id="premiumReceiptFile" style="display: none;" accept="image/*" required onchange="handleReceiptUploadPreview(this)">
                        
                        <!-- 📦 ENFORCED INLINE DASHED BUTTON CARD (Guaranteed to render beautifully) -->
                        <label for="premiumReceiptFile" id="premiumUploadLabel" style="display: flex; flex-direction: column; align-items: center; justify-content: center; gap: 8px; width: 100%; padding: 20px 16px; background: #f8fafc; border: 2px dashed #cbd5e1; border-radius: 12px; cursor: pointer; box-sizing: border-box; transition: all 0.2s ease-in-out;">
                            <svg id="premiumUploadIcon" xmlns="http://w3.org" viewBox="0 0 384 512" style="width: 24px; height: 24px; fill: #64748b;">
                                <path d="M64 0C28.7 0 0 28.7 0 64V448c0 35.3 28.7 64 64 64H320c35.3 0 64-28.7 64-64V160H256c-17.7 0-32-14-32-31.7V0H64zM256 0V128H384L256 0zM216 288H280c13.3 0 24 10.7 24 24s-10.7 24-24 24H216v64c0 13.3-10.7 24-24 24s-24-10.7-24-24V336H104c-13.3 0-24-10.7-24-24s10.7-24 24-24h64V224c0-13.3 10.7-24 24-24s24 10.7 24 24v64z"/>
                            </svg>
                            <span id="premiumUploadText" style="font-size: 13.5px; font-weight: 700; color: #475569;">📄 Tap to Upload Receipt Slip</span>
                            <span id="premiumUploadSubtext" style="font-size: 11px; color: #94a3b8; font-weight: 500;">JPG, PNG, or Screenshot images accepted</span>
                        </label>
                    </div>
                </div>
            </div>

            <button type="submit" class="place-order-btn" style="width: 100%; background: #800000; color: white; border: none; padding: 14px; border-radius: 10px; font-size: 14px; font-weight: 700; cursor: pointer; transition: background 0.15s ease; box-shadow: 0 4px 12px rgba(128,0,25,0.15);">
                Place Order
            </button>
            <p class="checkout-secure-note">Double-check your event date, contact details, and GCash receipt before placing your order.</p>
            </aside>
        </form>
    </div>

    <!-- ORDERS TAB -->

    <!-- View Customer Tracker Screen (Batch 1: Collections & Rejection Blocks) -->
    <div id="trackerScreen" style="display:none;">
        <div class="tracker-container" style="max-width: 1200px; margin: 0 auto; padding: 15px; box-sizing: border-box; display: flex; flex-direction: column; gap: 20px;">
            
            @php
                // LIVE SYSTEM STANDARD: Set the cutoff point threshold to exactly 24 hours ago
                $liveCutoff = now()->subDay();

                // 1. ACTIVE ORDERS (All statuses EXCEPT completed or fully-refunded orders older than 24 hours)
                $activeOrders = $orders->filter(function($order) use ($liveCutoff) {
                    // Check if this record has already been safely optimized by your 30-day storage purge script
                    $isPurgedAsset = ($order->delivery_receipt_image === 'purged_to_save_space.jpg' || 
                                      $order->refund_receipt_image === 'purged_to_save_space.jpg');

                    // Retain on active screen if it is under 24 hours old AND has not been storage-purged yet
                    $isFinishedAndOld = ($order->order_status === 'completed' && ($order->updated_at->lt($liveCutoff) || $isPurgedAsset));
                    
                    // Retention Guard: Keep cancelled items on active screen until 24 hours post-refund or until purged
                    $isRefundedAndOld = (in_array($order->order_status, ['cancelled', 'rejected']) && 
                                         (in_array($order->payment_status, ['refunded', 'fraud_denied']) || $isPurgedAsset) && 
                                         ($order->updated_at->lt($liveCutoff) || $isPurgedAsset));

                    return !($isFinishedAndOld || $isRefundedAndOld);
                });

                // 2. ORDER HISTORY ARCHIVE (ONLY completed or fully-refunded orders older than 24 hours)
                $historicalOrders = $orders->filter(function($order) use ($liveCutoff) {
                    $isPurgedAsset = ($order->delivery_receipt_image === 'purged_to_save_space.jpg' || 
                                      $order->refund_receipt_image === 'purged_to_save_space.jpg');

                    $isFinishedAndOld = ($order->order_status === 'completed' && ($order->updated_at->lt($liveCutoff) || $isPurgedAsset));
                    
                    $isRefundedAndOld = (in_array($order->order_status, ['cancelled', 'rejected']) && 
                                         (in_array($order->payment_status, ['refunded', 'fraud_denied']) || $isPurgedAsset) && 
                                         ($order->updated_at->lt($liveCutoff) || $isPurgedAsset));

                    return ($isFinishedAndOld || $isRefundedAndOld);
                });
            @endphp

            <!-- ==========================================
                SECTION 1: ACTIVE ORDER PROGRESS TRACKERS
                ========================================== -->
            <div class="tracker-active-section">
                <h3 style="margin-top: 0; margin-bottom: 12px; font-size: 15px; font-weight: 700; color: #800000; text-align: left; text-transform: uppercase; letter-spacing: 0.5px;">Active Trackers</h3>
                
                @forelse($activeOrders as $order)
                    
                    <div class="tracker-card" style="margin-bottom: 15px; background: #ffffff; border: 1px solid #e2e8f0; border-radius: 12px; padding: 16px; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.02); text-align: left;">
                        
                        <!-- 1. Card Header Metadata Title Row -->
                        <div class="tracker-header" style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 4px;">
                            <h3 style="margin: 0; font-size: 15px; color: #1a202c; font-weight: 700; line-height: 1.4;">
                                @foreach($order->items as $item)
                                    {{ $item->item_name }}
                                    @if(!$loop->last) <br> @endif
                                @endforeach
                            </h3>
                            <span class="tracker-status" style="font-size: 11px; font-weight: 700; padding: 4px 8px; border-radius: 6px; background: #f1f5f9; color: #475569;">
                                {{ strtoupper($order->order_status) }}
                            </span>
                        </div>

                        <!-- 2. UPGRADED STEP: Explicit Tracking Number Display Block for Store Counter Search Verification -->
                        <div class="customer-card-tracking-line" style="margin-bottom: 12px; text-align: left;">
                            <span style="font-size: 11.5px; background: #f8fafc; border: 1px solid #e2e8f0; color: #800000; padding: 3px 8px; border-radius: 6px; font-weight: 700; font-family: monospace; display: inline-block; letter-spacing: 0.5px;">
                                #{{ $order->tracking_number }}
                            </span>
                        </div>

                        <!-- 3. Base Summary Parameter Rows -->
                        <div class="tracker-info" style="margin-bottom: 14px; font-size: 13px; color: #4a5568;">
                            <p style="margin: 4px 0;"><strong>Date:</strong> {{ \Carbon\Carbon::parse($order->pickup_date)->format('M d, Y') }}</p>
                            <p style="margin: 4px 0;"><strong>Total:</strong> ₱{{ number_format($order->total_amount, 2) }}</p>
                        </div>

                        <!-- PATH 1: REJECTIONS AND CANCELLATIONS NOTICES (Fixed Simple Feedback Phrasing) -->
                        @if($order->order_status === 'rejected' || $order->order_status === 'cancelled')
                            @php
                                $isRejectedByAdmin = $order->order_status === 'rejected';
                                $isRefundDone = $order->payment_status === 'refunded';
                            @endphp
                            
                            <div class="customer-rejection-alert" 
                                style="margin: 14px 0; padding: 14px; border-radius: 10px; box-sizing: border-box; text-align: left;
                                        background: {{ ($isRefundDone && !$isRejectedByAdmin) ? '#f0fdf4' : '#fff5f5' }}; 
                                        border: 1px solid {{ ($isRefundDone && !$isRejectedByAdmin) ? '#bbf7d0' : '#fecaca' }};">
                                
                                <p style="margin: 0 0 6px 0; font-size: 13.5px; font-weight: 700; display: flex; align-items: center; gap: 6px;
                                        color: {{ ($isRefundDone && !$isRejectedByAdmin) ? '#16a34a' : '#dc2626' }};">
                                    @if($isRejectedByAdmin && $isRefundDone)
                                        <svg class="tracker-inline-icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg> Date Full
                                    @elseif($isRejectedByAdmin)
                                        <svg class="tracker-inline-icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="10"/><line x1="15" y1="9" x2="9" y2="15"/><line x1="9" y1="9" x2="15" y2="15"/></svg> Rejected
                                    @elseif($isRefundDone)
                                        <svg class="tracker-inline-icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg> Refund Completed
                                    @else
                                        <svg class="tracker-inline-icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="10"/><line x1="15" y1="9" x2="9" y2="15"/><line x1="9" y1="9" x2="15" y2="15"/></svg> Cancelled
                                    @endif
                                </p>
                                
                                <p style="margin: 0; font-size: 12.5px; color: #4b5563; line-height: 1.4;">
                                    @if($isRejectedByAdmin)
                                        {{ $order->rejection_reason ?? 'We are sorry, but our kitchen is already full for this date. We sent your GCash refund back.' }}
                                    @elseif($isRefundDone)
                                        Refund completed. Please check your receipt below.
                                    @else
                                        {{ $order->rejection_reason ?? 'Your reservation was cancelled. Please wait for admin to send your refund.' }}
                                    @endif
                                </p>

                                @if($isRefundDone && $order->refund_receipt_image)
                                    <div style="border-top: 1px dashed {{ ($isRefundDone && !$isRejectedByAdmin) ? '#86efac' : '#fca5a5' }}; padding-top: 10px; margin-top: 10px;">
                                        <span style="font-size: 11px; color: #718096; display: block; margin-bottom: 6px; font-weight: 600;">
                                            Refund Ref: {{ $order->refund_reference_number }}
                                        </span>
                                        <button type="button" class="view-refund-slip-btn" 
                                                style="width: 100%; border: none; background: #800000; color: #ffffff; font-weight: 700; font-size: 12px; padding: 10px; border-radius: 6px; cursor: pointer; display: flex; align-items: center; justify-content: center; gap: 6px;"
                                                onclick="openReceipt('{{ asset('storage/'.$order->refund_receipt_image) }}')">
                                            <svg class="tracker-inline-icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/></svg> View Refund Slip
                                        </button>
                                    </div>
                                @endif
                            </div>
                        @endif

                        <!-- PATH 2: ACTIVE PROGRESS STEP TIMELINE TRACKER (Batch 2: Dynamic Pickup Steppers & Lockouts) -->
                        @if(!in_array($order->order_status, ['rejected', 'cancelled']))
                            
                            <!-- PATH 2: DYNAMIC ACTIVE PROGRESS STEP TIMELINE TRACKER -->
                            <div class="tracker-progress">
                                @if($order->delivery_type === 'pickup')
                                    <!-- ==========================================
                                        4-STEP TIMELINE LAYOUT FOR STORE PICKUPS
                                        ========================================== -->
                                    <div class="tracker-step {{ in_array($order->order_status, ['new','preparing','ready','completed']) ? 'active' : '' }}">
                                        <div class="tracker-circle"><svg class="tracker-step-icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg></div>
                                        <span>Verifying Payment</span>
                                    </div>
                                    <div class="tracker-line {{ in_array($order->order_status, ['preparing','ready','completed']) ? 'active' : '' }}"></div>
                                    
                                    <div class="tracker-step {{ in_array($order->order_status, ['preparing','ready','completed']) ? 'active' : '' }}">
                                        <div class="tracker-circle"><svg class="tracker-step-icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 2v7c0 1.1.9 2 2 2h4a2 2 0 0 0 2-2V2"/><path d="M7 2v20"/><path d="M21 15V2a5 5 0 0 0-5 5v6c0 1.1.9 2 2 2h3Zm0 0v7"/></svg></div>
                                        <span>Kitchen Prep</span>
                                    </div>
                                    <div class="tracker-line {{ in_array($order->order_status, ['ready','completed']) ? 'active' : '' }}"></div>
                                    
                                    <div class="tracker-step {{ in_array($order->order_status, ['ready','completed']) ? 'active' : '' }}">
                                        <div class="tracker-circle"><svg class="tracker-step-icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg></div>
                                        <span>Ready for Pickup</span>
                                    </div>
                                    <div class="tracker-line {{ $order->order_status == 'completed' ? 'active' : '' }}"></div>
                                    
                                    <div class="tracker-step {{ $order->order_status == 'completed' ? 'active' : '' }}">
                                        <div class="tracker-circle"><svg class="tracker-step-icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="10"/><path d="M8 14s1.5 2 4 2 4-2 4-2"/><line x1="9" y1="9" x2="9.01" y2="9"/><line x1="15" y1="9" x2="15.01" y2="9"/></svg></div>
                                        <span>Enjoy Your Food!</span>
                                    </div>
                                @else
                                    <!-- ==========================================
                                        5-STEP TIMELINE LAYOUT FOR HOME DELIVERIES
                                        ========================================== -->
                                    <div class="tracker-step {{ in_array($order->order_status, ['new','preparing','ready','delivery','completed']) ? 'active' : '' }}">
                                        <div class="tracker-circle"><svg class="tracker-step-icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg></div>
                                        <span>Verifying Payment</span>
                                    </div>
                                    <div class="tracker-line {{ in_array($order->order_status, ['preparing','ready','delivery','completed']) ? 'active' : '' }}"></div>
                                    
                                    <div class="tracker-step {{ in_array($order->order_status, ['preparing','ready','delivery','completed']) ? 'active' : '' }}">
                                        <div class="tracker-circle"><svg class="tracker-step-icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 2v7c0 1.1.9 2 2 2h4a2 2 0 0 0 2-2V2"/><path d="M7 2v20"/><path d="M21 15V2a5 5 0 0 0-5 5v6c0 1.1.9 2 2 2h3Zm0 0v7"/></svg></div>
                                        <span>Kitchen Prep</span>
                                    </div>
                                    <div class="tracker-line {{ in_array($order->order_status, ['ready','delivery','completed']) ? 'active' : '' }}"></div>
                                    
                                    <div class="tracker-step {{ in_array($order->order_status, ['ready','delivery','completed']) ? 'active' : '' }}">
                                        <div class="tracker-circle"><svg class="tracker-step-icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg></div>
                                        <span>Ready</span>
                                    </div>
                                    <div class="tracker-line {{ in_array($order->order_status, ['delivery','completed']) ? 'active' : '' }}"></div>
                                    
                                    <div class="tracker-step {{ in_array($order->order_status, ['delivery','completed']) ? 'active' : '' }}">
                                        <div class="tracker-circle"><svg class="tracker-step-icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="1" y="3" width="15" height="13"/><polygon points="16 8 20 8 23 11 23 16 16 16 16 8"/><circle cx="5.5" cy="18.5" r="2.5"/><circle cx="18.5" cy="18.5" r="2.5"/></svg></div>
                                        <span>Out For Delivery</span>
                                    </div>
                                    <div class="tracker-line {{ $order->order_status == 'completed' ? 'active' : '' }}"></div>
                                    
                                    <div class="tracker-step {{ $order->order_status == 'completed' ? 'active' : '' }}">
                                        <div class="tracker-circle"><svg class="tracker-step-icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="10"/><path d="M8 14s1.5 2 4 2 4-2 4-2"/><line x1="9" y1="9" x2="9.01" y2="9"/><line x1="15" y1="9" x2="15.01" y2="9"/></svg></div>
                                        <span>Enjoy Your Food!</span>
                                    </div>
                                @endif
                            </div>

                            <!-- CATERING FLOW: 5-DAY HEADROOM RETENTION & TRANS-PARENT LOCKOUT NOTICES -->
                            @php
                                $pickupDate = \Carbon\Carbon::parse($order->pickup_date);
                                $daysUntilEvent = now()->startOfDay()->diffInDays($pickupDate->startOfDay(), false);
                                
                                $canCancel = in_array($order->order_status, ['new', 'preparing']) && $daysUntilEvent >= 5;
                                $isLockedOut = in_array($order->order_status, ['new', 'preparing']) && $daysUntilEvent < 5;
                            @endphp

                            @if($canCancel)
                                <div class="tracker-cancel-action-row" style="margin-top: 18px; width: 100%;">
                                    <form method="POST" action="/customer/orders/{{ $order->id }}/cancel-reservation" onsubmit="return confirm('Are you sure you want to cancel this catering reservation? Your order will be cancelled immediately, and our admin team will process your GCash refund.')">
                                        @csrf
                                        <button type="submit" class="customer-cancel-btn" style="width: 100%; border: 1px solid #fecaca; background: #fff5f5; color: #dc2626; padding: 12px; border-radius: 10px; font-size: 13px; font-weight: 700; cursor: pointer; display: flex; align-items: center; justify-content: center; gap: 8px;">
                                            <svg xmlns="http://w3.org" viewBox="0 0 512 512" style="width: 14px; height: 14px; fill: #dc2626;"><path d="M256 512A256 256 0 1 0 256 0a256 256 0 1 0 0 512zM175 175c9.4-9.4 24.6-9.4 33.9 0l47 47 47-47c9.4-9.4 24.6-9.4 33.9 0s9.4 24.6 0 33.9l-47 47 47 47c9.4 9.4 9.4 24.6 0 33.9s-24.6 9.4-33.9 0l-47-47-47 47c-9.4 9.4-24.6 9.4-33.9 0s-9.4-24.6 0-33.9l47-47-47-47c-9.4-9.4-9.4-24.6 0-33.9z"/></svg>
                                            Cancel Catering Reservation
                                        </button>
                                    </form>
                                </div>
                            @elseif($isLockedOut)
                                <div class="tracker-lockout-notice-box" style="margin-top: 18px; width: 100%; background: #fffbeb; border: 1px solid #fde68a; border-radius: 10px; padding: 14px; box-sizing: border-box;">
                                    <p style="margin: 0; font-size: 12.5px; color: #78350f; font-weight: 500; line-height: 1.5;">
                                        <strong style="color: #b45309; font-size: 13.5px; display: flex; align-items: center; gap: 6px; margin-bottom: 4px;"><svg class="tracker-inline-icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="11" width="18" height="11" rx="2" ry="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg> Locked</strong>
                                        Cannot cancel within 5 days of the event. Please call or text <strong>0912-345-6789</strong> to talk to us.
                                    </p>
                                </div>
                            @endif
                        @endif

                    </div> <!-- Explicit closing brace tag matching your tracking-card envelope container room lines link -->

                    @empty
                        <div class="empty-card" style="background: #ffffff; border: 1px dashed #cccccc; padding: 24px; text-align: center; border-radius: 12px; color: #666; font-size: 14px;">
                            No active delivery orders currently tracking.
                        </div>
                @endforelse
            </div>

            @if($historicalOrders->count() > 0)
                <div class="tracker-history-section" style="margin-top: 10px; margin-bottom: 80px;">
                    <h3 style="margin-top: 0; margin-bottom: 12px; font-size: 15px; font-weight: 700; color: #555555; text-align: left; text-transform: uppercase; letter-spacing: 0.5px;">Order History</h3>
                    
                    <div class="tracker-history-list">
                        @foreach($historicalOrders as $order)
                            <div class="history-item-row" style="background: #ffffff; border: 1px solid #e2e8f0; border-radius: 12px; padding: 14px; display: flex; justify-content: space-between; align-items: center; box-shadow: 0 2px 4px rgba(0,0,0,0.02); text-align: left;">
                                <div>
                                    <div style="font-weight: 700; color: #2d3748; font-size: 14px; margin-bottom: 3px; line-height: 1.3;">
                                        @foreach($order->items as $item)
                                            {{ $item->item_name }}@if(!$loop->last), @endif
                                        @endforeach
                                    </div>
                                    
                                    <!-- DYNAMIC HISTORICAL METADATA STATUS LABELS (Safe Integration) -->
                                    <span style="font-size: 12px; color: #718096; display: block; margin-bottom: 2px;">
                                        @if($order->order_status === 'completed')
                                            {{ $order->delivery_type === 'pickup' ? 'Picked up on' : 'Delivered on' }}
                                        @elseif($order->order_status === 'rejected')
                                            Rejected on 
                                        @else
                                            Cancelled on 
                                        @endif
                                        {{ \Carbon\Carbon::parse($order->updated_at)->format('M d, Y h:i A') }}
                                    </span>

                                    <span style="font-size: 11px; background: #f1f5f9; color: #475569; padding: 2px 8px; border-radius: 6px; font-weight: 600;">
                                        #{{ $order->tracking_number }}
                                    </span>
                                </div>
                                
                                <!-- SAFE INTEGRATION: RIGHT-SIDE COLUMN DYNAMIC STATUS BADGES -->
                                <div style="text-align: right; flex-shrink: 0; padding-left: 10px; display: flex; flex-direction: column; align-items: flex-end; gap: 4px;">
                                    <strong style="color: {{ in_array($order->order_status, ['rejected', 'cancelled']) ? '#64748b' : '#16a34a' }}; font-size: 15px; display: block;">
                                        ₱{{ number_format($order->total_amount, 2) }}
                                    </strong>
                                    
                                    @if($order->order_status === 'completed')
                                        <span style="font-size: 10px; background: #d1fae5; color: #065f46; padding: 3px 8px; border-radius: 20px; font-weight: 700; text-transform: uppercase;">Completed</span>
                                    
                                    @elseif($order->order_status === 'cancelled')
                                        <!-- Displays Cancelled status with a soft red fill layout and a functioning receipt icon trigger -->
                                        <span style="font-size: 10px; background: #fee2e2; color: #b91c1c; padding: 3px 8px; border-radius: 20px; font-weight: 700; text-transform: uppercase; display: inline-flex; align-items: center; gap: 4px; {{ $order->payment_status === 'refunded' ? 'cursor: pointer;' : '' }}" 
                                              @if($order->payment_status === 'refunded') onclick="openReceipt('{{ asset('storage/'.$order->refund_receipt_image) }}')" @endif>
                                            Cancelled @if($order->payment_status === 'refunded')<svg class="history-badge-icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/></svg>@endif
                                        </span>
                                    
                                    @elseif($order->payment_status === 'refunded')
                                        <!-- Keeps Date Full badge layout purely for explicit admin-rejected slot configurations -->
                                        <span style="font-size: 10px; background: #fef3c7; color: #92400e; padding: 3px 8px; border-radius: 20px; font-weight: 700; text-transform: uppercase; cursor: pointer; display: inline-flex; align-items: center; gap: 4px;" onclick="openReceipt('{{ asset('storage/'.$order->refund_receipt_image) }}')">Date Full <svg class="history-badge-icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/></svg></span>
                                    
                                    @else
                                        <span style="font-size: 10px; background: #fee2e2; color: #991b1b; padding: 3px 8px; border-radius: 20px; font-weight: 700; text-transform: uppercase;">Rejected</span>
                                    @endif
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif

        </div>
    </div>

    <!-- Full-Screen Lightbox Pop-up Modal for View Refund Slip Proof Images -->
    <div id="customerReceiptModal" class="customer-receipt-lightbox" style="display: none;" onclick="closeReceiptModalWindow()">
        <div class="lightbox-wrapper-content" onclick="event.stopPropagation();">
            <button type="button" class="lightbox-close-x" onclick="closeReceiptModalWindow()">✕</button>
            <img id="lightboxReceiptImage" src="" alt="Sorry Refund Receipt is automatically deleted after 30 days to save storage space." style="width: 100%; max-height: 80vh; object-fit: contain; border-radius: 8px; background: #ffffff;">
        </div>
    </div>

    @if($cartItems->count())

    <div class="cart-floating-bar">

        <div class="cart-info">
            <span class="cart-floating-icon" aria-hidden="true">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24">
                    <path d="M3 3h2l2.1 10.1a2 2 0 0 0 2 1.6h8.8a2 2 0 0 0 1.9-1.4L22 7H6"></path>
                    <circle cx="10" cy="20" r="1"></circle>
                    <circle cx="18" cy="20" r="1"></circle>
                </svg>
            </span>
            <span class="cart-floating-copy">
                <strong>{{ $cartItems->sum('quantity') }} {{ \Illuminate\Support\Str::plural('item', $cartItems->sum('quantity')) }}</strong>
                <span>₱{{ number_format($cartTotal,2) }}</span>
            </span>
        </div>

        <button
            class="review-order-btn"
            onclick="openCartModal()">

            View cart
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" aria-hidden="true">
                <path d="m9 18 6-6-6-6"></path>
            </svg>

        </button>

    </div>

    @endif

    <div
        id="cartModal"
        class="cart-modal"
        role="dialog"
        aria-modal="true"
        aria-labelledby="cartModalTitle"
        onclick="if(event.target === this) closeCartModal();">

        <div class="cart-modal-content">

            <div class="cart-modal-header">
                <div>
                    <span class="cart-modal-eyebrow">Your selection</span>

                <h3 id="cartModalTitle">

                    Your cart

                </h3>
                    <p>{{ $cartItems->sum('quantity') }} {{ \Illuminate\Support\Str::plural('item', $cartItems->sum('quantity')) }} in your cart</p>
                </div>

                <button
                    type="button"
                    class="close-modal-btn"
                    aria-label="Close cart"
                    onclick="closeCartModal()">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" aria-hidden="true">
                        <path d="m18 6-12 12M6 6l12 12"></path>
                    </svg>
                </button>

            </div>

            @if($cartItems->isNotEmpty())
            <div class="cart-modal-items">
            @foreach($cartItems as $item)

            <div class="cart-item">

                <img
                    class="cart-item-image"
                    src="{{ asset('storage/'.$item->menuItem->image_path) }}"
                    alt="{{ $item->menuItem->name }}">

                <div class="cart-item-details">

                    <div class="cart-item-name">

                        {{ $item->menuItem->name }}

                    </div>

                    <div class="cart-item-price">

                        ₱{{ number_format(
                            $item->menuItem->price,
                            2
                        ) }}
                        each

                    </div>

                    <div class="cart-item-subtotal">

                        Subtotal:

                        ₱{{ number_format(
                            $item->menuItem->price
                            * $item->quantity,
                            2
                        ) }}

                    </div>

                    <div class="cart-controls">

                        <form
                            method="POST"
                            action="/cart/decrease/{{ $item->id }}">

                            @csrf

                            <button
                                type="submit"
                                class="qty-btn"
                                aria-label="Decrease quantity of {{ $item->menuItem->name }}">

                                −

                            </button>

                        </form>

                        <span class="qty-number">

                            {{ $item->quantity }}

                        </span>

                        <form
                            method="POST"
                            action="/cart/increase/{{ $item->id }}">

                            @csrf

                            <button
                                type="submit"
                                class="qty-btn"
                                aria-label="Increase quantity of {{ $item->menuItem->name }}">

                                +

                            </button>

                        </form>

                        <form
                            method="POST"
                            action="/cart/remove/{{ $item->id }}">

                            @csrf

                            <button
                                type="submit"
                                class="remove-btn"
                                aria-label="Remove {{ $item->menuItem->name }} from cart">

                                <svg
                                    xmlns="http://www.w3.org/2000/svg"
                                    viewBox="0 0 24 24"
                                    class="trash-icon"
                                    aria-hidden="true">

                                    <path d="M3 6h18M8 6V4h8v2m3 0-.9 14H5.9L5 6m5 4v6m4-6v6"/>

                                </svg>

                            </button>

                        </form>

                    </div>

                </div>

            </div>

            @endforeach
            </div>

            <div class="cart-modal-footer">
                <div class="cart-modal-total">
                    <span>Subtotal</span>
                    <strong>₱{{ number_format($cartTotal,2) }}</strong>
                </div>
                <p class="cart-modal-note">Delivery fees, if applicable, are calculated at checkout.</p>

            <button
                type="button"
                class="proceed-checkout-btn"
                onclick="
                    closeCartModal();
                    showCustomerTab('checkout');
                ">
                Continue to checkout
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" aria-hidden="true">
                    <path d="m9 18 6-6-6-6"></path>
                </svg>
            </button>
            </div>
            @else
                <div class="cart-empty-state">
                    <span class="cart-empty-icon" aria-hidden="true">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24">
                            <path d="M3 3h2l2.1 10.1a2 2 0 0 0 2 1.6h8.8a2 2 0 0 0 1.9-1.4L22 7H6"></path>
                            <circle cx="10" cy="20" r="1"></circle>
                            <circle cx="18" cy="20" r="1"></circle>
                        </svg>
                    </span>
                    <h4>Your cart is empty</h4>
                    <p>Add a dish from the menu and it will show up here.</p>
                    <button type="button" class="proceed-checkout-btn" onclick="closeCartModal()">Explore the menu</button>
                </div>
            @endif

        </div>

    </div>

    <div
        id="menuDetailModal"
        class="menu-detail-modal">

        <div class="menu-detail-content">

            <button
                class="close-detail-btn"
                onclick="closeMenuDetail()">

                ✕

            </button>

            <div class="modal-image-wrapper">
                <div id="modalBadgetContainer" class="not-available-badge" style="display: none;">
                    NOT AVAILABLE
                </div>
                <img
                    id="detailImage"
                    class="menu-detail-image">
            </div>

            <h2 id="detailName"></h2>

            <div
                id="detailCapacity"
                class="detail-capacity">

            </div>

            <div
                id="detailDescription"
                class="detail-description">

            </div>

            <div
                id="detailPrice"
                class="detail-price">

            </div>

            <form
                id="detailCartForm"
                method="POST">

                @csrf

                <button
                    type="submit"
                    class="detail-cart-btn">

                    Add To Cart

                </button>

            </form>

        </div>

    </div>

    <!-- BOTTOM NAV -->

    <div class="customer-bottom-nav">

        <button
            class="nav-btn active"
            onclick="showCustomerTab('menu',this)">
            
            <svg xmlns="http://w3.org" viewBox="0 0 448 512" class="nav-icon">
                <!-- Font Awesome Utensils (Menu) Vector Path -->
                <path d="M416 0C400 0 288 32 288 176V288c0 17.7 14.3 32 32 32h32V480c0 17.7 14.3 32 32 32s32-14.3 32-32V320h32c17.7 0 32-14.3 32-32V176C448 32 336 0 416 0zM96 0C78.3 0 64 14.3 64 32v96H48V32C48 14.3 33.7 0 16 0S0 14.3 0 32V240c0 44.2 35.8 80 80 80h16V480c0 17.7 14.3 32 32 32s32-14.3 32-32V320h16c44.2 0 80-35.8 80-80V32c0-17.7-14.3-32-32-32s-32 14.3-32 32v96H144V32c0-17.7-14.3-32-32-32z"/>
            </svg>
            <span>Menu</span>

        </button>

        <button
            class="nav-btn"
            onclick="showCustomerTab('checkout',this)">
            
            <svg xmlns="http://w3.org" viewBox="0 0 576 512" class="nav-icon">
                <!-- Font Awesome Credit Card (Checkout) Vector Path -->
                <path d="M64 64C28.7 64 0 92.7 0 128V384c0 35.3 28.7 64 64 64H512c35.3 0 64-28.7 64-64V128c0-35.3-28.7-64-64-64H64zm64 80c0-8.8 7.2-16 16-16H208c8.8 0 16 7.2 16 16v32c0 8.8-7.2 16-16 16H144c-8.8 0-16-7.2-16-16V144zm0 112c0-8.8 7.2-16 16-16H352c8.8 0 16 7.2 16 16v16c0 8.8-7.2 16-16 16H144c-8.8 0-16-7.2-16-16V256zm0 80c0-8.8 7.2-16 16-16H416c8.8 0 16 7.2 16 16v16c0 8.8-7.2 16-16 16H144c-8.8 0-16-7.2-16-16V336z"/>
            </svg>
            <span>Checkout</span>

        </button>

        <button
            class="nav-btn"
            onclick="showCustomerTab('tracker',this)">
            
            <svg xmlns="http://w3.org" viewBox="0 0 512 512" class="nav-icon">
                <!-- Font Awesome Map Location (Tracker) Vector Path -->
                <path d="M57.7 112.9C42.8 117.8 32 131.6 32 147.4V460.2c0 23.3 24.2 38.6 45.2 28.6L192 432 320 480l134.3-44.8c14.9-5 25.7-18.8 25.7-34.6V143.8c0-23.3-24.2-38.6-45.2-28.6L320 160 192 112 57.7 112.9zM256 128L384 176V368L256 320V128zM128 144v192l-64-21.3V160l64-16zM448 352l-64 21.3V192l64-16V352z"/>
            </svg>
            <span>Tracker</span>

        </button>

    </div>


</div>

<script>

    function showCustomerTab(tab, btn = null) {
        // 1. Hide all existing customer screen view wrappers
        document.getElementById('menuScreen').style.display = 'none';
        document.getElementById('checkoutScreen').style.display = 'none';
        document.getElementById('trackerScreen').style.display = 'none';
        
        const profileView = document.getElementById('profileScreen');
        if (profileView) profileView.style.display = 'none';

        // 2. Open up and display your selected target screen view
        if (tab === 'menu') {
            document.getElementById('menuScreen').style.display = 'block';
        }
        if (tab === 'checkout') {
            document.getElementById('checkoutScreen').style.display = 'block';
        }
        if (tab === 'tracker') {
            document.getElementById('trackerScreen').style.display = 'block';
        }
        if (tab === 'profile' && profileView) {
            profileView.style.display = 'flex'; // Uses flex to center card stacks neatly
        }

        // 3. Manage active navigation highlight boundaries
        document.querySelectorAll('.nav-btn').forEach(item => item.classList.remove('active'));

        if (btn) {
            btn.classList.add('active');
        } else {
            // If clicked via your header bubble link, try to highlight its matching nav row button if one exists
            let lowerNavBtn = document.querySelector(`.customer-bottom-nav .nav-btn[onclick*="${tab}"]`);
            if (lowerNavBtn) lowerNavBtn.classList.add('active');
        }

        // 🚀 4. DYNAMIC PERSISTENCE LAYER: Writes your active tab straight into the address bar parameters!
        window.history.pushState({}, '', '?tab=' + tab);
    }

    /**
     * Toggles visibility for customer password fields and handles stroke-style SVG path displays.
     */
    function toggleCustomerPasswordVisibility(inputId, buttonElement) {
        const targetInput = document.getElementById(inputId);
        if (!targetInput) return;

        const slashIcon = buttonElement.querySelector('.slash-icon');
        const openIcon  = buttonElement.querySelector('.open-icon');

        if (targetInput.type === "password") {
            targetInput.type = "text";
            if (slashIcon) slashIcon.style.display = 'none';
            if (openIcon)  openIcon.style.display = 'block';
        } else {
            targetInput.type = "password";
            if (slashIcon) slashIcon.style.display = 'block';
            if (openIcon)  openIcon.style.display = 'none';
        }
    }

    // BROWSER LIFECYCLE LISTENER: Triggers automatically on page reload and form submissions
    window.addEventListener('DOMContentLoaded', function() {
        const urlParams = new URLSearchParams(window.location.search);
        const activeTab = urlParams.get('tab');

        if (activeTab && (activeTab === 'menu' || activeTab === 'checkout' || activeTab === 'tracker' || activeTab === 'profile')) {
            const simulatedBtn = document.querySelector(`.customer-bottom-nav .nav-btn[onclick*="${activeTab}"]`);
            showCustomerTab(activeTab, simulatedBtn);
        } else {
            const menuBtn = document.querySelector('.customer-bottom-nav .nav-btn');
            showCustomerTab('menu', menuBtn);
        }

        applyCustomerMenuFilters();
    });

    function filterCustomerMenu(category,btn)
    {
        document
            .querySelectorAll('.category-btn')
            .forEach(item =>
                item.classList.remove('active'));

        if (btn) {
            btn.classList.add('active');
        } else {
            const categoryButton = document.querySelector(`.category-btn[data-category="${category}"]`);
            if (categoryButton) categoryButton.classList.add('active');
        }

        applyCustomerMenuFilters();
    }

    function searchCustomerMenu()
    {
        applyCustomerMenuFilters();
    }

    function applyCustomerMenuFilters()
    {
        const searchInput = document.getElementById('menuSearch');
        const activeCategory = document.querySelector('.category-btn.active')?.dataset.category || 'all';
        const searchTerm = searchInput ? searchInput.value.trim().toLowerCase() : '';
        const cards = document.querySelectorAll('.customer-menu-card');
        let visibleCount = 0;

        cards.forEach(card => {
            const matchesCategory = activeCategory === 'all' || card.dataset.category === activeCategory;
            const matchesSearch = (card.dataset.name || '').includes(searchTerm);
            const isVisible = matchesCategory && matchesSearch;

            card.style.display = isVisible ? '' : 'none';
            if (isVisible) visibleCount++;
        });

        const resultCount = document.getElementById('customerMenuResultCount');
        if (resultCount) {
            resultCount.textContent = `Showing ${visibleCount} ${visibleCount === 1 ? 'dish' : 'dishes'}`;
        }

        const emptyState = document.getElementById('customerMenuEmpty');
        if (emptyState) {
            emptyState.style.display = visibleCount === 0 ? 'flex' : 'none';
        }
    }

    window.onload = function(){

        const params = new URLSearchParams(
            window.location.search
        );

        const tab =
            params.get('tab') || 'menu';

        showCustomerTab(tab);

        document
            .querySelectorAll('.nav-btn')
            .forEach(btn => {

                if(
                    btn.dataset.tab === tab
                ){
                    btn.classList.add('active');
                }

            });

        if(tab === 'cart')
        {
            openCartModal();
        }
    }
    
    function openCartModal()
    {
        document.getElementById('cartModal').style.display = 'flex';
        document.body.classList.add('cart-modal-open');
    }

    function closeCartModal()
    {
        document.getElementById('cartModal').style.display = 'none';
        document.body.classList.remove('cart-modal-open');
    }

    document.addEventListener('keydown', function(event) {
        if (event.key === 'Escape' && document.getElementById('cartModal').style.display === 'flex') {
            closeCartModal();
        }
    });

    function updateDeliveryFee()
    {
        let area = document.getElementById('deliveryArea');

        let fee =
            parseFloat(
                area.options[
                    area.selectedIndex
                ].dataset.fee || 0
            );

        let cartTotal =
            {{ $cartTotal }};

        document
            .getElementById('deliveryFee')
            .innerText =
            '₱' + fee.toFixed(2);

        document
            .getElementById('grandTotal')
            .innerText =
            '₱' + (cartTotal + fee).toFixed(2);
    }

    function openMenuDetail(
        image,
        name,
        capacity,
        description,
        price,
        id,
        status
    )
    {
        document.getElementById(
            'detailImage'
        ).src = image;

        document.getElementById(
            'detailName'
        ).innerText = name;

        document.getElementById(
            'detailCapacity'
        ).innerText = capacity;

        document.getElementById(
            'detailDescription'
        ).innerHTML = description;

        document.getElementById(
            'detailPrice'
        ).innerText = '₱' + price;

        document.getElementById(
            'detailCartForm'
        ).action =
            '/cart/add/' + id;

        const modalBtn = document.querySelector('.detail-cart-btn');
        const modalImage = document.getElementById('detailImage');
        const modalBadge = document.getElementById('modalBadgetContainer');

        if (status == '1') {
            modalBtn.disabled = false;
            modalBtn.innerText = 'Add To Cart';
            modalBtn.style.background = '#FFBF00';
            modalBtn.style.cursor = 'pointer';
            
            modalImage.style.filter = 'none';
            modalImage.style.transform = 'scale(1)';
            modalBadge.style.display = 'none';
        } else {
            modalBtn.disabled = true;
            modalBtn.innerText = 'Not Available';
            modalBtn.style.background = '#cccccc';
            modalBtn.style.cursor = 'not-allowed';
            
            modalImage.style.filter = 'blur(3px)';
            modalImage.style.transform = 'scale(1.05)';
            modalBadge.style.display = 'block';
        }

        document.getElementById(
            'menuDetailModal'
        ).style.display = 'flex';

    }

    function closeMenuDetail()
    {
        document.getElementById(
            'menuDetailModal'
        ).style.display = 'none';
    }

    function openReceipt(imagePath) {
        // 1. Inject the selected file upload asset path directly into your canvas image tag
        const imagePlaceholder = document.getElementById('lightboxReceiptImage');
        imagePlaceholder.src = imagePath;
        
        // 2. Open up our clean, centralized alignment backdrop layer overlay
        document.getElementById('customerReceiptModal').style.display = 'flex';
    }

    function closeReceiptModalWindow() {
        // Hide overlay view layer safely
        document.getElementById('customerReceiptModal').style.display = 'none';
    }

    function handleReceiptUploadPreview(fileInputElement) {
        const uploadBoxLabel = document.getElementById('premiumUploadLabel');
        const uploadBoxText  = document.getElementById('premiumUploadText');
        const uploadBoxSub   = document.getElementById('premiumUploadSubtext');
        const uploadBoxIcon  = document.getElementById('premiumUploadIcon');

        if (!uploadBoxLabel || !uploadBoxText || !fileInputElement) return;

        if (fileInputElement.files && fileInputElement.files.length > 0) {
            // Extract file name from upload stream parameters securely
            const selectedFileName = fileInputElement.files[0].name;

            // Transform the card container instantly into a vivid green success field
            uploadBoxLabel.style.background = "#f0fdf4";
            uploadBoxLabel.style.borderColor = "#16a34a";
            uploadBoxLabel.style.borderStyle = "solid";
                        
            uploadBoxText.style.color = "#15803d";
            uploadBoxText.innerText = "✅ Receipt Attached!";
                        
            uploadBoxSub.style.color = "#166534";
            uploadBoxSub.innerText = selectedFileName;
                        
            uploadBoxIcon.style.fill = "#16a34a";
        } else {
            // Reset perfectly back to standard neutral baseline parameters
            uploadBoxLabel.style.background = "#f8fafc";
            uploadBoxLabel.style.borderColor = "#cbd5e1";
            uploadBoxLabel.style.borderStyle = "dashed";
                        
            uploadBoxText.style.color = "#475569";
            uploadBoxText.innerText = "📄 Tap to Upload Receipt Slip";
                        
            uploadBoxSub.style.color = "#94a3b8";
            uploadBoxSub.innerText = "JPG, PNG, or Screenshot images accepted";
                        
            uploadBoxIcon.style.fill = "#64748b";
        }
    }

    // 🌐 BIND BACKEND COLLECTIONS TO CLIENT VARIABLES
    const dateCapacityMatrix = @json($busyDatesCollection ?? []);
    const blackoutDatesMatrix = @json($blackoutDatesCollection ?? []); // Pulls your active dashboard hard-locks

    // ⏰ BASELINE VISUAL LOCK: Only block past dates (yesterday and older) so today stays fully clickable!
    document.addEventListener('DOMContentLoaded', function() {
        const dateFieldInput = document.getElementById('checkoutEventDate');
        if (dateFieldInput) {
            const today = new Date();
            const year = today.getFullYear();
            const month = String(today.getMonth() + 1).padStart(2, '0');
            const day = String(today.getDate()).padStart(2, '0');
            
            // This leaves today, tomorrow, and all future dates fully bright and choosable inside the calendar grid
            dateFieldInput.min = `${year}-${month}-${day}`;
        }
    });

    /**
     * 3-Layer Protection Monitor: Checks for Rolling Rush Hours, Hard Blackouts, and Capacity Ceilings.
     */
    function checkDateCapacity(selectedDate) {
        const noticeBox = document.getElementById('calendarCapacityNotice');
        const dateFieldInput = document.getElementById('checkoutEventDate');

        if (!noticeBox || !dateFieldInput) return;
        if (!selectedDate) {
            noticeBox.style.display = 'none';
            return;
        }

        // ⏰ LAYER 1: AUTOMATED 2-DAY ROLLING RUSH WINDOW PROTECTION (Short & Clickable Version)
        const today = new Date();
        today.setHours(0, 0, 0, 0);

        const chosenDate = new Date(selectedDate);
        chosenDate.setHours(0, 0, 0, 0);

        const timeDiff = chosenDate.getTime() - today.getTime();
        const daysDifference = Math.ceil(timeDiff / (1000 * 3600 * 24));

        // Intercepts selections on Today (0), Tomorrow (1), and Next Day (2) instantly
        if (daysDifference >= 0 && daysDifference <= 2) {
            noticeBox.style.display = 'block';
            noticeBox.style.background = '#fff5f5'; 
            noticeBox.style.border = '1px solid #feb2b2';
            
            noticeBox.innerHTML = `
                <p style="margin: 0; font-size: 12.5px; color: #9b2c2c; font-weight: 800; line-height: 1.4;">
                    ⚠️ Last-Minute Rush Booking Request?
                </p>
                <p style="margin: 4px 0 0 0; font-size: 11.5px; color: #c53030; line-height: 1.4; font-weight: 600; font-family: 'Georgia', serif;">
                    We accept rush catering orders via direct phone call or Facebook Messenger only! Please contact us at <strong style="color: #9b2c2c; font-size: 12px;">0917-662-5430</strong> or message our official page so  we can verify our ingredient availability.
                </p>
            `;
            
            dateFieldInput.style.borderColor = '#e53e3e';
            dateFieldInput.style.background = '#fff5f5';
            dateFieldInput.value = ''; // Wipes the manual entry instantly so they cannot submit the form
            return;
        }

        // 🛑 LAYER 2: ABSOLUTE BLACKOUT HARD-LOCK PROTECTION (Your Original Logic)
        if (blackoutDatesMatrix[selectedDate]) {
            const reasonMessage = blackoutDatesMatrix[selectedDate];
            
            noticeBox.style.display = 'block';
            noticeBox.style.background = '#fef2f2'; 
            noticeBox.style.border = '1px solid #fca5a5';
            
            noticeBox.innerHTML = `
                <p style="margin: 0; font-size: 12.5px; color: #991b1b; font-weight: 800; line-height: 1.4;">
                    🚫 Date Unavailable
                </p>
                <p style="margin: 2px 0 0 0; font-size: 11.5px; color: #dc2626; line-height: 1.3; font-weight: 600;">
                    ${reasonMessage}
                </p>
            `;
            
            dateFieldInput.style.borderColor = '#dc2626'; 
            dateFieldInput.style.background = '#fef2f2';
            dateFieldInput.value = ''; 
            return;
        }

        // ⚠️ LAYER 3: SOFT CAPACITY OVER-LIMIT WARNINGS (Your Original Logic)
        if (dateCapacityMatrix[selectedDate] === 'full') {
            noticeBox.style.display = 'block';
            noticeBox.style.background = '#fffbeb'; 
            noticeBox.style.border = '1px solid #fde68a';
            
            noticeBox.innerHTML = `
                <p style="margin: 0; font-size: 12.5px; color: #78350f; font-weight: 700; line-height: 1.4;">
                    ⚠️ Date is Full
                </p>
                <p style="margin: 2px 0 0 0; font-size: 11.5px; color: #b45309; line-height: 1.3;">
                    You can still book, but please wait for admin approval.
                </p>
            `;
            
            dateFieldInput.style.borderColor = '#d97706'; 
            dateFieldInput.style.background = '#fef8ec';
        } else {
            // Resets all alert components back to baseline normal clean styles
            noticeBox.style.display = 'none';
            dateFieldInput.style.borderColor = '#cccccc';
            dateFieldInput.style.background = '#ffffff';
        }
    }

    function handleOrderTypeChange(type) {
        const deliveryDropdown = document.getElementById('deliveryArea');
        const deliveryFeeLabel = document.getElementById('deliveryFee');
        const grandTotalLabel = document.getElementById('grandTotal');
        
        // Store your raw food total value from the blade variable securely
        const baseFoodTotal = parseFloat("{{ $cartTotal }}");

        if (!deliveryDropdown) return;

        if (type === 'pickup') {
            // 1. Reset dropdown choice and lock it down completely
            deliveryDropdown.value = "";
            deliveryDropdown.disabled = true;
            deliveryDropdown.style.background = "#f1f5f9"; // Soft gray locked out look
            deliveryDropdown.style.color = "#94a3b8";
            deliveryDropdown.removeAttribute('required'); // Stop browser from demanding input

            // 2. Wipe out the delivery fees and reset totals cleanly to 0
            if (deliveryFeeLabel) deliveryFeeLabel.innerText = "₱0.00";
            if (grandTotalLabel) grandTotalLabel.innerText = "₱" + baseFoodTotal.toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
        } else {
            // 3. Unlock dropdown instantly for home delivery selections
            deliveryDropdown.disabled = false;
            deliveryDropdown.style.background = "#ffffff"; // Clear normal input look
            deliveryDropdown.style.color = "#000000";
            deliveryDropdown.setAttribute('required', 'required'); // Force selection again
        }
    }

    // CRUCIAL LIFE CYCLE RESET: Runs on window load to ensure it starts locked out by default
    window.addEventListener('DOMContentLoaded', function() {
        // If "Store Pickup" is checked by default on page mount, lock the fields instantly
        const selectedRadio = document.querySelector('input[name="order_type"]:checked');
        if (selectedRadio && selectedRadio.value === 'pickup') {
            handleOrderTypeChange('pickup');
        }
    });

    // ⏰ AUTOMATED 3-SECOND ALERT AUTO-HIDE ENGINE
    document.addEventListener("DOMContentLoaded", function() {
        // Targets all elements using the explicit alert class name
        const activeBannersList = document.querySelectorAll('.flash-alert-banner');
        
        activeBannersList.forEach(function(singleBanner) {
            // Wait for exactly 3000 milliseconds (3 seconds), then fade out smoothly
            setTimeout(() => {
                singleBanner.style.transition = "opacity 0.6s ease, transform 0.6s ease, margin 0.4s ease";
                singleBanner.style.opacity = "0";
                singleBanner.style.transform = "translateY(-15px)";
                
                // Remove the empty layout footprint 600ms after the fade ends
                setTimeout(() => {
                    singleBanner.remove();
                }, 600);
            }, 3000);
        });
    });

</script>

</body>
</html>