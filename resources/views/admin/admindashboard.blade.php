<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ILA ANJU Admin Dashboard</title>

    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>

<div class="admin-wrapper">
    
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

    <div class="admin-header">

        <div class="admin-brand">

            <img
                src="{{ asset('images/ilaanju.jpg') }}"
                alt="ILA ANJU">

            <div>

                <h1>ILA ANJU FOODS</h1>

                <p>Administration Panel</p>

            </div>

        </div>

        <div class="profile-avatar" onclick="showSection('profile')" style="cursor: pointer;">
            {{ strtoupper(substr(auth()->user()->name,0,1)) }}
        </div>
        
    </div>

    <!-- METRICS -->

    <div class="metrics-grid">

        <div class="metric-card">

            <h3>New Orders Today</h3>

            <h2>
                {{ $newOrdersToday }}
            </h2>

        </div>

        <div class="metric-card">

            <h3>Kitchen Orders</h3>

            <h2>
                {{ $kitchenOrders }}
            </h2>

        </div>

        <div class="metric-card">

            <h3>Revenue Today</h3>

            <h2>
                ₱{{ number_format($revenueToday,2) }}
            </h2>

        </div>

        <div class="metric-card">

            <h3>Reservations</h3>

            <h2>
                {{ $reservations }}
            </h2>

        </div>

    </div>

    <!-- =========================================================================
    👤 SECTION: STANDALONE MASTER ADMINISTRATOR PROFILE MANAGEMENT TERMINAL
    ========================================================================= -->
    <div id="profile" class="dashboard-section" style="display: none; flex-direction: column; gap: 20px; width: 100%; box-sizing: border-box; text-align: left;">
            
        <!-- Account Status Header Ribbon Card -->
        <div style="background: #ffffff; border: 1px solid #e2e8f0; border-left: 6px solid #800000; padding: 20px; border-radius: 12px; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.01); display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 12px; box-sizing: border-box; width: 100%;">
            <div>
                <span style="font-size: 11px; font-weight: 900; background: #800000; color: #ffffff; padding: 4px 10px; border-radius: 20px; text-transform: uppercase; letter-spacing: 0.5px;">Master Account Security</span>
                <h2 style="margin: 6px 0 2px 0; font-size: 22px; font-weight: 800; color: #0f172a;">{{ auth()->user()->name }}</h2>
                <span style="font-size: 13px; color: #64748b; font-weight: 500;">Admin Username: <strong style="font-family: monospace; color: #334155;">{{ auth()->user()->email }}</strong></span>
            </div>
            <div style="background: #f0fdf4; border: 1px solid #bbf7d0; padding: 10px 14px; border-radius: 8px; display: flex; align-items: center; gap: 6px;">
                <span style="display: inline-block; width: 8px; height: 8px; background: #16a34a; border-radius: 50%;"></span>
                <strong style="font-size: 13.5px; color: #16a34a; font-weight: 800; text-transform: uppercase; letter-spacing: 0.5px;">🛡️ Admin Connected</strong>
            </div>
        </div>

        <!-- Profile Credentials & Password Fields Grid Deck (FIXED & LOGOUT INCLUDED) -->
        <div style="display: flex; gap: 20px; width: 100%; flex-wrap: wrap; box-sizing: border-box;">
                
            <!-- CARD A: IDENTITY PROFILE CONTROL BOX -->
            <div style="flex: 1; min-width: 300px; background: #ffffff; border: 1px solid #e2e8f0; border-radius: 14px; padding: 22px; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.01); box-sizing: border-box; display: flex; flex-direction: column; justify-content: space-between;">
                <div>
                    <h3 style="margin-top: 0; margin-bottom: 4px; font-size: 15px; color: #800000; font-weight: 800; text-transform: uppercase; letter-spacing: 0.5px;">Admin Profile Information</h3>
                    <p style="margin: 0 0 18px 0; font-size: 12.5px; color: #64748b; line-height: 1.4; font-weight: 500;">Update your name and your login email address here.</p>
                    
                    <!-- 🛠️ RESTORED OPENING FORM TAG CORES LINK -->
                    <form method= "POST" action="/admin/profile/update-identity"style="margin: 0; display: flex; flex-direction: column; gap: 14px; flex-grow: 1; justify-content: space-between; height: 100%;">
                        @csrf
                        <div style="display: flex; flex-direction: column; gap: 5px;">
                            <label style="font-size: 12px; font-weight: 700; color: #475569;">Admin Name</label>
                            <input type="text" name="name" style="width:100%; padding:11px; border:1px solid #cbd5e1; border-radius:8px; font-size:14px; font-weight:600; box-sizing:border-box;" value="{{ auth()->user()->name }}" required autocomplete="off">
                        </div>

                        <div style="display: flex; flex-direction: column; gap: 5px;">
                            <label style="font-size: 12px; font-weight: 700; color: #475569;">System Login Username (Email)</label>
                            <input type="email" name="email" style="width:100%; padding:11px; border:1px solid #cbd5e1; border-radius:8px; font-size:14px; font-weight:600; box-sizing:border-box;" value="{{ auth()->user()->email }}" required autocomplete="off">
                        </div>

                        <button type="submit" style="background: #800000; color: #ffffff; font-weight: 700; border: none; padding: 12px; border-radius: 8px; cursor: pointer; font-size: 13.5px; transition: background 0.15s ease; width: 100%; margin-top: auto;">Save Profile Info</button>
                    </form>
                </div>
            </div>

            <!-- CARD B: RE-PASSWORD LAYER -->
            <div style="flex: 1; min-width: 300px; background: #ffffff; border: 1px solid #e2e8f0; border-radius: 14px; padding: 22px; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.01); box-sizing: border-box;">
                <h3 style="margin-top: 0; margin-bottom: 4px; font-size: 15px; color: #800000; font-weight: 800; text-transform: uppercase; letter-spacing: 0.5px;">Change Password</h3>
                <p style="margin: 0 0 18px 0; font-size: 12.5px; color: #64748b; line-height: 1.4; font-weight: 500;">Change your secret login password here to keep your account safe.</p>
                    
                <form method="POST" action="/admin/profile/update-password" style="margin: 0; display: flex; flex-direction: column; gap: 14px;">
                    @csrf
                    
                    <!-- 1. CURRENT PASSWORD FIELD -->
                    <div style="display: flex; flex-direction: column; gap: 5px; position: relative;">
                        <label style="font-size: 12px; font-weight: 700; color: #475569;">Current Password</label>
                        <div style="position: relative; display: flex; align-items: center; width: 100%;">
                            <input type="password" id="current_password" name="current_password" style="width:100%; padding:11px 44px 11px 11px; border:1px solid #cbd5e1; border-radius:8px; font-size:14px; box-sizing:border-box;" placeholder="••••••••" required>
                            <button type="button" onclick="toggleAdminPasswordVisibility('current_password', this)" style="position: absolute; right: 12px; background: none; border: none; cursor: pointer; padding: 0; margin: 0; display: flex; align-items: center; justify-content: center; height: 100%;">
                                <!-- Eye With Slash (Visible on Load) -->
                                <svg class="slash-icon" xmlns="http://w3.org" viewBox="0 0 24 24" style="width: 18px; height: 18px; fill: none; stroke: #64748b; stroke-width: 2; stroke-linecap: round; stroke-linejoin: round; display: block;">
                                    <path d="M9.88 9.88a3 3 0 1 0 4.24 4.24"></path>
                                    <path d="M10.73 5.08A10.43 10.43 0 0 1 12 5c7 0 10 7 10 7a13.16 13.16 0 0 1-1.67 2.68"></path>
                                    <path d="M6.61 6.61A13.52 13.52 0 0 0 2 12s3 7 10 7a9.74 9.74 0 0 0 5.39-1.61"></path>
                                    <line x1="2" y1="2" x2="22" y2="22"></line>
                                </svg>
                                <!-- Eye Open (Hidden on Load) -->
                                <svg class="open-icon" xmlns="http://w3.org" viewBox="0 0 24 24" style="width: 18px; height: 18px; fill: none; stroke: #64748b; stroke-width: 2; stroke-linecap: round; stroke-linejoin: round; display: none;">
                                    <path d="M1 12s3-7 10-7 10 7 10 7-3 7-10 7-10-7-10-7z"></path>
                                    <circle cx="12" cy="12" r="3"></circle>
                                </svg>
                            </button>
                        </div>
                    </div>

                    <!-- 2. NEW PASSWORD FIELD -->
                    <div style="display: flex; flex-direction: column; gap: 5px; position: relative;">
                        <label style="font-size: 12px; font-weight: 700; color: #475569;">New Password</label>
                        <div style="position: relative; display: flex; align-items: center; width: 100%;">
                            <input type="password" id="new_password" name="new_password" style="width:100%; padding:11px 44px 11px 11px; border:1px solid #cbd5e1; border-radius:8px; font-size:14px; box-sizing:border-box;" placeholder="Minimum 8 characters" required>
                            <button type="button" onclick="toggleAdminPasswordVisibility('new_password', this)" style="position: absolute; right: 12px; background: none; border: none; cursor: pointer; padding: 0; margin: 0; display: flex; align-items: center; justify-content: center; height: 100%;">
                                <svg class="slash-icon" xmlns="http://w3.org" viewBox="0 0 24 24" style="width: 18px; height: 18px; fill: none; stroke: #64748b; stroke-width: 2; stroke-linecap: round; stroke-linejoin: round; display: block;">
                                    <path d="M9.88 9.88a3 3 0 1 0 4.24 4.24"></path>
                                    <path d="M10.73 5.08A10.43 10.43 0 0 1 12 5c7 0 10 7 10 7a13.16 13.16 0 0 1-1.67 2.68"></path>
                                    <path d="M6.61 6.61A13.52 13.52 0 0 0 2 12s3 7 10 7a9.74 9.74 0 0 0 5.39-1.61"></path>
                                    <line x1="2" y1="2" x2="22" y2="22"></line>
                                </svg>
                                <svg class="open-icon" xmlns="http://w3.org" viewBox="0 0 24 24" style="width: 18px; height: 18px; fill: none; stroke: #64748b; stroke-width: 2; stroke-linecap: round; stroke-linejoin: round; display: none;">
                                    <path d="M1 12s3-7 10-7 10 7 10 7-3 7-10 7-10-7-10-7z"></path>
                                    <circle cx="12" cy="12" r="3"></circle>
                                </svg>
                            </button>
                        </div>
                    </div>

                    <!-- 3. CONFIRM NEW PASSWORD FIELD -->
                    <div style="display: flex; flex-direction: column; gap: 5px; position: relative;">
                        <label style="font-size: 12px; font-weight: 700; color: #475569;">Confirm New Password</label>
                        <div style="position: relative; display: flex; align-items: center; width: 100%;">
                            <input type="password" id="new_password_confirmation" name="new_password_confirmation" style="width:100%; padding:11px 44px 11px 11px; border:1px solid #cbd5e1; border-radius:8px; font-size:14px; box-sizing:border-box;" placeholder="Re-type new password" required>
                            <button type="button" onclick="toggleAdminPasswordVisibility('new_password_confirmation', this)" style="position: absolute; right: 12px; background: none; border: none; cursor: pointer; padding: 0; margin: 0; display: flex; align-items: center; justify-content: center; height: 100%;">
                                <svg class="slash-icon" xmlns="http://w3.org" viewBox="0 0 24 24" style="width: 18px; height: 18px; fill: none; stroke: #64748b; stroke-width: 2; stroke-linecap: round; stroke-linejoin: round; display: block;">
                                    <path d="M9.88 9.88a3 3 0 1 0 4.24 4.24"></path>
                                    <path d="M10.73 5.08A10.43 10.43 0 0 1 12 5c7 0 10 7 10 7a13.16 13.16 0 0 1-1.67 2.68"></path>
                                    <path d="M6.61 6.61A13.52 13.52 0 0 0 2 12s3 7 10 7a9.74 9.74 0 0 0 5.39-1.61"></path>
                                    <line x1="2" y1="2" x2="22" y2="22"></line>
                                </svg>
                                <svg class="open-icon" xmlns="http://w3.org" viewBox="0 0 24 24" style="width: 18px; height: 18px; fill: none; stroke: #64748b; stroke-width: 2; stroke-linecap: round; stroke-linejoin: round; display: none;">
                                    <path d="M1 12s3-7 10-7 10 7 10 7-3 7-10 7-10-7-10-7z"></path>
                                    <circle cx="12" cy="12" r="3"></circle>
                                </svg>
                            </button>
                        </div>
                    </div>

                    <button type="submit" style="background: #800000; color: #ffffff; font-weight: 700; border: none; padding: 12px; border-radius: 8px; cursor: pointer; margin-top: 6px; font-size: 13.5px; transition: background 0.15s ease; width: 100%;">Update Password</button>
                </form>
            </div>

        </div>

        <!-- 🚪 SECURITY COMPACT TERMINAL LOGOUT ENGINE -->
        <div style="margin-top: 18px; padding-top: 14px; border-top: 1px dashed #cbd5e1; width: 100%;">
            <form action="{{ route('logout') }}" method="POST" style="margin: 0; width: 100%;">
                @csrf
                <button type="submit" style="width: 100%; border: 1.5px solid #fca5a5; background: #fff5f5; color: #b91c1c; font-weight: 800; padding: 11px; border-radius: 8px; cursor: pointer; font-size: 13px; display: flex; align-items: center; justify-content: center; gap: 8px; box-sizing: border-box; transition: background 0.15s ease;">
                    <svg xmlns="http://w3.org" viewBox="0 0 512 512" style="width: 14px; height: 14px; fill: #b91c1c;">
                        <path d="M377.9 105.9L500.7 228.7c7.2 7.2 11.3 17.1 11.3 27.3s-4.1 20.1-11.3 27.3L377.9 406.1c-6.4 6.4-15 9.9-24 9.9c-18.7 0-33.9-15.2-33.9-33.9l0-62.1-128 0c-17.7 0-32-14.3-32-32l0-64c0-17.7 14.3-32 32-32l128 0 0-62.1c0-18.7 15.2-33.9 33.9-33.9c9 0 17.6 3.6 24 9.9zM160 96L96 96c-17.7 0-32 14.3-32 32l0 256c0 17.7 14.3 32 32 32l64 0c17.7 0 32 14.3 32 32s-14.3 32-32 32l-64 0c-53 0-96-43-96-96L0 128C0 75 43 32 96 32l64 0c17.7 0 32 14.3 32 32s-14.3 32-32 32z"/>
                    </svg>
                    Logout
                </button>
            </form>
        </div>

    </div>

    <!-- ORDERS -->

    <div id="orders" class="dashboard-section">
        <style>
            #orders { color: #0f172a; }
            #orders .capacity-calendar-card {
                padding: 22px !important;
                border-color: #e2e8f0 !important;
                border-radius: 16px !important;
                box-shadow: 0 4px 18px rgba(15,23,42,.04) !important;
            }
            #orders .capacity-calendar-card > div:first-child { padding-bottom: 14px !important; border-bottom: 1px solid #f1f5f9 !important; }
            #orders .orders-calendar-title { display: inline-flex; align-items: center; gap: 9px; color: #0f172a !important; font-size: 16px !important; font-weight: 800 !important; }
            #orders .orders-calendar-title svg { width: 19px; height: 19px; fill: none; stroke: #800000; stroke-width: 1.8; stroke-linecap: round; stroke-linejoin: round; }
            #orders .calendar-container-grid[style*="text-align: center"] { background: #f8fafc !important; border-radius: 9px !important; }
            #orders .calendar-day-box { min-height: 82px; border-radius: 9px !important; }
            #orders .calendar-day-box:not([data-date]) { border-radius: 9px !important; }
            #orders .calendar-tooltip-panel { border-color: #e2e8f0 !important; border-radius: 12px !important; box-shadow: 0 16px 32px rgba(15,23,42,.14) !important; }
            #orders .orders-management-header { display: flex; justify-content: space-between; align-items: center; gap: 16px; margin: 0 0 16px; }
            #orders .orders-management-title { margin: 0; color: #0f172a; font-size: 21px; font-weight: 800; letter-spacing: -.45px; }
            #orders .orders-management-caption { margin: 5px 0 0; color: #64748b; font-size: 12.5px; }
            #orders .orders-add-call-btn { min-height: 42px; flex: 0 0 auto; padding: 10px 15px !important; border-radius: 9px !important; box-shadow: 0 3px 8px rgba(128,0,0,.15); text-transform: none !important; transition: background .15s ease, transform .15s ease; }
            #orders .orders-add-call-btn:hover { background: #991b1b !important; transform: translateY(-1px); }
            #orders .orders-add-call-btn svg { width: 16px !important; height: 16px !important; }
            #orders .order-filters {
                display: flex !important; flex-direction: row !important; align-items: center; flex-wrap: wrap;
                gap: 10px !important; margin: 0 0 16px !important; padding: 12px;
                border: 1px solid #e2e8f0; border-radius: 12px; background: #fff;
            }
            #orders .order-filters input {
                width: auto !important; min-width: 180px; min-height: 40px; flex: 1 1 200px;
                padding: 9px 12px !important; border: 1px solid #cbd5e1 !important; border-radius: 8px !important;
                background: #fff; color: #0f172a; font-size: 13px;
            }
            #orders .order-filters input:focus { border-color: #800000 !important; outline: none; box-shadow: 0 0 0 3px rgba(128,0,0,.07); }
            #orders .order-filters button {
                min-height: 40px; padding: 9px 14px !important; border-radius: 8px !important;
                background: #800000; font-size: 12.5px; font-weight: 750; cursor: pointer;
            }
            #orders .order-filters > div { margin-left: auto; }
            #orders .clear-filter-btn { min-height: 40px; padding: 9px 13px !important; border: 1px solid #e2e8f0; border-radius: 8px !important; background: #f8fafc !important; color: #475569 !important; font-size: 12.5px; }
            #orders .clear-filter-btn:hover { background: #f1f5f9 !important; }
            #orders .order-tabs {
                display: flex; flex-wrap: nowrap; gap: 7px; margin: 0 0 18px; padding: 4px;
                overflow-x: auto; border: 1px solid #e2e8f0; border-radius: 11px; background: #f8fafc;
                scrollbar-width: thin; -webkit-overflow-scrolling: touch;
            }
            #orders .order-tabs button {
                flex: 0 0 auto; padding: 9px 13px; border: 1px solid transparent; border-radius: 8px;
                background: transparent; color: #64748b; font-size: 12px; font-weight: 700; white-space: nowrap;
                transition: color .15s ease, background .15s ease, box-shadow .15s ease;
            }
            #orders .order-tabs button.active { background: #fff; color: #800000; border-color: #f1d7d7; box-shadow: 0 1px 3px rgba(15,23,42,.06); }
            #orders .order-tabs button:hover:not(.active) { background: #eef2f7; color: #1e293b; }
            #orders .order-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(min(100%, 310px), 1fr)); align-items: stretch; gap: 16px; margin-top: 0; }
            #orders .order-card {
                display: flex; flex-direction: column; min-width: 0; margin: 0 !important; padding: 17px !important;
                border: 1px solid #e2e8f0 !important; border-radius: 14px !important; background: #fff;
                box-shadow: 0 2px 8px rgba(15,23,42,.035) !important; transition: border-color .16s ease, box-shadow .16s ease, transform .16s ease;
            }
            #orders .order-card:hover { border-color: #cbd5e1 !important; box-shadow: 0 10px 24px rgba(15,23,42,.07) !important; transform: translateY(-2px); }
            #orders .order-header { gap: 12px; padding-bottom: 12px; border-bottom: 1px solid #f1f5f9; }
            #orders .order-header h4 { margin: 0 0 4px; color: #0f172a; font-size: 13px; font-weight: 800; overflow-wrap: anywhere; }
            #orders .order-header small { color: #94a3b8; font-size: 11px; }
            #orders .status-badge { flex: 0 0 auto; padding: 6px 9px !important; border: 1px solid transparent; font-size: 9.5px !important; font-weight: 800 !important; letter-spacing: .35px; }
            #orders .status-new { background: #fff7ed; border-color: #fed7aa; color: #c2410c; }
            #orders .status-preparing { background: #eff6ff; border-color: #bfdbfe; color: #1d4ed8; }
            #orders .status-ready { background: #f5f3ff; border-color: #ddd6fe; color: #6d28d9; }
            #orders .status-delivery { background: #ecfdf5; border-color: #a7f3d0; color: #047857; }
            #orders .status-completed { background: #f0fdf4; border-color: #bbf7d0; color: #15803d; }
            #orders .status-cancelled, #orders .status-rejected { background: #fef2f2; border-color: #fecaca; color: #b91c1c; }
            #orders .customer-summary { align-items: flex-start; gap: 11px; margin-top: 13px !important; }
            #orders .customer-avatar { width: 42px; height: 42px; flex: 0 0 42px; border-radius: 12px; background: #fff1f2; color: #800000; font-size: 15px; }
            #orders .orders-customer-name { display: block; margin: 1px 0 5px; color: #0f172a; font-size: 14px; font-weight: 800; line-height: 1.35; }
            #orders .orders-customer-meta { display: block; margin-bottom: 7px; color: #64748b; font-size: 12px; font-weight: 600; }
            #orders .orders-fulfillment-type { display: inline-flex; align-items: center; gap: 6px; padding: 5px 8px; border-radius: 7px; font-size: 10.5px !important; font-weight: 750 !important; }
            #orders .orders-fulfillment-type svg, #orders .orders-inline-icon { width: 14px; height: 14px; flex: 0 0 14px; fill: none; stroke: currentColor; stroke-width: 1.8; stroke-linecap: round; stroke-linejoin: round; }
            #orders .progress-section { margin-top: 10px; padding: 11px; border: 1px solid #f1f5f9; border-radius: 10px; background: #f8fafc; }
            #orders .progress-top { margin-bottom: 8px; color: #64748b; font-size: 11px; font-weight: 700; }
            #orders .progress-top span:last-child { color: #334155; font-weight: 800; }
            #orders .mini-progress { height: 6px; background: #e2e8f0; }
            #orders .progress-completed { width: 100%; background: #16a34a; }
            #orders .progress-cancelled, #orders .progress-rejected { width: 100%; background: #dc2626; }
            #orders .payment-preview { margin-top: 12px; color: #64748b; font-size: 11px; }
            #orders .payment-preview > small { display: block; padding: 8px 10px; border: 1px solid #f1f5f9; border-radius: 8px; background: #fff; overflow-wrap: anywhere; }
            #orders .footer-actions { margin-top: auto !important; padding-top: 12px; }
            #orders .assigned-driver-indicator-box { border-radius: 9px !important; }
            #orders .order-card button { border-radius: 8px; }
            #orders .orders-empty-icon { display: inline-flex; margin-right: 5px; vertical-align: -3px; }
            #orders .orders-empty-icon svg { width: 15px; height: 15px; fill: none; stroke: currentColor; stroke-width: 1.8; stroke-linecap: round; stroke-linejoin: round; }
            @media (max-width: 700px) {
                #orders .orders-management-header { align-items: flex-start; }
                #orders .order-filters { align-items: stretch; }
                #orders .order-filters input { min-width: 100%; }
                #orders .order-filters button, #orders .order-filters > div, #orders .clear-filter-btn { width: 100%; }
                #orders .order-filters > div { margin-left: 0; }
                #orders .capacity-calendar-card { padding: 14px !important; }
            }
            @media (max-width: 460px) {
                #orders .orders-management-header { flex-direction: column; }
                #orders .orders-add-call-btn { width: 100%; justify-content: center; }
                #orders .order-grid { grid-template-columns: minmax(0, 1fr); }
                #orders .order-tabs button { padding: 8px 11px; }
            }
            @media (prefers-reduced-motion: reduce) { #orders .order-card, #orders .order-tabs button, #orders .orders-add-call-btn { transition: none; } #orders .order-card:hover, #orders .orders-add-call-btn:hover { transform: none; } }
        </style>

        <!-- CATERING RESERVATION CAPACITY CALENDAR VIEW WORKSPACE (Batch 1: Structural Setup & Styling) -->
        <style>
            /* Default Desktop Configuration Matrix Rules */
            .calendar-container-grid { display: grid; grid-template-columns: repeat(7, 1fr); gap: 8px; }
            .calendar-day-box { min-height: 80px; padding: 8px; font-size: 13.5px; }
            .calendar-header-day { font-size: 12px; padding: 8px 0; }
            .calendar-badge-indicator { font-size: 11px; padding: 2px 4px; margin-top: auto; }

            /* 📱 DYNAMIC MOBILE VIEW OVERRIDES (For small screens under 600px wide like iPhone) */
            @media screen and (max-width: 600px) {
                .capacity-calendar-card { padding: 12px !important; margin-bottom: 16px !important; }
                .calendar-container-grid { gap: 4px !important; }
                .calendar-header-day { font-size: 10px !important; padding: 4px 0 !important; }
                .calendar-day-box { min-height: 48px !important; padding: 4px !important; }
                .calendar-day-box span { font-size: 11px !important; }
                .calendar-badge-indicator { font-size: 9px !important; padding: 1px 2px !important; border-radius: 3px !important; line-height: 1 !important; letter-spacing: -0.3px !important; }
                .calendar-tooltip-panel { width: 250px !important; bottom: 55px !important; }
            }
        </style>

        <div class="capacity-calendar-card" style="background: #ffffff; border: 1px solid #e2e8f0; border-radius: 12px; padding: 20px; margin-bottom: 24px; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.02); text-align: left; box-sizing: border-box; width: 100%;">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 16px; border-bottom: 2px solid #f1f5f9; padding-bottom: 10px; flex-wrap: wrap; gap: 8px;">
                <h3 class="orders-calendar-title" style="margin: 0;">
                    <svg viewBox="0 0 24 24" aria-hidden="true"><rect x="3" y="5" width="18" height="16" rx="2"/><path d="M16 3v4M8 3v4M3 10h18"/></svg>
                    {{ \Carbon\Carbon::create($year, $month, 1)->format('F Y') }}
                </h3>
                <span style="font-size: 11.5px; font-weight: 600; color: #64748b; background: #f8fafc; padding: 3px 8px; border-radius: 20px; border: 1px solid #e2e8f0;">
                    Cap Limit: <strong>{{ $setting->daily_capacity ?? 5 }} Orders</strong>
                </span>
            </div>

            <!-- Calendar Days of the Week Grid Header Line Header Layout -->
            <div class="calendar-container-grid" style="text-align: center; font-weight: 700; color: #475569; text-transform: uppercase; letter-spacing: 0.5px; margin-bottom: 8px; background: #f8fafc; border-radius: 6px;">
                <div class="calendar-header-day">Sun</div><div class="calendar-header-day">Mon</div><div class="calendar-header-day">Tue</div><div class="calendar-header-day">Wed</div><div class="calendar-header-day">Thu</div><div class="calendar-header-day">Fri</div><div class="calendar-header-day">Sat</div>
            </div>

            <!-- Master Calendar 35-Node Days Box Deck Space -->
            <div class="calendar-container-grid">
                
                <!-- Blank padding offset day spacers for calendar alignment -->
                @for($i = 0; $i < $firstDayOfWeek; $i++)
                    <div style="background: #f1f5f9; border-radius: 6px; opacity: 0.4;"></div>
                @endfor

                <!-- Core Calendar Day Active Number Processing Loops (Batch 2: Days Loop & Tooltip Engine) -->
                @for($day = 1; $day <= $daysInMonth; $day++)
                    @php
                        $formattedDateKey = sprintf('%04d-%02d-%02d', $year, $month, $day);
                        
                        // Fetch all raw bookings logged in the database for this specific date string key
                        $dayOrdersCollection = $calendarOrders->get($formattedDateKey) ?: collect();
                        
                        // FIXED BUSINESS CAPACITY RULE: We ignore Cancelled and Rejected records entirely from the count!
                        $activeKitchenLoadCount = $dayOrdersCollection->filter(function($ord) {
                            return !in_array($ord->order_status, ['cancelled', 'rejected']);
                        })->count();
                        
                        $maxCapLimit = $setting->daily_capacity ?? 5;
                        $isFullBooked = $activeKitchenLoadCount >= $maxCapLimit;
                    @endphp

                    <!-- Individual Day Box Cell Container (Background colors respond purely to true ACTIVE workloads) -->
                    <div class="calendar-day-box" 
                        style="border-radius: 6px; position: relative; border: 1px solid #cbd5e1; transition: transform 0.1s ease; cursor: pointer; display: flex; flex-direction: column; justify-content: space-between; box-sizing: border-box;
                                background: {{ $activeKitchenLoadCount === 0 ? '#ffffff' : ($isFullBooked ? '#fee2e2' : '#fffbeb') }};
                                border-color: {{ $activeKitchenLoadCount === 0 ? '#cbd5e1' : ($isFullBooked ? '#fca5a5' : '#fde68a') }};"
                        onmouseover="this.style.transform='scale(1.02)'" 
                        onmouseout="this.style.transform='scale(1)'"
                        data-date="{{ $formattedDateKey }}">
                        
                        <!-- Day Card Calendar Digit -->
                        <span style="font-weight: 700; color: {{ $isFullBooked ? '#991b1b' : '#334155' }};">
                            {{ $day }}
                        </span>

                        <!-- Workload Badge: Only counts and displays active food cooking obligations -->
                        @if($activeKitchenLoadCount > 0)
                            <div class="calendar-badge-indicator" 
                                style="font-weight: 700; border-radius: 4px; text-align: center;
                                        background: {{ $isFullBooked ? '#b91c1c' : '#b45309' }}; color: #ffffff;">
                                {{ $activeKitchenLoadCount }}{{ $activeKitchenLoadCount === 1 ? ' Ord' : ' Ords' }}
                            </div>
                        @endif

                        <!-- INTERACTIVE POPUP TOOLTIP OVERLAY PANEL: Renders if ANY orders exist (even if cancelled) -->
                        @if($dayOrdersCollection->count() > 0)
                            <div class="calendar-tooltip-panel" style="display: none; position: absolute; bottom: 105%; left: 50%; transform: translateX(-50%); width: 280px; background: #ffffff; border: 1px solid #cbd5e1; box-shadow: 0 10px 25px -5px rgba(0,0,0,0.15); border-radius: 12px; padding: 14px; z-index: 99999; box-sizing: border-box;">
                                <h4 style="margin: 0 0 8px 0; font-size: 12px; text-transform: uppercase; color: #800000; font-weight: 700; border-bottom: 1px dashed #e2e8f0; padding-bottom: 4px; letter-spacing: 0.3px; display: flex; align-items: center; gap: 6px;">
                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" style="width: 14px; height: 14px; fill: none; stroke: currentColor; stroke-width: 1.8; stroke-linecap: round; stroke-linejoin: round;" aria-hidden="true"><path d="M8 6h13M8 12h13M8 18h13"/><path d="M3 6h.01M3 12h.01M3 18h.01"/></svg>
                                    Bookings Summary
                                </h4>
                                <div style="display: flex; flex-direction: column; gap: 8px; max-height: 200px; overflow-y: auto;">
                                    @foreach($dayOrdersCollection as $ord)
                                        <div style="font-size: 11.5px; border-bottom: 1px solid #f1f5f9; padding-bottom: 8px; margin-bottom: 4px; line-height: 1.4;">
                                            
                                            <!-- Top Row Info Layout Flex Matrix -->
                                            <div style="display: flex; justify-content: space-between; align-items: flex-start; gap: 6px; margin-bottom: 2px;">
                                                <strong style="color: #1e293b;">• {{ $ord->customer->name }}</strong>
                                                
                                                <!-- Right Side Column Stack Layout: Order Type + UNIVERSAL STATUS BADGES -->
                                                <div style="display: flex; flex-direction: column; align-items: flex-end; gap: 3px;">
                                                    <span style="font-size: 9px; font-weight: 800; padding: 1px 5px; border-radius: 4px; text-transform: uppercase; letter-spacing: 0.3px;
                                                                background: {{ $ord->delivery_type === 'pickup' ? '#eff6ff' : '#f0fdf4' }};
                                                                color: {{ $ord->delivery_type === 'pickup' ? '#1d4ed8' : '#15803d' }};">
                                                        {{ $ord->delivery_type === 'pickup' ? 'PICKUP' : 'DELIVERY' }}
                                                    </span>
                                                    
                                                    <!-- DYNAMIC UNIVERSAL LABELLING STATUS: Prints indicators directly below fulfillment badges -->
                                                    <span style="font-size: 9.5px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.2px; display: inline-flex; align-items: center; gap: 4px;
                                                                color: {{ $ord->order_status === 'completed' ? '#16a34a' : (in_array($ord->order_status, ['cancelled','rejected']) ? '#dc2626' : '#ea580c') }};">
                                                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 16 16" style="width: 10px; height: 10px; fill: none; stroke: currentColor; stroke-width: 1.7; stroke-linecap: round; stroke-linejoin: round;" aria-hidden="true">
                                                                    @if($ord->order_status === 'new')
                                                                        <circle cx="8" cy="8" r="6"/><path d="M8 4.5V8l2.2 1.4"/>
                                                                    @elseif($ord->order_status === 'preparing')
                                                                        <path d="M3 9h10a0 0 0 0 1 0 0v1a5 5 0 0 1-10 0V9ZM5 5c0-1 1-1 1-2M9 5c0-1 1-1 1-2M2 15h12"/>
                                                                    @elseif($ord->order_status === 'ready' || $ord->order_status === 'completed')
                                                                        <path d="m3 8 3 3 7-7"/>
                                                                    @elseif($ord->order_status === 'delivery')
                                                                        <path d="M2 5h8v7H2zM10 8h3l2 2v2h-5z"/><circle cx="5" cy="14" r="1.5"/><circle cx="13" cy="14" r="1.5"/>
                                                                    @else
                                                                        <path d="m4 4 8 8M12 4l-8 8"/>
                                                                    @endif
                                                                </svg>
                                                                @if($ord->order_status === 'new') New
                                                        @elseif($ord->order_status === 'preparing') Preparing
                                                        @elseif($ord->order_status === 'ready') Ready
                                                        @elseif($ord->order_status === 'delivery') Delivering
                                                        @elseif($ord->order_status === 'completed') Completed
                                                        @elseif($ord->order_status === 'cancelled') Cancelled
                                                        @elseif($ord->order_status === 'rejected') Rejected
                                                        @endif
                                                    </span>
                                                </div>
                                            </div>

                                            <!-- Tracking Identifier Metadata Code -->
                                            <div style="color: #64748b; font-family: monospace; font-size: 10.5px; font-weight: 600; margin-bottom: 4px;">#{{ $ord->tracking_number }}</div>
                                            
                                            <!-- Dish Quantities Checklist Inventory Tray -->
                                            <div style="background: #f8fafc; padding: 4px 6px; border-radius: 4px; border: 1px solid #f1f5f9; color: #475569; font-size: 11px;">
                                                @foreach($ord->items as $itm)
                                                    <div style="display: flex; justify-content: space-between;">
                                                        <span style="display: inline-flex; align-items: center; gap: 5px;">
                                                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" style="width: 12px; height: 12px; fill: none; stroke: #94a3b8; stroke-width: 1.8; stroke-linecap: round; stroke-linejoin: round;" aria-hidden="true"><path d="M3 3v7a3 3 0 0 0 6 0V3M6 3v18M18 3v18M18 3a4 4 0 0 0-4 4v4h4"/></svg>
                                                            {{ $itm->item_name }}
                                                        </span>
                                                        <strong style="color: #334155;">x{{ $itm->quantity }}</strong>
                                                    </div>
                                                @endforeach
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        @endif
                    </div>
                @endfor
            </div>
        </div>

        <div class="orders-management-header">
            <div>
                <h2 class="orders-management-title">Order Management</h2>
                <p class="orders-management-caption">Review incoming orders and track fulfillment progress.</p>
            </div>
            
            <!-- 🚀 MANUAL BOOKING ACTION: Open the modal window instantly with an elegant plus icon -->
            <button type="button" class="orders-add-call-btn" onclick="openManualOrderModal()" style="background: #800000; color: #ffffff; border: none; border-radius: 8px; padding: 10px 14px; font-weight: 700; font-size: 13px; display: flex; align-items: center; gap: 6px; cursor: pointer;">
                <svg style="width: 14px; height: 14px; fill: #ffffff;" viewBox="0 0 448 512"><path d="M256 80c0-17.7-14.3-32-32-32s-32 14.3-32 32l0 144L48 224c-17.7 0-32 14.3-32 32s14.3 32 32 32l144 0 0 144c0 17.7 14.3 32 32 32s32-14.3 32-32l0-144 144 0c17.7 0 32-14.3 32-32s-14.3-32-32-32l-144 0 0-144z"/></svg>
                Add Call Order
            </button>
        </div>

        <form method="GET" action="/admin" class="order-filters">
            <input type="text" name="search" placeholder="Search customer..." value="{{ request('search') }}">
            <input type="date" name="date" value="{{ request('date') }}">
            
            <button type="submit">Search / Filter</button>
            
            <div style="display: flex; align-items: center; gap: 12px;">
                <a href="/admin" class="clear-filter-btn">Clear Filters</a>
            </div>
        </form>

        @php
            // LIVE SYSTEM CUTOFF: Set the threshold to exactly 30 days ago
            $thirtyDaysAgo = now()->subDays(30);

            // Filter out completed orders older than 30 days from active visibility counters
            $visibleCompletedCount = $orders->where('order_status', 'completed')
                                            ->where('updated_at', '>=', $thirtyDaysAgo)
                                            ->count();

            // Count completed orders older than 30 days
            $totalOldCompleted = $orders->where('order_status', 'completed')
                                        ->where('updated_at', '<', $thirtyDaysAgo)
                                        ->count();
                                        
            // Recalculate your visible "All" tab counter badge 
            $visibleAllCount = $orders->count() - $totalOldCompleted;
        @endphp

        <!-- 📁 CLUTTER-FREE MANAGEMENT FILTER TABS (TEXT-ONLY LIVE QUEUE) -->
        <div class="order-tabs">
            <button class="active" onclick="filterOrders('all', this)">All Active</button>
            <button onclick="filterOrders('new', this)">New</button>
            <button onclick="filterOrders('preparing', this)">Preparing</button>
            <button onclick="filterOrders('ready', this)">Ready</button>
            <button onclick="filterOrders('delivery', this)">Delivering</button>
            <button onclick="filterOrders('completed', this)">Completed (30 Days)</button>
            <button onclick="filterOrders('cancelled', this)">Cancelled (30 Days)</button>
        </div>


        <div class="order-grid">

            @foreach($orders as $order)

                <div class="order-card" 
                    data-status="{{ $order->order_status }}"
                    data-expired="{{ ($order->order_status == 'completed' && $order->updated_at->lt(now()->subDays(30))) ? 'true' : 'false' }}"
                    data-customer-name="{{ strtolower($order->customer->name) }}"
                    data-tracking-number="{{ strtolower($order->tracking_number) }}">


                    <div class="order-header">

                        <div>

                            <h4>

                                #{{ $order->tracking_number }}

                            </h4>

                            <small>

                                {{ $order->created_at->diffForHumans() }}

                            </small>

                        </div>

                        <span
                            class="status-badge status-{{ $order->order_status }}">

                            {{ strtoupper($order->order_status) }}

                        </span>

                    </div>

                    <div class="customer-summary" style="margin-bottom: 12px;"> 
                        <div class="customer-avatar">@if(str_starts_with($order->tracking_number, 'CALL-')){{ strtoupper(substr($order->recipient_name, 0, 1)) }}@else{{ strtoupper(substr($order->customer->name, 0, 1)) }}@endif</div> 
                        <div style="text-align: left;"> 
                            <strong class="orders-customer-name"> 
                                @if(str_starts_with($order->tracking_number, 'CALL-'))
                                    {{ $order->recipient_name }}
                                @else
                                    {{ $order->customer->name }} 
                                @endif
                            </strong> 
                            <span class="orders-customer-meta"> 
                                {{ $order->items->count() }} Items • ₱{{ number_format($order->total_amount, 2) }} 
                            </span> 
                            <!-- DYNAMIC ORDER TYPE LOGISTICS LINE DISPLAY --> 
                            <div class="orders-fulfillment-type" style="background: {{ $order->delivery_type === 'pickup' ? '#eff6ff' : '#f0fdf4' }}; color: {{ $order->delivery_type === 'pickup' ? '#1d4ed8' : '#15803d' }};"> 
                                @if($order->delivery_type === 'pickup')
                                    <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M3 10h18l-1.5-6h-15L3 10ZM5 10v10h14V10M9 20v-6h6v6M3 10a3 3 0 0 0 6 0 3 3 0 0 0 6 0 3 3 0 0 0 6 0"/></svg>
                                    <span>Store Pickup</span>
                                @else
                                    <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M3 6h11v11H3zM14 10h4l3 3v4h-7z"/><circle cx="7" cy="19" r="2"/><circle cx="18" cy="19" r="2"/></svg>
                                    <span>Home Delivery</span>
                                @endif
                            </div> 
                        </div> 
                    </div>

                    <div class="progress-section">

                        <div class="progress-top">

                            <span>

                                Preparation Status

                            </span>

                            <span>

                                {{ ucfirst($order->order_status) }}

                            </span>

                        </div>

                        <div class="mini-progress">

                            <div
                                class="progress-fill
                                progress-{{ $order->order_status }}">
                            </div>

                        </div>

                    </div>

                    <div class="payment-preview">

                        <small>
                            Ref:
                            {{ optional($order->payment)->reference_number }}
                        </small>

                        <!-- 🚀 UI HEIGHT ALIGNMENT FIXED: Wraps the text inside a matching design container box structure -->
                        @if(str_starts_with($order->tracking_number, 'CALL-'))
                            <div style="background: #f8fafc; border: 2px dashed #cbd5e1; border-radius: 12px; height: 110px; display: flex; align-items: center; justify-content: center; padding: 12px; box-sizing: border-box; margin-top: 6px;">
                                <span class="receipt-purged-text" style="display: block; font-size: 12px; color: #64748b; font-style: italic; font-weight: 700; text-align: center; line-height: 1.4;">
                                    <span style="display: inline-flex; align-items: center; justify-content: center; gap: 6px;">
                                        <svg class="orders-inline-icon" viewBox="0 0 24 24" aria-hidden="true"><path d="M6.6 3h3l1.5 4-2 1.5a15 15 0 0 0 6.4 6.4l1.5-2 4 1.5v3c0 1.1-.9 2-2 2A16 16 0 0 1 4.6 5c0-1.1.9-2 2-2Z"/></svg>
                                        Phone Call Order
                                    </span><br>
                                    <span style="font-weight: 500; font-size: 11px; color: #94a3b8;">No receipt image</span>
                                </span>
                            </div>
                        @elseif($order->payment)
                            <!-- 🚀 FUNCTIONALITY CHECK: Stops network requests if the file is purged -->
                            @if($order->payment->receipt_image && $order->payment->receipt_image !== 'purged_to_save_space.jpg' && !str_contains($order->payment->receipt_image, '[PURGED]'))
                                <img
                                    src="{{ asset('storage/'.$order->payment->receipt_image) }}"
                                    class="receipt-thumb"
                                    onclick="openReceipt('{{ asset('storage/'.$order->payment->receipt_image) }}')">
                            @else
                                <!-- Simple text fallback with zero styles to let your CSS handle everything -->
                                <span class="receipt-purged-text" style="display: block; font-size: 11px; color: #64748b; font-style: italic; margin-top: 4px;">Receipt image deleted to save space</span>
                            @endif
                        @endif

                    </div>

                    <!-- =========================================================================
                    DYNAMIC UNFORGEABLE DELIVERY PROOF PHOTO VIEWER LINK BUTTON ROW
                    ========================================================================= -->

                    @if($order->order_status === 'completed' && $order->delivery_type === 'delivery')
                        <div style="margin-top: 10px; margin-bottom: 4px; width: 100%;">
                            @if($order->delivery_receipt_image && $order->delivery_receipt_image !== 'purged_to_save_space.jpg' && !str_contains($order->delivery_receipt_image, '[PURGED]'))
                                <!-- Clickable trigger link to pop open a smooth overlay viewer modal instantly -->
                                <button type="button" 
                                        onclick="openDeliveryProofModal('{{ asset('storage/' . $order->delivery_receipt_image) }}', '{{ $order->tracking_number }}')"
                                        style="width: 100%; border: 1px solid #cbd5e1; background: #ffffff; border-radius: 8px; padding: 10px; font-size: 13px; font-weight: 700; color: #475569; cursor: pointer; display: inline-flex; align-items: center; justify-content: center; gap: 6px; box-sizing: border-box; transition: background 0.1s ease;"
                                        onmouseover="this.style.background='#f8fafc'" 
                                        onmouseout="this.style.background='#ffffff'">
                                    
                                    <!-- High-contrast camera vector outline icon shape layout -->
                                    <svg xmlns="http://w3.org" viewBox="0 0 512 512" style="width: 13px; height: 13px; fill: #475569; flex-shrink: 0;">
                                        <path d="M149.1 64.8L138.7 96H64C28.7 96 0 124.7 0 160V416c0 35.3 28.7 64 64 64H448c35.3 0 64-28.7 64-64V160c0-35.3-28.7-64-64-64H373.3L362.9 64.8C356.4 45.2 338.1 32 317.4 32H194.6c-20.7 0-39 13.2-45.5 32.8zM256 384c-53 0-96-43-96-96s43-96 96-96s96 43 96 96s-43 96-96 96z"/>
                                    </svg>
                                    View Delivery Proof
                                </button>
                            @elseif($order->delivery_receipt_image === 'purged_to_save_space.jpg' || str_contains($order->delivery_receipt_image, '[PURGED]'))
                                <!-- Clean text feedback replacement for purged data to skip network requests entirely -->
                                <div style="width: 100%; background: #f1f5f9; border: 1px solid #e2e8f0; border-radius: 8px; padding: 10px; font-size: 12px; color: #64748b; font-weight: 700; text-align: center; box-sizing: border-box; font-style: italic;">
                                    Delivery proof deleted to save storage
                                </div>
                            @else
                                <!-- Clean fallback label block if an order has no rider upload yet -->
                                <div style="width: 100%; background: #f8fafc; border: 1px dashed #cbd5e1; border-radius: 8px; padding: 10px; font-size: 12px; color: #94a3b8; font-weight: 600; text-align: center; box-sizing: border-box;">
                                    <span style="display: inline-flex; align-items: center; justify-content: center; gap: 5px;">
                                        <svg class="orders-inline-icon" viewBox="0 0 24 24" aria-hidden="true"><rect x="3" y="5" width="18" height="14" rx="2"/><circle cx="8.5" cy="10" r="1.5"/><path d="m21 15-5-5L5 19"/></svg>
                                        No photo uploaded yet
                                    </span>
                                </div>
                            @endif
                        </div>
                    @endif

                    <div class="card-footer">

                        @if($order->order_status == 'new')

                            <div class="footer-actions">

                                <button 
                                    type="button" 
                                    class="view-details-btn" 
                                    onclick="openOrderDetailsModal({
                                        id: '{{ $order->id }}',
                                        tracking: '{{ $order->tracking_number }}',
                                        status: '{{ $order->order_status }}', <!-- Sends status cleanly to your checker -->
                                        delivery_type: '{{ $order->delivery_type }}',
                                        relative_time: '{{ $order->created_at->diffForHumans() }}',
                                        customer: '{{ addslashes($order->customer->name) }}',
                                        phone: '{{ $order->recipient_contact ?? $order->customer->phone }}',
                                        address: '{{ addslashes($order->address) }}',
                                        landmark: '{{ addslashes($order->landmark ?? 'None') }}',
                                        event_date: '{{ $order->pickup_date }}',
                                        event_time: '{{ $order->pickup_time }}',
                                        subtotal: '{{ number_format($order->total_amount - ($order->delivery_fee ?? 0), 2) }}',
                                        delivery_fee: '{{ number_format($order->delivery_fee ?? 0, 2) }}',
                                        total: '{{ number_format($order->total_amount, 2) }}',
                                        items: [
                                            @foreach($order->items as $item)

                                                @php
                                                    $menuImage = \App\Models\MenuItem::where(
                                                        'name',
                                                        $item->item_name
                                                    )->value('image_path');
                                                @endphp

                                                {
                                                    name: '{{ addslashes($item->item_name) }}',
                                                    qty: '{{ $item->quantity ?? 1 }}',
                                                    price: '{{ number_format($item->price ?? 0, 2) }}',
                                                    image: '{{ $menuImage
                                                        ? asset('storage/'.$menuImage)
                                                        : asset('images/placeholder.jpg') }}'
                                                },

                                            @endforeach
                                        ]
                                    })">
                                    <svg xmlns="http://w3.org" viewBox="0 0 576 512" class="btn-icon" style="width: 16px; height: 16px; fill: #333333; flex-shrink: 0;"><path d="M288 32c-144.8 0-267.8 82.8-320 208 52.2 125.2 175.2 208 320 208s267.8-82.8 320-208C555.8 114.8 432.8 32 288 32zm0 324c-64.1 0-116-51.9-116-116s51.9-116 116-116 116 51.9 116 116-51.9 116-116 116zm0-184c-37.6 0-68 30.4-68 68s30.4 68 68 68 68-30.4 68-68-30.4-68-68-68z"/></svg>
                                    View Details
                                </button>

                            </div>

                        @endif

                        @if($order->order_status == 'preparing')
                            <div class="footer-actions" style="display: flex; flex-direction: column; gap: 8px; width: 100%;">

                                <!-- 1. Core Action Row: Mark As Ready Form (Fully Closed Form Container) -->
                                <form
                                    method="POST"
                                    action="/admin/orders/{{ $order->id }}/ready"
                                    class="action-form-row"
                                    style="margin: 0; padding: 0; width: 100%; display: flex;">

                                    @csrf

                                    <button
                                        type="submit"
                                        class="ready-btn"
                                        style="width: 100%;">
                                        
                                        <svg xmlns="http://w3.org" viewBox="0 0 512 512" class="btn-icon">
                                            <path d="M256 512A256 256 0 1 0 256 0a256 256 0 1 0 0 512zM369 209L241 337c-9.4 9.4-24.6 9.4-33.9 0l-64-64c-9.4-9.4-9.4-24.6 0-33.9s24.6-9.4 33.9 0l47 47L335 175c9.4-9.4 24.6-9.4 33.9 0s9.4 24.6 0 33.9z"/>
                                        </svg>
                                        Mark As Ready

                                    </button>

                                </form>

                                <!-- 2. Info Row: View Details Trigger Link (Perfectly Separated and Clickable) -->
                                <button 
                                    type="button" 
                                    class="view-details-btn" 
                                    style="width: 100%;"
                                    onclick="openOrderDetailsModal({
                                        id: '{{ $order->id }}',
                                        tracking: '{{ $order->tracking_number }}',
                                        status: '{{ $order->order_status }}',
                                        delivery_type: '{{ $order->delivery_type }}',
                                        relative_time: '{{ $order->created_at->diffForHumans() }}',
                                        customer: '{{ str_starts_with($order->tracking_number, 'CALL-') ? addslashes($order->recipient_name) : addslashes($order->customer->name) }}',
                                        phone: '{{ $order->recipient_contact ?? $order->customer->phone }}',
                                        address: '{{ addslashes($order->address) }}',
                                        landmark: '{{ addslashes($order->landmark ?? 'None') }}',
                                        event_date: '{{ $order->pickup_date }}',
                                        event_time: '{{ $order->pickup_time }}',
                                        subtotal: '{{ number_format($order->total_amount - ($order->delivery_fee ?? 0), 2) }}',
                                        delivery_fee: '{{ number_format($order->delivery_fee ?? 0, 2) }}',
                                        total: '{{ number_format($order->total_amount, 2) }}',
                                        items: [
                                            @foreach($order->items as $item)
                                                @php
                                                    $menuImage = \App\Models\MenuItem::where(
                                                        'name',
                                                        $item->item_name
                                                    )->value('image_path');
                                                @endphp
                                                {
                                                    name: '{{ addslashes($item->item_name) }}',
                                                    qty: '{{ $item->quantity ?? 1 }}',
                                                    price: '{{ number_format($item->price ?? 0, 2) }}',
                                                    image: '{{ $menuImage ? asset('storage/'.$menuImage) : asset('images/placeholder.jpg') }}'
                                                },
                                            @endforeach
                                        ]
                                    })">
                                    <svg xmlns="http://w3.org" viewBox="0 0 576 512" class="btn-icon" style="width: 16px; height: 16px; fill: #333333; flex-shrink: 0;">
                                        <path d="M288 32c-144.8 0-267.8 82.8-320 208 52.2 125.2 175.2 208 320 208s267.8-82.8 320-208C555.8 114.8 432.8 32 288 32zm0 324c-64.1 0-116-51.9-116-116s51.9-116 116-116 116 51.9 116 116-51.9 116-116 116zm0-184c-37.6 0-68 30.4-68 68s30.4 68 68 68 68-30.4 68-68-30.4-68-68-68z"/>
                                    </svg>
                                    View Details
                                </button>

                            </div>
                        @endif



                        @if($order->order_status == 'ready')
                            <div class="footer-actions" style="display: flex; flex-direction: column; gap: 8px; width: 100%;">

                                <!-- PATH A: Home Delivery Rules with Safety Validation Locks -->
                                @if($order->delivery_type === 'delivery')
                                    
                                    @if($order->driver_id)
                                        <!-- Displays the chosen rider information card badge -->
                                        <div class="assigned-driver-indicator-box" style="background: #f8fafc; border: 1px solid #e2e8f0; padding: 10px; border-radius: 8px; font-size: 13px; color: #334155; text-align: left; display: flex; align-items: center; gap: 8px; box-sizing: border-box; width: 100%;">
                                            <svg xmlns="http://w3.org" viewBox="0 0 640 512" style="width: 14px; height: 14px; fill: #800000; flex-shrink: 0;">
                                                <path d="M48 0C21.5 0 0 21.5 0 48V368c0 26.5 21.5 48 48 48H64c0 53 43 96 96 96s96-43 96-96H384c0 53 43 96 96 96s96-43 96-96h32c17.7 0 32-14.3 32-32s-14.3-32-32-32V288 256 237.3c0-17-6.7-33.3-18.7-45.3L512 97.4c-12-12-28.3-18.7-45.3-18.7H416V48c0-26.5-21.5-48-48-48H48zM416 224V144h50.7L512 189.3V224H416zM112 416a48 48 0 1 1 96 0 48 48 0 1 1 -96 0zm368-48a48 48 0 1 1 0 96 48 48 0 1 1 0-96z"/>
                                            </svg>
                                            <div style="line-height: 1.3;">
                                                <span style="color: #64748b; font-size: 11px; display: block; font-weight: 700; text-transform: uppercase; letter-spacing: 0.3px;">Assigned Rider</span>
                                                <strong style="color: #1e293b;">{{ $order->driver->user->name ?? 'Assigned Courier' }}</strong> 
                                                <span style="color: #64748b; font-size: 12px; font-weight: 500;">({{ $order->driver->phone_number ?? 'No Phone' }})</span>
                                            </div>
                                        </div>
                                    @else
                                        <!-- Displays Assign Driver button if no rider is locked onto the order row yet -->
                                        <button type="button" class="assign-btn" onclick="openDriverModal({{ $order->id }})" style="width: 100%; background: #2563eb; color: white; border: none; padding: 10px; border-radius: 6px; font-size: 13px; font-weight: 600; cursor: pointer; display: inline-flex; align-items: center; justify-content: center; gap: 6px;">
                                            <svg xmlns="http://w3.org" viewBox="0 0 24 24" class="btn-icon" fill="#ffffff" style="width: 14px; height: 14px;">
                                                <path d="M19.5 14c-1.38 0-2.5 1.12-2.5 2.5s1.12 2.5 2.5 2.5 2.5-1.12 2.5-2.5-1.12-2.5-2.5-2.5zm-15 0c-1.38 0-2.5 1.12-2.5 2.5s1.12 2.5 2.5 2.5 2.5-1.12 2.5-2.5-1.12-2.5-2.5-2.5zm14.12-4.14l-1.92-3.43c-.45-.81-1.3-1.32-2.23-1.32H11.5c-.32 0-.61.18-.76.46l-1.5 2.72L5.8 6.72c-.22-.32-.65-.41-.98-.19L3.13 7.64c-.32.22-.41.65-.19.98l2 2.9c-.16.51-.11 1.07.16 1.54l1.32 2.37c.36.65.99 1.1 1.71 1.25.13-.96.95-1.71 1.94-1.71s1.81.75 1.94 1.71h3.33c.13-.96.95-1.71 1.94-1.71s1.81.75 1.94 1.71H21v-1.15c0-1.75-1.09-3.3-2.76-3.88zM14.5 8h-2l1-1.82L14.5 8z"/>
                                            </svg>
                                            Assign Driver
                                        </button>
                                    @endif

                                    <!-- Start Delivery Form (Becomes dynamically locked/disabled until driver_id is present) -->
                                    <form method="POST" action="/admin/orders/{{ $order->id }}/start-delivery" class="action-form-row" style="width: 100%; margin: 0; padding: 0;">
                                        @csrf
                                        <button type="submit" class="delivery-btn" 
                                                style="width: 100%; display: inline-flex; align-items: center; justify-content: center; gap: 6px;
                                                       {{ !$order->driver_id ? 'opacity: 0.5; cursor: not-allowed;' : '' }}"
                                                {{ !$order->driver_id ? 'disabled' : '' }}>
                                            <svg xmlns="http://w3.org" viewBox="0 0 640 512" class="btn-icon">
                                                <path d="M48 0C21.5 0 0 21.5 0 48V368c0 26.5 21.5 48 48 48H64c0 53 43 96 96 96s96-43 96-96H384c0 53 43 96 96 96s96-43 96-96h32c17.7 0 32-14.3 32-32s-14.3-32-32-32V288 256 237.3c0-17-6.7-33.3-18.7-45.3L512 97.4c-12-12-28.3-18.7-45.3-18.7H416V48c0-26.5-21.5-48-48-48H48zM416 224V144h50.7L512 189.3V224H416zM112 416a48 48 0 1 1 96 0 48 48 0 1 1 -96 0zm368-48a48 48 0 1 1 0 96 48 48 0 1 1 0-96z"/>
                                            </svg>
                                            Start Delivery
                                        </button>
                                    </form>

                                @else
                                    <!-- PATH B: Store Pickup Form Container (Remains instantly unblocked and clickable) -->
                                    <form method="POST" action="/admin/orders/{{ $order->id }}/complete" class="action-form-row" style="width: 100%; margin: 0; padding: 0;">
                                        @csrf
                                        <button type="submit" class="ready-btn" style="width: 100%; background: #16a34a; color: #ffffff;">
                                            <svg xmlns="http://w3.org" viewBox="0 0 512 512" class="btn-icon" style="fill: #ffffff;">
                                                <path d="M256 512A256 256 0 1 0 256 0a256 256 0 1 0 0 512zM369 209L241 337c-9.4 9.4-24.6 9.4-33.9 0l-64-64c-9.4-9.4-9.4-24.6 0-33.9s24.6-9.4 33.9 0l47 47L335 175c9.4-9.4 24.6-9.4 33.9 0s9.4 24.6 0 33.9z"/>
                                            </svg>
                                            Complete Order (Picked Up)
                                        </button>
                                    </form>
                                @endif

                                <!-- 2. Bottom Button Row: View Details Link (100% Intact and Untouched) -->
                                <button 
                                    type="button" 
                                    class="view-details-btn" 
                                    onclick="openOrderDetailsModal({
                                        id: '{{ $order->id }}',
                                        tracking: '{{ $order->tracking_number }}',
                                        status: '{{ $order->order_status }}',
                                        delivery_type: '{{ $order->delivery_type }}',
                                        relative_time: '{{ $order->created_at->diffForHumans() }}',
                                        customer: '{{ str_starts_with($order->tracking_number, 'CALL-') ? addslashes($order->recipient_name) : addslashes($order->customer->name) }}',
                                        phone: '{{ $order->recipient_contact ?? $order->customer->phone }}',
                                        address: '{{ addslashes($order->address) }}',
                                        landmark: '{{ addslashes($order->landmark ?? 'None') }}',
                                        event_date: '{{ $order->pickup_date }}',
                                        event_time: '{{ $order->pickup_time }}',
                                        subtotal: '{{ number_format($order->total_amount - ($order->delivery_fee ?? 0), 2) }}',
                                        delivery_fee: '{{ number_format($order->delivery_fee ?? 0, 2) }}',
                                        total: '{{ number_format($order->total_amount, 2) }}',
                                        items: [
                                            @foreach($order->items as $item)

                                                @php
                                                    $menuImage = \App\Models\MenuItem::where(
                                                        'name',
                                                        $item->item_name
                                                    )->value('image_path');
                                                @endphp

                                                {
                                                    name: '{{ addslashes($item->item_name) }}',
                                                    qty: '{{ $item->quantity ?? 1 }}',
                                                    price: '{{ number_format($item->price ?? 0, 2) }}',
                                                    image: '{{ $menuImage
                                                        ? asset('storage/'.$menuImage)
                                                        : asset('images/placeholder.jpg') }}'
                                                },

                                            @endforeach
                                        ]
                                    })">
                                    <svg xmlns="http://w3.org" viewBox="0 0 576 512" class="btn-icon" style="width: 16px; height: 16px; fill: #333333; flex-shrink: 0;"><path d="M288 32c-144.8 0-267.8 82.8-320 208 52.2 125.2 175.2 208 320 208s267.8-82.8 320-208C555.8 114.8 432.8 32 288 32zm0 324c-64.1 0-116-51.9-116-116s51.9-116 116-116 116 51.9 116 116-51.9 116-116 116zm0-184c-37.6 0-68 30.4-68 68s30.4 68 68 68 68-30.4 68-68-30.4-68-68-68z"/></svg>
                                    View Details
                                </button>

                            </div>

                        @endif

                        @if($order->order_status == 'delivery')
                            <div class="footer-actions">

                                <!-- 1. Top Row: Conditional Complete Action Form (Store Pickup Only) -->
                                @if($order->delivery_type !== 'delivery')
                                    <form method="POST" action="/admin/orders/{{ $order->id }}/complete" class="action-form-row">
                                        @csrf
                                        <button type="submit" class="ready-btn">
                                            <svg xmlns="http://w3.org" viewBox="0 0 512 512" class="btn-icon">
                                                <path d="M256 512A256 256 0 1 0 256 0a256 256 0 1 0 0 512zM369 209L241 337c-9.4 9.4-24.6 9.4-33.9 0l-64-64c-9.4-9.4-9.4-24.6 0-33.9s24.6-9.4 33.9 0l47 47L335 175c9.4-9.4 24.6-9.4 33.9 0s9.4 24.6 0 33.9z"/>
                                            </svg>
                                            Complete Order
                                        </button>
                                    </form>
                                @endif

                                <!-- 2. Bottom Row: Dynamic View Details Trigger Link -->
                                <button 
                                    type="button" 
                                    class="view-details-btn" 
                                    onclick="openOrderDetailsModal({
                                        id: '{{ $order->id }}',
                                        tracking: '{{ $order->tracking_number }}',
                                        status: '{{ $order->order_status }}',
                                        delivery_type: '{{ $order->delivery_type }}',
                                        relative_time: '{{ $order->created_at->diffForHumans() }}',
                                        customer: '{{ str_starts_with($order->tracking_number, 'CALL-') ? addslashes($order->recipient_name) : addslashes($order->customer->name) }}',
                                        phone: '{{ $order->recipient_contact ?? $order->customer->phone }}',
                                        address: '{{ addslashes($order->address) }}',
                                        landmark: '{{ addslashes($order->landmark ?? 'None') }}',
                                        event_date: '{{ $order->pickup_date }}',
                                        event_time: '{{ $order->pickup_time }}',
                                        subtotal: '{{ number_format($order->total_amount - ($order->delivery_fee ?? 0), 2) }}',
                                        delivery_fee: '{{ number_format($order->delivery_fee ?? 0, 2) }}',
                                        total: '{{ number_format($order->total_amount, 2) }}',
                                        items: [
                                            @foreach($order->items as $item)
                                                @php
                                                    $menuImage = \App\Models\MenuItem::where('name', $item->item_name)->value('image_path');
                                                @endphp
                                                {
                                                    name: '{{ addslashes($item->item_name) }}',
                                                    qty: '{{ $item->quantity ?? 1 }}',
                                                    price: '{{ number_format($item->price ?? 0, 2) }}',
                                                    image: '{{ $menuImage ? asset('storage/'.$menuImage) : asset('images/placeholder.jpg') }}'
                                                },
                                            @endforeach
                                        ]
                                    })">
                                    <svg xmlns="http://w3.org" viewBox="0 0 576 512" class="btn-icon">
                                        <path d="M288 32c-144.8 0-267.8 82.8-320 208 52.2 125.2 175.2 208 320 208s267.8-82.8 320-208C555.8 114.8 432.8 32 288 32zm0 324c-64.1 0-116-51.9-116-116s51.9-116 116-116 116 51.9 116 116-51.9 116-116 116zm0-184c-37.6 0-68 30.4-68 68s30.4 68 68 68 68-30.4 68-68-30.4-68-68-68z"/>
                                    </svg>
                                    View Details
                                </button>

                            </div>
                        @endif

                        @if($order->order_status == 'cancelled')
                            <div class="customer-cancelled-action-card" style="margin-top: 12px; display: flex; flex-direction: column; gap: 10px; width: 100%;">
                                
                                <!-- Condition: Triggers if the customer needs their money back -->
                                @if($order->payment_status === 'refund_pending')

                                    <button 
                                        type="button" 
                                        class="view-details-btn" 
                                        onclick="openOrderDetailsModal({
                                            id: '{{ $order->id }}',
                                            tracking: '{{ $order->tracking_number }}',
                                            status: '{{ $order->order_status }}',
                                            delivery_type: '{{ $order->delivery_type }}',
                                            relative_time: '{{ $order->created_at->diffForHumans() }}',
                                            customer: '{{ str_starts_with($order->tracking_number, 'CALL-') ? addslashes($order->recipient_name) : addslashes($order->customer->name) }}',
                                            phone: '{{ $order->recipient_contact ?? $order->customer->phone }}',
                                            address: '{{ addslashes($order->address) }}',
                                            landmark: '{{ addslashes($order->landmark ?? 'None') }}',
                                            event_date: '{{ $order->pickup_date }}',
                                            event_time: '{{ $order->pickup_time }}',
                                            subtotal: '{{ number_format($order->total_amount - ($order->delivery_fee ?? 0), 2) }}',
                                            delivery_fee: '{{ number_format($order->delivery_fee ?? 0, 2) }}',
                                            total: '{{ number_format($order->total_amount, 2) }}',
                                            items: [
                                                @foreach($order->items as $item)

                                                    @php
                                                        $menuImage = \App\Models\MenuItem::where(
                                                            'name',
                                                            $item->item_name
                                                        )->value('image_path');
                                                    @endphp

                                                    {
                                                        name: '{{ addslashes($item->item_name) }}',
                                                        qty: '{{ $item->quantity ?? 1 }}',
                                                        price: '{{ number_format($item->price ?? 0, 2) }}',
                                                        image: '{{ $menuImage
                                                            ? asset('storage/'.$menuImage)
                                                            : asset('images/placeholder.jpg') }}'
                                                },

                                                @endforeach
                                            ]
                                        })">
                                        <svg xmlns="http://w3.org" viewBox="0 0 576 512" style="width: 14px; height: 14px; fill: currentColor; margin-right: 4px; display: inline-block; vertical-align: middle;">
                                            <path d="M288 32c-144.8 0-267.8 82.8-320 208 52.2 125.2 175.2 208 320 208s267.8-82.8 320-208C555.8 114.8 432.8 32 288 32zm0 324c-64.1 0-116-51.9-116-116s51.9-116 116-116 116 51.9 116 116-51.9 116-116 116zm0-184c-37.6 0-68 30.4-68 68s30.4 68 68 68 68-30.4 68-68-30.4-68-68-68z"/>
                                        </svg>
                                        View Details
                                    </button>

                                    <div style="background: #fffbeb; border: 1px solid #fde68a; padding: 10px; border-radius: 8px; font-size: 12.5px; color: #78350f; text-align: left; box-sizing: border-box; width: 100%;">
                                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" style="width: 15px; height: 15px; margin-right: 4px; vertical-align: -3px; fill: none; stroke: currentColor; stroke-width: 1.8; stroke-linecap: round; stroke-linejoin: round;" aria-hidden="true"><path d="M12 3 2.8 20h18.4L12 3Z"/><path d="M12 9v4M12 17h.01"/></svg>
                                        <strong>Refund Required:</strong> Send money to <strong>{{ $order->recipient_contact ?? $order->customer->phone }}</strong> via GCash, then upload proof below.
                                    </div>

                                    <!-- Instant Refund Proof Processing Upload Form Wrapper -->
                                    <form method="POST" action="/admin/orders/{{ $order->id }}/process-customer-refund" enctype="multipart/form-data" style="margin: 0; padding: 0; display: flex; flex-direction: column; gap: 8px; background: #f8fafc; border: 1px solid #e2e8f0; padding: 12px; border-radius: 8px; box-sizing: border-box; width: 100%;">
                                        @csrf
                                        <div style="display: flex; flex-direction: column; gap: 4px; text-align: left;">
                                            <label style="font-size: 11.5px; font-weight: 700; color: #475569;">GCash Return Ref Code (13 Digits)</label>
                                            <input type="text" name="refund_reference_number" placeholder="2026..." style="padding: 8px; border: 1px solid #cbd5e1; border-radius: 6px; font-size: 13px;" required>
                                        </div>
                                        <div style="display: flex; flex-direction: column; gap: 4px; text-align: left;">
                                            <label style="font-size: 11.5px; font-weight: 700; color: #475569;">Upload Refund Screenshot</label>
                                            <input type="file" name="refund_receipt_image" style="font-size: 12px;" required>
                                        </div>
                                        <button type="submit" style="background: #16a34a; color: white; border: none; border-radius: 6px; padding: 8px; font-size: 12.5px; font-weight: 700; cursor: pointer; margin-top: 4px; width: 100%;">
                                            Complete Refund Transfer
                                        </button>
                                    </form>
                                @else
                                    <!-- Displays this success block once the refund has been cleared by the admin -->
                                    <div style="background: #d1fae5; border: 1px solid #a7f3d0; padding: 10px; border-radius: 8px; font-size: 12.5px; color: #065f46; text-align: left; font-weight: 600; width: 100%; box-sizing: border-box;">
                                        <span style="display: inline-flex; align-items: center; gap: 5px;">
                                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 16 16" style="width: 14px; height: 14px; fill: none; stroke: currentColor; stroke-width: 1.8; stroke-linecap: round; stroke-linejoin: round;" aria-hidden="true"><circle cx="8" cy="8" r="6"/><path d="m5 8 2 2 4-4"/></svg>
                                            Refund processed successfully.
                                        </span>
                                        <span style="font-size: 11px; display: block; color: #047857; margin-top: 2px; font-weight: 500;">Ref Code: {{ $order->refund_reference_number }}</span>
                                        
                                        <!-- 🚀 📦 PREMIUM REFUND RECEIPT VIEWER WITH SAFETY LAG FILTERS -->
                                        @if($order->refund_receipt_image && $order->refund_receipt_image !== 'purged_to_save_space.jpg' && !str_contains($order->refund_receipt_image, '[PURGED]'))
                                            <button type="button" onclick="openReceiptModal('{{ asset('storage/' . $order->refund_receipt_image) }}')" style="margin-top: 8px; width: 100%; background: #ffffff; border: 1px solid #a7f3d0; color: #065f46; padding: 8px; border-radius: 6px; font-size: 12px; font-weight: 700; cursor: pointer; display: flex; align-items: center; justify-content: center; gap: 4px; box-sizing: border-box; transition: background 0.1s ease;" onmouseover="this.style.background='#f0fdf4'" onmouseout="this.style.background='#ffffff'">
                                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" style="width: 14px; height: 14px; fill: none; stroke: currentColor; stroke-width: 1.8; stroke-linecap: round; stroke-linejoin: round;" aria-hidden="true"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><path d="M14 2v6h6M8 13h8M8 17h8"/></svg>
                                                View Refund Slip
                                            </button>
                                        @else
                                            <span style="display: block; margin-top: 6px; font-size: 11px; color: #047857; font-style: italic; font-weight: 500;">Refund proof deleted to save storage</span>
                                        @endif
                                    </div>
                                @endif

                            </div>
                        @endif

                    </div>

                </div>

            @endforeach
        
        </div>

    </div>

    <!-- MENU -->

    <!-- =========================================================================
    PREMIUM RESPONSIVE CATERING MENU MANAGEMENT HUB (Batch 1: Layout & Styles)
    ========================================================================= -->
    <style>
        /* Modern Menu Typography, Grids and Interaction Accents */
        .menu-wrapper { display: flex; flex-direction: column; gap: 20px; width: 100%; text-align: left; box-sizing: border-box; }
        .menu-main-title { margin: 0; font-size: 20px; color: #800000; font-weight: 800; border-bottom: 2px solid #f1f5f9; padding-bottom: 8px; text-transform: uppercase; letter-spacing: 0.5px; }
        
        /* Category Navigation Swiper Row Styles */
        .category-scroll-row { display: flex; gap: 8px; overflow-x: auto; padding-bottom: 4px; -webkit-overflow-scrolling: touch; scrollbar-width: none; width: 100%; }
        .category-scroll-row::-webkit-scrollbar { display: none; }
        .filter-pill-btn { background: #ffffff; border: 1px solid #cbd5e1; padding: 8px 16px; border-radius: 20px; font-size: 13px; font-weight: 700; color: #475569; cursor: pointer; white-space: nowrap; transition: all 0.15s ease; }
        .filter-pill-btn.active { background: #800000; border-color: #800000; color: #ffffff; box-shadow: 0 4px 6px -1px rgba(128,0,0,0.15); }
        
        /* Tools Utility Action Flex Alignment Bar */
        .menu-utility-bar { display: flex; gap: 12px; align-items: center; justify-content: space-between; flex-wrap: wrap; width: 100%; }
        .search-input-field { flex: 1; min-width: 240px; padding: 10px 14px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 13.5px; font-weight: 600; outline: none; background: #ffffff; color: #1e293b; transition: border 0.1s ease; }
        .search-input-field:focus { border-color: #800000; box-shadow: 0 0 0 3px rgba(128,0,0,0.05); }
        .add-product-action-btn { background: #800000; color: #ffffff; border: none; padding: 10px 18px; border-radius: 8px; font-size: 13.5px; font-weight: 700; cursor: pointer; display: inline-flex; align-items: center; gap: 6px; box-shadow: 0 4px 6px -1px rgba(128,0,0,0.1); transition: opacity 0.1s ease; white-space: nowrap; }
        .add-product-action-btn:hover { opacity: 0.9; }

        /* Unified Matrix Grid Layout System Rules */
        .menu-cards-grid-matrix { display: grid; grid-template-columns: repeat(auto-fill, minmax(290px, 1fr)); gap: 20px; width: 100%; margin-top: 4px; }
        .premium-menu-card { background: #ffffff; border: 1px solid #e2e8f0; border-radius: 14px; overflow: hidden; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.01); display: flex; flex-direction: column; transition: transform 0.15s ease, box-shadow 0.15s ease; position: relative; width: 100%; box-sizing: border-box; }
        .premium-menu-card:hover { transform: translateY(-2px); box-shadow: 0 10px 15px -3px rgba(0,0,0,0.03); }
        
        /* Fixed Aspect-Ratio Image Frame Shell Adjustments */
        .menu-card-hero-frame { width: 100%; height: 175px; position: relative; background: #f8fafc; overflow: hidden; border-bottom: 1px solid #f1f5f9; }
        .menu-card-hero-frame img { width: 100%; height: 100%; object-fit: cover; display: block; }
        
        /* Inner Content Alignment Fields Layout styling */
        .menu-card-inner-body { padding: 16px; display: flex; flex-direction: column; flex: 1; text-align: left; }
        .menu-meta-badge-row { display: flex; justify-content: space-between; align-items: center; margin-bottom: 10px; }
        .menu-category-tag { font-size: 11px; font-weight: 800; text-transform: uppercase; letter-spacing: 0.5px; color: #800000; background: #fff5f5; border: 1px solid #fed7d7; padding: 3px 8px; border-radius: 6px; }
        .menu-item-h3-title { margin: 0 0 10px 0; font-size: 15.5px; color: #1e293b; font-weight: 800; line-height: 1.3; }
        
        /* Custom Bullet Marker List Shells Styling */
        .premium-inclusions-list { list-style: none; padding: 0; margin: 0 0 16px 0; display: flex; flex-direction: column; gap: 5px; flex: 1; }
        .premium-inclusions-list li { font-size: 12.5px; color: #475569; display: flex; align-items: flex-start; gap: 6px; line-height: 1.4; font-weight: 500; }
        .premium-inclusions-list li::before { content: "•"; color: #800000; font-weight: 900; font-size: 14px; line-height: 1; }
        
        .menu-serving-pax-line { font-size: 11.5px; font-weight: 700; color: #64748b; margin-bottom: 4px; text-transform: uppercase; letter-spacing: 0.3px; }
        .menu-bold-price-tag { font-size: 17px; font-weight: 800; color: #1e293b; margin-bottom: 16px; }
        
        .menu-action-footer-row { margin-top: auto; border-top: 1px solid #f1f5f9; padding-top: 12px; }
        .menu-solid-edit-trigger { width: 100%; border: 1px solid #cbd5e1; background: #ffffff; color: #475569; border-radius: 8px; padding: 10px; font-size: 13px; font-weight: 700; cursor: pointer; display: inline-flex; align-items: center; justify-content: center; gap: 6px; transition: background 0.1s ease; box-sizing: border-box; }
        .menu-solid-edit-trigger:hover { background: #f8fafc; }

        /* Premium iOS-Style Toggle Switch Controls */
        .ios-switch { position: relative; display: inline-block; width: 38px; height: 22px; margin: 0; }
        .ios-switch input { opacity: 0; width: 0; height: 0; }
        .ios-slider { position: absolute; cursor: pointer; top: 0; left: 0; right: 0; bottom: 0; background-color: #cbd5e1; transition: .2s; border-radius: 22px; }
        .ios-slider:before { position: absolute; content: ""; height: 18px; width: 18px; left: 2px; bottom: 2px; background-color: white; transition: .2s; border-radius: 50%; box-shadow: 0 1px 3px rgba(0,0,0,0.15); }
        input:checked + .ios-slider { background-color: #16a34a; }
        input:checked + .ios-slider:before { transform: translateX(16px); }

        /* Menu management surface refresh */
        #menu { color: #0f172a; }
        #menu .menu-wrapper { gap: 18px; }
        #menu .menu-section-heading { display: flex; align-items: center; justify-content: space-between; gap: 16px; }
        #menu .menu-section-title-group { display: flex; align-items: center; gap: 12px; }
        #menu .menu-section-icon { display: inline-flex; align-items: center; justify-content: center; width: 44px; height: 44px; flex: 0 0 44px; border-radius: 13px; background: #fff1f2; color: #800000; }
        #menu .menu-section-icon svg { width: 22px; height: 22px; fill: none; stroke: currentColor; stroke-width: 1.8; stroke-linecap: round; stroke-linejoin: round; }
        #menu .menu-section-title-copy { min-width: 0; }
        #menu .menu-main-title { padding: 0; border: 0; color: #0f172a; font-size: 21px; font-weight: 800; letter-spacing: -.45px; text-transform: none; }
        #menu .menu-section-caption { margin: 4px 0 0; color: #64748b; font-size: 12.5px; line-height: 1.45; }
        #menu .menu-item-count { padding: 6px 10px; border: 1px solid #e2e8f0; border-radius: 999px; background: #f8fafc; color: #475569; font-size: 11px; font-weight: 800; white-space: nowrap; }
        #menu .menu-control-panel { display: flex; flex-direction: column; gap: 14px; padding: 15px; border: 1px solid #e2e8f0; border-radius: 13px; background: #fff; }
        #menu .category-filter-heading { display: flex; align-items: center; justify-content: space-between; gap: 10px; color: #475569; font-size: 11px; font-weight: 800; letter-spacing: .4px; text-transform: uppercase; }
        #menu .category-filter-heading span:last-child { color: #94a3b8; font-size: 10px; font-weight: 600; letter-spacing: 0; text-transform: none; }
        #menu .category-scroll-row { gap: 8px; padding: 2px 1px 5px; }
        #menu .filter-pill-btn { display: inline-flex; align-items: center; justify-content: center; gap: 8px; min-height: 38px; padding: 8px 12px; border-color: #e2e8f0; border-radius: 10px; background: #fff; color: #475569; font-size: 12px; font-weight: 700; transition: color .15s ease, background .15s ease, border-color .15s ease, box-shadow .15s ease, transform .15s ease; }
        #menu .filter-pill-btn:hover:not(.active) { border-color: #d7b7b7; background: #fffafa; color: #800000; transform: translateY(-1px); }
        #menu .filter-pill-btn.active, #menu .filter-pill-btn.active:hover { border-color: #800000; background: #800000; color: #fff !important; box-shadow: 0 3px 8px rgba(128,0,0,.18); }
        #menu .filter-pill-count { min-width: 19px; height: 19px; display: inline-flex; align-items: center; justify-content: center; padding: 0 5px; border-radius: 999px; background: #f1f5f9; color: #64748b; font-size: 10px; font-weight: 800; line-height: 1; }
        #menu .filter-pill-btn.active .filter-pill-count { background: rgba(255,255,255,.18); color: #fff; }
        #menu .filter-pill-btn:focus-visible { outline: 3px solid rgba(128,0,0,.25); outline-offset: 2px; }
        #menu .menu-filter-summary { margin: -5px 0 0; color: #64748b; font-size: 11px; }
        #menu .menu-filter-summary strong { color: #334155; }
        #menu .menu-filter-empty { grid-column: 1 / -1; display: none; padding: 30px 18px; border: 1px dashed #cbd5e1; border-radius: 12px; background: #f8fafc; color: #64748b; text-align: center; font-size: 13px; }
        #menu .menu-utility-bar { gap: 10px; }
        #menu .search-input-field { min-height: 42px; padding: 10px 13px; border-color: #cbd5e1; border-radius: 9px; font-size: 13px; }
        #menu .search-input-field:focus { border-color: #800000; box-shadow: 0 0 0 3px rgba(128,0,0,.08); }
        #menu .menu-utility-actions { display: flex; align-items: center; justify-content: flex-end; flex-wrap: wrap; gap: 8px; }
        #menu .add-product-action-btn { min-height: 40px; padding: 9px 13px; border-radius: 9px; font-size: 12.5px; box-shadow: 0 2px 6px rgba(128,0,0,.12); transition: background .15s ease, border-color .15s ease, color .15s ease, transform .15s ease; }
        #menu .add-product-action-btn:hover { opacity: 1; transform: translateY(-1px); }
        #menu .add-product-action-btn svg { width: 15px !important; height: 15px !important; margin: 0 !important; }
        #menu .menu-add-category-btn { border-color: #e2e8f0 !important; background: #fff !important; color: #475569 !important; box-shadow: none !important; }
        #menu .menu-add-category-btn:hover { border-color: #cbd5e1 !important; background: #f8fafc !important; color: #1e293b !important; }
        #menu .menu-cards-grid-matrix { grid-template-columns: repeat(auto-fill, minmax(min(100%, 280px), 1fr)); gap: 18px; margin-top: 0; align-items: stretch; }
        #menu .premium-menu-card { border-color: #e2e8f0; border-radius: 15px; box-shadow: 0 2px 9px rgba(15,23,42,.035); }
        #menu .premium-menu-card:hover { border-color: #cbd5e1; box-shadow: 0 12px 26px rgba(15,23,42,.085); transform: translateY(-3px); }
        #menu .menu-card-hero-frame { height: 190px; border-color: #f1f5f9; }
        #menu .menu-card-hero-frame img { transition: transform .3s ease; }
        #menu .premium-menu-card:hover .menu-card-hero-frame img { transform: scale(1.035); }
        #menu .menu-card-inner-body { padding: 17px; }
        #menu .menu-meta-badge-row { margin-bottom: 12px; }
        #menu .menu-meta-badge-row form { display: flex; align-items: center; }
        #menu .menu-category-tag { padding: 5px 9px; border-color: #f3d1d1; border-radius: 7px; background: #fff5f5; font-size: 9.5px; letter-spacing: .45px; }
        #menu .menu-availability { display: inline-flex; align-items: center; gap: 7px; color: #64748b; font-size: 10px; font-weight: 750; white-space: nowrap; }
        #menu .menu-availability.is-available { color: #15803d; }
        #menu .menu-availability.is-unavailable { color: #64748b; }
        #menu .menu-availability .ios-switch { width: 34px; height: 20px; }
        #menu .menu-availability .ios-slider:before { width: 16px; height: 16px; }
        #menu .menu-availability input:checked + .ios-slider:before { transform: translateX(14px); }
        #menu .menu-availability input:focus-visible + .ios-slider { outline: 3px solid rgba(128,0,0,.25); outline-offset: 2px; }
        #menu .menu-item-h3-title { margin-bottom: 9px; color: #0f172a; font-size: 16px; letter-spacing: -.15px; }
        #menu .premium-inclusions-list { gap: 6px; margin-bottom: 17px; }
        #menu .premium-inclusions-list li { color: #475569; font-size: 12px; line-height: 1.45; }
        #menu .premium-inclusions-list li::before { content: ""; width: 5px; height: 5px; flex: 0 0 5px; margin-top: 6px; border-radius: 50%; background: #b45353; }
        #menu .menu-serving-pax-line { display: flex; align-items: center; gap: 6px; margin-bottom: 5px; color: #64748b; font-size: 10px; letter-spacing: .35px; }
        #menu .menu-serving-pax-line svg { width: 14px; height: 14px; fill: none; stroke: currentColor; stroke-width: 1.8; stroke-linecap: round; stroke-linejoin: round; }
        #menu .menu-bold-price-tag { margin-bottom: 14px; color: #800000; font-size: 20px; letter-spacing: -.35px; }
        #menu .menu-action-footer-row { padding-top: 13px; }
        #menu .menu-solid-edit-trigger { min-height: 39px; border-color: #e2e8f0; border-radius: 9px; color: #334155; font-size: 12px; }
        #menu .menu-solid-edit-trigger:hover { border-color: #f0caca; background: #fff8f8; color: #800000; }
        #menu .menu-solid-edit-trigger svg { width: 14px !important; height: 14px !important; fill: currentColor !important; }
        #menu .menu-empty-state { grid-column: 1 / -1; padding: 42px 20px; border: 1px dashed #cbd5e1; border-radius: 13px; background: #f8fafc; color: #64748b; text-align: center; }
        @media (max-width: 700px) {
            #menu .menu-section-heading { align-items: flex-start; }
            #menu .menu-utility-bar { align-items: stretch; }
            #menu .search-input-field { min-width: 100%; }
            #menu .menu-utility-actions { width: 100%; }
            #menu .menu-utility-actions .add-product-action-btn { flex: 1 1 auto; justify-content: center; }
            #menu .menu-cards-grid-matrix { grid-template-columns: repeat(auto-fill, minmax(min(100%, 260px), 1fr)); }
        }
        @media (max-width: 460px) {
            #menu .menu-section-heading { gap: 10px; }
            #menu .menu-section-icon { width: 38px; height: 38px; flex-basis: 38px; }
            #menu .menu-main-title { font-size: 19px; }
            #menu .menu-item-count { font-size: 10px; }
            #menu .menu-cards-grid-matrix { grid-template-columns: minmax(0, 1fr); }
        }
        @media (prefers-reduced-motion: reduce) {
            #menu .premium-menu-card, #menu .menu-card-hero-frame img, #menu .add-product-action-btn { transition: none; }
            #menu .premium-menu-card:hover, #menu .add-product-action-btn:hover { transform: none; }
            #menu .premium-menu-card:hover .menu-card-hero-frame img { transform: none; }
        }
    </style>

    <div id="menu" class="dashboard-section" style="display:none;">
        <div class="menu-wrapper">
            
            <div class="menu-section-heading">
                <div class="menu-section-title-group">
                    <span class="menu-section-icon" aria-hidden="true">
                        <svg viewBox="0 0 24 24"><path d="M4 3v7a3 3 0 0 0 6 0V3M7 3v18M17 3v18M17 3a4 4 0 0 0-4 4v4h4"/></svg>
                    </span>
                    <div class="menu-section-title-copy">
                        <h2 class="menu-main-title">Menu Management</h2>
                        <p class="menu-section-caption">Organize your offerings, availability, and pricing.</p>
                    </div>
                </div>
                <span class="menu-item-count">{{ $menuItems->count() }} {{ \Illuminate\Support\Str::plural('item', $menuItems->count()) }}</span>
            </div>

            <div class="menu-control-panel">
            <div class="category-filter-heading">
                <span>Browse categories</span>
                <span>Choose a category to filter items</span>
            </div>
            <div class="category-scroll-row" role="group" aria-label="Filter menu by category">
                <button type="button" class="menu-filter filter-pill-btn active" aria-pressed="true" onclick="filterMenu('all', this)">
                    <span>All categories</span>
                    <span class="filter-pill-count">{{ $menuItems->count() }}</span>
                </button>
                
                <!-- Dynamically pulls every category stored in your database safely without trailing space bugs -->
                @foreach($categories as $cat)
                    <button type="button" class="menu-filter filter-pill-btn" aria-pressed="false" onclick="filterMenu('{{ strtolower(trim($cat->slug)) }}', this)">
                        <span>{{ $cat->name }}</span>
                        <span class="filter-pill-count">{{ $menuItems->where('category_id', $cat->id)->count() }}</span>
                    </button>
                @endforeach
            </div>
            <p id="menuFilterSummary" class="menu-filter-summary" aria-live="polite">
                Showing <strong>{{ $menuItems->count() }}</strong> {{ \Illuminate\Support\Str::plural('item', $menuItems->count()) }}
            </p>

            <!-- SEARCH UTILITY AND QUICK ADD ACTION BAR ROW -->
            <div class="menu-utility-bar">
                <input type="search" id="menuSearch" class="search-input-field" placeholder="Search menu item by name..." oninput="searchMenu()" aria-label="Search menu items">
                
                <div class="menu-utility-actions">
                    <!-- NEW ACCESSORY ACTION: Add Category Button Trigger -->
                    <button type="button" class="add-product-action-btn menu-add-category-btn" onclick="openAddCategoryModal()">
                        <svg xmlns="http://w3.org" viewBox="0 0 448 512" style="width: 13px; height: 13px; fill: #475569; margin-right: 2px;"><path d="M256 80c0-17.7-14.3-32-32-32s-32 14.3-32 32V224H48c-17.7 0-32 14.3-32 32s14.3 32 32 32H192V432c0 17.7 14.3 32 32 32s32-14.3 32-32V288H400c17.7 0 32-14.3 32-32s-14.3-32-32-32H256V80z"/></svg>
                        Add Category
                    </button>

                    <!-- Original Add Menu Item Button -->
                    <button type="button" class="add-product-action-btn" onclick="openAddModal()">
                        <svg xmlns="http://w3.org" viewBox="0 0 448 512" style="width: 13px; height: 13px; fill: #ffffff;"><path d="M256 80c0-17.7-14.3-32-32-32s-32 14.3-32 32V224H48c-17.7 0-32 14.3-32 32s14.3 32 32 32H192V432c0 17.7 14.3 32 32 32s32-14.3 32-32V288H400c17.7 0 32-14.3 32-32s-14.3-32-32-32H256V80z"/></svg>
                        Add Menu Item
                    </button>
                </div>
            </div>
            </div>

            <!-- UNIFIED DECK MATRIX INTERACTIVE GRID ROW CARDS START -->
            <div class="menu-cards-grid-matrix">

                @forelse($menuItems as $item)
                    
                    <div class="premium-menu-card" data-category="{{ strtolower(trim($item->category->slug)) }}">
                        
                        <!-- Symmetrical Image Content Holder Layer -->
                        <div class="menu-card-hero-frame">
                            <img src="{{ asset('storage/'.$item->image_path) }}" alt="{{ $item->name }}">
                        </div>

                        <div class="menu-card-inner-body">
                            
                            <!-- Top Row Information Line Badge Row -->
                            <div class="menu-meta-badge-row">
                                <span class="menu-category-tag">{{ $item->category->name }}</span>
                                
                                <!-- iOS-Style Availability Toggle Form Container (References your original form fields exactly) -->
                                <form method="POST" action="/admin/menu/{{ $item->id }}/toggle" style="margin:0; padding:0;">
                                    @csrf
                                    <div class="menu-availability {{ $item->status ? 'is-available' : 'is-unavailable' }}">
                                        <span>{{ $item->status ? 'Available' : 'Hidden' }}</span>
                                        <label class="ios-switch" title="{{ $item->status ? 'Hide item' : 'Make item available' }}">
                                            <input type="checkbox" aria-label="{{ $item->status ? 'Hide' : 'Make available' }} {{ $item->name }}" onchange="this.form.submit()" {{ $item->status ? 'checked' : '' }}>
                                            <span class="ios-slider"></span>
                                        </label>
                                    </div>
                                </form>
                            </div>

                            <h3 class="menu-item-h3-title">{{ $item->name }}</h3>

                            <!-- Package Inclusions Custom Checklist Iterator Loop -->
                            <ul class="premium-inclusions-list">
                                @foreach(explode("\n", $item->description) as $line)
                                    @if(trim($line) != '')
                                        <li>{{ trim($line) }}</li>
                                    @endif
                                @endforeach
                            </ul>

                            <div class="menu-serving-pax-line">
                                <svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="9" cy="8" r="3"/><path d="M3 20v-1a6 6 0 0 1 12 0v1M16 5.5a3 3 0 0 1 0 5.8M18 14a5 5 0 0 1 3 4.6V20"/></svg>
                                Capacity: {{ $item->capacity }}
                            </div>
                            <div class="menu-bold-price-tag">₱{{ number_format($item->price, 2) }}</div>

                            <!-- Footer Management Edit Trigger Trigger Action -->
                            <div class="menu-action-footer-row">
                                <button type="button" class="menu-solid-edit-trigger" onclick="openEditModal({{ $item->id }})">
                                    <svg xmlns="http://w3.org" viewBox="0 0 512 512" style="width: 12px; height: 12px; fill: #475569;"><path d="M471.6 21.7c-21.9-21.9-57.3-21.9-79.2 0L362.3 51.7l97.9 97.9 30.1-30.1c21.9-21.9 21.9-57.3 0-79.2L471.6 21.7zm-299.2 220c-6.1 6.1-10.8 13.6-13.5 21.9l-29.6 88.8c-2.9 8.6-.6 18.1 5.8 24.6s15.9 8.7 24.6 5.8l88.8-29.6c8.2-2.8 15.7-7.4 21.9-13.5L437.7 172.3 339.8 74.4 172.4 241.7zM96 64C43 64 0 107 0 160V416c0 53 43 96 96 96H352c53 0 96-43 96-96V320c0-17.7-14.3-32-32-32s-32 14.3-32 32v96c0 17.7-14.3 32-32 32H96c-17.7 0-32-14.3-32-32V160c0-17.7 14.3-32 32-32h96c17.7 0 32-14.3 32-32s-14.3-32-32-32H96z"/></svg>
                                    Edit Item
                                </button>
                            </div>

                        </div>
                    </div>

                    <div id="editModal{{ $item->id }}" class="modal" style="display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.5); z-index: 999999; align-items: center; justify-content: center; padding: 16px; box-sizing: border-box;">
                        <div class="modal-content" style="background: #ffffff; width: 100%; max-width: 440px; border-radius: 14px; padding: 24px; box-shadow: 0 25px 50px -12px rgba(0,0,0,0.25); text-align: left; position: relative; font-family: inherit;">
                            
                            <!-- Close Window Trigger Button -->
                            <button type="button" onclick="closeEditModal({{ $item->id }})" aria-label="Close edit menu item" style="position: absolute; right: 20px; top: 22px; background: #f1f5f9; border: none; border-radius: 50%; width: 30px; height: 30px; color: #475569; cursor: pointer; display: flex; align-items: center; justify-content: center; z-index: 10;">
                                <svg viewBox="0 0 24 24" style="width: 15px; height: 15px; fill: none; stroke: currentColor; stroke-width: 2; stroke-linecap: round;"><path d="m18 6-12 12M6 6l12 12"/></svg>
                            </button>

                            <!-- Form handles your exact model route configuration fields -->
                            <form method="POST" action="/admin/menu/{{ $item->id }}/update" enctype="multipart/form-data" style="margin: 0; display: flex; flex-direction: column; gap: 14px;">
                                @csrf

                                <h3 style="margin: 0 0 4px 0; font-size: 16px; color: #800000; font-weight: 800; text-transform: uppercase; letter-spacing: 0.5px;">Edit Menu Item</h3>

                                <!-- Category Selection Form Dropdown -->
                                <div style="display: flex; flex-direction: column; gap: 4px;">
                                    <label style="font-size: 12px; font-weight: 700; color: #475569;">Menu Category Selection</label>
                                    <select name="category_id" style="width: 100%; padding: 10px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 13.5px; font-weight: 600; color: #1e293b; background: #ffffff; cursor: pointer; outline: none;" required>
                                        @foreach($categories as $category)
                                            <option value="{{ $category->id }}" {{ $item->category_id == $category->id ? 'selected' : '' }}>
                                                {{ $category->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>

                                <!-- Readonly Item Name Input Field Wrapper Panel -->
                                <div class="readonly-field" style="display: flex; flex-direction: column; gap: 4px; background: #f8fafc; border: 1px solid #e2e8f0; padding: 10px; border-radius: 8px;">
                                    <div style="display: flex; justify-content: space-between; align-items: center;">
                                        <label style="font-size: 12px; font-weight: 700; color: #64748b;">Menu Product Name</label>
                                        <span class="not-editable-notice" style="font-size: 11px; font-weight: 700; color: #94a3b8; text-transform: uppercase;">(Not Editable)</span>
                                    </div>
                                    <input type="text" name="name" value="{{ $item->name }}" style="border: none; background: transparent; font-size: 14px; font-weight: 700; color: #475569; padding: 2px 0; outline: none; width: 100%; cursor: not-allowed;" readonly>
                                </div>

                                <!-- Inclusions Textarea Text Form Element -->
                                <div style="display: flex; flex-direction: column; gap: 4px;">
                                    <label style="font-size: 12px; font-weight: 700; color: #475569;">Inclusions (One item per row line)</label>
                                    <textarea name="description" style="width: 100%; min-height: 90px; padding: 10px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 13.5px; font-weight: 600; color: #1e293b; outline: none; font-family: inherit; resize: vertical;" placeholder="List menu details here...">{{ $item->description }}</textarea>
                                </div>

                                <!-- Readonly Serving Capacity Input Field Wrapper Panel -->
                                <div class="readonly-field" style="display: flex; flex-direction: column; gap: 4px; background: #f8fafc; border: 1px solid #e2e8f0; padding: 10px; border-radius: 8px;">
                                    <div style="display: flex; justify-content: space-between; align-items: center;">
                                        <label style="font-size: 12px; font-weight: 700; color: #64748b;">Serving Capacity Pax</label>
                                        <span class="not-editable-notice" style="font-size: 11px; font-weight: 700; color: #94a3b8; text-transform: uppercase;">(Not Editable)</span>
                                    </div>
                                    <input type="text" name="capacity" value="{{ $item->capacity }}" style="border: none; background: transparent; font-size: 14px; font-weight: 700; color: #475569; padding: 2px 0; outline: none; width: 100%; cursor: not-allowed;" readonly>
                                </div>

                                <!-- Dynamic Price Modifier Numeric Field Tracker -->
                                <div style="display: flex; flex-direction: column; gap: 4px;">
                                    <label style="font-size: 12px; font-weight: 700; color: #475569;">Pricing Cost (₱ PHP)</label>
                                    <input type="number" step="0.01" name="price" value="{{ $item->price }}" style="width: 100%; padding: 10px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 13.5px; font-weight: 700; color: #1e293b; outline: none; box-sizing: border-box;" required>
                                </div>

                                <!-- Display Image Selector Form Trigger Element -->
                                <div style="display: flex; flex-direction: column; gap: 4px;">
                                    <label style="font-size: 12px; font-weight: 700; color: #475569;">Update Product Display Image</label>
                                    <input type="file" name="image" style="font-size: 12.5px; color: #475569; font-weight: 600; cursor: pointer;">
                                </div>

                                <button type="submit" style="width: 100%; background: #800000; color: #ffffff; border: none; padding: 12px; border-radius: 8px; font-size: 14px; font-weight: 700; cursor: pointer; box-shadow: 0 4px 6px -1px rgba(128,0,0,0.1); margin-top: 4px;">
                                    Save Menu Changes
                                </button>
                            </form>
                        </div>
                    </div>
                @empty
                    <div class="menu-empty-state">
                        <strong style="display: block; margin-bottom: 5px; color: #334155;">No menu items yet</strong>
                        Add a menu item to start building your offerings.
                    </div>
                @endforelse
                <div id="menuFilterEmpty" class="menu-filter-empty" role="status">
                    No menu items match this category and search.
                </div>
            </div> <!-- Closes .menu-cards-grid-matrix -->

            <div id="addMenuModal" class="modal" style="display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.5); z-index: 999999; align-items: center; justify-content: center; padding: 16px; box-sizing: border-box;">
                <div class="modal-content" style="background: #ffffff; width: 100%; max-width: 440px; border-radius: 14px; padding: 24px; box-shadow: 0 25px 50px -12px rgba(0,0,0,0.25); text-align: left; position: relative; font-family: inherit;">
                    
                    <!-- Close Add Window Button -->
                    <button type="button" onclick="closeAddModal()" aria-label="Close add menu item" style="position: absolute; right: 20px; top: 22px; background: #f1f5f9; border: none; border-radius: 50%; width: 30px; height: 30px; color: #475569; cursor: pointer; display: flex; align-items: center; justify-content: center; z-index: 10;">
                        <svg viewBox="0 0 24 24" style="width: 15px; height: 15px; fill: none; stroke: currentColor; stroke-width: 2; stroke-linecap: round;"><path d="m18 6-12 12M6 6l12 12"/></svg>
                    </button>

                    <!-- Form maps exactly to your original action target attributes route lines -->
                    <form method="POST" action="/admin/menu" enctype="multipart/form-data" class="menu-form" style="margin: 0; display: flex; flex-direction: column; gap: 14px;">
                        @csrf

                        <h3 style="margin: 0 0 4px 0; display: flex; align-items: center; gap: 7px; font-size: 16px; color: #800000; font-weight: 800; text-transform: uppercase; letter-spacing: 0.5px;">
                            <svg viewBox="0 0 24 24" style="width: 17px; height: 17px; fill: none; stroke: currentColor; stroke-width: 2; stroke-linecap: round;"><path d="M12 5v14M5 12h14"/></svg>
                            Add New Menu Item
                        </h3>

                        <!-- Category Selector Input Box Element -->
                        <div style="display: flex; flex-direction: column; gap: 4px;">
                            <label style="font-size: 12px; font-weight: 700; color: #475569;">Menu Category</label>
                            <select name="category_id" style="width: 100%; padding: 10px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 13.5px; font-weight: 600; color: #1e293b; background: #ffffff; cursor: pointer; outline: none;" required>
                                <option value="" style="color: #64748b;">-- Choose Category --</option>
                                @foreach($categories as $category)
                                    <option value="{{ $category->id }}">{{ $category->name }}</option>
                                @endforeach
                            </select>
                        </div>

                        <!-- Product Title input form string -->
                        <div style="display: flex; flex-direction: column; gap: 4px;">
                            <label style="font-size: 12px; font-weight: 700; color: #475569;">Menu Name</label>
                            <input type="text" name="name" placeholder="e.g., Special Lechon Belly XL" style="width: 100%; padding: 10px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 13.5px; font-weight: 600; color: #1e293b; outline: none; box-sizing: border-box;" required>
                        </div>

                        <!-- Inclusions Textarea Text row lists element block -->
                        <div style="display: flex; flex-direction: column; gap: 4px;">
                            <label style="font-size: 12px; font-weight: 700; color: #475569;">Inclusions List</label>
                            <textarea name="description" placeholder="List package inclusions..." style="width: 100%; min-height: 90px; padding: 10px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 13.5px; font-weight: 600; color: #1e293b; outline: none; font-family: inherit; resize: vertical;" required></textarea>
                        </div>

                        <!-- Serving Volume Capacity Input field text tracker -->
                        <div style="display: flex; flex-direction: column; gap: 4px;">
                            <label style="font-size: 12px; font-weight: 700; color: #475569;">Serving Capacity Description</label>
                            <input type="text" name="capacity" placeholder="e.g., 15-20 pax" style="width: 100%; padding: 10px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 13.5px; font-weight: 600; color: #1e293b; outline: none; box-sizing: border-box;" required>
                        </div>

                        <!-- Numeric Value Base Currency Price Field tracking line -->
                        <div style="display: flex; flex-direction: column; gap: 4px;">
                            <label style="font-size: 12px; font-weight: 700; color: #475569;">Pricing Cost Price (₱ PHP)</label>
                            <input type="number" step="0.01" name="price" placeholder="0.00" style="width: 100%; padding: 10px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 13.5px; font-weight: 700; color: #1e293b; outline: none; box-sizing: border-box;" required>
                        </div>

                        <!-- Media Image Binary Multi-part selector file trigger block -->
                        <div style="display: flex; flex-direction: column; gap: 4px;">
                            <label style="font-size: 12px; font-weight: 700; color: #475569;">Upload Product Display Image</label>
                            <input type="file" name="image" style="font-size: 12.5px; color: #475569; font-weight: 600; cursor: pointer;" required>
                        </div>

                        <button type="submit" style="width: 100%; background: #800000; color: #ffffff; border: none; padding: 12px; border-radius: 8px; font-size: 14px; font-weight: 700; cursor: pointer; box-shadow: 0 4px 6px -1px rgba(128,0,0,0.1); margin-top: 4px;">
                            Save New Item
                        </button>
                    </form>
                </div>
            </div>

            <!-- =========================================================================
            PREMIUM RESPONSIVE ADD NEW CATEGORY OVERLAY MODAL FORM
            ========================================================================= -->
            <div id="addCategoryModal" class="modal" style="display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.5); z-index: 999999; align-items: center; justify-content: center; padding: 16px; box-sizing: border-box;">
                <div class="modal-content" style="background: #ffffff; width: 100%; max-width: 400px; border-radius: 14px; padding: 24px; box-shadow: 0 25px 50px -12px rgba(0,0,0,0.25); text-align: left; position: relative; font-family: inherit;">
                    
                    <!-- Fixed Position Close Button Shipped Inside Bounds -->
                    <button type="button" onclick="closeAddCategoryModal()" style="position: absolute; right: 20px; top: 22px; background: #f1f5f9; border: none; border-radius: 50%; width: 28px; height: 28px; font-size: 13px; color: #475569; cursor: pointer; display: flex; align-items: center; justify-content: center; font-weight: 700; z-index: 10;">✕</button>

                    <form method="POST" action="/admin/categories" class="menu-form" style="margin: 0; display: flex; flex-direction: column; gap: 14px;">
                        @csrf

                        <h3 style="margin: 0 0 4px 0; font-size: 16px; color: #800000; font-weight: 800; text-transform: uppercase; letter-spacing: 0.5px;">Add New Category</h3>

                        <div style="display: flex; flex-direction: column; gap: 4px;">
                            <label style="font-size: 12px; font-weight: 700; color: #475569;">Category Title Name</label>
                            <input type="text" name="name" placeholder="e.g., Lechon" style="width: 100%; padding: 10px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 13.5px; font-weight: 600; color: #1e293b; outline: none; box-sizing: border-box;" required>
                        </div>

                        <button type="submit" style="width: 100%; background: #800000; color: #ffffff; border: none; padding: 12px; border-radius: 8px; font-size: 14px; font-weight: 700; cursor: pointer; box-shadow: 0 4px 6px -1px rgba(128,0,0,0.1); margin-top: 4px;">
                            Save Category
                        </button>
                    </form>
                </div>
            </div>

        </div> <!-- Closes .menu-wrapper -->
    </div> <!-- Closes #menu master section container -->

    <!-- DRIVERS -->

    <style>
        #drivers { padding: 24px; box-sizing: border-box; font-family: inherit; color: #0f172a; }
        .drivers-workspace { display: grid; grid-template-columns: minmax(280px, 340px) minmax(0, 1fr); gap: 24px; align-items: start; width: 100%; text-align: left; }
        .driver-registration-card, .drivers-fleet-panel { background: #fff; border: 1px solid #e2e8f0; border-radius: 16px; box-shadow: 0 4px 18px rgba(15,23,42,.04); box-sizing: border-box; }
        .driver-registration-card, .drivers-fleet-panel { padding: 22px; }
        .drivers-card-heading { display: flex; align-items: center; gap: 11px; margin: 0 0 20px; padding-bottom: 16px; border-bottom: 1px solid #f1f5f9; }
        .drivers-heading-icon { display: inline-flex; align-items: center; justify-content: center; width: 40px; height: 40px; flex: 0 0 40px; border-radius: 12px; background: #fff1f2; color: #800000; }
        .drivers-heading-icon svg { width: 20px; height: 20px; fill: none; stroke: currentColor; stroke-width: 1.8; stroke-linecap: round; stroke-linejoin: round; }
        .drivers-heading-copy { min-width: 0; }
        .drivers-heading-copy h3 { margin: 0; color: #0f172a; font-size: 16px; font-weight: 800; letter-spacing: -.2px; }
        .drivers-heading-copy p { margin: 4px 0 0; color: #64748b; font-size: 12px; line-height: 1.45; }
        .driver-registration-form { display: flex; flex-direction: column; gap: 15px; margin: 0; }
        .driver-registration-form > div { display: flex; flex-direction: column; gap: 6px; }
        .driver-registration-form label { color: #334155 !important; font-size: 12.5px !important; font-weight: 700 !important; }
        .driver-registration-form input { min-height: 42px; padding: 10px 12px !important; border: 1px solid #cbd5e1 !important; border-radius: 9px !important; background: #fff; color: #0f172a; font: inherit; font-size: 13px !important; transition: border-color .15s ease, box-shadow .15s ease; }
        .driver-registration-form input:focus { border-color: #800000 !important; outline: none; box-shadow: 0 0 0 3px rgba(128,0,0,.08); }
        .driver-submit-btn { width: 100%; min-height: 44px; display: inline-flex; align-items: center; justify-content: center; gap: 8px; margin-top: 3px; padding: 11px 14px; border: 0; border-radius: 9px; background: #800000; color: #fff; font-size: 13px; font-weight: 750; cursor: pointer; transition: background .15s ease, transform .15s ease; }
        .driver-submit-btn:hover { background: #991b1b; transform: translateY(-1px); }
        .driver-submit-btn svg { width: 17px; height: 17px; fill: none; stroke: currentColor; stroke-width: 2; stroke-linecap: round; stroke-linejoin: round; }
        .drivers-fleet-panel { min-width: 0; }
        .drivers-fleet-heading { display: flex; justify-content: space-between; align-items: center; gap: 12px; margin-bottom: 18px; }
        .drivers-count-badge { flex: 0 0 auto; padding: 5px 10px; border: 1px solid #e2e8f0; border-radius: 999px; background: #f8fafc; color: #475569; font-size: 11px; font-weight: 800; }
        .drivers-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(min(100%, 280px), 1fr)); gap: 14px; width: 100%; }
        .driver-card { min-width: 0; padding: 17px; border: 1px solid #e2e8f0 !important; border-radius: 13px !important; background: #fff; box-shadow: 0 2px 8px rgba(15,23,42,.025) !important; display: flex; flex-direction: column; transition: border-color .16s ease, box-shadow .16s ease, transform .16s ease; }
        .driver-card:hover { border-color: #cbd5e1 !important; box-shadow: 0 10px 24px rgba(15,23,42,.07) !important; transform: translateY(-2px); }
        .driver-card-header { display: flex; align-items: center; gap: 11px; min-width: 0; padding-bottom: 14px; border-bottom: 1px solid #f1f5f9; }
        .driver-avatar { width: 44px !important; height: 44px !important; flex: 0 0 44px; border: 0 !important; border-radius: 13px !important; background: #fff1f2 !important; color: #800000 !important; font-size: 16px !important; font-weight: 800 !important; }
        .driver-identity { min-width: 0; flex: 1; }
        .driver-name { display: block; overflow: hidden; color: #0f172a; font-size: 14px; font-weight: 800; line-height: 1.3; text-overflow: ellipsis; white-space: nowrap; }
        .driver-id { display: block; margin-top: 3px; color: #94a3b8; font-family: ui-monospace, SFMono-Regular, Menlo, monospace; font-size: 11px; font-weight: 600; }
        .driver-status-badge { display: inline-flex; align-items: center; gap: 6px; flex: 0 0 auto; padding: 5px 8px; border: 1px solid currentColor; border-radius: 999px; font-size: 10px; font-weight: 800; line-height: 1; white-space: nowrap; }
        .driver-status-badge svg { width: 7px; height: 7px; fill: currentColor; }
        .driver-details-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 9px; margin: 14px 0; }
        .driver-detail-item { min-width: 0; padding: 10px; border: 1px solid #f1f5f9; border-radius: 9px; background: #f8fafc; }
        .driver-detail-label { display: block; margin-bottom: 5px; color: #64748b; font-size: 10px; font-weight: 700; letter-spacing: .25px; text-transform: uppercase; }
        .driver-detail-value { display: block; overflow: hidden; color: #1e293b; font-size: 12px; font-weight: 750; text-overflow: ellipsis; white-space: nowrap; }
        .driver-detail-value.driver-total-value { color: #800000; }
        .driver-attendance-control { display: flex; align-items: center; justify-content: space-between; gap: 8px; padding-top: 12px; border-top: 1px solid #f1f5f9; }
        .driver-attendance-control > span { color: #475569; font-size: 11px; font-weight: 700; }
        .driver-attendance-control select { max-width: 155px; padding: 7px 9px !important; border: 1px solid #cbd5e1 !important; border-radius: 8px !important; background: #fff !important; font-size: 11px !important; font-weight: 700 !important; cursor: pointer; }
        .driver-card-actions { display: flex; gap: 8px; margin-top: auto; padding-top: 14px; border-top: 1px solid #f1f5f9; }
        .driver-card-actions button { min-height: 36px; border-radius: 8px !important; }
        .drivers-empty-state { grid-column: 1 / -1; padding: 38px 20px; border: 1px dashed #cbd5e1; border-radius: 12px; background: #f8fafc; color: #64748b; text-align: center; }
        @media (max-width: 920px) { .drivers-workspace { grid-template-columns: minmax(0, 1fr); } }
        @media (max-width: 520px) { #drivers { padding: 14px; } .driver-registration-card, .drivers-fleet-panel { padding: 17px; } .drivers-grid { grid-template-columns: minmax(0, 1fr); } }
        @media (prefers-reduced-motion: reduce) { .driver-card, .driver-submit-btn { transition: none; } .driver-card:hover, .driver-submit-btn:hover { transform: none; } }
    </style>

    <!-- DRIVERS MANAGEMENT TERMINAL CONTAINER WORKSPACE (Batch 1: Registration Form Terminal) -->
    <div id="drivers" class="dashboard-section" style="display:none;">
        
            <!-- UPGRADED RESPONSIVE AUTO-GRID WORKSPACE (Direct Safe Replacement) -->
        <div class="drivers-workspace">
            
            <!-- COLUMN 1: VERTICAL DRIVER REGISTRATION TERMINAL FORM CARD -->
            <div class="driver-registration-card">
                <div class="drivers-card-heading">
                    <span class="drivers-heading-icon" aria-hidden="true">
                        <svg viewBox="0 0 24 24"><path d="M12 5v14M5 12h14"/></svg>
                    </span>
                    <div class="drivers-heading-copy">
                        <h3>Register New Driver</h3>
                        <p>Create a driver account and add them to your fleet.</p>
                    </div>
                </div>
                
                <form method="POST" action="/admin/drivers" class="driver-registration-form">
                    @csrf
                    
                    <div style="display: flex; flex-direction: column; gap: 4px;">
                        <label style="font-size: 12.5px; font-weight: 700; color: #475569;">Rider Full Name</label>
                        <input type="text" name="name" placeholder="e.g., Juan Dela Cruz" style="padding: 10px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 13.5px; width: 100%; box-sizing: border-box;" required>
                    </div>

                    <div style="display: flex; flex-direction: column; gap: 4px;">
                        <label style="font-size: 12.5px; font-weight: 700; color: #475569;">Email Address (Login ID)</label>
                        <input type="email" name="email" placeholder="juan@gmail.com" style="padding: 10px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 13.5px; width: 100%; box-sizing: border-box;" required>
                    </div>

                    <div style="display: flex; flex-direction: column; gap: 4px; position: relative; width: 100%;">
                        <label style="font-size: 12.5px; font-weight: 700; color: #475569;">Account Password</label>
                        <div style="position: relative; display: flex; align-items: center; width: 100%;">
                            <input type="password" name="password" id="registrationDriverPassword" placeholder="Minimum 6 characters" style="padding: 10px; padding-right: 42px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 13.5px; width: 100%; box-sizing: border-box;" required>
                            
                            <!-- Dynamic High-Utility SVG Eye Button Toggle -->
                            <button type="button" onclick="toggleDriverPasswordVisibility()" id="passwordToggleBtn" style="position: absolute; right: 12px; background: none; border: none; cursor: pointer; padding: 0; margin: 0; display: flex; align-items: center; justify-content: center; height: 100%;">
                                <!-- Eye With Slash Vector (Visible on Load) -->
                                <svg id="eyeWithSlashIcon" xmlns="http://w3.org" viewBox="0 0 24 24" style="width: 18px; height: 18px; fill: none; stroke: #64748b; stroke-width: 2; stroke-linecap: round; stroke-linejoin: round;">
                                    <path d="M9.88 9.88a3 3 0 1 0 4.24 4.24"></path>
                                    <path d="M10.73 5.08A10.43 10.43 0 0 1 12 5c7 0 10 7 10 7a13.16 13.16 0 0 1-1.67 2.68"></path>
                                    <path d="M6.61 6.61A13.52 13.52 0 0 0 2 12s3 7 10 7a9.74 9.74 0 0 0 5.39-1.61"></path>
                                    <line x1="2" y1="2" x2="22" y2="22"></line>
                                </svg>
                                <!-- Eye Only Open Vector (Hidden on Load) -->
                                <svg id="eyeOpenIcon" xmlns="http://w3.org" viewBox="0 0 24 24" style="width: 18px; height: 18px; fill: none; stroke: #64748b; stroke-width: 2; stroke-linecap: round; stroke-linejoin: round; display: none;">
                                    <path d="M1 12s3-7 10-7 10 7 10 7-3 7-10 7-10-7-10-7z"></path>
                                    <circle cx="12" cy="12" r="3"></circle>
                                </svg>
                            </button>
                        </div>
                    </div>

                    <div style="display: flex; flex-direction: column; gap: 4px;">
                        <label style="font-size: 12.5px; font-weight: 700; color: #475569;">Contact Mobile Number</label>
                        <input type="text" name="phone_number" placeholder="e.g., 09171234567" style="padding: 10px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 13.5px; width: 100%; box-sizing: border-box;" required>
                    </div>

                    <div style="display: flex; flex-direction: column; gap: 4px;">
                        <label style="font-size: 12.5px; font-weight: 700; color: #475569;">Motorcycle Plate Number</label>
                        <input type="text" name="plate_number" placeholder="e.g., 123-ABC or MV File" style="padding: 10px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 13.5px; width: 100%; box-sizing: border-box;" required>
                    </div>

                    <button type="submit" class="driver-submit-btn">
                        <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 5v14M5 12h14"/></svg>
                        Register Driver Account
                    </button>
                </form>
            </div>

            <!-- COLUMN 2: ACTIVE TEAM FLEET MONITOR GRID PANEL -->
            <div class="drivers-fleet-panel">
                <div class="drivers-fleet-heading">
                    <div class="drivers-card-heading" style="margin: 0; padding: 0; border: 0;">
                        <span class="drivers-heading-icon" aria-hidden="true">
                            <svg viewBox="0 0 24 24"><circle cx="5.5" cy="16.5" r="3.5"/><circle cx="18.5" cy="16.5" r="3.5"/><path d="m8.5 16.5 3-7h4l3 7M9.5 13.5h7M13 9.5l-2-3H8"/></svg>
                        </span>
                        <div class="drivers-heading-copy">
                            <h3>Your Drivers</h3>
                            <p>Manage availability and delivery activity.</p>
                        </div>
                    </div>
                    <span class="drivers-count-badge">{{ $drivers->count() }} {{ \Illuminate\Support\Str::plural('driver', $drivers->count()) }}</span>
                </div>
                
                <div class="drivers-grid">
                    @forelse($drivers as $driver)
                        <div class="driver-card">
                            
                            <div>
                                <div class="driver-card-header">
                                    <div class="driver-avatar" style="display: flex; align-items: center; justify-content: center;">
                                        {{ strtoupper(substr($driver->user->name ?? 'D', 0, 1)) }}
                                    </div>
                                    <div class="driver-identity">
                                        <strong class="driver-name">{{ $driver->user->name }}</strong>
                                        <span class="driver-id">ID: #DR-00{{ $driver->id }}</span>
                                    </div>
                                    
                                    <span class="driver-status-badge" style="color: {{ $driver->status === 'available' ? '#15803d' : ($driver->status === 'on_delivery' ? '#c2410c' : '#b91c1c') }}; background: {{ $driver->status === 'available' ? '#f0fdf4' : ($driver->status === 'on_delivery' ? '#fff7ed' : '#fef2f2') }};">
                                        <svg viewBox="0 0 8 8" aria-hidden="true"><circle cx="4" cy="4" r="4"/></svg>
                                        {{ $driver->status === 'available' ? 'Available' : ($driver->status === 'on_delivery' ? 'On Delivery' : 'Off Duty') }}
                                    </span>
                                </div>

                                <div class="driver-details-grid">
                                    <div class="driver-detail-item">
                                        <span class="driver-detail-label">Phone</span>
                                        <strong class="driver-detail-value">{{ $driver->phone_number ?? 'None' }}</strong>
                                    </div>
                                    <div class="driver-detail-item">
                                        <span class="driver-detail-label">Plate number</span>
                                        <strong class="driver-detail-value" style="text-transform: uppercase;">{{ $driver->plate_number }}</strong>
                                    </div>
                                    <div class="driver-detail-item">
                                        <span class="driver-detail-label">Deliveries today</span>
                                        <strong class="driver-detail-value">{{ $driver->daily_deliveries }}</strong>
                                    </div>
                                    <div class="driver-detail-item">
                                        <span class="driver-detail-label">Total deliveries</span>
                                        <strong class="driver-detail-value driver-total-value">{{ $driver->total_deliveries }}</strong>
                                    </div>
                                </div>
                                    
                                <div class="driver-attendance-control">
                                        <span>Attendance status</span>
                                        
                                        <!-- Appended ?tab=drivers parameter directly to form route path -->
                                        <form method="POST" action="/admin/drivers/{{ $driver->id }}/toggle-status?tab=drivers" style="margin: 0; padding: 0;">
                                            @csrf
                                            <select name="status" onchange="this.form.submit()" style="color: {{ $driver->status === 'available' ? '#16a34a' : ($driver->status === 'on_delivery' ? '#ea580c' : '#dc2626') }};">
                                                <option value="available" {{ $driver->status === 'available' ? 'selected' : '' }}>Available</option>
                                                <option value="on_delivery" {{ $driver->status === 'on_delivery' ? 'selected' : '' }} disabled>On Delivery</option>
                                                <option value="inactive" {{ $driver->status === 'inactive' ? 'selected' : '' }}>Absent (Off-Duty)</option>
                                            </select>
                                        </form>
                                </div>
                            </div>

                            <!-- Footer Rows: Balanced Action Management Edit and Delete Buttons Flex Row -->
                            <div class="driver-card-actions">
                                <!-- Edit Trigger Button (SVG icon integrated safely) -->
                                <button type="button" onclick="openEditDriverModal({ id: '{{ $driver->id }}', name: '{{ addslashes($driver->user->name) }}', phone: '{{ $driver->phone_number }}', plate: '{{ addslashes($driver->plate_number) }}' })" style="flex: 1; border: 1px solid #cbd5e1; background: #ffffff; border-radius: 6px; padding: 8px; font-size: 12.5px; font-weight: 700; color: #475569; cursor: pointer; display: inline-flex; align-items: center; justify-content: center; gap: 6px;">
                                    <svg xmlns="http://w3.org" viewBox="0 0 512 512" style="width: 13px; height: 13px; fill: #475569;"><path d="M471.6 21.7c-21.9-21.9-57.3-21.9-79.2 0L362.3 51.7l97.9 97.9 30.1-30.1c21.9-21.9 21.9-57.3 0-79.2L471.6 21.7zm-299.2 220c-6.1 6.1-10.8 13.6-13.5 21.9l-29.6 88.8c-2.9 8.6-.6 18.1 5.8 24.6s15.9 8.7 24.6 5.8l88.8-29.6c8.2-2.8 15.7-7.4 21.9-13.5L437.7 172.3 339.8 74.4 172.4 241.7zM96 64C43 64 0 107 0 160V416c0 53 43 96 96 96H352c53 0 96-43 96-96V320c0-17.7-14.3-32-32-32s-32 14.3-32 32v96c0 17.7-14.3 32-32 32H96c-17.7 0-32-14.3-32-32V160c0-17.7 14.3-32 32-32h96c17.7 0 32-14.3 32-32s-14.3-32-32-32H96z"/></svg>
                                    Edit
                                </button>
                                
                                <!-- Delete Request Form Wrapper (SVG icon integrated & redirect query attached) -->
                                <form method="POST" action="/admin/drivers/{{ $driver->id }}/delete?tab=drivers" onsubmit="return confirm('Are you sure you want to completely remove this courier account? This removes all account log records permanently.')" style="flex: 1; margin: 0; padding: 0; display: flex;">
                                    @csrf
                                    <button type="submit" style="width: 100%; border: 1px solid #fecaca; background: #fff5f5; border-radius: 6px; padding: 8px; font-size: 12.5px; font-weight: 700; color: #dc2626; cursor: pointer; display: inline-flex; align-items: center; justify-content: center; gap: 6px;">
                                        <svg xmlns="http://w3.org" viewBox="0 0 448 512" style="width: 12px; height: 12px; fill: #dc2626;"><path d="M135.2 17.7L128 32H32C14.3 32 0 46.3 0 64S14.3 96 32 96H416c17.7 0 32-14.3 32-32s-14.3-32-32-32H320l-7.2-14.3C307.4 6.8 296.3 0 284.2 0H163.8c-12.1 0-23.2 6.8-28.6 17.7zM416 128H32L53.2 467c1.6 25.3 22.6 45 47.9 45H346.9c25.3 0 46.3-19.7 47.9-45L416 128z"/></svg>
                                        Delete
                                    </button>
                                </form>
                            </div>

                        </div>
                    @empty

                        <!-- Fallback Placeholder -->
                        <div class="drivers-empty-state">
                            <strong style="display: block; margin-bottom: 5px; color: #334155;">No drivers yet</strong>
                            Register your first driver using the form to get your fleet started.
                        </div>
                    @endforelse
                </div>
            </div>

        </div>
    </div>

    <!-- SETTINGS -->

    <!-- =========================================================================
        ⚙️ MODERN CLEAN AESTHETIC SETTINGS & OPERATIONAL CONSOLE
        ========================================================================= -->
    <style>
        /* Modern Settings Layout System */
        .settings-console-layout { display: flex; flex-direction: column; gap: 24px; width: 100%; box-sizing: border-box; text-align: left; }
        
        /* Section Header Banner */
        .settings-header-banner { display: flex; justify-content: space-between; align-items: flex-start; flex-wrap: wrap; gap: 14px; padding-bottom: 4px; }
        .settings-title-group { display: flex; flex-direction: column; gap: 4px; }
        .settings-heading-title { margin: 0; font-size: 22px; color: #0f172a; font-weight: 800; letter-spacing: -0.4px; display: flex; align-items: center; gap: 10px; }
        .settings-title-icon-badge { width: 30px; height: 30px; border-radius: 8px; background: #800000; color: #ffffff; display: inline-flex; align-items: center; justify-content: center; flex-shrink: 0; box-shadow: 0 2px 6px rgba(128,0,0,0.25); }
        .settings-subheading-caption { margin: 0; font-size: 13px; color: #64748b; font-weight: 500; }
        
        /* Two-Column Harmonious Grid Layout */
        .settings-two-col-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 24px; width: 100%; box-sizing: border-box; align-items: start; }
        .settings-column-stack { display: flex; flex-direction: column; gap: 24px; width: 100%; box-sizing: border-box; }

        /* Unified Card Surface */
        .settings-surface-card { background: #ffffff; border: 1px solid #e2e8f0; border-radius: 16px; padding: 24px; box-shadow: 0 1px 3px rgba(15,23,42,0.03), 0 4px 12px rgba(15,23,42,0.02); display: flex; flex-direction: column; gap: 18px; box-sizing: border-box; width: 100%; position: relative; }
        .settings-surface-card:hover { border-color: #cbd5e1; }
        
        /* Card Header & Icon Avatars */
        .settings-card-header { display: flex; justify-content: space-between; align-items: flex-start; gap: 12px; padding-bottom: 14px; border-bottom: 1px solid #f1f5f9; width: 100%; box-sizing: border-box; }
        .settings-card-identity { display: flex; align-items: center; gap: 12px; }
        .settings-icon-avatar { width: 40px; height: 40px; border-radius: 10px; display: flex; align-items: center; justify-content: center; flex-shrink: 0; }
        .settings-card-title-box { display: flex; flex-direction: column; gap: 2px; }
        .settings-card-title { margin: 0; font-size: 15.5px; font-weight: 800; color: #0f172a; letter-spacing: -0.2px; }
        .settings-card-desc { margin: 0; font-size: 12px; color: #64748b; font-weight: 500; line-height: 1.4; }

        /* Clean Form Controls */
        .settings-form-stack { display: flex; flex-direction: column; gap: 16px; width: 100%; margin: 0; }
        .settings-input-group { display: flex; flex-direction: column; gap: 6px; width: 100%; text-align: left; box-sizing: border-box; }
        .settings-label { font-size: 12.5px; font-weight: 700; color: #334155; display: flex; align-items: center; gap: 6px; }
        .settings-label-helper { font-size: 11px; font-weight: 500; color: #94a3b8; }
        .settings-input-field { padding: 10px 14px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 13.5px; width: 100%; box-sizing: border-box; color: #0f172a; font-weight: 600; outline: none; background: #ffffff; transition: all 0.15s ease; }
        .settings-input-field:focus { border-color: #800000; box-shadow: 0 0 0 3px rgba(128,0,0,0.08); }
        .settings-input-field[readonly] { background: #f8fafc; color: #64748b; cursor: default; }
        textarea.settings-input-field { resize: vertical; min-height: 76px; font-family: inherit; line-height: 1.5; }

        /* Interactive Buttons */
        .settings-primary-btn { background: #800000; color: #ffffff; border: none; padding: 11px 18px; border-radius: 8px; font-size: 13.5px; font-weight: 700; cursor: pointer; transition: all 0.15s ease; display: inline-flex; align-items: center; justify-content: center; gap: 8px; box-shadow: 0 2px 6px rgba(128,0,0,0.18); width: 100%; }
        .settings-primary-btn:hover { background: #991b1b; transform: translateY(-1px); box-shadow: 0 4px 10px rgba(128,0,0,0.22); }
        .settings-primary-btn:active { transform: translateY(0); }
        
        .settings-header-action-btn { background: #f8fafc; border: 1px solid #cbd5e1; color: #1e293b; border-radius: 8px; padding: 7px 13px; font-size: 12px; font-weight: 700; cursor: pointer; display: inline-flex; align-items: center; gap: 6px; transition: all 0.15s ease; white-space: nowrap; }
        .settings-header-action-btn:hover { background: #800000; border-color: #800000; color: #ffffff; transform: translateY(-1px); }
        .settings-header-action-btn:active { transform: translateY(0); }

        /* Action Chips & Table Buttons */
        .settings-chip-btn { padding: 5px 10px; border-radius: 6px; font-size: 11.5px; font-weight: 700; cursor: pointer; display: inline-flex; align-items: center; gap: 4px; border: 1px solid transparent; background: transparent; text-decoration: none; transition: all 0.15s ease; }
        .settings-chip-edit { background: #eff6ff; border-color: #bfdbfe; color: #1d4ed8; }
        .settings-chip-edit:hover { background: #dbeafe; border-color: #93c5fd; }
        .settings-chip-delete { background: #fef2f2; border-color: #fecaca; color: #dc2626; }
        .settings-chip-delete:hover { background: #fee2e2; border-color: #fca5a5; }
        .settings-chip-unlock { background: #fffbeb; border-color: #fde68a; color: #b45309; }
        .settings-chip-unlock:hover { background: #fef3c7; border-color: #fcd34d; }

        /* Data Tables */
        .settings-table-container { width: 100%; overflow-x: auto; -webkit-overflow-scrolling: touch; border-radius: 10px; border: 1px solid #f1f5f9; }
        .settings-clean-table { width: 100%; border-collapse: collapse; font-size: 12.5px; text-align: left; }
        .settings-clean-table thead tr { background: #f8fafc; border-bottom: 1px solid #e2e8f0; }
        .settings-clean-table th { padding: 11px 14px; font-size: 11px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.5px; color: #64748b; }
        .settings-clean-table tbody tr { border-bottom: 1px solid #f1f5f9; transition: background 0.15s ease; }
        .settings-clean-table tbody tr:hover { background: #f8fafc; }
        .settings-clean-table tbody tr:last-child { border-bottom: none; }
        .settings-clean-table td { padding: 12px 14px; vertical-align: middle; color: #334155; font-weight: 600; }

        /* Capacity Display Widget */
        .capacity-stat-widget { background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 12px; padding: 16px; display: flex; align-items: center; justify-content: space-between; gap: 16px; }
        .capacity-number-badge { font-size: 28px; font-weight: 800; color: #0f172a; line-height: 1; letter-spacing: -0.5px; display: flex; align-items: baseline; gap: 4px; }
        .capacity-number-badge span { font-size: 13px; font-weight: 600; color: #64748b; }

        /* QR Code Display Card */
        .qr-display-box { display: flex; align-items: center; gap: 16px; background: #f8fafc; border: 1px dashed #cbd5e1; border-radius: 12px; padding: 14px; }
        .qr-thumbnail-img { width: 90px; height: 90px; object-fit: contain; border-radius: 8px; background: #ffffff; padding: 4px; border: 1px solid #e2e8f0; box-shadow: 0 2px 6px rgba(15,23,42,0.05); }
        .qr-status-info { display: flex; flex-direction: column; gap: 4px; }

        /* Modern Modal System */
        .settings-modal-backdrop-layer { position: fixed !important; top: 0 !important; left: 0 !important; width: 100vw !important; height: 100vh !important; background: rgba(15, 23, 42, 0.45) !important; backdrop-filter: blur(6px) !important; display: none; align-items: center !important; justify-content: center !important; z-index: 99999 !important; padding: 16px !important; box-sizing: border-box !important; }
        .settings-modal-content-card { background: #ffffff; padding: 26px; border-radius: 18px; width: 100%; max-width: 440px; box-shadow: 0 25px 30px -5px rgba(15,23,42,0.15), 0 15px 15px -5px rgba(15,23,42,0.06); position: relative; display: flex; flex-direction: column; gap: 18px; animation: settingsModalZoomIn 0.2s cubic-bezier(0.16, 1, 0.3, 1); box-sizing: border-box; text-align: left; }
        @keyframes settingsModalZoomIn { from { transform: scale(0.96) translateY(8px); opacity: 0; } to { transform: scale(1) translateY(0); opacity: 1; } }
        .settings-modal-close-x { position: absolute; top: 16px; right: 16px; width: 30px; height: 30px; border-radius: 8px; background: #f1f5f9; border: none; color: #64748b; font-size: 14px; font-weight: 700; cursor: pointer; display: flex; align-items: center; justify-content: center; transition: all 0.15s ease; }
        .settings-modal-close-x:hover { background: #fee2e2; color: #dc2626; }

        /* Responsive Screen Breakpoints */
        @media screen and (max-width: 960px) {
            .settings-two-col-grid { grid-template-columns: 1fr !important; gap: 18px !important; }
            .settings-surface-card { padding: 18px !important; border-radius: 14px !important; }
            .capacity-stat-widget { flex-direction: column; align-items: flex-start; }
        }
    </style>

    <div id="settings" class="dashboard-section" style="display:none; width: 100%; box-sizing: border-box;">
        <div class="settings-console-layout">
            
            <!-- SECTION HEADER BANNER -->
            <div class="settings-header-banner">
                <div class="settings-title-group">
                    <h2 class="settings-heading-title">
                        <span class="settings-title-icon-badge">
                            <!-- Sliders / Settings SVG -->
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="3"></circle><path d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 0 1 0 2.83 2 2 0 0 1-2.83 0l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 0 1-2 2 2 2 0 0 1-2-2v-.09A1.65 1.65 0 0 0 9 19.4a1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 0 1-2.83 0 2 2 0 0 1 0-2.83l.06-.06a1.65 1.65 0 0 0 .33-1.82 1.65 1.65 0 0 0-1.51-1H3a2 2 0 0 1-2-2 2 2 0 0 1 2-2h.09A1.65 1.65 0 0 0 4.6 9a1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 0 1 0-2.83 2 2 0 0 1 2.83 0l.06.06a1.65 1.65 0 0 0 1.82.33H9a1.65 1.65 0 0 0 1-1.51V3a2 2 0 0 1 2-2 2 2 0 0 1 2 2v.09a1.65 1.65 0 0 0 1 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 0 1 2.83 0 2 2 0 0 1 0 2.83l-.06.06a1.65 1.65 0 0 0-.33 1.82V9a1.65 1.65 0 0 0 1.51 1H21a2 2 0 0 1 2 2 2 2 0 0 1-2 2h-.09a1.65 1.65 0 0 0-1.51 1z"></path></svg>
                        </span>
                        Operational Console & Store Settings
                    </h2>
                    <p class="settings-subheading-caption">Configure store details, payment gateways, kitchen daily capacity, and delivery courier zones</p>
                </div>
            </div>

            <!-- =========================================================================
                ROW 1: PRIMARY STORE CONFIGURATION (BUSINESS INFO & PAYMENTS/CAPACITY)
                ========================================================================= -->
            <div class="settings-two-col-grid">
                
                <!-- CARD 1: STORE IDENTITY, ALERTS & POLICIES -->
                <div class="settings-surface-card">
                    <div class="settings-card-header">
                        <div class="settings-card-identity">
                            <div class="settings-icon-avatar" style="background: #fdf2f2; border: 1px solid #fecaca;">
                                <!-- Storefront SVG -->
                                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#800000" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"></path><polyline points="9 22 9 12 15 12 15 22"></polyline></svg>
                            </div>
                            <div class="settings-card-title-box">
                                <h3 class="settings-card-title">Store Identity & Policies</h3>
                                <p class="settings-card-desc">Business details, order alert dispatch, and checkout policies</p>
                            </div>
                        </div>
                    </div>

                    <form method="POST" action="/admin/settings/business" class="settings-form-stack">
                        @csrf
                        
                        <div class="settings-input-group">
                            <label class="settings-label">
                                <!-- Tag SVG -->
                                <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20.59 13.41l-7.17 7.17a2 2 0 0 1-2.83 0L2 12V2h10l8.59 8.59a2 2 0 0 1 0 2.82z"></path><line x1="7" y1="7" x2="7.01" y2="7"></line></svg>
                                Catering Business Name
                            </label>
                            <input type="text" name="business_name" class="settings-input-field" placeholder="e.g., ILA ANJU FOODS" value="{{ $setting->business_name ?? '' }}" required>
                        </div>

                        <div class="settings-input-group">
                            <label class="settings-label">
                                <!-- Phone SVG -->
                                <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"></path></svg>
                                Contact Hotline Number
                            </label>
                            <input type="text" name="contact_number" class="settings-input-field" placeholder="e.g., 0912 345 6789" value="{{ $setting->contact_number ?? '' }}">
                        </div>

                        <div class="settings-input-group">
                            <label class="settings-label">
                                <!-- Mail SVG -->
                                <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"></path><polyline points="22,6 12,13 2,6"></polyline></svg>
                                Notification Dispatch Email
                                <span class="settings-label-helper">(Free Gmail alert recipient)</span>
                            </label>
                            <input type="email" name="notification_email" class="settings-input-field" placeholder="e.g., manager.ilaanju@gmail.com" value="{{ $setting->notification_email ?? '' }}">
                            <span style="font-size: 11.5px; color: #64748b; font-weight: 500;">Order receipts and instant notification summaries will be routed to this address.</span>
                        </div>

                        <div class="settings-input-group">
                            <label class="settings-label">
                                <!-- Map Pin SVG -->
                                <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"></path><circle cx="12" cy="10" r="3"></circle></svg>
                                Physical Store Address
                            </label>
                            <textarea name="business_address" class="settings-input-field" placeholder="Complete Street, Barangay, Municipality location">{{ $setting->business_address ?? '' }}</textarea>
                        </div>

                        <div class="settings-input-group">
                            <label class="settings-label">
                                <!-- Scroll / File SVG -->
                                <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path><polyline points="14 2 14 8 20 8"></polyline><line x1="16" y1="13" x2="8" y2="13"></line><line x1="16" y1="17" x2="8" y2="17"></line><polyline points="10 9 9 9 8 9"></polyline></svg>
                                Live Checkout Policy Notice
                                <span class="settings-label-helper">(Visible to customers before checkout)</span>
                            </label>
                            <textarea name="checkout_policy_notice" class="settings-input-field" style="min-height: 95px;" placeholder="Specify catering cutoffs, advance deposit policies, or cancellation terms...">{{ $setting->checkout_policy_notice ?? '' }}</textarea>
                        </div>

                        <button type="submit" class="settings-primary-btn" style="margin-top: 4px;">
                            <!-- Check SVG -->
                            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="20 6 9 17 4 12"></polyline></svg>
                            Save Store Information & Policies
                        </button>
                    </form>
                </div>

                <!-- RIGHT COLUMN STACK (GCASH & KITCHEN CAPACITY) -->
                <div class="settings-column-stack">
                    
                    <!-- CARD 2: GCASH MOBILE PAYMENT PROFILE -->
                    <div class="settings-surface-card">
                        <div class="settings-card-header">
                            <div class="settings-card-identity">
                                <div class="settings-icon-avatar" style="background: #eff6ff; border: 1px solid #bfdbfe;">
                                    <!-- Credit Card / Wallet SVG -->
                                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#2563eb" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="1" y="4" width="22" height="16" rx="2" ry="2"></rect><line x1="1" y1="10" x2="23" y2="10"></line></svg>
                                </div>
                                <div class="settings-card-title-box">
                                    <h3 class="settings-card-title">GCash Payment Gateway</h3>
                                    <p class="settings-card-desc">Mobile wallet details & customer QR code payment</p>
                                </div>
                            </div>
                        </div>

                        <form method="POST" action="/admin/settings/gcash" enctype="multipart/form-data" class="settings-form-stack">
                            @csrf
                            
                            <div class="settings-input-group">
                                <label class="settings-label">Registered GCash Account Name</label>
                                <input type="text" name="gcash_name" class="settings-input-field" placeholder="e.g., JUAN D." value="{{ $setting->gcash_name ?? '' }}">
                            </div>

                            <div class="settings-input-group">
                                <label class="settings-label">GCash Mobile Wallet Number</label>
                                <input type="text" name="gcash_number" class="settings-input-field" placeholder="e.g., 0917 123 4567" value="{{ $setting->gcash_number ?? '' }}">
                            </div>

                            <div class="settings-input-group">
                                <label class="settings-label">
                                    <!-- Upload Image SVG -->
                                    <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="18" height="18" rx="2" ry="2"></rect><circle cx="8.5" cy="8.5" r="1.5"></circle><polyline points="21 15 16 10 5 21"></polyline></svg>
                                    Upload / Replace QR Code Image
                                </label>
                                <input type="file" name="gcash_qr_image" class="settings-input-field" style="padding: 7px 10px; font-size: 12.5px;">
                            </div>

                            @if(isset($setting) && $setting->gcash_qr_image)
                                <div class="qr-display-box">
                                    <img src="{{ asset('storage/'.$setting->gcash_qr_image) }}" alt="GCash QR Code" class="qr-thumbnail-img">
                                    <div class="qr-status-info">
                                        <span style="font-size: 11px; font-weight: 700; color: #059669; background: #ecfdf5; border: 1px solid #a7f3d0; padding: 2px 8px; border-radius: 20px; display: inline-block; width: fit-content;">✓ Active QR Code</span>
                                        <span style="font-size: 12px; font-weight: 600; color: #334155;">Customer Checkout Display</span>
                                        <span style="font-size: 11px; color: #64748b;">Scan-to-pay is active on customer checkout orders.</span>
                                    </div>
                                </div>
                            @endif

                            <button type="submit" class="settings-primary-btn">
                                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="20 6 9 17 4 12"></polyline></svg>
                                Update GCash Payment Profile
                            </button>
                        </form>
                    </div>

                    <!-- CARD 3: KITCHEN DAILY ORDER CAPACITY LIMIT -->
                    <div class="settings-surface-card">
                        <div class="settings-card-header">
                            <div class="settings-card-identity">
                                <div class="settings-icon-avatar" style="background: #fffbeb; border: 1px solid #fde68a;">
                                    <!-- Gauge / Sliders SVG -->
                                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#d97706" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"></circle><polyline points="12 6 12 12 16 14"></polyline></svg>
                                </div>
                                <div class="settings-card-title-box">
                                    <h3 class="settings-card-title">Daily Kitchen Capacity</h3>
                                    <p class="settings-card-desc">Safety ceiling for maximum orders processed per day</p>
                                </div>
                            </div>
                            <button type="button" class="settings-header-action-btn" onclick="openCapacityModal()">
                                <!-- Sliders SVG -->
                                <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><line x1="4" y1="21" x2="4" y2="14"></line><line x1="4" y1="10" x2="4" y2="3"></line><line x1="12" y1="21" x2="12" y2="12"></line><line x1="12" y1="8" x2="12" y2="3"></line><line x1="20" y1="21" x2="20" y2="16"></line><line x1="20" y1="12" x2="20" y2="3"></line><line x1="1" y1="14" x2="7" y2="14"></line><line x1="9" y1="8" x2="15" y2="8"></line><line x1="17" y1="16" x2="23" y2="16"></line></svg>
                                Adjust Limit
                            </button>
                        </div>

                        <div class="capacity-stat-widget">
                            <div>
                                <span style="font-size: 11.5px; font-weight: 700; color: #64748b; text-transform: uppercase; letter-spacing: 0.5px;">Max Booking Cap</span>
                                <div class="capacity-number-badge">
                                    {{ optional($setting)->max_orders_per_day ?? 5 }}
                                    <span>orders / day</span>
                                </div>
                            </div>
                            <div style="font-size: 12px; color: #475569; max-width: 240px; line-height: 1.4;">
                                Prevents kitchen overload by warning customers when capacity for their requested date is reached.
                            </div>
                        </div>
                    </div>

                </div> <!-- Closes Right Stack -->
            </div> <!-- Closes Row 1 -->

            <!-- =========================================================================
                ROW 2: LOGISTICS & SCHEDULE MANAGEMENT (DELIVERY ZONES & BLACKOUTS)
                ========================================================================= -->
            <div class="settings-two-col-grid">
                
                <!-- CARD 4: DELIVERY ZONES & COURIER FEES -->
                <div class="settings-surface-card">
                    <div class="settings-card-header">
                        <div class="settings-card-identity">
                            <div class="settings-icon-avatar" style="background: #ecfdf5; border: 1px solid #a7f3d0;">
                                <!-- Map / Navigation SVG -->
                                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#059669" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polygon points="1 6 1 22 8 18 16 22 23 18 23 2 16 6 8 2 1 6"></polygon><line x1="8" y1="2" x2="8" y2="18"></line><line x1="16" y1="6" x2="16" y2="22"></line></svg>
                            </div>
                            <div class="settings-card-title-box">
                                <h3 class="settings-card-title">Delivery Areas & Logistics</h3>
                                <p class="settings-card-desc">Supported catering zones & fixed courier delivery rates</p>
                            </div>
                        </div>
                        <button type="button" class="settings-header-action-btn" onclick="openAddAreaModal()">
                            <!-- Plus SVG -->
                            <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><line x1="12" y1="5" x2="12" y2="19"></line><line x1="5" y1="12" x2="19" y2="12"></line></svg>
                            Add Delivery Zone
                        </button>
                    </div>

                    <div class="settings-table-container">
                        <table class="settings-clean-table">
                            <thead>
                                <tr>
                                    <th>Barangay / Zone Name</th>
                                    <th>Courier Fee</th>
                                    <th style="text-align: right;">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($deliveryAreas as $area)
                                    <tr>
                                        <td style="color: #0f172a; font-weight: 700;">{{ $area->area_name }}</td>
                                        <td>
                                            @if($area->delivery_fee == 0)
                                                <span style="font-size: 11px; font-weight: 700; color: #059669; background: #ecfdf5; border: 1px solid #a7f3d0; padding: 3px 8px; border-radius: 6px;">
                                                    Free Delivery
                                                </span>
                                            @else
                                                <span style="font-weight: 700; color: #1e293b; font-variant-numeric: tabular-nums;">
                                                    ₱{{ number_format($area->delivery_fee, 2) }}
                                                </span>
                                            @endif
                                        </td>
                                        <td style="text-align: right;">
                                            <div style="display: inline-flex; align-items: center; gap: 6px;">
                                                <button type="button" class="settings-chip-btn settings-chip-edit" onclick="openAreaModal({{ $area->id }})">
                                                    <!-- Pencil SVG -->
                                                    <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"></path><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"></path></svg>
                                                    Edit
                                                </button>
                                                
                                                <form method="POST" action="/admin/delivery-areas/{{ $area->id }}/delete" style="margin: 0; display: inline;" onsubmit="return confirm('Remove {{ $area->area_name }} from delivery areas?');">
                                                    @csrf
                                                    <button type="submit" class="settings-chip-btn settings-chip-delete">
                                                        <!-- Trash SVG -->
                                                        <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="3 6 5 6 21 6"></polyline><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"></path></svg>
                                                        Delete
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="3" style="text-align: center; color: #94a3b8; padding: 28px; font-style: italic;">
                                            No delivery locations added yet. Click "+ Add Delivery Zone" above.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- CARD 5: CALENDAR BLACKOUT DATES & HOLIDAYS -->
                <div class="settings-surface-card">
                    <div class="settings-card-header">
                        <div class="settings-card-identity">
                            <div class="settings-icon-avatar" style="background: #fef2f2; border: 1px solid #fecaca;">
                                <!-- Calendar Lockout SVG -->
                                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#dc2626" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect><line x1="16" y1="2" x2="16" y2="6"></line><line x1="8" y1="2" x2="8" y2="6"></line><line x1="3" y1="10" x2="21" y2="10"></line><line x1="10" y1="14" x2="14" y2="18"></line><line x1="14" y1="14" x2="10" y2="18"></line></svg>
                            </div>
                            <div class="settings-card-title-box">
                                <h3 class="settings-card-title">Calendar Blackouts</h3>
                                <p class="settings-card-desc">Hard-lock dates to prevent customers from scheduling orders</p>
                            </div>
                        </div>
                        <button type="button" class="settings-header-action-btn" onclick="document.getElementById('addBlackoutModal').style.display='flex'">
                            <!-- Plus SVG -->
                            <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><line x1="12" y1="5" x2="12" y2="19"></line><line x1="5" y1="12" x2="19" y2="12"></line></svg>
                            Block Date
                        </button>
                    </div>

                    <div class="settings-table-container">
                        <table class="settings-clean-table">
                            <thead>
                                <tr>
                                    <th>Locked Date</th>
                                    <th>Transparency Reason Notice</th>
                                    <th style="text-align: right;">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($blackoutDates as $bd)
                                    <tr>
                                        <td>
                                            <span style="font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace; font-size: 11.5px; font-weight: 700; color: #800000; background: #fdf2f2; border: 1px solid #fecaca; padding: 3px 8px; border-radius: 6px;">
                                                {{ \Carbon\Carbon::parse($bd->blockout_date)->format('M d, Y') }}
                                            </span>
                                        </td>
                                        <td style="font-size: 12px; color: #475569; font-weight: 500;">
                                            {{ $bd->transparency_reason }}
                                        </td>
                                        <td style="text-align: right;">
                                            <form method="POST" action="/admin/settings/blackout/{{ $bd->id }}/delete" style="margin: 0; display: inline;">
                                                @csrf
                                                <button type="submit" class="settings-chip-btn settings-chip-unlock" title="Unlock date to allow bookings again">
                                                    <!-- Unlock SVG -->
                                                    <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="11" width="18" height="11" rx="2" ry="2"></rect><path d="M7 11V7a5 5 0 0 1 9.9-1"></path></svg>
                                                    Unlock
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="3" style="text-align: center; color: #94a3b8; padding: 28px; font-style: italic;">
                                            No holiday dates blocked. Click "+ Block Date" above to enforce schedule lockouts.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

            </div> <!-- Closes Row 2 -->

        </div> <!-- Closes .settings-console-layout -->
    </div> <!-- Closes #settings Master Section block -->

    <!-- =========================================================================
        MODAL 1: UPDATE KITCHEN DAILY CAPACITY
        ========================================================================= -->
    <div id="capacitySettingsModal" class="settings-modal-backdrop-layer" onclick="closeCapacityModal()">
        <div class="settings-modal-content-card" onclick="event.stopPropagation();">
            <button type="button" class="settings-modal-close-x" onclick="closeCapacityModal()">✕</button>

            <form method="POST" action="/admin/settings/capacity/update" style="margin: 0; display: flex; flex-direction: column; gap: 14px; width: 100%;">
                @csrf
                <div style="display: flex; align-items: center; gap: 10px;">
                    <div style="width: 34px; height: 34px; border-radius: 8px; background: #fffbeb; border: 1px solid #fde68a; display: flex; align-items: center; justify-content: center;">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#d97706" stroke-width="2"><circle cx="12" cy="12" r="10"></circle><polyline points="12 6 12 12 16 14"></polyline></svg>
                    </div>
                    <div>
                        <h3 style="margin: 0; font-size: 16px; color: #0f172a; font-weight: 800;">Adjust Daily Kitchen Capacity</h3>
                        <p style="margin: 0; font-size: 12px; color: #64748b;">Set maximum orders your kitchen can comfortably fulfill in a single day.</p>
                    </div>
                </div>

                <div class="settings-input-group">
                    <label class="settings-label">Max Orders Per Day Limit</label>
                    <input type="number" name="max_orders_per_day" class="settings-input-field" value="{{ optional($setting)->max_orders_per_day ?? 5 }}" min="1" required>
                </div>

                <button type="submit" class="settings-primary-btn" style="margin-top: 6px;">
                    Save Capacity Settings
                </button>
            </form>
        </div>
    </div>

    <!-- =========================================================================
        MODAL 2: ADD NEW CALENDAR BLACKOUT DATE
        ========================================================================= -->
    <div id="addBlackoutModal" class="settings-modal-backdrop-layer settings-override-isolated" onclick="document.getElementById('addBlackoutModal').style.display='none'">
        <div class="settings-modal-content-card" onclick="event.stopPropagation();">
            <button type="button" class="settings-modal-close-x" onclick="document.getElementById('addBlackoutModal').style.display='none'">✕</button>

            <form method="POST" action="/admin/settings/blackout" style="margin: 0; display: flex; flex-direction: column; gap: 14px; width: 100%;">
                @csrf
                <div style="display: flex; align-items: center; gap: 10px;">
                    <div style="width: 34px; height: 34px; border-radius: 8px; background: #fef2f2; border: 1px solid #fecaca; display: flex; align-items: center; justify-content: center;">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#dc2626" stroke-width="2"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect><line x1="16" y1="2" x2="16" y2="6"></line><line x1="8" y1="2" x2="8" y2="6"></line><line x1="3" y1="10" x2="21" y2="10"></line></svg>
                    </div>
                    <div>
                        <h3 style="margin: 0; font-size: 16px; color: #0f172a; font-weight: 800;">Block Calendar Date</h3>
                        <p style="margin: 0; font-size: 12px; color: #64748b;">Hard-lock calendar dates on checkout to prevent customer bookings.</p>
                    </div>
                </div>

                <div class="settings-input-group">
                    <label class="settings-label">Select Closed Date</label>
                    <input type="date" name="blockout_date" class="settings-input-field" required>
                </div>

                <div class="settings-input-group">
                    <label class="settings-label">Transparency Notice Message</label>
                    <input type="text" name="transparency_reason" class="settings-input-field" placeholder="e.g., Closed for Holy Week Observance" required>
                </div>

                <button type="submit" class="settings-primary-btn" style="margin-top: 6px;">
                    Enforce Calendar Lockout
                </button>
            </form>
        </div>
    </div>

    <!-- =========================================================================
        MODAL 3: ADD NEW DELIVERY AREA
        ========================================================================= -->
    <div id="addAreaModal" class="settings-modal-backdrop-layer settings-override-isolated" onclick="closeAddAreaModal()">
        <div class="settings-modal-content-card" onclick="event.stopPropagation();">
            <button type="button" class="settings-modal-close-x" onclick="closeAddAreaModal()">✕</button>

            <form method="POST" action="/admin/delivery-areas" style="margin: 0; display: flex; flex-direction: column; gap: 14px; width: 100%;">
                @csrf
                <div style="display: flex; align-items: center; gap: 10px;">
                    <div style="width: 34px; height: 34px; border-radius: 8px; background: #ecfdf5; border: 1px solid #a7f3d0; display: flex; align-items: center; justify-content: center;">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#059669" stroke-width="2"><polygon points="1 6 1 22 8 18 16 22 23 18 23 2 16 6 8 2 1 6"></polygon></svg>
                    </div>
                    <div>
                        <h3 style="margin: 0; font-size: 16px; color: #0f172a; font-weight: 800;">Add New Delivery Area</h3>
                        <p style="margin: 0; font-size: 12px; color: #64748b;">Specify supported barangay or zone name and its fixed courier rate.</p>
                    </div>
                </div>

                <div class="settings-input-group">
                    <label class="settings-label">Barangay / Zone Name</label>
                    <input type="text" name="area_name" class="settings-input-field" placeholder="e.g., Barangay Zone 5" required>
                </div>

                <div class="settings-input-group">
                    <label class="settings-label">Delivery Courier Fee (₱)</label>
                    <input type="number" step="0.01" name="delivery_fee" class="settings-input-field" placeholder="0.00 (Enter 0 for Free Delivery)" required>
                </div>

                <button type="submit" class="settings-primary-btn" style="margin-top: 6px;">
                    Save Delivery Area
                </button>
            </form>
        </div>
    </div>

    <!-- =========================================================================
        MODAL 4: EDIT DELIVERY AREA POPUPS (DYNAMICALLY GENERATED FOR EACH AREA)
        ========================================================================= -->
    @foreach($deliveryAreas as $area)
        <div id="areaModal{{ $area->id }}" class="settings-modal-backdrop-layer" onclick="closeAreaModal({{ $area->id }})">
            <div class="settings-modal-content-card" onclick="event.stopPropagation();">
                <button type="button" class="settings-modal-close-x" onclick="closeAreaModal({{ $area->id }})">✕</button>

                <form method="POST" action="/admin/delivery-areas/{{ $area->id }}/update" style="margin: 0; display: flex; flex-direction: column; gap: 14px; width: 100%;">
                    @csrf
                    <div style="display: flex; align-items: center; gap: 10px;">
                        <div style="width: 34px; height: 34px; border-radius: 8px; background: #eff6ff; border: 1px solid #bfdbfe; display: flex; align-items: center; justify-content: center;">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#2563eb" stroke-width="2"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"></path><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"></path></svg>
                        </div>
                        <div>
                            <h3 style="margin: 0; font-size: 16px; color: #0f172a; font-weight: 800;">Edit Delivery Area</h3>
                            <p style="margin: 0; font-size: 12px; color: #64748b;">Update zone name or courier fee.</p>
                        </div>
                    </div>
                    
                    <div class="settings-input-group">
                        <label class="settings-label">Area / Barangay Name</label>
                        <input type="text" name="area_name" class="settings-input-field" value="{{ $area->area_name }}" required>
                    </div>

                    <div class="settings-input-group">
                        <label class="settings-label">Delivery Courier Fee (₱)</label>
                        <input type="number" step="0.01" name="delivery_fee" class="settings-input-field" value="{{ $area->delivery_fee }}" required>
                    </div>

                    <button type="submit" class="settings-primary-btn" style="margin-top: 6px;">
                        Update Delivery Area
                    </button>
                </form>
            </div>
        </div>
    @endforeach  

    <!-- ANALYTICS -->
    <!-- =========================================================================
    📈 MODERN CLEAN AESTHETIC BUSINESS ANALYTICS & REVENUE INTELLIGENCE
    ========================================================================= -->
    <style>
        /* Modern Analytics Layout System */
        .analytics-main-layout { display: flex; flex-direction: column; gap: 24px; width: 100%; text-align: left; box-sizing: border-box; }
        
        /* Section Header Banner */
        .analytics-header-banner { display: flex; justify-content: space-between; align-items: flex-start; flex-wrap: wrap; gap: 14px; padding-bottom: 4px; }
        .analytics-title-group { display: flex; flex-direction: column; gap: 4px; }
        .analytics-heading-title { margin: 0; font-size: 22px; color: #0f172a; font-weight: 800; letter-spacing: -0.4px; display: flex; align-items: center; gap: 10px; }
        .analytics-heading-title .title-accent-icon { width: 30px; height: 30px; border-radius: 8px; background: #800000; color: #ffffff; display: inline-flex; align-items: center; justify-content: center; flex-shrink: 0; box-shadow: 0 2px 6px rgba(128,0,0,0.25); }
        .analytics-subheading-caption { margin: 0; font-size: 13px; color: #64748b; font-weight: 500; }
        .analytics-live-status-pill { display: inline-flex; align-items: center; gap: 7px; background: #ecfdf5; border: 1px solid #a7f3d0; padding: 6px 12px; border-radius: 20px; font-size: 12px; font-weight: 700; color: #059669; }
        .analytics-live-pulse-dot { width: 8px; height: 8px; border-radius: 50%; background: #10b981; box-shadow: 0 0 0 3px rgba(16, 185, 129, 0.25); animation: pulseLiveDot 2s infinite; }
        @keyframes pulseLiveDot {
            0% { box-shadow: 0 0 0 0 rgba(16, 185, 129, 0.4); }
            70% { box-shadow: 0 0 0 6px rgba(16, 185, 129, 0); }
            100% { box-shadow: 0 0 0 0 rgba(16, 185, 129, 0); }
        }

        /* Sleek Date Filter & Action Toolbar */
        .analytics-control-bar { display: flex; justify-content: space-between; align-items: center; background: #ffffff; border: 1px solid #e2e8f0; padding: 12px 18px; border-radius: 14px; gap: 14px; flex-wrap: wrap; width: 100%; box-sizing: border-box; box-shadow: 0 1px 3px rgba(15,23,42,0.03); }
        .filter-form-group { display: flex; align-items: center; gap: 10px; flex-wrap: wrap; }
        .filter-input-wrapper { display: flex; align-items: center; gap: 8px; background: #f8fafc; border: 1px solid #cbd5e1; border-radius: 8px; padding: 2px 10px; transition: border-color 0.15s ease, background-color 0.15s ease; }
        .filter-input-wrapper:focus-within { border-color: #800000; background-color: #ffffff; box-shadow: 0 0 0 3px rgba(128,0,0,0.08); }
        .filter-input-icon { width: 14px; height: 14px; fill: #64748b; flex-shrink: 0; }
        .analytics-dropdown-select { border: none; background: transparent; font-size: 13px; font-weight: 600; color: #1e293b; padding: 7px 4px; outline: none; cursor: pointer; }
        .analytics-filter-submit-btn { background: #800000; color: #ffffff; border: none; padding: 8px 16px; border-radius: 8px; font-size: 13px; font-weight: 700; cursor: pointer; display: inline-flex; align-items: center; gap: 6px; transition: all 0.15s ease; box-shadow: 0 2px 6px rgba(128,0,0,0.18); }
        .analytics-filter-submit-btn:hover { background: #991b1b; transform: translateY(-1px); }
        .analytics-filter-submit-btn:active { transform: translateY(0); }
        .analytics-export-excel-btn { background: #ffffff; border: 1.5px solid #10b981; color: #047857; padding: 8px 16px; border-radius: 8px; font-size: 13px; font-weight: 700; cursor: pointer; display: inline-flex; align-items: center; gap: 8px; text-decoration: none; transition: all 0.15s ease; }
        .analytics-export-excel-btn:hover { background: #ecfdf5; border-color: #059669; color: #065f46; transform: translateY(-1px); box-shadow: 0 2px 6px rgba(16,185,129,0.15); }
        .analytics-export-excel-btn:active { transform: translateY(0); }

        /* KPI Metric Cards Grid */
        .metrics-counters-deck { display: grid; grid-template-columns: repeat(auto-fit, minmax(240px, 1fr)); gap: 16px; width: 100%; box-sizing: border-box; }
        .analytics-kpi-card { background: #ffffff; border: 1px solid #e2e8f0; border-radius: 14px; padding: 20px 22px; display: flex; flex-direction: column; justify-content: space-between; min-height: 140px; box-shadow: 0 1px 3px rgba(15,23,42,0.03), 0 4px 12px rgba(15,23,42,0.02); transition: all 0.2s cubic-bezier(0.4, 0, 0.2, 1); position: relative; box-sizing: border-box; text-decoration: none; }
        .analytics-kpi-card:hover { transform: translateY(-2px); box-shadow: 0 8px 20px -4px rgba(15,23,42,0.08), 0 4px 8px -2px rgba(15,23,42,0.03); border-color: #cbd5e1; }
        
        .kpi-top-row { display: flex; justify-content: space-between; align-items: center; margin-bottom: 12px; }
        .kpi-title-caption { font-size: 11.5px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.6px; color: #64748b; }
        .kpi-icon-badge { width: 40px; height: 40px; border-radius: 10px; display: flex; align-items: center; justify-content: center; flex-shrink: 0; transition: transform 0.2s ease; }
        .analytics-kpi-card:hover .kpi-icon-badge { transform: scale(1.08); }
        
        .kpi-value-text { font-size: 26px; font-weight: 800; color: #0f172a; line-height: 1.15; letter-spacing: -0.6px; font-variant-numeric: tabular-nums; margin-bottom: 10px; }
        .kpi-footer-meta { display: flex; align-items: center; justify-content: space-between; font-size: 12px; font-weight: 600; color: #64748b; }
        .kpi-chip-pill { display: inline-flex; align-items: center; gap: 5px; font-size: 11px; font-weight: 700; padding: 3px 8px; border-radius: 20px; }
        .kpi-toggle-hint { font-size: 11.5px; font-weight: 700; color: #800000; display: inline-flex; align-items: center; gap: 4px; }
        .toggle-chevron-icon { width: 12px; height: 12px; transition: transform 0.25s ease; fill: #800000; }
        .analytics-kpi-card.is-active .toggle-chevron-icon { transform: rotate(180deg); }
        .analytics-kpi-card.is-active { border-color: #800000; box-shadow: 0 0 0 2px rgba(128,0,0,0.12), 0 8px 20px -4px rgba(15,23,42,0.08); }

        /* Monthly Sales Ledger Drawer Panel */
        #revenueBreakdownSection { background: #ffffff; border: 1px solid #e2e8f0; border-radius: 14px; padding: 22px; box-shadow: 0 4px 16px -2px rgba(15,23,42,0.06); box-sizing: border-box; width: 100%; text-align: left; }
        .ledger-panel-header { display: flex; justify-content: space-between; align-items: center; padding-bottom: 14px; margin-bottom: 16px; border-bottom: 1px solid #f1f5f9; flex-wrap: wrap; gap: 10px; }
        .ledger-panel-title { color: #800000; margin: 0; font-size: 16px; font-weight: 800; display: flex; align-items: center; gap: 8px; letter-spacing: -0.2px; }
        .ledger-close-btn { background: #f8fafc; border: 1px solid #e2e8f0; color: #64748b; padding: 6px 12px; border-radius: 7px; font-size: 12px; font-weight: 700; cursor: pointer; transition: all 0.15s ease; display: inline-flex; align-items: center; gap: 5px; }
        .ledger-close-btn:hover { background: #fee2e2; border-color: #fca5a5; color: #991b1b; }

        /* Table Design */
        .ledger-table-wrap { width: 100%; overflow-x: auto; -webkit-overflow-scrolling: touch; border-radius: 10px; border: 1px solid #f1f5f9; }
        .analytics-ledger-table { width: 100%; border-collapse: collapse; font-size: 12.5px; text-align: left; min-width: 820px; }
        .analytics-ledger-table thead tr { background: #f8fafc; color: #475569; font-weight: 700; border-bottom: 1px solid #e2e8f0; }
        .analytics-ledger-table th { padding: 12px 14px; font-size: 11px; text-transform: uppercase; letter-spacing: 0.5px; color: #64748b; }
        .analytics-ledger-table tbody tr { border-bottom: 1px solid #f1f5f9; transition: background 0.15s ease; }
        .analytics-ledger-table tbody tr:hover { background: #f8fafc; }
        .analytics-ledger-table tbody tr:last-child { border-bottom: none; }
        .analytics-ledger-table td { padding: 12px 14px; vertical-align: middle; color: #334155; }
        .tracking-chip { display: inline-block; font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace; font-size: 11.5px; font-weight: 700; color: #800000; background: #fef2f2; border: 1px solid #fecaca; padding: 3px 8px; border-radius: 6px; }
        .fulfillment-pill { display: inline-flex; align-items: center; gap: 6px; font-size: 11px; font-weight: 700; padding: 4px 9px; border-radius: 6px; }

        /* Card Surfaces */
        .analytics-card-surface { background: #ffffff; border: 1px solid #e2e8f0; border-radius: 16px; padding: 22px; box-shadow: 0 1px 3px rgba(15,23,42,0.03), 0 4px 12px rgba(15,23,42,0.02); box-sizing: border-box; width: 100%; display: flex; flex-direction: column; justify-content: space-between; }
        
        .card-surface-header { display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 18px; padding-bottom: 12px; border-bottom: 1px solid #f1f5f9; gap: 10px; flex-wrap: wrap; }
        .card-surface-title-group { display: flex; flex-direction: column; gap: 2px; }
        .card-surface-title { margin: 0; font-size: 15.5px; font-weight: 800; color: #0f172a; letter-spacing: -0.2px; display: flex; align-items: center; gap: 8px; }
        .card-surface-subtitle { margin: 0; font-size: 12px; font-weight: 500; color: #64748b; }
        .card-header-badge { font-size: 11px; font-weight: 700; background: #f8fafc; border: 1px solid #e2e8f0; color: #475569; padding: 4px 10px; border-radius: 20px; white-space: nowrap; display: inline-flex; align-items: center; gap: 5px; }

        /* 📈 SVG Modern Smooth Line Chart System */
        .line-chart-stage-box { width: 100%; position: relative; padding: 10px 0 4px 0; overflow: visible; }
        .line-chart-svg-canvas { width: 100%; height: auto; display: block; overflow: visible; }
        
        .chart-point-marker { cursor: pointer; outline: none; }
        .chart-point-marker .marker-guideline { opacity: 0; transition: opacity 0.2s ease; }
        .chart-point-marker .marker-outer-dot { transition: all 0.2s cubic-bezier(0.4, 0, 0.2, 1); }
        .chart-point-marker .marker-tooltip { opacity: 0.92; transition: all 0.2s ease; pointer-events: none; }
        .chart-point-marker:hover .marker-guideline,
        .chart-point-marker:focus .marker-guideline { opacity: 0.6; }
        .chart-point-marker:hover .marker-outer-dot,
        .chart-point-marker:focus .marker-outer-dot { r: 8px; fill: #800000; stroke: #ffffff; filter: drop-shadow(0 2px 6px rgba(128,0,0,0.4)); }
        .chart-point-marker:hover .marker-tooltip,
        .chart-point-marker:focus .marker-tooltip { opacity: 1; transform: translateY(-4px); }

        /* 3-Column Operational Breakdown Row */
        .analytics-three-col-grid { display: grid; grid-template-columns: 1.35fr 1fr 1fr; gap: 20px; width: 100%; box-sizing: border-box; align-items: stretch; }

        /* Segmented Ratio & Distribution */
        .distribution-visual-container { display: flex; flex-direction: column; gap: 16px; width: 100%; }
        .ratio-segmented-track { width: 100%; height: 10px; background: #f1f5f9; border-radius: 20px; overflow: hidden; display: flex; box-shadow: inset 0 1px 2px rgba(0,0,0,0.05); }
        .ratio-segment-fill { height: 100%; transition: width 0.6s cubic-bezier(0.4, 0, 0.2, 1); }
        
        .ratio-subcards-deck { display: grid; grid-template-columns: 1fr 1fr; gap: 10px; width: 100%; }
        .ratio-mini-card { background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 10px; padding: 12px 10px; display: flex; flex-direction: column; gap: 3px; text-align: left; }
        .ratio-card-header-line { display: flex; align-items: center; justify-content: space-between; font-size: 11px; font-weight: 700; color: #475569; }
        .ratio-dot-indicator { width: 7px; height: 7px; border-radius: 50%; display: inline-block; }
        .ratio-huge-pct { font-size: 19px; font-weight: 800; color: #0f172a; line-height: 1.2; letter-spacing: -0.4px; }
        .ratio-sub-count { font-size: 11px; font-weight: 600; color: #64748b; }

        /* Leaderboard Items */
        .leaderboard-list-stack { display: flex; flex-direction: column; gap: 8px; width: 100%; }
        .leaderboard-row-item { display: flex; align-items: center; justify-content: space-between; padding: 9px 12px; background: #f8fafc; border: 1px solid #f1f5f9; border-radius: 10px; transition: all 0.15s ease; gap: 12px; }
        .leaderboard-row-item:hover { background: #ffffff; border-color: #cbd5e1; box-shadow: 0 2px 6px rgba(15,23,42,0.04); }
        .leaderboard-rank-badge { width: 26px; height: 26px; border-radius: 7px; display: flex; align-items: center; justify-content: center; font-size: 11.5px; font-weight: 800; flex-shrink: 0; }
        .rank-gold { background: linear-gradient(135deg, #fef08a, #facc15); color: #854d0e; box-shadow: 0 2px 4px rgba(250,204,21,0.25); }
        .rank-silver { background: linear-gradient(135deg, #f1f5f9, #cbd5e1); color: #334155; }
        .rank-bronze { background: linear-gradient(135deg, #fed7aa, #fb923c); color: #9a3412; }
        .rank-default { background: #f1f5f9; color: #64748b; }
        .leaderboard-info-block { flex: 1; display: flex; flex-direction: column; gap: 3px; min-width: 0; }
        .leaderboard-dish-title { font-size: 13px; font-weight: 700; color: #1e293b; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
        .leaderboard-dish-track { width: 100%; max-width: 180px; height: 5px; background: #e2e8f0; border-radius: 10px; overflow: hidden; }
        .leaderboard-dish-fill { height: 100%; background: #800000; border-radius: 10px; }
        .leaderboard-qty-pill { font-size: 11.5px; font-weight: 800; color: #059669; background: #ecfdf5; border: 1px solid #a7f3d0; padding: 3px 9px; border-radius: 20px; white-space: nowrap; }

        /* Responsiveness */
        @media screen and (max-width: 1100px) {
            .analytics-three-col-grid { grid-template-columns: 1fr !important; gap: 18px !important; }
        }
        @media screen and (max-width: 768px) {
            .analytics-header-banner { flex-direction: column; align-items: flex-start; gap: 8px; }
            .analytics-control-bar { flex-direction: column; align-items: stretch; gap: 10px; }
            .filter-form-group { width: 100%; justify-content: space-between; }
            .filter-input-wrapper { flex: 1; }
            .analytics-export-excel-btn { justify-content: center; width: 100%; }
            .metrics-counters-deck { grid-template-columns: repeat(2, 1fr); gap: 12px; }
            .analytics-kpi-card { padding: 14px 16px; min-height: 120px; }
            .kpi-value-text { font-size: 20px; }
        }
        @media screen and (max-width: 480px) {
            .metrics-counters-deck { grid-template-columns: 1fr; }
            .ratio-subcards-deck { grid-template-columns: 1fr; }
        }
    </style>

    <div id="analytics" class="dashboard-section" style="display:none;">
        <div class="analytics-main-layout">
            
            <!-- SECTION HEADER BANNER -->
            <div class="analytics-header-banner">
                <div class="analytics-title-group">
                    <h2 class="analytics-heading-title">
                        <span class="title-accent-icon">
                            <!-- Chart Bar / Line SVG -->
                            <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><line x1="18" y1="20" x2="18" y2="10"></line><line x1="12" y1="20" x2="12" y2="4"></line><line x1="6" y1="20" x2="6" y2="14"></line></svg>
                        </span>
                        Business Analytics & Revenue Intelligence
                    </h2>
                    <p class="analytics-subheading-caption">Real-time performance metrics, fulfillment dynamics, and sales breakdown</p>
                </div>
                <div class="analytics-live-status-pill">
                    <span class="analytics-live-pulse-dot"></span>
                    <span>Live Tracking</span>
                </div>
            </div>

            <!-- INTERACTIVE PERIOD FILTER TOOLBAR -->
            <div class="analytics-control-bar">
                <form method="GET" action="{{ url()->current() }}" class="filter-form-group">
                    <input type="hidden" name="tab" value="analytics">

                    <!-- Month Selector with Calendar Icon -->
                    <div class="filter-input-wrapper">
                        <svg class="filter-input-icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 448 512"><path d="M152 24c0-13.3-10.7-24-24-24s-24 10.7-24 24V64H64C28.7 64 0 92.7 0 128v16 48V448c0 35.3 28.7 64 64 64H384c35.3 0 64-28.7 64-64V192 144 128c0-35.3-28.7-64-64-64H344V24c0-13.3-10.7-24-24-24s-24 10.7-24 24V64H152V24zM48 192H400V448c0 8.8-7.2 16-16 16H64c-8.8 0-16-7.2-16-16V192z"/></svg>
                        <select name="filter_month" class="analytics-dropdown-select" title="Select Month">
                            <option value="all" {{ $filterMonth == 'all' ? 'selected' : '' }}>All Months</option>
                            @for($m = 1; $m <= 12; $m++)
                                <option value="{{ $m }}" {{ $filterMonth == $m ? 'selected' : '' }}>
                                    {{ date('F', mktime(0, 0, 0, $m, 1)) }}
                                </option>
                            @endfor
                        </select>
                    </div>

                    <!-- Year Selector -->
                    <div class="filter-input-wrapper">
                        <select name="filter_year" class="analytics-dropdown-select" title="Select Year">
                            @for($y = date('Y'); $y >= date('Y') - 3; $y--)
                                <option value="{{ $y }}" {{ $filterYear == $y ? 'selected' : '' }}>Year {{ $y }}</option>
                            @endfor
                        </select>
                    </div>

                    <button type="submit" class="analytics-filter-submit-btn">
                        <svg style="width: 13px; height: 13px; fill: currentColor;" viewBox="0 0 512 512"><path d="M3.9 54.9C10.5 36.5 28 24 47.7 24H464.3c19.7 0 37.2 12.5 43.8 30.9s1.3 39-13.4 52.4L336 261.7V432c0 17-9.3 32.6-24.3 40.7s-33.2 7.3-46.9-2.1l-64-44C190.7 419.6 184 406.2 184 392V261.7L4.3 107.3C-10.4 93.9-15.1 73.3 3.9 54.9z"/></svg>
                        Apply Filter
                    </button>
                </form>

                <!-- EXPORT SPREADSHEET ACTION BUTTON -->
                <a href="?tab=analytics&filter_month={{ $filterMonth }}&filter_year={{ $filterYear }}&download_csv=true" class="analytics-export-excel-btn">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512" style="width: 14px; height: 14px; fill: #047857;"><path d="M288 32c0-17.7-14.3-32-32-32s-32 14.3-32 32V274.7l-73.4-73.4c-12.5-12.5-32.8-12.5-45.3 0s-12.5 32.8 0 45.3l128 128c12.5 12.5 32.8 12.5 45.3 0l128-128c12.5-12.5 12.5-32.8 0-45.3s-32.8-12.5-45.3 0L288 274.7V32zM64 352c-17.7 0-32 14.3-32 32v64c0 35.3 28.7 64 64 64H448c35.3 0 64-28.7 64-64V384c0-17.7-14.3-32-32-32s-32 14.3-32 32v64c0 17.7-14.3 32-32 32H96c-17.7 0-32-14.3-32-32V384c0-17.7-14.3-32-32-32z"/></svg>
                    Export Spreadsheet (.CSV)
                </a>
            </div>

            <!-- LEVEL 1: TOP KPI METRIC SUMMARY CARDS -->
            <div class="metrics-counters-deck">
                
                <!-- CARD 1: GROSS SALES (FOOD) - Interactive Ledger Toggle -->
                <div class="analytics-kpi-card" id="btnGrossSalesCard" style="cursor: pointer;" title="Click to view detailed monthly ledger">
                    <div>
                        <div class="kpi-top-row">
                            <span class="kpi-title-caption">Gross Food Sales</span>
                            <div class="kpi-icon-badge" style="background: #ecfdf5; border: 1px solid #a7f3d0;">
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512" style="width: 18px; height: 18px; fill: #059669;"><path d="M512 80c0 17.7-14.3 32-32 32H32c-17.7 0-32-14.3-32-32s14.3-32 32-32H480c17.7 0 32 14.3 32 32zM0 176c0-17.7 14.3-32 32-32H480c17.7 0 32 14.3 32 32v48c0 17.7-14.3 32-32 32H32c-17.7 0-32-14.3-32-32V176zm0 144c0-17.7 14.3-32 32-32H480c17.7 0 32 14.3 32 32v48c0 17.7-14.3 32-32 32H32c-17.7 0-32-14.3-32-32V320zm0 144c0-17.7 14.3-32 32-32H480c17.7 0 32 14.3 32 32c0 17.7-14.3 32-32 32H32c-17.7 0-32-14.3-32-32V464z"/></svg>
                            </div>
                        </div>
                        <div class="kpi-value-text">₱{{ number_format($analyticsGrossSales, 2) }}</div>
                    </div>
                    <div class="kpi-footer-meta">
                        <span class="kpi-chip-pill" style="background: #f1f5f9; color: #475569;">Net of rider fees</span>
                        <span class="kpi-toggle-hint">
                            View Ledger
                            <svg class="toggle-chevron-icon" viewBox="0 0 320 512"><path d="M137.4 374.6c12.5 12.5 32.8 12.5 45.3 0l128-128c9.2-9.2 11.9-22.9 6.9-34.9s-16.6-19.8-29.6-19.8L32 192c-12.9 0-24.6 7.8-29.6 19.8s-2.2 25.7 6.9 34.9l128 128z"/></svg>
                        </span>
                    </div>
                </div>

                <!-- CARD 2: TOTAL COMPLETED ORDERS -->
                <div class="analytics-kpi-card">
                    <div>
                        <div class="kpi-top-row">
                            <span class="kpi-title-caption">Total Completed</span>
                            <div class="kpi-icon-badge" style="background: #eff6ff; border: 1px solid #bfdbfe;">
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512" style="width: 18px; height: 18px; fill: #2563eb;"><path d="M256 512A256 256 0 1 0 256 0a256 256 0 1 0 0 512zM369 209L241 337c-9.4 9.4-24.6 9.4-33.9 0l-64-64c-9.4-9.4-9.4-24.6 0-33.9s24.6-9.4 33.9 0l47 47L335 175c9.4-9.4 24.6-9.4 33.9 0s9.4 24.6 0 33.9z"/></svg>
                            </div>
                        </div>
                        <div class="kpi-value-text">{{ number_format($analyticsTicketCount) }} <span style="font-size: 16px; font-weight: 600; color: #64748b;">Orders</span></div>
                    </div>
                    <div class="kpi-footer-meta">
                        <span class="kpi-chip-pill" style="background: #eff6ff; color: #1d4ed8;">
                            <!-- Check SVG -->
                            <svg width="10" height="10" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3"><polyline points="20 6 9 17 4 12"></polyline></svg>
                            Finalized orders
                        </span>
                        <span style="font-size: 11.5px; color: #94a3b8;">Filter period</span>
                    </div>
                </div>

                <!-- CARD 3: TOP DELIVERY AREA HOTSPOT -->
                <div class="analytics-kpi-card">
                    <div>
                        <div class="kpi-top-row">
                            <span class="kpi-title-caption">Top Delivery Area</span>
                            <div class="kpi-icon-badge" style="background: #fffbeb; border: 1px solid #fde68a;">
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 384 512" style="width: 16px; height: 16px; fill: #d97706;"><path d="M172.26 501.67C26.97 291.03 0 269.41 0 192 0 85.96 85.96 0 192 0s192 85.96 192 192c0 77.41-26.97 99.03-172.26 310.42-13.31 19.3-42.17 19.3-55.48 0zM192 272c44.18 0 80-35.82 80-80s-35.82-80-80-80-80 35.82-80 80 35.82 80 80 80z"/></svg>
                            </div>
                        </div>
                        <div class="kpi-value-text" style="font-size: 21px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;" title="{{ $analyticsTopAreaLabel }}">
                            {{ $analyticsTopAreaLabel }}
                        </div>
                    </div>
                    <div class="kpi-footer-meta">
                        <span class="kpi-chip-pill" style="background: #fef3c7; color: #92400e;">
                            <!-- Pin SVG -->
                            <svg width="10" height="10" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"></path><circle cx="12" cy="10" r="3"></circle></svg>
                            {{ $analyticsTopAreaRuns }} drop-offs
                        </span>
                        <span style="font-size: 11.5px; color: #94a3b8;">Top hotspot</span>
                    </div>
                </div>

                <!-- CARD 4: NEW CUSTOMERS ACQUIRED -->
                <div class="analytics-kpi-card">
                    <div>
                        <div class="kpi-top-row">
                            <span class="kpi-title-caption">New Customers</span>
                            <div class="kpi-icon-badge" style="background: #faf5ff; border: 1px solid #e9d5ff;">
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 640 512" style="width: 18px; height: 18px; fill: #7c3aed;"><path d="M144 160c-44.2 0-80-35.8-80-80s35.8-80 80-80s80 35.8 80 80s-35.8 80-80 80zm368 144c-35.3 0-64-28.7-64-64s28.7-64 64-64s64 28.7 64 64s-28.7 64-64 64zm-368 48c-61.9 0-112-50.1-112-112s50.1-112 112-112s112 50.1 112 112s-50.1 112-112 112zm224-48c0-44.2 35.8-80 80-80s80 35.8 80 80s-35.8 80-80 80s-80-35.8-80-80zm144 48c-44.2 0-80-35.8-80-80s35.8-80 80-80s80 35.8 80 80s-35.8 80-80 80z"/></svg>
                            </div>
                        </div>
                        <div class="kpi-value-text">+{{ number_format($analyticsNewCustomersCount) }}</div>
                    </div>
                    <div class="kpi-footer-meta">
                        <span class="kpi-chip-pill" style="background: #f3e8ff; color: #6b21a8;">
                            <!-- User SVG -->
                            <svg width="10" height="10" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path><circle cx="12" cy="7" r="4"></circle></svg>
                            First-time buyers
                        </span>
                        <span style="font-size: 11.5px; color: #94a3b8;">Growth</span>
                    </div>
                </div>

            </div> <!-- Closes .metrics-counters-deck -->

            <!-- LEVEL 2: COLLAPSIBLE DETAILED MONTHLY SALES LEDGER DRAWER -->
            <div id="revenueBreakdownSection" style="display: none;">
                <div class="ledger-panel-header">
                    <div>
                        <h3 class="ledger-panel-title">
                            <svg style="width: 16px; height: 16px; fill: #800000;" viewBox="0 0 576 512"><path d="M64 64C28.7 64 0 92.7 0 128V384c0 35.3 28.7 64 64 64H512c35.3 0 64-28.7 64-64V128c0-35.3-28.7-64-64-64H64zm64 320H64V324H128v60zm0-96H64V228H128v60zm0-96H64V132H128v60zm288 192H192V324H416v60zm0-96H192V228H416v60zm0-96H192V132H416v60z"/></svg>
                            Detailed Monthly Sales Ledger
                        </h3>
                        <span style="font-size: 12px; color: #64748b; font-weight: 500;">Individual completed order records filtered for this period</span>
                    </div>
                    <button type="button" class="ledger-close-btn" id="btnCloseRevenueBreakdown" title="Close ledger panel">
                        <!-- Close X SVG -->
                        <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><line x1="18" y1="6" x2="6" y2="18"></line><line x1="6" y1="6" x2="18" y2="18"></line></svg>
                        Hide Ledger
                    </button>
                </div>

                <div class="ledger-table-wrap">
                    <table class="analytics-ledger-table">
                        <thead>
                            <tr>
                                <th>Tracking ID</th>
                                <th>Customer Name</th>
                                <th>Ordered Menu Dishes</th>
                                <th style="text-align: center;">Fulfillment</th>
                                <th style="text-align: right;">Food Sales</th>
                                <th style="text-align: right;">Rider Fee</th>
                                <th style="text-align: right;">Grand Total</th>
                            </tr>
                        </thead>
                        <tbody>
                            @php $ledgerTotalCount = 0; @endphp
                            @forelse($orders ?? [] as $salesOrder)
                                @if($salesOrder->payment_status === 'verified' || $salesOrder->order_status === 'completed')
                                    @php $ledgerTotalCount++; @endphp
                                    <tr>
                                        <td>
                                            <span class="tracking-chip">#{{ $salesOrder->tracking_number }}</span>
                                        </td>
                                        <td style="font-weight: 600; color: #0f172a;">
                                            {{ str_starts_with($salesOrder->tracking_number, 'CALL-') ? $salesOrder->recipient_name : ($salesOrder->customer->name ?? $salesOrder->recipient_name) }}
                                        </td>
                                        <td style="max-width: 260px; line-height: 1.4; color: #475569;">
                                            @foreach($salesOrder->items as $salesItem)
                                                <div style="margin-bottom: 2px;">• {{ $salesItem->item_name }} <strong style="color: #0f172a;">(x{{ $salesItem->quantity }})</strong></div>
                                            @endforeach
                                        </td>
                                        <td style="text-align: center;">
                                            @if($salesOrder->delivery_type === 'pickup')
                                                <span class="fulfillment-pill" style="background: #eff6ff; color: #1d4ed8; border: 1px solid #bfdbfe;">
                                                    <!-- Store SVG -->
                                                    <svg width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M6 2L3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z"></path><line x1="3" y1="6" x2="21" y2="6"></line></svg>
                                                    Store Pickup
                                                </span>
                                            @else
                                                <span class="fulfillment-pill" style="background: #ecfdf5; color: #047857; border: 1px solid #a7f3d0;">
                                                    <!-- Bike SVG -->
                                                    <svg width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><circle cx="18.5" cy="17.5" r="3.5"></circle><circle cx="5.5" cy="17.5" r="3.5"></circle><path d="M12 17.5V14l-3-3 4-3 2 3h2"></path></svg>
                                                    Home Delivery
                                                </span>
                                            @endif
                                        </td>
                                        <td style="text-align: right; font-weight: 600; color: #0f172a; font-variant-numeric: tabular-nums;">
                                            ₱{{ number_format($salesOrder->total_amount - ($salesOrder->delivery_fee ?? 0), 2) }}
                                        </td>
                                        <td style="text-align: right; color: #64748b; font-variant-numeric: tabular-nums;">
                                            ₱{{ number_format($salesOrder->delivery_fee ?? 0, 2) }}
                                        </td>
                                        <td style="text-align: right; font-weight: 800; color: #800000; font-variant-numeric: tabular-nums;">
                                            ₱{{ number_format($salesOrder->total_amount, 2) }}
                                        </td>
                                    </tr>
                                @endif
                            @empty
                            @endforelse
                            
                            @if($ledgerTotalCount === 0)
                                <tr>
                                    <td colspan="7" style="padding: 32px; color: #94a3b8; text-align: center; font-style: italic;">
                                        No completed revenue entries found for this period filter.
                                    </td>
                                </tr>
                            @endif
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- LEVEL 3: HERO 6-MONTH SALES TREND (SMOOTH SVG LINE CHART) -->
            <div class="analytics-card-surface">
                @php
                    $maxRevenue = max($sixMonthsRevenueData) > 0 ? max($sixMonthsRevenueData) : 1;
                    $totalSixMonths = array_sum($sixMonthsRevenueData);
                    $avgSixMonths = count($sixMonthsRevenueData) > 0 ? $totalSixMonths / count($sixMonthsRevenueData) : 0;
                    $peakVal = max($sixMonthsRevenueData);
                    $peakIndex = array_search($peakVal, $sixMonthsRevenueData);
                    $peakMonthLabel = $sixMonthsLabels[$peakIndex] ?? 'N/A';
                    
                    // ViewBox dimensions: 760 x 240
                    $svgW = 760;
                    $svgH = 240;
                    $padLeft = 70;
                    $padRight = 45;
                    $padTop = 45;
                    $padBottom = 45;
                    $plotW = $svgW - $padLeft - $padRight;
                    $plotH = $svgH - $padTop - $padBottom;
                    $count = count($sixMonthsRevenueData);
                    $stepX = $count > 1 ? $plotW / ($count - 1) : $plotW;

                    $points = [];
                    foreach($sixMonthsRevenueData as $i => $val) {
                        $x = $padLeft + ($i * $stepX);
                        $ratio = $maxRevenue > 0 ? ($val / $maxRevenue) : 0;
                        $y = ($padTop + $plotH) - ($ratio * $plotH);
                        $points[] = [
                            'x' => round($x, 1),
                            'y' => round($y, 1),
                            'val' => $val,
                            'label' => $sixMonthsLabels[$i] ?? ''
                        ];
                    }

                    // Build smooth cubic Bezier curve path
                    $linePath = "M " . $points[0]['x'] . " " . $points[0]['y'];
                    for ($i = 0; $i < count($points) - 1; $i++) {
                        $p0 = $points[$i];
                        $p1 = $points[$i + 1];
                        $cp1x = round($p0['x'] + ($p1['x'] - $p0['x']) / 2, 1);
                        $cp1y = $p0['y'];
                        $cp2x = round($p0['x'] + ($p1['x'] - $p0['x']) / 2, 1);
                        $cp2y = $p1['y'];
                        $linePath .= " C {$cp1x} {$cp1y}, {$cp2x} {$cp2y}, {$p1['x']} {$p1['y']}";
                    }

                    $baselineY = $padTop + $plotH;
                    $areaPath = $linePath . " L " . $points[count($points) - 1]['x'] . " {$baselineY} L " . $points[0]['x'] . " {$baselineY} Z";
                @endphp

                <div>
                    <div class="card-surface-header">
                        <div class="card-surface-title-group">
                            <h4 class="card-surface-title">
                                <!-- Trending Line SVG -->
                                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#800000" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="23 6 13.5 15.5 8.5 10.5 1 18"></polyline><polyline points="17 6 23 6 23 12"></polyline></svg>
                                6-Month Sales Trend (Food Sales Only)
                            </h4>
                            <p class="card-surface-subtitle">Net revenue historical trajectory over rolling 6-month continuous wave</p>
                        </div>
                        <div style="display: flex; align-items: center; gap: 8px; flex-wrap: wrap;">
                            <span class="card-header-badge">
                                <strong>Peak:</strong> ₱{{ number_format($peakVal, 0) }} ({{ $peakMonthLabel }})
                            </span>
                            <span class="card-header-badge">
                                <strong>Avg:</strong> ₱{{ number_format($avgSixMonths, 0) }} / mo
                            </span>
                            <span class="card-header-badge" style="background: #fdf2f2; border-color: #fecaca; color: #800000;">
                                <strong>6-Mo Total:</strong> ₱{{ number_format($totalSixMonths, 0) }}
                            </span>
                        </div>
                    </div>

                    <!-- Pure SVG Interactive Smooth Line Chart -->
                    <div class="line-chart-stage-box">
                        <svg viewBox="0 0 760 240" class="line-chart-svg-canvas" preserveAspectRatio="xMidYMid meet">
                            <defs>
                                <!-- Area Gradient Fill -->
                                <linearGradient id="salesAreaGradient" x1="0" y1="0" x2="0" y2="1">
                                    <stop offset="0%" stop-color="#800000" stop-opacity="0.25" />
                                    <stop offset="80%" stop-color="#800000" stop-opacity="0.03" />
                                    <stop offset="100%" stop-color="#800000" stop-opacity="0.00" />
                                </linearGradient>
                                <!-- Stroke Color Gradient -->
                                <linearGradient id="salesStrokeGradient" x1="0" y1="0" x2="1" y2="0">
                                    <stop offset="0%" stop-color="#b91c1c" />
                                    <stop offset="50%" stop-color="#800000" />
                                    <stop offset="100%" stop-color="#6b0000" />
                                </linearGradient>
                            </defs>

                            <!-- Horizontal Gridlines & Benchmark Axis -->
                            <!-- 100% Benchmark -->
                            <line x1="{{ $padLeft }}" y1="{{ $padTop }}" x2="{{ $svgW - $padRight }}" y2="{{ $padTop }}" stroke="#e2e8f0" stroke-dasharray="4,4" stroke-width="1" />
                            <text x="{{ $padLeft - 12 }}" y="{{ $padTop + 3 }}" text-anchor="end" font-size="10" font-weight="600" fill="#94a3b8">₱{{ number_format($maxRevenue, 0) }}</text>

                            <!-- 50% Benchmark -->
                            <line x1="{{ $padLeft }}" y1="{{ $padTop + ($plotH / 2) }}" x2="{{ $svgW - $padRight }}" y2="{{ $padTop + ($plotH / 2) }}" stroke="#f1f5f9" stroke-dasharray="4,4" stroke-width="1" />
                            <text x="{{ $padLeft - 12 }}" y="{{ $padTop + ($plotH / 2) + 3 }}" text-anchor="end" font-size="10" font-weight="600" fill="#94a3b8">₱{{ number_format($maxRevenue / 2, 0) }}</text>

                            <!-- 0% Baseline -->
                            <line x1="{{ $padLeft }}" y1="{{ $baselineY }}" x2="{{ $svgW - $padRight }}" y2="{{ $baselineY }}" stroke="#cbd5e1" stroke-width="1.5" />
                            <text x="{{ $padLeft - 12 }}" y="{{ $baselineY + 3 }}" text-anchor="end" font-size="10" font-weight="600" fill="#94a3b8">₱0</text>

                            <!-- Filled Area Below Line -->
                            <path d="{{ $areaPath }}" fill="url(#salesAreaGradient)" />

                            <!-- Main Curved Stroke Line -->
                            <path d="{{ $linePath }}" fill="none" stroke="url(#salesStrokeGradient)" stroke-width="3.5" stroke-linecap="round" stroke-linejoin="round" />

                            <!-- Interactive Point Nodes & Tooltips -->
                            @foreach($points as $pt)
                                <g class="chart-point-marker">
                                    <!-- Vertical Guideline to Axis (Reveals on Hover) -->
                                    <line x1="{{ $pt['x'] }}" y1="{{ $padTop }}" x2="{{ $pt['x'] }}" y2="{{ $baselineY }}" stroke="#800000" stroke-width="1.5" stroke-dasharray="3,3" class="marker-guideline" />

                                    <!-- Invisible Extended Hit Target for Seamless Touch/Hover -->
                                    <circle cx="{{ $pt['x'] }}" cy="{{ $pt['y'] }}" r="20" fill="transparent" />

                                    <!-- Outer Circular Dot -->
                                    <circle cx="{{ $pt['x'] }}" cy="{{ $pt['y'] }}" r="5.5" fill="#ffffff" stroke="#800000" stroke-width="3" class="marker-outer-dot" />

                                    <!-- Floating Tooltip Pill Badge -->
                                    <g class="marker-tooltip">
                                        <rect x="{{ $pt['x'] - 38 }}" y="{{ $pt['y'] - 32 }}" width="76" height="22" rx="6" fill="#0f172a" />
                                        <polygon points="{{ $pt['x'] - 4 }},{{ $pt['y'] - 10 }} {{ $pt['x'] + 4 }},{{ $pt['y'] - 10 }} {{ $pt['x'] }},{{ $pt['y'] - 6 }}" fill="#0f172a" />
                                        <text x="{{ $pt['x'] }}" y="{{ $pt['y'] - 17 }}" fill="#ffffff" font-size="10.5" font-weight="700" text-anchor="middle">₱{{ number_format($pt['val'], 0) }}</text>
                                    </g>

                                    <!-- Month Axis Label -->
                                    <text x="{{ $pt['x'] }}" y="{{ $baselineY + 22 }}" text-anchor="middle" font-size="11" font-weight="600" fill="#64748b">{{ $pt['label'] }}</text>
                                </g>
                            @endforeach
                        </svg>
                    </div>
                </div>

                <div style="font-size: 11.5px; color: #94a3b8; font-weight: 500; padding-top: 10px; border-top: 1px solid #f8fafc; text-align: center;">
                    Hover or tap any month node to inspect exact historical sales figures
                </div>
            </div>

            <!-- LEVEL 4: OPERATIONAL INSIGHTS (3-COLUMN DECK: MENU DISHES, FULFILLMENT & BOOKINGS) -->
            <div class="analytics-three-col-grid">
                
                <!-- CARD A: TOP BEST-SELLING DISHES LEADERBOARD -->
                <div class="analytics-card-surface">
                    <div>
                        <div class="card-surface-header">
                            <div class="card-surface-title-group">
                                <h4 class="card-surface-title">
                                    <!-- Trophy / Medal SVG -->
                                    <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="#800000" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M6 9H4.5a2.5 2.5 0 0 1 0-5H6"></path><path d="M18 9h1.5a2.5 2.5 0 0 0 0-5H18"></path><path d="M4 22h16"></path><path d="M10 14.66V17c0 .55-.47.98-.97 1.21C7.85 18.75 7 20.24 7 22"></path><path d="M14 14.66V17c0 .55.47.98.97 1.21C16.15 18.75 17 20.24 17 22"></path><path d="M18 2H6v7a6 6 0 0 0 12 0V2z"></path></svg>
                                    Top Best-Selling Menu Items
                                </h4>
                                <p class="card-surface-subtitle">Highest volume ordered dishes</p>
                            </div>
                            <span class="card-header-badge">Top 5</span>
                        </div>

                        @php
                            $maxDishQty = $topSellingItems->count() > 0 ? $topSellingItems->max('total_qty') : 1;
                            if ($maxDishQty <= 0) $maxDishQty = 1;
                        @endphp

                        <div class="leaderboard-list-stack">
                            @forelse($topSellingItems as $index => $item)
                                @php
                                    $rankClass = match($index) {
                                        0 => 'rank-gold',
                                        1 => 'rank-silver',
                                        2 => 'rank-bronze',
                                        default => 'rank-default'
                                    };
                                    $dishPct = ($item->total_qty / $maxDishQty) * 100;
                                @endphp
                                <div class="leaderboard-row-item">
                                    <div class="leaderboard-rank-badge {{ $rankClass }}">
                                        {{ $index + 1 }}
                                    </div>
                                    <div class="leaderboard-info-block">
                                        <span class="leaderboard-dish-title" title="{{ $item->item_name }}">{{ $item->item_name }}</span>
                                        <div class="leaderboard-dish-track">
                                            <div class="leaderboard-dish-fill" style="width: {{ $dishPct }}%;"></div>
                                        </div>
                                    </div>
                                    <span class="leaderboard-qty-pill">
                                        {{ $item->total_qty }} trays
                                    </span>
                                </div>
                            @empty
                                <div style="text-align: center; color: #94a3b8; padding: 32px 16px; font-style: italic;">
                                    No completed orders logged for this period filter.
                                </div>
                            @endforelse
                        </div>
                    </div>

                    <div style="font-size: 11px; color: #94a3b8; font-weight: 500; padding-top: 10px; border-top: 1px solid #f8fafc; text-align: center;">
                        Rankings from finalized kitchen orders
                    </div>
                </div>

                <!-- CARD B: FULFILLMENT CHANNELS -->
                <div class="analytics-card-surface">
                    <div>
                        <div class="card-surface-header">
                            <div class="card-surface-title-group">
                                <h4 class="card-surface-title">
                                    <!-- Delivery Scooter SVG -->
                                    <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="#2563eb" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="18.5" cy="17.5" r="3.5"></circle><circle cx="5.5" cy="17.5" r="3.5"></circle><circle cx="15" cy="5" r="1"></circle><path d="M12 17.5V14l-3-3 4-3 2 3h2"></path></svg>
                                    Fulfillment Channels
                                </h4>
                                <p class="card-surface-subtitle">Delivery vs. Pickup distribution</p>
                            </div>
                            <span class="card-header-badge">{{ $analyticsDeliveryCount + $analyticsPickupCount }} Total</span>
                        </div>
                        
                        @php
                            $totalFulfillment = ($analyticsDeliveryCount + $analyticsPickupCount) > 0 ? ($analyticsDeliveryCount + $analyticsPickupCount) : 1;
                            $deliveryPct = ($analyticsDeliveryCount / $totalFulfillment) * 100;
                            $pickupPct = ($analyticsPickupCount / $totalFulfillment) * 100;
                        @endphp

                        <div class="distribution-visual-container">
                            <!-- Dual-Color Segmented Track -->
                            <div class="ratio-segmented-track" title="Delivery: {{ round($deliveryPct) }}% | Pickup: {{ round($pickupPct) }}%">
                                <div class="ratio-segment-fill" style="width: {{ $deliveryPct }}%; background: linear-gradient(90deg, #3b82f6, #1d4ed8);"></div>
                                <div class="ratio-segment-fill" style="width: {{ $pickupPct }}%; background: linear-gradient(90deg, #10b981, #059669);"></div>
                            </div>

                            <!-- Dedicated Metric Stat Breakdown Cards -->
                            <div class="ratio-subcards-deck">
                                <div class="ratio-mini-card" style="border-left: 3px solid #2563eb;">
                                    <div class="ratio-card-header-line">
                                        <span style="display: flex; align-items: center; gap: 4px;">
                                            <!-- Bike SVG -->
                                            <svg width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="#2563eb" stroke-width="2"><circle cx="18.5" cy="17.5" r="3.5"></circle><circle cx="5.5" cy="17.5" r="3.5"></circle></svg>
                                            Delivery
                                        </span>
                                        <span class="ratio-dot-indicator" style="background: #2563eb;"></span>
                                    </div>
                                    <div class="ratio-huge-pct" style="color: #1d4ed8;">{{ round($deliveryPct) }}%</div>
                                    <span class="ratio-sub-count">{{ $analyticsDeliveryCount }} orders</span>
                                </div>

                                <div class="ratio-mini-card" style="border-left: 3px solid #059669;">
                                    <div class="ratio-card-header-line">
                                        <span style="display: flex; align-items: center; gap: 4px;">
                                            <!-- Store SVG -->
                                            <svg width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="#059669" stroke-width="2"><path d="M6 2L3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z"></path></svg>
                                            Pickup
                                        </span>
                                        <span class="ratio-dot-indicator" style="background: #059669;"></span>
                                    </div>
                                    <div class="ratio-huge-pct" style="color: #047857;">{{ round($pickupPct) }}%</div>
                                    <span class="ratio-sub-count">{{ $analyticsPickupCount }} pickups</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div style="font-size: 11px; color: #94a3b8; font-weight: 500; padding-top: 10px; border-top: 1px solid #f8fafc; text-align: center;">
                        Calculated from completed deliveries & pickups
                    </div>
                </div>

                <!-- CARD C: BOOKING CHANNELS -->
                <div class="analytics-card-surface">
                    <div>
                        <div class="card-surface-header">
                            <div class="card-surface-title-group">
                                <h4 class="card-surface-title">
                                    <!-- Calendar Event SVG -->
                                    <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="#7c3aed" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect><line x1="16" y1="2" x2="16" y2="6"></line><line x1="8" y1="2" x2="8" y2="6"></line><line x1="3" y1="10" x2="21" y2="10"></line></svg>
                                    Booking Types
                                </h4>
                                <p class="card-surface-subtitle">Advance vs. Instant orders</p>
                            </div>
                            <span class="card-header-badge">{{ $analyticsReserveCount + $analyticsRegularCount }} Total</span>
                        </div>
                        
                        @php
                            $totalBookings = ($analyticsReserveCount + $analyticsRegularCount) > 0 ? ($analyticsReserveCount + $analyticsRegularCount) : 1;
                            $reservePct = ($analyticsReserveCount / $totalBookings) * 100;
                            $regularPct = ($analyticsRegularCount / $totalBookings) * 100;
                        @endphp

                        <div class="distribution-visual-container">
                            <!-- Dual-Color Segmented Track -->
                            <div class="ratio-segmented-track" title="Advance: {{ round($reservePct) }}% | Instant: {{ round($regularPct) }}%">
                                <div class="ratio-segment-fill" style="width: {{ $reservePct }}%; background: linear-gradient(90deg, #a855f7, #7e22ce);"></div>
                                <div class="ratio-segment-fill" style="width: {{ $regularPct }}%; background: linear-gradient(90deg, #f97316, #c2410c);"></div>
                            </div>

                            <!-- Dedicated Metric Stat Breakdown Cards -->
                            <div class="ratio-subcards-deck">
                                <div class="ratio-mini-card" style="border-left: 3px solid #7e22ce;">
                                    <div class="ratio-card-header-line">
                                        <span style="display: flex; align-items: center; gap: 4px;">
                                            <!-- Calendar SVG -->
                                            <svg width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="#7e22ce" stroke-width="2"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect><line x1="3" y1="10" x2="21" y2="10"></line></svg>
                                            Reservation
                                        </span>
                                        <span class="ratio-dot-indicator" style="background: #7e22ce;"></span>
                                    </div>
                                    <div class="ratio-huge-pct" style="color: #6b21a8;">{{ round($reservePct) }}%</div>
                                    <span class="ratio-sub-count">{{ $analyticsReserveCount }} bookings</span>
                                </div>

                                <div class="ratio-mini-card" style="border-left: 3px solid #c2410c;">
                                    <div class="ratio-card-header-line">
                                        <span style="display: flex; align-items: center; gap: 4px;">
                                            <!-- Lightning SVG -->
                                            <svg width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="#c2410c" stroke-width="2"><polygon points="13 2 3 14 12 14 11 22 21 10 12 10 13 2"></polygon></svg>
                                            Instant
                                        </span>
                                        <span class="ratio-dot-indicator" style="background: #c2410c;"></span>
                                    </div>
                                    <div class="ratio-huge-pct" style="color: #9a3412;">{{ round($regularPct) }}%</div>
                                    <span class="ratio-sub-count">{{ $analyticsRegularCount }} orders</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div style="font-size: 11px; color: #94a3b8; font-weight: 500; padding-top: 10px; border-top: 1px solid #f8fafc; text-align: center;">
                        Reservations booked with scheduled calendar dates
                    </div>
                </div>

            </div> <!-- Closes Level 4 (Three Col Grid) -->

        </div> <!-- Closes .analytics-main-layout -->
    </div> <!-- Closes #analytics master section container -->

    <!-- ADMIN WORKSPACE OVERLAY PANEL MODAL: EDIT DRIVER ACCOUNT DATA DETAILS -->
    <div id="editDriverModal" style="display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.4); z-index: 9999; align-items: center; justify-content: center; padding: 16px; box-sizing: border-box;">
        <div style="background: #ffffff; width: 100%; max-width: 360px; border-radius: 14px; padding: 20px; box-shadow: 0 20px 25px -5px rgba(0,0,0,0.1); text-align: left; position: relative; font-family: inherit;">
            
            <h3 style="margin-top: 0; margin-bottom: 14px; font-size: 15px; color: #800000; font-weight: 700; border-bottom: 1px solid #f1f5f9; padding-bottom: 6px;">✏️ Edit Rider Profiles</h3>
            
            <form id="editDriverForm" method="POST" style="margin: 0; display: flex; flex-direction: column; gap: 12px;">
                @csrf
                
                <div style="display: flex; flex-direction: column; gap: 4px;">
                    <label style="font-size: 12px; font-weight: 700; color: #475569;">Rider Full Name</label>
                    <input type="text" id="editDriverName" name="name" style="padding: 9px; border: 1px solid #cbd5e1; border-radius: 7px; font-size: 13.5px;" required>
                </div>

                <div style="display: flex; flex-direction: column; gap: 4px;">
                    <label style="font-size: 12px; font-weight: 700; color: #475569;">Contact Mobile Number</label>
                    <input type="text" id="editDriverPhone" name="phone_number" style="padding: 9px; border: 1px solid #cbd5e1; border-radius: 7px; font-size: 13.5px;" required>
                </div>

                <div style="display: flex; flex-direction: column; gap: 4px;">
                    <label style="font-size: 12px; font-weight: 700; color: #475569;">Motorcycle Plate Number</label>
                    <input type="text" id="editDriverPlate" name="plate_number" style="padding: 9px; border: 1px solid #cbd5e1; border-radius: 7px; font-size: 13.5px;" required>
                </div>

                <div style="display: flex; gap: 10px; margin-top: 8px;">
                    <button type="button" onclick="closeEditDriverModal()" style="flex: 1; background: #f1f5f9; color: #334155; border: 1px solid #cbd5e1; padding: 10px; border-radius: 7px; font-size: 13px; font-weight: 700; cursor: pointer;">
                        Cancel
                    </button>
                    <button type="submit" style="flex: 1; background: #16a34a; color: white; border: none; padding: 10px; border-radius: 7px; font-size: 13px; font-weight: 700; cursor: pointer;">
                        Save Updates
                    </button>
                </div>
            </form>
        </div>
    </div>

</div>

<script>

    // Tracks if our visual canvas graphics are already initialized to prevent infinite render loops
    let chartsInitialized = false;

    function showSection(sectionId) {
        // 1. Hide all existing dashboard sections automatically
        document.querySelectorAll('.dashboard-section').forEach(section => {
            section.style.display = 'none';
        });

        // 2. Display your target section container cleanly
        const targetElement = document.getElementById(sectionId);
        if (targetElement) {
            // If opening profile, display as flex to support the side-by-side card grid layouts perfectly
            if (sectionId === 'profile') {
                targetElement.style.display = 'flex';
            } else {
                targetElement.style.display = 'block';
            }
        }

        // 3. Highlight your bottom footer navigation buttons active states rows
        document.querySelectorAll('.bottom-nav button').forEach(btn => btn.classList.remove('active'));
        let activeBtn = document.querySelector(`.bottom-nav button[onclick*="${sectionId}"]`);
        if (activeBtn) activeBtn.classList.add('active');

        // 4. Update URL query string parameters in the background dynamically
        window.history.pushState({}, '', '?tab=' + sectionId);

        // 🚀 THE DELAYED INITIALIZATION FIX: Draw the charts ONLY when the analytics panel tab becomes visible!
        if (sectionId === 'analytics' && !chartsInitialized) {
            setTimeout(() => {
                if (typeof buildAnalyticsChartsView === 'function') {
                    buildAnalyticsChartsView();
                    chartsInitialized = true; 
                }
            }, 30);
        }


    }

    // =========================================================================
    // 📊 REVENUE LEDGER INTERACTIVE TOGGLE CONTROLLER
    // =========================================================================
    document.addEventListener('DOMContentLoaded', function() {
        const grossSalesCardButton = document.getElementById('btnGrossSalesCard');
        const revenueTableSection = document.getElementById('revenueBreakdownSection');
        const closeLedgerButton = document.getElementById('btnCloseRevenueBreakdown');

        function toggleRevenueLedger(open) {
            const shouldOpen = open !== undefined ? open : (revenueTableSection.style.display === 'none' || revenueTableSection.style.display === '');
            if (shouldOpen) {
                revenueTableSection.style.display = 'block';
                if (grossSalesCardButton) grossSalesCardButton.classList.add('is-active');
                revenueTableSection.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
            } else {
                revenueTableSection.style.display = 'none';
                if (grossSalesCardButton) grossSalesCardButton.classList.remove('is-active');
            }
        }

        if (grossSalesCardButton && revenueTableSection) {
            grossSalesCardButton.addEventListener('click', function() {
                toggleRevenueLedger();
            });
        }

        if (closeLedgerButton) {
            closeLedgerButton.addEventListener('click', function(e) {
                e.stopPropagation();
                toggleRevenueLedger(false);
            });
        }
    });

    // BROWSER LIFECYCLE LISTENER: Triggers automatically on page reload and form submissions
    window.addEventListener('DOMContentLoaded', function() {
        const urlParams = new URLSearchParams(window.location.search);
        const activeTab = urlParams.get('tab');

        if (activeTab && document.getElementById(activeTab)) {
            showSection(activeTab);
        } else {
            showSection('orders');
        }
    });

    /**
     * Toggles visibility for specific password fields and manages feather-style SVG displays.
     * Uses target element selectors so multiple inputs can exist on the same tab smoothly.
     */
    function toggleAdminPasswordVisibility(inputId, buttonElement) {
        const targetInput = document.getElementById(inputId);
        if (!targetInput) return;

        // Query the two inner vector layers inside the specific clicked button element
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

    function applyMenuFilters()
    {
        const menu = document.getElementById('menu');
        const searchTerm = menu.querySelector('#menuSearch').value.trim().toLowerCase();
        const category = window.activeMenuCategory || 'all';
        const cards = Array.from(menu.querySelectorAll('.premium-menu-card'));
        let visibleCount = 0;

        cards.forEach(card => {
            const title = card.querySelector('.menu-item-h3-title').textContent.trim().toLowerCase();
            const matchesCategory = category === 'all' || card.dataset.category === category;
            const matchesSearch = title.includes(searchTerm);
            const isVisible = matchesCategory && matchesSearch;

            card.style.display = isVisible ? 'flex' : 'none';
            if (isVisible) visibleCount++;
        });

        const emptyState = menu.querySelector('#menuFilterEmpty');
        emptyState.style.display = cards.length > 0 && visibleCount === 0 ? 'block' : 'none';

        const selectedButton = menu.querySelector('.menu-filter.active');
        const selectedCategory = selectedButton ? selectedButton.querySelector('span').textContent.trim() : 'All categories';
        const summary = menu.querySelector('#menuFilterSummary');
        summary.textContent = `Showing ${visibleCount} ${visibleCount === 1 ? 'item' : 'items'}${category !== 'all' ? ` in ${selectedCategory}` : ''}`;
    }

    function filterMenu(category, selectedButton)
    {
        const menu = document.getElementById('menu');
        window.activeMenuCategory = category;

        menu.querySelectorAll('.menu-filter').forEach(button => {
            const isSelected = button === selectedButton;
            button.classList.toggle('active', isSelected);
            button.setAttribute('aria-pressed', String(isSelected));
        });

        applyMenuFilters();
    }

    function searchMenu()
    {
        applyMenuFilters();
    }

    function openAddModal()
    {
        document
            .getElementById('addMenuModal')
            .style.display='block';
    }

    function closeAddModal()
    {
        document
            .getElementById('addMenuModal')
            .style.display='none';
    }

    function openEditModal(id)
    {
        document
            .getElementById(
                'editModal'+id
            )
            .style.display='block';
    }

    function closeEditModal(id)
    {
        document
            .getElementById(
                'editModal'+id
            )
            .style.display='none';
    }

     // =========================================================================
    // UPDATED MANAGEMENT POPUP MODALS LOGIC (Forces Absolute Center Layouts)
    // =========================================================================
    function openAreaModal(id) {
        const targetModal = document.getElementById('areaModal' + id);
        if (targetModal) {
            targetModal.style.setProperty('display', 'flex', 'important');
        }
    }

    function closeAreaModal(id) {
        const targetModal = document.getElementById('areaModal' + id);
        if (targetModal) {
            targetModal.style.display = 'none';
        }
    }

    function openAddAreaModal() {
        const targetModal = document.getElementById('addAreaModal');
        if (targetModal) {
            targetModal.style.setProperty('display', 'flex', 'important');
        }
    }

    function closeAddAreaModal() {
        const targetModal = document.getElementById('addAreaModal');
        if (targetModal) {
            targetModal.style.display = 'none';
        }
    }

    function openCapacityModal() {
        // Uses our centralized backdrop display settings rules
        document.getElementById('capacitySettingsModal').style.setProperty('display', 'flex', 'important');
    }

    function closeCapacityModal() {
        document.getElementById('capacitySettingsModal').style.setProperty('display', 'none', 'important');
    }

    /**
     * Opens the Edit Rider Modal and dynamically maps data elements.
     */
    function openEditDriverModal(driver) {
        // Appends ?tab=drivers parameter directly onto your edit form submission targets
        document.getElementById('editDriverForm').action = '/admin/drivers/' + driver.id + '/update?tab=drivers';
        
        document.getElementById('editDriverName').value = driver.name;
        document.getElementById('editDriverPhone').value = driver.phone;
        document.getElementById('editDriverPlate').value = driver.plate;
        
        document.getElementById('editDriverModal').style.display = 'flex';
    }

    /**
     * Instantly shuts down the Edit Rider Modal popup screen layout.
     */
    function closeEditDriverModal() {
        document.getElementById('editDriverModal').style.display = 'none';
    }

    /**
     * Dynamic Password Box Visibility Controller
     * Automatically swaps text visibility and transforms vector icons seamlessly.
     */
    function toggleDriverPasswordVisibility() {
        const passwordField = document.getElementById('registrationDriverPassword');
        const slashIcon = document.getElementById('eyeWithSlashIcon');
        const openIcon = document.getElementById('eyeOpenIcon');

        if (!passwordField || !slashIcon || !openIcon) return;

        if (passwordField.type === 'password') {
            // 1. Reveal hidden letters cleanly
            passwordField.type = 'text';
            // 2. Hide the crossed slash icon and reveal the open maroon eye vector
            slashIcon.style.display = 'none';
            openIcon.style.display = 'block';
        } else {
            // 3. Re-mask parameters back to baseline hidden circles
            passwordField.type = 'password';
            // 4. Restore slash icon indicators back to focus
            slashIcon.style.display = 'block';
            openIcon.style.display = 'none';
        }
    }

    // CALENDAR MOBILE-SAFE INTERACTION CONTROLLER SCRIPT
    document.addEventListener('DOMContentLoaded', function() {
        const dayBoxes = document.querySelectorAll('.calendar-day-box');
        let lastClickedBox = null;

        dayBoxes.forEach(box => {
            const tooltip = box.querySelector('.calendar-tooltip-panel');
            if (!tooltip) return;

            // --- DESKTOP HOVER MOUSE EVENTS CONTROLLERS ---
            box.addEventListener('mouseenter', function() {
                // Force active parent box container index to stack cleanly over surrounding grids and nav layers
                box.style.zIndex = "99999";
                tooltip.style.display = 'block';
            });

            box.addEventListener('mouseleave', function() {
                box.style.zIndex = "auto";
                tooltip.style.display = 'none';
            });

            // --- MOBILE TOUCH SCREENS INTERACTION MANAGER LAYER ---
            box.addEventListener('click', function(e) {
                e.stopPropagation(); // Stops immediate child click bubbles triggers
                const dateValue = box.getAttribute('data-date');

                // IF CLICKED TWICE: Fire the standard browser index form reload filter
                if (lastClickedBox === box) {
                    const searchInput = document.getElementById('adminOrderSearchInput') || document.querySelector('input[name=search]');
                    if (searchInput) {
                        searchInput.value = dateValue;
                        const filterForm = searchInput.closest('form');
                        if (filterForm) {
                            filterForm.submit();
                        } else {
                            window.location.href = '/admin?search=' + dateValue;
                        }
                    }
                    return;
                }

                // IF FIRST CLICK: Freeze screen reload, shut down old open boxes, and render current details tooltips
                document.querySelectorAll('.calendar-tooltip-panel').forEach(panel => {
                    panel.style.display = 'none';
                    panel.closest('.calendar-day-box').style.zIndex = "auto";
                });

                box.style.zIndex = "99999";
                tooltip.style.display = 'block';
                lastClickedBox = box;
            });
        });

        // Close any active touch floating overlay frames if manager taps blank background screen areas
        document.addEventListener('click', function() {
            document.querySelectorAll('.calendar-tooltip-panel').forEach(panel => {
                panel.style.display = 'none';
                panel.closest('.calendar-day-box').style.zIndex = "auto";
            });
            lastClickedBox = null;
        });
    });

    /**
     * Opens the Delivery Proof Modal and binds the image resource path.
     */
    function openDeliveryProofModal(imagePath, trackingNumber) {
        document.getElementById('proofImageTarget').src = imagePath;
        document.getElementById('proofTrackingLabel').innerText = '#' + trackingNumber;
        document.getElementById('deliveryProofModal').style.display = 'flex';
    }

    /**
     * Closes the Delivery Proof window and flushes data bindings safely.
     */
    function closeDeliveryProofModal() {
        document.getElementById('deliveryProofModal').style.display = 'none';
        document.getElementById('proofImageTarget').src = '';
    }

    /**
     * Pops open the Add New Category input modal framework.
     */
    function openAddCategoryModal() {
        document.getElementById('addCategoryModal').style.display = 'flex';
    }

    /**
     * Safely hides the Add New Category popup overlay card panel.
     */
    function closeAddCategoryModal() {
        document.getElementById('addCategoryModal').style.display = 'none';
    }

</script>

<!-- =========================================================================
    📱 UPGRADED PREMIUM SVG ADMINISTRATIVE NAVIGATION CONTAINER
    ========================================================================= -->
<div class="bottom-nav">

    <button onclick="showSection('orders')" class="active">
        <svg xmlns="http://w3.org" viewBox="0 0 24 24">
            <path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"></path>
            <polyline points="3.27 6.96 12 12.01 20.73 6.96"></polyline>
            <line x1="12" y1="22.08" x2="12" y2="12"></line>
        </svg>
        <span>Orders</span>
    </button>

    <button onclick="showSection('menu')">
        <svg xmlns="http://w3.org" viewBox="0 0 24 24">
            <path d="M6 18V9a6 6 0 0 1 12 0v9H6z"></path>
            <path d="M3 18h18a1 1 0 0 1 1 1v2a1 1 0 0 1-1 1H3a1 1 0 0 1-1-1v-2a1 1 0 0 1 1-1z">
            </path><circle cx="12" cy="5" r="1"></circle>
        </svg>
        <span>Menu</span>
    </button>

    <button onclick="showSection('drivers')">
        <svg xmlns="http://w3.org" viewBox="0 0 24 24">
            <rect x="1" y="3" width="15" height="13" rx="2" ry="2"></rect>
            <polygon points="16 8 20 8 23 11 23 16 16 16 16 8"></polygon>
            <circle cx="5.5" cy="18.5" r="2.5"></circle>
            <circle cx="18.5" cy="18.5" r="2.5"></circle>
        </svg>
        <span>Drivers</span>
    </button>

    <button onclick="showSection('settings')">
        <svg xmlns="http://w3.org" viewBox="0 0 24 24">
            <circle cx="12" cy="12" r="3"></circle>
            <path d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 1 1-2.83 2.83l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 0 1-4 0v-.09A1.65 1.65 0 0 0 9 19.4a1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 1 1-2.83-2.83l.06-.06a1.65 1.65 0 0 0 .33-1.82 1.65 1.65 0 0 0-1.51-1H3a2 2 0 0 1 0-4h.09A1.65 1.65 0 0 0 4.6 9a1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 1 1 2.83-2.83l.06.06a1.65 1.65 0 0 0 1.82.33H9a1.65 1.65 0 0 0 1-1.51V3a2 2 0 0 1 4 0v.09a1.65 1.65 0 0 0 1 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 1 1 2.83 2.83l-.06.06a1.65 1.65 0 0 0-.33 1.82V9a1.65 1.65 0 0 0 1.51 1H21a2 2 0 0 1 0 4h-.09a1.65 1.65 0 0 0-1.51 1z"></path>
        </svg>
        <span>Settings</span>
    </button>

    <button onclick="showSection('analytics')">
        <svg xmlns="http://w3.org" viewBox="0 0 24 24">
            <line x1="18" y1="20" x2="18" y2="10"></line>
            <line x1="12" y1="20" x2="12" y2="4"></line>
            <line x1="6" y1="20" x2="6" y2="14"></line>
        </svg>
        <span>Analytics</span>
    </button>

</div>

<script>

    /**
     * Integrated Administration Routing Switcher.
     * Hides all regular card decks and cleanly flips focus to the selected workspace tab.
     */
    function switchAdminTab(targetTabName, buttonElement) {
        // 1. Hide all standard application content panel tab views
        const allTabPanels = ['orders', 'menu', 'drivers', 'settings', 'analytics', 'profileSectionTab'];
        allTabPanels.forEach(panelId => {
            const panelElement = document.getElementById(panelId);
            if (panelElement) panelElement.style.display = 'none';
        });

        // 2. Remove 'active' border highlights from all primary menu buttons
        document.querySelectorAll('.tab-btn').forEach(btn => btn.classList.remove('active'));

        // 🚀 3. DYNAMIC URL REWRITING ENGINE: Updates your address bar parameter live!
        const urlFriendlyName = targetTabName === 'profileSectionTab' ? 'profile' : targetTabName;
        window.history.pushState({}, '', '?tab=' + urlFriendlyName);

        // 4. Open up and reveal the targeted tab panel
        if (targetTabName === 'profile' || targetTabName === 'profileSectionTab') {
            document.getElementById('profileSectionTab').style.display = 'flex';
        } else {
            const activePanel = document.getElementById(targetTabName);
            if (activePanel) activePanel.style.display = 'block'; // Maps baseline rows cleanly
            if (buttonElement) buttonElement.classList.add('active');
        }

        // 🌐 BULLETPROOF WEB-BROWSER INITIALIZATION MONITOR (OVERLAP-FREE)
        document.addEventListener("DOMContentLoaded", function() {
            // Read the parameters directly from the browser's address bar string
            const urlParams = new URLSearchParams(window.location.search);
            const currentUrlTab = urlParams.get('tab');
            
            // Hide your standalone profile block by default to prevent layout ghost stacking
            const profileBlock = document.getElementById('profileSectionTab');
            if (profileBlock) profileBlock.style.display = 'none';

            // 🚀 THE SINGLE SOURCE TRUTH ENGINE: Standardizes your refresh routing
            if (currentUrlTab === 'profile') {
                const profileAvatarElement = document.querySelector('.profile-avatar');
                switchAdminTab('profile', profileAvatarElement);
            } else if (currentUrlTab && currentUrlTab !== 'orders') {
                // Automatically click your other existing active tabs if specified in URL parameters
                const targetTabBtn = document.querySelector(`[onclick*="${currentUrlTab}"]`);
                if (targetTabBtn) targetTabBtn.click();
            }
        });
    }

    // 🌐 BULLETPROOF WEB-BROWSER INITIALIZATION MONITOR (OVERLAP-FREE)
    document.addEventListener("DOMContentLoaded", function() {
        // Read the parameters directly from the browser's address bar string
        const urlParams = new URLSearchParams(window.location.search);
        const currentUrlTab = urlParams.get('tab');
        
        // Hide your standalone profile block by default to prevent layout ghost stacking
        const profileBlock = document.getElementById('profileSectionTab');
        if (profileBlock) profileBlock.style.display = 'none';

        // 🚀 THE SINGLE SOURCE TRUTH ENGINE: Standardizes your refresh routing
        if (currentUrlTab === 'profile') {
            const profileAvatarElement = document.querySelector('.profile-avatar');
            switchAdminTab('profile', profileAvatarElement);
        } else if (currentUrlTab && currentUrlTab !== 'orders') {
            // Automatically click your other existing active tabs if specified in URL parameters
            const targetTabBtn = document.querySelector(`[onclick*="${currentUrlTab}"]`);
            if (targetTabBtn) targetTabBtn.click();
        }
    });

    function filterOrders(status, btnElement = null)
    {
        // UPGRADE CHECK: Check if an active search text term is present in your browser's address bar on page load
        const urlParams = new URLSearchParams(window.location.search);
        const hasSearchQuery = urlParams.has('search') && urlParams.get('search').trim() !== '';

        // 1. Core Card Filtering Logic
        document.querySelectorAll('.order-card')
            .forEach(card =>
        {
            const cardStatus = card.dataset.status;
            
            // READ THE EXPIRED STATUS STATE (Tells us if the order is over 30 days old)
            const isExpired = card.dataset.expired === 'true';

            // IF THE ORDER IS COMPLETED AND OLDER THAN 30 DAYS, ALWAYS HIDE IT ON ALL TABS
            if (isExpired) {
                card.style.display = 'none';
            }
            // UPGRADE RULE: If a search is active, override filtering restrictions and display matching search row elements
            else if (hasSearchQuery) {
                card.style.display = ''; 
            }
            else if (status === 'all')
            {
                // CORRECT: We keep 'completed', 'cancelled', and 'rejected' hidden from the "All" active tab view tray loop
                card.style.display = (cardStatus === 'completed' || cardStatus === 'cancelled' || cardStatus === 'rejected')
                    ? 'none'
                    : '';
            }
            else
            {
                // This is the line that makes the "Cancelled" tab display cards when clicked!
                card.style.display = (cardStatus === status)
                    ? ''
                    : 'none';
            }
        });

        // 2. ACTIVE COLOR SWITCHER LOGIC
        // Clears out old active design highlights from ALL buttons in the tabs container row
        document.querySelectorAll('.order-tabs button').forEach(btn => {
            btn.classList.remove('active');
        });

        // Automatically highlights the button that was just clicked
        if (btnElement) {
            btnElement.classList.add('active');
        } else {
            // Fallback for browser page refreshes: automatically finds the matching button element
            let fallbackBtn = document.querySelector(`.order-tabs button[onclick*="'${status}'"]`);
            if (fallbackBtn) fallbackBtn.classList.add('active');
        }
    }

    // 3. FIXED BROWSER ONLOAD REFRESH HANDLER (Cleaned up down to a single function)
    window.addEventListener('DOMContentLoaded', function() {
        const params = new URLSearchParams(window.location.search);
        const currentTab = params.get('tab');
        const hasSearchQuery = params.has('search') && params.get('search').trim() !== '';
        
        if (currentTab === 'orders' || !currentTab) {
            // Automatically finds your "All" button element row on refresh and applies styles
            let defaultBtn = document.querySelector(".order-tabs button:first-child") || document.querySelector(".order-tabs button");
            
            // UPGRADE: If a search parameter exists, default the tab to 'all' on page mount, allowing matching cards to render
            filterOrders('all', defaultBtn);
        }
    });

    document
    .querySelectorAll('.receipt-thumb')
    .forEach(img=>{

        img.addEventListener('click',()=>{

            document
            .getElementById('receiptModal')
            .style.display='flex';

            document
            .getElementById('modalImage')
            .src=img.src;

        });

    });

    function openReceiptModal(imagePath) {
        document.getElementById('modalImage').src = imagePath;
        document.getElementById('receiptModal').style.display = 'flex';
    }

    function closeReceiptModal() {
        document.getElementById('receiptModal').style.display = 'none';
    }

    function openDriverModal(orderId)
    {
        document
        .getElementById('driverModal')
        .style.display='flex';

        document
        .getElementById('assignDriverForm')
        .action =
        '/admin/orders/' +
        orderId +
        '/assign-driver';
    }

    function closeDriverModal()
    {
        document
        .getElementById('driverModal')
        .style.display='none';
    }

    window.onclick=function(event)
    {
        let modal =
        document.getElementById('driverModal');

        if(event.target===modal)
        {
            modal.style.display='none';
        }
    }

    function openOrderDetailsModal(order) {
        // 1. Bind Header Meta Details
        document.getElementById('modalOrderTracking').innerText = '#' + order.tracking;
        document.getElementById('modalOrderDate').innerText = 'Placed ' + order.relative_time;
        
        // 2. Bind 6-Row Customer Records Grid
        document.getElementById('modalCustomerName').innerText = order.customer;
        document.getElementById('modalCustomerPhone').innerText = order.phone;
        document.getElementById('modalCustomerAddress').innerText = order.address;
        document.getElementById('modalCustomerLandmark').innerText = order.landmark;
        document.getElementById('modalCustomerDate').innerText = order.event_date;
        document.getElementById('modalCustomerTime').innerText = order.event_time;

        // 3. Reset List and Mount Itemized Cards Array Progress Logs
        const listContainer = document.getElementById('modalItemsList');
        listContainer.innerHTML = '';
        
        order.items.forEach(item => {
            let cardElement = document.createElement('div');
            cardElement.className = 'modal-item-card';
            cardElement.style.cssText = 'display: flex; align-items: center; justify-content: space-between; padding: 10px; background: #fdfdfd; border: 1px solid #eeeeee; border-radius: 8px; gap: 12px;';
            cardElement.innerHTML = `
                <div style="display: flex; align-items: center; gap: 12px; flex: 1;">
                    <img src="${item.image}" style="width: 44px; height: 44px; object-fit: cover; border-radius: 6px; background: #f5f5f5; flex-shrink: 0;" alt="${item.name}">
                    <div style="display: flex; flex-direction: column; gap: 2px; text-align: left;">
                        <span style="font-weight: 600; font-size: 13.5px; color: #222222;">${item.name}</span>
                        <span style="font-size: 12px; color: #666666;">x${item.qty}</span>
                    </div>
                </div>
                <div style="font-weight: 700; font-size: 13.5px; color: #333333;">₱${item.price}</div>
            `;
            listContainer.appendChild(cardElement);
        });

        // 4. Populate Financial Summary Breakdown Text Rows
        document.getElementById('modalSubtotal').innerText = '₱' + order.subtotal;
        document.getElementById('modalDeliveryFee').innerText = '₱' + order.delivery_fee;
        document.getElementById('modalGrandTotal').innerText = '₱' + order.total;

        // 5. RESET DUAL-PATH REJECTION FORM SUB-TRAYS ON OPEN
        document.getElementById('modalRejectForm').style.display = 'none';
        document.getElementById('simultaneousRefundFields').style.display = 'none';
        document.getElementById('modalRejectForm').reset();

        // 6. --- DYNAMIC ACCORDION TRIGGER FOR BUTTON STATES ---
        const footerContainer = document.getElementById('modalDynamicFooter');
        const newSection = document.getElementById('newOrderActions');
        const prepSection = document.getElementById('preparingOrderActions');
        const readySection = document.getElementById('readyOrderActions');

        // Mute visibility of elements by default
        footerContainer.style.display = 'none';
        newSection.style.display = 'none';
        prepSection.style.display = 'none';
        readySection.style.display = 'none';

        let status = order.status.toLowerCase().trim();

        if (status === 'new') {
            footerContainer.style.display = 'flex';
            newSection.style.display = 'flex';
            
            // Dynamically point your forms to your precise Controller methods URLs
            document.getElementById('modalAcceptForm').action = '/admin/orders/' + order.id + '/accept';
            document.getElementById('modalRejectForm').action = '/admin/orders/' + order.id + '/reject';
        } 
        else if (status === 'preparing') {
            footerContainer.style.display = 'flex';
            prepSection.style.display = 'flex';
            
            // FIXED CRASH: Direct form routing target map with zero broken HTML selector lookups
            document.getElementById('modalReadyForm').action = '/admin/orders/' + order.id + '/ready';
        } 
        else if (status === 'ready') {
            footerContainer.style.display = 'flex';
            readySection.style.display = 'flex'; // Turn to flex container grid layouts row
            
            const modalDeliveryForm = document.getElementById('modalDeliveryForm');
            const modalDeliveryBtn = document.getElementById('modalStartDeliveryBtn');
            const modalAssignBtn = document.getElementById('modalReadyAssignBtn');

            if (order.delivery_type === 'pickup') {
                // PATHWAY A: Store Pickup Execution Setup
                modalAssignBtn.style.display = 'none'; // Clear out driver assignment button entirely
                
                modalDeliveryForm.style.width = '100%'; // Make form span full width
                modalDeliveryForm.action = '/admin/orders/' + order.id + '/complete';
                
                modalDeliveryBtn.removeAttribute('disabled');
                modalDeliveryBtn.style.opacity = '1';
                modalDeliveryBtn.style.cursor = 'pointer';
                modalDeliveryBtn.style.background = '#16a34a'; // Premium Green Completed Accent Theme
                modalDeliveryBtn.innerHTML = `
                    <svg xmlns="http://w3.org" viewBox="0 0 512 512" style="width: 14px; height: 14px; fill: #ffffff; flex-shrink: 0; margin-right: 6px;"><path d="M256 512A256 256 0 1 0 256 0a256 256 0 1 0 0 512zM369 209L241 337c-9.4 9.4-24.6 9.4-33.9 0l-64-64c-9.4-9.4-9.4-24.6 0-33.9s24.6-9.4 33.9 0l47 47L335 175c9.4-9.4 24.6-9.4 33.9 0s9.4 24.6 0 33.9z"/></svg>
                    Complete Order (Picked Up)
                `;
            } else {
                // PATHWAY B: Home Delivery Execution Setup with Validation Safety Checks
                modalAssignBtn.style.display = 'inline-flex'; // Restore assign button display status
                modalDeliveryForm.style.width = ''; // Return layout size to auto flex
                modalDeliveryForm.action = '/admin/orders/' + order.id + '/start-delivery';
                
                modalDeliveryBtn.style.background = '#2563eb'; // Keep green delivery action theme style
                modalDeliveryBtn.innerHTML = `
                    <svg xmlns="http://w3.org" viewBox="0 0 640 512" style="width: 14px; height: 14px; fill: #ffffff; flex-shrink: 0; margin-right: 6px;"><path d="M48 0C21.5 0 0 21.5 0 48V368c0 26.5 21.5 48 48 48H64c0 53 43 96 96 96s96-43 96-96H384c0 53 43 96 96 96s96-43 96-96h32c17.7 0 32-14.3 32-32s-14.3-32-32-32V288 256 237.3c0-17-6.7-33.3-18.7-45.3L512 97.4c-12-12-28.3-18.7-45.3-18.7H416V48c0-26.5-21.5-48-48-48H48zM416 224V144h50.7L512 189.3V224H416zM112 416a48 48 0 1 1 96 0 48 48 0 1 1 -96 0zm368-48a48 48 0 1 1 0 96 48 48 0 1 1 0-96z"/></svg>
                    Start Delivery
                `;

                // CRUCIAL DISPATCH VALIDATION LOCK: Evaluates if a driver database link is present
                if (order.driver_id || (order.driver && order.driver.id)) {
                    modalDeliveryBtn.removeAttribute('disabled');
                    modalDeliveryBtn.style.opacity = '1';
                    modalDeliveryBtn.style.cursor = 'pointer';
                } else {
                    modalDeliveryBtn.setAttribute('disabled', 'true');
                    modalDeliveryBtn.style.opacity = '0.5';
                    modalDeliveryBtn.style.cursor = 'not-allowed';
                }

                // Setup the click listener for the assign button inside the modal layer
                modalAssignBtn.onclick = function() {
                    // Close this modal first, then slide open your driver assignment popup panel
                    const detailsModal = document.getElementById('orderDetailsModal');
                    if (detailsModal) detailsModal.style.display = 'none';
                    openDriverModal(order.id);
                };
            }
        }

        document.getElementById('orderDetailsModal').style.display = 'flex';
    }

    function closeOrderDetailsModal() {
        document.getElementById('orderDetailsModal').style.display = 'none';
    }

    // 7. NEW HELPER ACTIONS: Manages revealing your hidden simultaneous fields cleanly
    function toggleRejectionFields() {
        const rejectForm = document.getElementById('modalRejectForm');
        if (rejectForm.style.display === 'none') {
            rejectForm.style.display = 'flex';
        } else {
            rejectForm.style.display = 'none';
        }
    }

    function handleRejectionTypeChange(type) {
        const refundFields = document.getElementById('simultaneousRefundFields');
        const refInput = document.getElementById('refundRefInput');
        const imgInput = document.getElementById('refundImgInput');

        if (type === 'full') {
            refundFields.style.display = 'flex';
            refInput.required = true;
            imgInput.required = true;
        } else {
            refundFields.style.display = 'none';
            refInput.required = false;
            imgInput.required = false;
            refInput.value = '';
            imgInput.value = '';
        }
    }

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

    // 🛒 MASTER ADMIN CARTS ENGINE ARRAYS DATA OBJECT
    let manualBasketCollection = {};

    function openManualOrderModal() {
        const modalContainer = document.getElementById('manualOrderModal');
        if (modalContainer) {
            // Re-initialize clean states every single time modal triggers open
            manualBasketCollection = {};
            rebuildManualBasketTableGrid();
            document.getElementById('manualOrderMasterForm').reset();
            document.getElementById('modalRushFeeInput').value = "0.00";
            calculateManualGrandTotalSum();
            modalContainer.style.display = 'flex';
        }
    }

    function closeManualOrderModal() {
        const modalContainer = document.getElementById('manualOrderModal');
        if (modalContainer) {
            modalContainer.style.display = 'none';
        }
    }

    function addManualOrderItemToList() {
        const dropdown = document.getElementById('modalItemDropdown');
        const qtyInput = document.getElementById('modalItemQty');
        
        if (!dropdown || !qtyInput) return;
        
        const itemName = dropdown.value;
        const itemQty = parseInt(qtyInput.value);
        
        if (!itemName || itemQty < 1) {
            alert("Please select a valid catering food dish and type a positive quantity!");
            return;
        }

        const selectedOption = dropdown.options[dropdown.selectedIndex];
        const itemPrice = parseFloat(selectedOption.getAttribute('data-price'));

        // If item already exist inside basket ledger, simply increment the quantity parameters
        if (manualBasketCollection[itemName]) {
            manualBasketCollection[itemName].quantity += itemQty;
        } else {
            manualBasketCollection[itemName] = {
                name: itemName,
                price: itemPrice,
                quantity: itemQty
            };
        }

        // Reset dropdown picker back to default prompt
        dropdown.selectedIndex = 0;
        qtyInput.value = "1";

        rebuildManualBasketTableGrid();
    }

    function removeManualBasketRow(itemName) {
        if (manualBasketCollection[itemName]) {
            delete manualBasketCollection[itemName];
            rebuildManualBasketTableGrid();
        }
    }

    function rebuildManualBasketTableGrid() {
        const tableBody = document.getElementById('modalBasketTableBody');
        const basketTable = document.getElementById('modalBasketTable');
        const emptyMessage = document.getElementById('basketEmptyMessage');
        const masterForm = document.getElementById('manualOrderMasterForm');

        // Clear out any old hidden array fields left from past selections
        document.querySelectorAll('.basket-hidden-input').forEach(el => el.remove());

        const basketKeys = Object.keys(manualBasketCollection);

        if (basketKeys.length === 0) {
            tableBody.innerHTML = '';
            basketTable.style.display = 'none';
            emptyMessage.style.display = 'block';
            calculateManualGrandTotalSum();
            return;
        }

        emptyMessage.style.display = 'none';
        basketTable.style.display = 'table';
        
        let htmlRowsContent = '';
        let loopIndexTracker = 0;

        for (let key in manualBasketCollection) {
            const item = manualBasketCollection[key];
            const subtotalPrice = item.price * item.quantity;

            // 🚀 FIXED: Swapped single quotes for double quotes around the name variable to support trademark apostrophes!
            htmlRowsContent += `
                <tr style="border-bottom: 1px solid #f1f5f9;">
                    <td style="padding: 6px; font-weight: 600; color: #1e293b;">${item.name}</td>
                    <td style="padding: 6px; text-align: center; font-weight: bold; color: #475569;">${item.quantity}</td>
                    <td style="padding: 6px; text-align: right; color: #0f172a; font-weight: 700;">₱${subtotalPrice.toLocaleString('en-US', {minimumFractionDigits: 2, maximumFractionDigits: 2})}</td>
                    <td style="padding: 6px; text-align: center;">
                        <button type="button" onclick='removeManualBasketRow("${item.name.replace(/"/g, '&quot;')}")' style="background: none; border: none; color: #ef4444; font-weight: bold; cursor: pointer; font-size: 14px;">&times;</button>
                    </td>
                </tr>
            `;

            // 🚀 AUTOMATED ARRAY BINDING TRICK: Inject input elements directly into your form payload safely
            const nameInput = document.createElement('input');
            nameInput.type = 'hidden';
            nameInput.className = 'basket-hidden-input';
            nameInput.name = `items[${loopIndexTracker}][name]`;
            nameInput.value = item.name;

            const qtyInput = document.createElement('input');
            qtyInput.type = 'hidden';
            qtyInput.className = 'basket-hidden-input';
            qtyInput.name = `items[${loopIndexTracker}][quantity]`;
            qtyInput.value = item.quantity;

            masterForm.appendChild(nameInput);
            masterForm.appendChild(qtyInput);

            loopIndexTracker++;
        }

        tableBody.innerHTML = htmlRowsContent;
        calculateManualGrandTotalSum();
    }

    function calculateManualGrandTotalSum() {
        let foodSum = 0;
        for (let key in manualBasketCollection) {
            const item = manualBasketCollection[key];
            foodSum += item.price * item.quantity;
        }

        const rushFeeInput = document.getElementById('modalRushFeeInput');
        const rushFeeValue = rushFeeInput ? parseFloat(rushFeeInput.value) || 0 : 0;
        const totalSumAmount = foodSum + rushFeeValue;

        document.getElementById('textBasketFoodTotal').innerText = `₱${foodSum.toLocaleString('en-US', {minimumFractionDigits: 2, maximumFractionDigits: 2})}`;
        document.getElementById('textBasketGrandTotal').innerText = `₱${totalSumAmount.toLocaleString('en-US', {minimumFractionDigits: 2, maximumFractionDigits: 2})}`;
    }

</script>
    
    <!-- 1. RECEIPT OVERLAY MODAL (Cleaned & Fixed) -->
    <div id="receiptModal" class="modal" style="display: none;">
        <div class="modal-content receipt-modal-content">
            
            <button type="button" class="close-modal-btn" onclick="closeReceiptModal()">✕</button>
            
            <h3>GCash Payment Receipt</h3>
            
            <div class="receipt-image-box">
                <img id="modalImage" src="" alt="GCash Receipt">
            </div>

        </div>
    </div>

    
    <!-- UPGRADED ADMIN DRIVER ASSIGNMENT POP-UP SELECTOR MODAL PANEL (Professional Clean Typography) -->
    <div id="driverModal" class="modal" style="display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.4); z-index: 99999; align-items: center; justify-content: center; padding: 16px; box-sizing: border-box;">
        
        <!-- FIXED LAYER CONTAINER: Changed overflow definitions to ensure dropdown frames expand safely without border clips -->
        <div class="driver-modal-content" style="background: #ffffff; width: 100%; max-width: 380px; border-radius: 14px; padding: 22px; box-shadow: 0 20px 25px -5px rgba(0,0,0,0.1); text-align: left; position: relative; font-family: inherit; overflow: visible !important;">

            <button type="button" class="close-modal-btn" onclick="closeDriverModal()" style="position: absolute; right: 14px; top: 14px; background: none; border: none; font-size: 16px; color: #94a3b8; cursor: pointer;">✕</button>

            <h3 style="margin-top: 0; margin-bottom: 16px; font-size: 16px; color: #800000; font-weight: 700; border-bottom: 1px solid #f1f5f9; padding-bottom: 8px; display: inline-flex; align-items: center; gap: 6px;">🏍️ Assign Driver</h3>

            <form method="POST" id="assignDriverForm" style="margin: 0; display: flex; flex-direction: column; gap: 14px; overflow: visible !important;">
                @csrf

                <div style="display: flex; flex-direction: column; gap: 6px; overflow: visible !important;">
                    <label style="font-size: 12.5px; font-weight: 700; color: #475569;">Choose Available Courier</label>
                    
                    <!-- Clean, uniform dark dropdown input box setup (Fast Navigation Enabled) -->
                    <select name="driver_id" style="width: 100%; padding: 10px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 14px; font-weight: 600; color: #1e293b; background: #ffffff; cursor: pointer; outline: none;" required>
                        <option value="" style="color: #64748b;">-- Select a Driver --</option>
                        
                        <!-- CATEGORY A: RIDERS WHO ARE COMPLETELY FREE -->
                        @foreach($drivers->where('status', 'available') as $driver)
                            <option value="{{ $driver->id }}">
                                [Available] — {{ $driver->user->name }} (Plate: {{ strtoupper($driver->plate_number) }})
                            </option>
                        @endforeach

                        <!-- CATEGORY B: RIDERS WHO ARE ALREADY OUT ON DELIVERIES -->
                        @foreach($drivers->where('status', 'on_delivery') as $driver)
                            @php
                                // Count how many active delivery jobs are assigned to this driver right now
                                $currentDeliveryCount = \App\Models\Order::where('driver_id', $driver->id)->where('order_status', 'delivery')->count();
                            @endphp
                            <option value="{{ $driver->id }}" style="color: #ea580c;">
                                [Busy] — {{ $driver->user->name }} (Delivering {{ $currentDeliveryCount }} {{ $currentDeliveryCount === 1 ? 'order' : 'orders' }})
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="assign-action-wrapper" style="margin-top: 4px;">
                    <button type="submit" class="modal-assign-btn" style="width: 100%; background: #2563eb; color: white; border: none; padding: 12px; border-radius: 8px; font-size: 14px; font-weight: 700; cursor: pointer; transition: background 0.1s ease;">
                        Confirm Rider
                    </button>
                </div>

            </form>

        </div> 
    </div>


    <!--View Details Modal-->
    
    <div id="orderDetailsModal" class="modal" style="display: none;">
        <div class="modal-content order-full-details-card" style="position: relative;">
            
            <!-- Top Header Section Controls -->
            <div class="details-modal-header" style="display: flex; justify-content: space-between; align-items: flex-start; border-bottom: 1px solid #f0f0f0; padding-bottom: 12px; margin-bottom: 16px;">
                <div class="header-left-meta" style="display: flex; flex-direction: column; gap: 4px; text-align: left;">
                    <h3 id="modalOrderTracking" style="margin: 0; font-size: 18px; color: #800000; font-weight: 700;"></h3>
                    <small id="modalOrderDate" style="font-size: 12px; color: #666666;"></small>
                </div>
                <button type="button" class="modal-text-close-btn" onclick="closeOrderDetailsModal()" style="background: none; border: none; font-size: 20px; font-weight: bold; color: #888888; cursor: pointer; line-height: 1; padding: 0 4px;">✕</button>
            </div>

            <div class="details-vertical-stack" style="display: flex; flex-direction: column; gap: 20px;">
                
                <!-- Customer Information Block Grid Rows -->
                <div class="details-block">
                    <h4 style="margin-top: 0; margin-bottom: 12px; font-size: 14px; font-weight: 700; color: #333333; text-align: left; text-transform: uppercase; letter-spacing: 0.5px; border-bottom: 2px solid #f5f5f5; padding-bottom: 4px;">Customer Information</h4>
                    <div class="data-grid-rows" style="display: flex; flex-direction: column; gap: 10px;">
                        <div class="grid-row" style="display: flex; justify-content: space-between; font-size: 13.5px;"><span style="color: #666666;">Name:</span><strong id="modalCustomerName" style="color: #222222; text-align: right;"></strong></div>
                        <div class="grid-row" style="display: flex; justify-content: space-between; font-size: 13.5px;"><span style="color: #666666;">Phone:</span><strong id="modalCustomerPhone" style="color: #222222; text-align: right;"></strong></div>
                        <div class="grid-row" style="display: flex; justify-content: space-between; font-size: 13.5px;"><span style="color: #666666;">Address:</span><strong id="modalCustomerAddress" style="color: #222222; text-align: right; max-width: 65%; word-wrap: break-word;"></strong></div>
                        <div class="grid-row" style="display: flex; justify-content: space-between; font-size: 13.5px;"><span style="color: #666666;">Landmark:</span><strong id="modalCustomerLandmark" style="color: #222222; text-align: right;"></strong></div>
                        <div class="grid-row" style="display: flex; justify-content: space-between; font-size: 13.5px;"><span style="color: #666666;">Event Date:</span><strong id="modalCustomerDate" style="color: #222222; text-align: right;"></strong></div>
                        <div class="grid-row" style="display: flex; justify-content: space-between; font-size: 13.5px;"><span style="color: #666666;">Event Time:</span><strong id="modalCustomerTime" style="color: #222222; text-align: right;"></strong></div>
                    </div>
                </div>

                <!-- Order Items List Dynamic Scroll Container -->
                <div class="details-block">
                    <h4 style="margin-top: 0; margin-bottom: 12px; font-size: 14px; font-weight: 700; color: #333333; text-align: left; text-transform: uppercase; letter-spacing: 0.5px; border-bottom: 2px solid #f5f5f5; padding-bottom: 4px;">Order Items</h4>
                    <div id="modalItemsList" class="items-list-stack" style="display: flex; flex-direction: column; gap: 12px; max-height: 200px; overflow-y: auto;">
                        <!-- Handled dynamically by JavaScript row mapping array filters -->
                    </div>
                </div>

                <div class="details-block summary-block" style="display: flex; flex-direction: column; gap: 8px;">
                    <div class="summary-row-item" style="display: flex; justify-content: space-between; font-size: 14px; color: #555555;">
                        <span>Food Subtotal</span>
                        <span id="modalSubtotal"></span>
                    </div>
                    <div class="summary-row-item" style="display: flex; justify-content: space-between; font-size: 14px; color: #555555;">
                        <span>Delivery Fee</span>
                        <span id="modalDeliveryFee"></span>
                    </div>
                    <div class="total-summary-row" style="display: flex; justify-content: space-between; align-items: center; margin-top: 6px; padding-top: 10px; border-top: 1px solid #dddddd; font-size: 16px; font-weight: 700; color: #800000;">
                        <span>Total</span>
                        <span id="modalGrandTotal"></span>
                    </div>
                </div>

                <!-- Master Dynamic Action Footer Track Overlay -->
                <div id="modalDynamicFooter" class="modal-split-footer" style="display: none; gap: 12px; width: 100%; margin-top: 15px; flex-direction: column; box-sizing: border-box;">
                    
                    <!-- STATE WRAPPER CONTAINER: New Category Status Orders -->
                    <div id="newOrderActions" style="display: none; width: 100%; flex-direction: column; gap: 12px;">
                        <div style="display: flex; gap: 12px; width: 100%;">
                            <!-- Left Option: Direct Accept Call Link Form -->
                            <form method="POST" id="modalAcceptForm" style="flex: 1; margin: 0; padding: 0; display: flex;">
                                @csrf
                                <button type="submit" class="modal-accept-btn" style="width: 100%; border: none; border-radius: 8px; padding: 0 12px; font-size: 13px; height: 42px; font-weight: 700; background: #16a34a; color: #ffffff; cursor: pointer; display: inline-flex; align-items: center; justify-content: center; gap: 6px; white-space: nowrap;">
                                    <svg xmlns="http://w3.org" viewBox="0 0 512 512" style="width: 14px; height: 14px; fill: #ffffff; flex-shrink: 0;"><path d="M256 512A256 256 0 1 0 256 0a256 256 0 1 0 0 512zM369 209L241 337c-9.4 9.4-24.6 9.4-33.9 0l-64-64c-9.4-9.4-9.4-24.6 0-33.9s24.6-9.4 33.9 0l47 47L335 175c9.4-9.4 24.6-9.4 33.9 0s9.4 24.6 0 33.9z"/></svg>
                                    Accept
                                </button>
                            </form>
                            <!-- Right Option: Toggles Sub-form Fields below dynamically -->
                            <button type="button" class="modal-reject-btn" onclick="toggleRejectionFields()" style="flex: 1; border: none; border-radius: 8px; padding: 0 12px; font-size: 13px; height: 42px; font-weight: 700; background: #dc2626; color: #ffffff; cursor: pointer; display: inline-flex; align-items: center; justify-content: center; gap: 6px; white-space: nowrap;">
                                <svg xmlns="http://w3.org" viewBox="0 0 512 512" style="width: 14px; height: 14px; fill: #ffffff; flex-shrink: 0;"><path d="M256 512A256 256 0 1 0 256 0a256 256 0 1 0 0 512zM175 175c9.4-9.4 24.6-9.4 33.9 0l47 47 47-47c9.4-9.4 24.6-9.4 33.9 0s9.4 24.6 0 33.9l-47 47 47 47c9.4 9.4 9.4 24.6 0 33.9s-24.6 9.4-33.9 0l-47-47-47 47c-9.4 9.4-24.6 9.4-33.9 0s-9.4-24.6 0-33.9l47-47-47-47c-9.4-9.4-9.4-24.6 0-33.9z"/></svg>
                                Reject
                            </button>
                        </div>

                        <!-- Streamlined Dual-Path Rejection Form (Hidden by default) -->
                        <form method="POST" id="modalRejectForm" enctype="multipart/form-data" style="display: none; flex-direction: column; gap: 12px; background: #f8fafc; padding: 14px; border-radius: 8px; border: 1px solid #e2e8f0; margin-top: 5px;">
                            @csrf
                            <h4 style="margin: 0; font-size: 13px; color: #334155; text-align: left;">Select Rejection Reason:</h4>
                            
                            <div style="display: flex; flex-direction: column; gap: 8px; text-align: left;">
                                <label style="display: flex; align-items: center; gap: 8px; font-size: 13px; cursor: pointer; color: #334155; font-weight: 600;">
                                    <input type="radio" name="rejection_type" value="fake" checked onclick="handleRejectionTypeChange('fake')">
                                    ❌ Fake / Unverified Receipt
                                </label>
                                <label style="display: flex; align-items: center; gap: 8px; font-size: 13px; cursor: pointer; color: #334155; font-weight: 600;">
                                    <input type="radio" name="rejection_type" value="full" onclick="handleRejectionTypeChange('full')">
                                    🗓️ Event Date Fully Booked
                                </label>
                            </div>

                            <!-- Sliding Simultaneous Fields (Disclosed ONLY when 'full' option button checks active) -->
                            <div id="simultaneousRefundFields" style="display: none; flex-direction: column; gap: 10px; border-top: 1px dashed #cbd5e1; padding-top: 10px; margin-top: 5px;">
                                <div style="display: flex; flex-direction: column; gap: 4px; text-align: left;">
                                    <label style="font-size: 12px; font-weight: 700; color: #475569;">Refund GCash Ref Number (13 Digits)</label>
                                    <input type="text" name="refund_reference_number" id="refundRefInput" placeholder="e.g., 2026..." style="padding: 8px 12px; border: 1px solid #cbd5e1; border-radius: 6px; font-size: 13px; width: 100%; box-sizing: border-box;">
                                </div>
                                <div style="display: flex; flex-direction: column; gap: 4px; text-align: left;">
                                    <label style="font-size: 12px; font-weight: 700; color: #475569;">Upload Refund Screenshot</label>
                                    <input type="file" name="refund_receipt_image" id="refundImgInput" style="font-size: 12px; color: #475569;">
                                </div>
                            </div>

                            <button type="submit" style="width: 100%; border: none; border-radius: 6px; padding: 11px; font-size: 13px; font-weight: 700; background: #dc2626; color: #ffffff; cursor: pointer; margin-top: 5px;">
                                Confirm Rejection & Process
                            </button>
                        </form>
                    </div>
                    
                    <div id="preparingOrderActions" style="display: none; width: 100%; gap: 12px; align-items: stretch;">
                        <form method="POST" id="modalReadyForm" style="flex: 1; margin: 0; padding: 0; display: flex;">
                            @csrf
                            <button type="submit" class="modal-ready-btn" style="width: 100%; border: none; border-radius: 8px; padding: 0 12px; font-size: 13px; height: 42px; font-weight: 700; background: #16a34a; color: #ffffff; cursor: pointer; display: inline-flex; align-items: center; justify-content: center; gap: 6px; white-space: nowrap;">
                                <svg xmlns="http://w3.org" viewBox="0 0 512 512" style="width: 14px; height: 14px; fill: #ffffff; flex-shrink: 0;"><path d="M256 512A256 256 0 1 0 256 0a256 256 0 1 0 0 512zM369 209L241 337c-9.4 9.4-24.6 9.4-33.9 0l-64-64c-9.4-9.4-9.4-24.6 0-33.9s24.6-9.4 33.9 0l47 47L335 175c9.4-9.4 24.6-9.4 33.9 0s9.4 24.6 0 33.9z"/></svg>
                                Mark As Ready
                            </button>
                        </form>
                    </div>

                    <!-- UPGRADED MODAL ACTIONS: DISPATCH READY WORKFLOW (ASSIGN & START RUNS) -->
                    <div id="readyOrderActions" style="display: none; width: 100%; gap: 12px; align-items: stretch;">
                        
                        <!-- 1. Left Modal Side Button: Trigger Allocation Selection Modal Popup -->
                        <button type="button" 
                                id="modalReadyAssignBtn" 
                                class="modal-assign-btn" 
                                style="flex: 1; border: none; border-radius: 8px; padding: 0 12px; font-size: 13px; height: 42px; font-weight: 700; background: #2563eb; color: #ffffff; cursor: pointer; display: inline-flex; align-items: center; justify-content: center; gap: 6px; white-space: nowrap;">
                            <svg xmlns="http://w3.org" viewBox="0 0 24 24" style="width: 14px; height: 14px; fill: #ffffff; flex-shrink: 0;">
                                <path d="M19.5 14c-1.38 0-2.5 1.12-2.5 2.5s1.12 2.5 2.5 2.5 2.5-1.12 2.5-2.5-1.12-2.5-2.5-2.5zm-15 0c-1.38 0-2.5 1.12-2.5 2.5s1.12 2.5 2.5 2.5 2.5-1.12 2.5-2.5-1.12-2.5-2.5-2.5zm14.12-4.14l-1.92-3.43c-.45-.81-1.3-1.32-2.23-1.32H11.5c-.32 0-.61.18-.76.46l-1.5 2.72L5.8 6.72c-.22-.32-.65-.41-.98-.19L3.13 7.64c-.32.22-.41.65-.19.98l2 2.9c-.16.51-.11 1.07.16 1.54l1.32 2.37c.36.65.99 1.1 1.71 1.25.13-.96.95-1.71 1.94-1.71s1.81.75 1.94 1.71h3.33c.13-.96.95-1.71 1.94-1.71s1.81.75 1.94 1.71H21v-1.15c0-1.75-1.09-3.3-2.76-3.88zM14.5 8h-2l1-1.82L14.5 8z"/>
                            </svg>
                            Assign Driver
                        </button>

                        <!-- 2. Right Modal Side Button: Dispatch Processing Form -->
                        <form method="POST" id="modalDeliveryForm" style="flex: 1; margin: 0; padding: 0; display: flex;">
                            @csrf
                            <button type="submit" 
                                    id="modalStartDeliveryBtn"
                                    class="modal-delivery-btn" 
                                    style="width: 100%; border: none; border-radius: 8px; padding: 0 12px; font-size: 13px; height: 42px; font-weight: 700; background: #2563eb; color: #ffffff; cursor: pointer; display: inline-flex; align-items: center; justify-content: center; gap: 6px; white-space: nowrap;">
                                <svg xmlns="http://w3.org" viewBox="0 0 640 512" style="width: 14px; height: 14px; fill: #ffffff; flex-shrink: 0;">
                                    <path d="M48 0C21.5 0 0 21.5 0 48V368c0 26.5 21.5 48 48 48H64c0 53 43 96 96 96s96-43 96-96H384c0 53 43 96 96 96s96-43 96-96h32c17.7 0 32-14.3 32-32s-14.3-32-32-32V288 256 237.3c0-17-6.7-33.3-18.7-45.3L512 97.4c-12-12-28.3-18.7-45.3-18.7H416V48c0-26.5-21.5-48-48-48H48zM416 224V144h50.7L512 189.3V224H416zM112 416a48 48 0 1 1 96 0 48 48 0 1 1 -96 0zm368-48a48 48 0 1 1 0 96 48 48 0 1 1 0-96z"/>
                                </svg>
                                Start Delivery
                            </button>
                        </form>
                    </div>

                </div>

            </div> <!-- Closes details-vertical-stack panel grid container room link -->
        </div>
    </div>

    <!-- ADMIN DASHBOARD OVERLAY MODAL: COURIER DELIVERY RECEIPT SLIP PREVIEW -->
    <div id="deliveryProofModal" style="display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.6); z-index: 999999; align-items: center; justify-content: center; padding: 16px; box-sizing: border-box;">
        <div style="background: #ffffff; width: 100%; max-width: 420px; border-radius: 14px; padding: 16px; box-shadow: 0 25px 50px -12px rgba(0,0,0,0.25); text-align: center; position: relative; font-family: inherit;">
            
            <button type="button" onclick="closeDeliveryProofModal()" style="position: absolute; right: 14px; top: 14px; background: #f1f5f9; border: none; border-radius: 50%; width: 28px; height: 28px; font-size: 14px; color: #475569; cursor: pointer; display: flex; align-items: center; justify-content: center; font-weight: 700;">✕</button>
            
            <h3 style="margin-top: 4px; margin-bottom: 14px; font-size: 14px; color: #800000; font-weight: 700; text-align: left; border-bottom: 1px solid #f1f5f9; padding-bottom: 8px;">
                📸 Delivery Confirmation: <span id="proofTrackingLabel" style="color: #475569; font-family: monospace;">#ILA</span>
            </h3>
            
            <div style="background: #f8fafc; border-radius: 8px; border: 1px solid #e2e8f0; overflow: hidden; display: flex; align-items: center; justify-content: center; width: 100%; min-height: 250px; max-height: 450px;">
                <img id="proofImageTarget" src="" alt="Rider Snapshot Proof" style="width: 100%; height: auto; object-fit: contain; display: block;">
            </div>
        </div>
    </div> 

    <!-- 📞 RESPONSIVE MULTI-ITEM MODAL WINDOW FOR DIRECT PHONE/CALL DISPATCH ORDERS -->
    <div id="manualOrderModal" style="display: none; position: fixed; z-index: 9999; left: 0; top: 0; width: 100%; height: 100%; overflow: auto; background-color: rgba(0,0,0,0.4); backdrop-filter: blur(3px); padding: 10px; box-sizing: border-box; align-items: center; justify-content: center;">
        <div style="background-color: #ffffff; margin: auto; padding: 20px; border-radius: 12px; width: 100%; max-width: 620px; max-height: 90vh; overflow-y: auto; box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.1); box-sizing: border-box; font-family: sans-serif; position: relative;">
            
            <!-- Modal Top Title Header Row Strip -->
            <div style="display: flex; justify-content: space-between; align-items: center; border-bottom: 1px solid #e2e8f0; padding-bottom: 12px; margin-bottom: 16px;">
                <h3 style="color: #800000; margin: 0; font-size: 16px; display: flex; align-items: center; gap: 8px;">
                    <svg style="width: 16px; height: 16px; fill: #800000;" viewBox="0 0 512 512"><path d="M164.9 24.6c-7.7-18.6-28-28.5-47.4-23.2l-88 24C12.1 30.2 0 46 0 64C0 311.4 200.6 512 448 512c18 0 33.8-12.1 38.6-29.5l24-88c5.3-19.4-4.6-39.7-23.2-47.4l-96-40c-16.3-6.8-35.2-2.1-46.3 11.6L304.7 368C234.3 334.7 177.3 277.7 144 207.3L193.3 167c13.7-11.2 18.4-30 11.6-46.3l-40-96z"/></svg>
                    Add Phone / Messenger Call Order
                </h3>
                <button type="button" onclick="closeManualOrderModal()" style="background: none; border: none; font-size: 22px; font-weight: bold; color: #94a3b8; cursor: pointer; line-height: 1;">&times;</button>
            </div>

            <!-- Master Data Processing Form Grid -->
            <form method="POST" action="/admin/manual-orders/store" id="manualOrderMasterForm" style="display: flex; flex-direction: column; gap: 12px;">
                @csrf
                
                <!-- Row 1: Customer Basic Info -->
                <div style="display: flex; flex-wrap: wrap; gap: 12px;">
                    <div style="flex: 1; min-width: 240px; display: flex; flex-direction: column; gap: 4px;">
                        <label style="font-size: 11.5px; font-weight: 700; color: #475569;">Customer Full Name</label>
                        <input type="text" name="recipient_name" required style="padding: 10px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 13px; width: 100%; box-sizing: border-box;">
                    </div>
                    <div style="flex: 1; min-width: 240px; display: flex; flex-direction: column; gap: 4px;">
                        <label style="font-size: 11.5px; font-weight: 700; color: #475569;">Contact Phone Number</label>
                        <input type="text" name="recipient_contact" required style="padding: 10px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 13px; width: 100%; box-sizing: border-box;">
                    </div>
                </div>

                <!-- 🚀 REARRANGED UPGRADE: Address and Landmarks moved to the top layer for flawless layout alignment -->
                <div style="display: flex; flex-wrap: wrap; gap: 12px;">
                    <div style="flex: 2; min-width: 240px; display: flex; flex-direction: column; gap: 4px;">
                        <label style="font-size: 11.5px; font-weight: 700; color: #475569;">Customer Address</label>
                        <input type="text" name="address" required placeholder="Type street name, neighborhood or pick-up note details" style="padding: 10px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 13px; width: 100%; box-sizing: border-box;">
                    </div>
                    <div style="flex: 1; min-width: 150px; display: flex; flex-direction: column; gap: 4px;">
                        <label style="font-size: 11.5px; font-weight: 700; color: #475569;">Landmark</label>
                        <input type="text" name="landmark" placeholder="Near church, school, etc." style="padding: 10px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 13px; width: 100%; box-sizing: border-box;">
                    </div>
                </div>

                <!-- Row 3: Fulfillment Parameters -->
                <div style="display: flex; flex-wrap: wrap; gap: 12px;">
                    <div style="flex: 1; min-width: 150px; display: flex; flex-direction: column; gap: 4px;">
                        <label style="font-size: 11.5px; font-weight: 700; color: #475569;">Fulfillment Type</label>
                        <select name="delivery_type" required style="padding: 10px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 13px; background: #ffffff; width: 100%; box-sizing: border-box;">
                            <option value="pickup">Store Pickup</option>
                            <option value="delivery">Home Delivery</option>
                        </select>
                    </div>
                    <div style="flex: 1; min-width: 150px; display: flex; flex-direction: column; gap: 4px;">
                        <label style="font-size: 11.5px; font-weight: 700; color: #475569;">Event Date</label>
                        <input type="date" name="pickup_date" required style="padding: 9px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 13px; width: 100%; box-sizing: border-box;">
                    </div>
                    <div style="flex: 1; min-width: 120px; display: flex; flex-direction: column; gap: 4px;">
                        <label style="font-size: 11.5px; font-weight: 700; color: #475569;">Fulfillment Time</label>
                        <input type="time" name="pickup_time" required style="padding: 9px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 13px; width: 100%; box-sizing: border-box;">
                    </div>
                </div>

                <!-- Basket Builder Block Section Banner -->
                <div style="background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 10px; padding: 12px; box-sizing: border-box; display: flex; flex-direction: column; gap: 10px;">
                    <span style="font-size: 11.5px; font-weight: 800; color: #475569; text-transform: uppercase; letter-spacing: 0.5px;">Add the Customer Selected Menu</span>
                    
                    <div style="display: flex; flex-wrap: wrap; gap: 8px; align-items: flex-end;">
                        <div style="flex: 2; min-width: 220px; display: flex; flex-direction: column; gap: 4px;">
                            <select id="modalItemDropdown" style="padding: 10px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 13px; background: #ffffff; width: 100%; box-sizing: border-box;">
                                <option value="" disabled selected>Choose Menu Tray Item...</option>
                                @foreach($menuItems as $menu)
                                    <option value="{{ $menu->name }}" data-price="{{ $menu->price }}">{{ $menu->name }} (₱{{ number_format($menu->price, 2) }})</option>
                                @endforeach
                            </select>
                        </div>
                        <div style="flex: 1; min-width: 80px; display: flex; flex-direction: column; gap: 4px;">
                            <input type="number" id="modalItemQty" min="1" value="1" style="padding: 10px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 13px; width: 100%; box-sizing: border-box;">
                        </div>
                        <div style="min-width: 100px;">
                            <button type="button" onclick="addManualOrderItemToList()" style="background: #800000; color: #ffffff; border: none; border-radius: 8px; padding: 11px 14px; font-weight: 700; font-size: 12px; cursor: pointer; width: 100%; box-sizing: border-box; text-align: center;">
                                ADD MENU
                            </button>
                        </div>
                    </div>

                    <!-- Live Dynamic Basket Table Container (With Responsive Horizontal Scrolling) -->
                    <div id="modalBasketContainer" style="max-height: 140px; overflow-y: auto; overflow-x: auto; background: #ffffff; border: 1px solid #cbd5e1; border-radius: 8px; padding: 6px; box-sizing: border-box; width: 100%;">
                        <p id="basketEmptyMessage" style="margin: 10px 0; font-size: 12px; color: #94a3b8; text-align: center; font-style: italic;">No items added to basket yet.</p>
                        <table id="modalBasketTable" style="width: 100%; border-collapse: collapse; display: none; font-size: 12.5px; text-align: left; min-width: 400px;">
                            <thead>
                                <tr style="border-bottom: 2px solid #cbd5e1; color: #475569; font-weight: bold;">
                                    <th style="padding: 4px;">Menu Item</th>
                                    <th style="padding: 4px; text-align: center; width: 50px;">Qty</th>
                                    <th style="padding: 4px; text-align: right; width: 90px;">Subtotal</th>
                                    <th style="padding: 4px; text-align: center; width: 40px;">Action</th>
                                </tr>
                            </thead>
                            <tbody id="modalBasketTableBody"></tbody>
                        </table>
                    </div>
                </div>

                <!-- Row 4: Fees & Reference Indicators -->
                <div style="display: flex; flex-wrap: wrap; gap: 12px;">
                    <div style="flex: 1; min-width: 240px; display: flex; flex-direction: column; gap: 4px;">
                        <label style="font-size: 11.5px; font-weight: 700; color: #475569;">Additional Rush Fee(₱)</label>
                        <input type="number" step="0.01" name="rush_fee" id="modalRushFeeInput" value="0.00" min="0" oninput="calculateManualGrandTotalSum()" style="padding: 10px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 13px; width: 100%; box-sizing: border-box;">
                    </div>
                    <div style="flex: 1; min-width: 240px; display: flex; flex-direction: column; gap: 4px;">
                        <label style="font-size: 11.5px; font-weight: 700; color: #475569;">GCash Reference Number</label>
                        <input type="text" name="reference_number" placeholder="e.g. 40381..." style="padding: 10px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 13px; width: 100%; box-sizing: border-box;">
                    </div>
                </div>

                <!-- Summary Price Display Calculations Bar Container -->
                <div style="display: flex; flex-wrap: wrap; justify-content: flex-end; align-items: center; gap: 16px; background: #f1f5f9; padding: 10px; border-radius: 8px; margin-top: 4px; font-size: 13px; width: 100%; box-sizing: border-box;">
                    <span style="font-weight: bold; color: #475569;">Food Total: <span style="color: #1e293b;" id="textBasketFoodTotal">₱0.00</span></span>
                    <span style="font-weight: bold; color: #800000; font-size: 14px;">Grand Total: <span id="textBasketGrandTotal">₱0.00</span></span>
                </div>

                <!-- Bottom Action Submission Button Triggers -->
                <div style="display: flex; justify-content: flex-end; gap: 10px; border-top: 1px solid #e2e8f0; padding-top: 12px; margin-top: 4px; width: 100%; box-sizing: border-box;">
                    <button type="button" onclick="closeManualOrderModal()" style="background: #f1f5f9; color: #475569; border: none; border-radius: 8px; padding: 10px 16px; font-weight: 700; font-size: 13px; cursor: pointer;">Cancel</button>
                    <button type="submit" style="background: #800000; color: #ffffff; border: none; border-radius: 8px; padding: 10px 20px; font-weight: 700; font-size: 13px; cursor: pointer; text-transform: uppercase;">Save & Add Order</button>
                </div>
            </form>
        </div>
    </div>

</body>
</html>