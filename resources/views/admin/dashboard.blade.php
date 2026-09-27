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
                <h3 style="margin: 0; font-size: 15px; color: #800000; font-weight: 700; display: flex; align-items: center; gap: 6px;">
                    📅 {{ \Carbon\Carbon::create($year, $month, 1)->format('F Y') }}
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
                                <h4 style="margin: 0 0 8px 0; font-size: 12px; text-transform: uppercase; color: #800000; font-weight: 700; border-bottom: 1px dashed #e2e8f0; padding-bottom: 4px; letter-spacing: 0.3px;">
                                    📝 Bookings Summary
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
                                                    <span style="font-size: 9.5px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.2px;
                                                                color: {{ $ord->order_status === 'completed' ? '#16a34a' : (in_array($ord->order_status, ['cancelled','rejected']) ? '#dc2626' : '#ea580c') }};">
                                                        @if($ord->order_status === 'new') ⏳ New
                                                        @elseif($ord->order_status === 'preparing') 👨‍🍳 Preparing
                                                        @elseif($ord->order_status === 'ready') ✅ Ready
                                                        @elseif($ord->order_status === 'delivery') 🛵 Delivering
                                                        @elseif($ord->order_status === 'completed') ✓ Completed
                                                        @elseif($ord->order_status === 'cancelled') ✕ Cancelled
                                                        @elseif($ord->order_status === 'rejected') ✕ Rejected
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
                                                        <span>🍽️ {{ $itm->item_name }}</span>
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

        <div style="display: flex; justify-content: space-between; align-items: center; width: 100%; margin-bottom: 4px;">
            <h2 style="margin: 0;">Order Management</h2>
            
            <!-- 🚀 MANUAL BOOKING ACTION: Open the modal window instantly with an elegant plus icon -->
            <button type="button" onclick="openManualOrderModal()" style="background: #800000; color: #ffffff; border: none; border-radius: 8px; padding: 10px 14px; font-weight: 700; font-size: 13px; display: flex; align-items: center; gap: 6px; cursor: pointer; text-transform: uppercase;">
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
                            <strong style="font-size: 14px; color: #1e293b; display: block; margin-bottom: 2px;"> 
                                @if(str_starts_with($order->tracking_number, 'CALL-'))
                                    {{ $order->recipient_name }}
                                @else
                                    {{ $order->customer->name }} 
                                @endif
                            </strong> 
                            <span style="font-size: 13px; color: #475569; display: block; margin-bottom: 4px;"> 
                                {{ $order->items->count() }} Items • ₱{{ number_format($order->total_amount, 2) }} 
                            </span> 
                            <!-- DYNAMIC ORDER TYPE LOGISTICS LINE DISPLAY --> 
                            <div style="font-size: 12.5px; display: inline-flex; align-items: center; gap: 4px; padding: 2px 8px; border-radius: 6px; font-weight: 600; background: {{ $order->delivery_type === 'pickup' ? '#eff6ff' : '#f0fdf4' }}; color: {{ $order->delivery_type === 'pickup' ? '#1d4ed8' : '#15803d' }};"> 
                                <span>{{ $order->delivery_type === 'pickup' ? '🏪 Store Pickup' : '🛵 Home Delivery' }}</span> 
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
                                    📞 Phone Call Order<br>
                                    <span style="font-weight: 500; font-size: 11px; color: #94a3b8;">(No Receipt Image)</span>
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
                                    ⏳ No photo uploaded yet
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
                                        ⚠️ <strong>Refund Required:</strong> Send money to <strong>{{ $order->recipient_contact ?? $order->customer->phone }}</strong> via GCash, then upload proof below.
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
                                        <span>✅ Refund Processed successfully.</span>
                                        <span style="font-size: 11px; display: block; color: #047857; margin-top: 2px; font-weight: 500;">Ref Code: {{ $order->refund_reference_number }}</span>
                                        
                                        <!-- 🚀 📦 PREMIUM REFUND RECEIPT VIEWER WITH SAFETY LAG FILTERS -->
                                        @if($order->refund_receipt_image && $order->refund_receipt_image !== 'purged_to_save_space.jpg' && !str_contains($order->refund_receipt_image, '[PURGED]'))
                                            <button type="button" onclick="openReceiptModal('{{ asset('storage/' . $order->refund_receipt_image) }}')" style="margin-top: 8px; width: 100%; background: #ffffff; border: 1px solid #a7f3d0; color: #065f46; padding: 8px; border-radius: 6px; font-size: 12px; font-weight: 700; cursor: pointer; display: flex; align-items: center; justify-content: center; gap: 4px; box-sizing: border-box; transition: background 0.1s ease;" onmouseover="this.style.background='#f0fdf4'" onmouseout="this.style.background='#ffffff'">
                                                📄 View Refund Slip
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
    </style>

    <div id="menu" class="dashboard-section" style="display:none;">
        <div class="menu-wrapper">
            
            <h2 class="menu-main-title">Menu Management</h2>

            <!-- HORIZONTAL SWIPE CATEGORY NAV BAR FILTER PILLS (UPGRADED WITH SAFE SLUG TRIMMING) -->
            <div class="category-scroll-row">
                <!-- Keep the master "All Categories" button static at the front -->
                <button class="menu-filter filter-pill-btn active" onclick="filterMenu('all')">All Categories</button>
                
                <!-- Dynamically pulls every category stored in your database safely without trailing space bugs -->
                @foreach($categories as $cat)
                    <button class="menu-filter filter-pill-btn" onclick="filterMenu('{{ strtolower(trim($cat->slug)) }}')">
                        {{ $cat->name }}
                    </button>
                @endforeach
            </div>

            <!-- SEARCH UTILITY AND QUICK ADD ACTION BAR ROW -->
            <div class="menu-utility-bar">
                <input type="text" id="menuSearch" class="search-input-field" placeholder="Search menu item by name..." onkeyup="searchMenu()">
                
                <div style="display: flex; gap: 8px; align-items: center; flex-wrap: wrap;">
                    <!-- NEW ACCESSORY ACTION: Add Category Button Trigger -->
                    <button type="button" class="add-product-action-btn" onclick="openAddCategoryModal()" style="background: #ffffff; border: 1px solid #cbd5e1; color: #475569; box-shadow: none;">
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

            <!-- UNIFIED DECK MATRIX INTERACTIVE GRID ROW CARDS START -->
            <div class="menu-cards-grid-matrix">

                @foreach($menuItems as $item)
                    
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
                                    <label class="ios-switch">
                                        <input type="checkbox" onchange="this.form.submit()" {{ $item->status ? 'checked' : '' }}>
                                        <span class="ios-slider"></span>
                                    </label>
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

                            <div class="menu-serving-pax-line">Capacity: {{ $item->capacity }}</div>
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
                            <button type="button" onclick="closeEditModal({{ $item->id }})" style="position: absolute; right: 20px; top: 22px; background: #f1f5f9; border: none; border-radius: 50%; width: 28px; height: 28px; font-size: 13px; color: #475569; cursor: pointer; display: flex; align-items: center; justify-content: center; font-weight: 700; z-index: 10;">✕</button>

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
                @endforeach
            </div> <!-- Closes .menu-cards-grid-matrix -->

            <div id="addMenuModal" class="modal" style="display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.5); z-index: 999999; align-items: center; justify-content: center; padding: 16px; box-sizing: border-box;">
                <div class="modal-content" style="background: #ffffff; width: 100%; max-width: 440px; border-radius: 14px; padding: 24px; box-shadow: 0 25px 50px -12px rgba(0,0,0,0.25); text-align: left; position: relative; font-family: inherit;">
                    
                    <!-- Close Add Window Button -->
                    <button type="button" onclick="closeAddModal()" style="position: absolute; right: 20px; top: 22px; background: #f1f5f9; border: none; border-radius: 50%; width: 28px; height: 28px; font-size: 13px; color: #475569; cursor: pointer; display: flex; align-items: center; justify-content: center; font-weight: 700; z-index: 10;">✕</button>

                    <!-- Form maps exactly to your original action target attributes route lines -->
                    <form method="POST" action="/admin/menu" enctype="multipart/form-data" class="menu-form" style="margin: 0; display: flex; flex-direction: column; gap: 14px;">
                        @csrf

                        <h3 style="margin: 0 0 4px 0; font-size: 16px; color: #800000; font-weight: 800; text-transform: uppercase; letter-spacing: 0.5px;">➕ Add New Menu Item</h3>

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

    <!-- DRIVERS MANAGEMENT TERMINAL CONTAINER WORKSPACE (Batch 1: Registration Form Terminal) -->
    <div id="drivers" class="dashboard-section" style="display:none; padding: 20px; box-sizing: border-box; font-family: inherit;">
        
            <!-- UPGRADED RESPONSIVE AUTO-GRID WORKSPACE (Direct Safe Replacement) -->
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(320px, 1fr)); gap: 24px; align-items: flex-start; text-align: left; width: 100%;">
            
            <!-- COLUMN 1: VERTICAL DRIVER REGISTRATION TERMINAL FORM CARD -->
            <div class="driver-registration-card" style="background: #ffffff; border: 1px solid #e2e8f0; border-radius: 12px; padding: 20px; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.02); width: 100%; box-sizing: border-box;">
                <h3 style="margin-top: 0; margin-bottom: 16px; font-size: 16px; color: #800000; font-weight: 700; border-bottom: 2px solid #f1f5f9; padding-bottom: 8px;">
                    ➕ Register New Driver
                </h3>
                
                <form method="POST" action="/admin/drivers" style="margin: 0; display: flex; flex-direction: column; gap: 12px;">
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

                    <button type="submit" style="width: 100%; background: #800000; color: white; border: none; padding: 12px; border-radius: 8px; font-size: 14px; font-weight: 700; cursor: pointer; transition: background 0.1s ease; margin-top: 6px;">
                        Register Driver Account
                    </button>
                </form>
            </div>

            <!-- COLUMN 2: ACTIVE TEAM FLEET MONITOR GRID PANEL -->
            <div style="display: flex; flex-direction: column; gap: 14px; width: 100%; box-sizing: border-box;">
                <h3 style="margin: 0; font-size: 16px; color: #334155; font-weight: 700; padding-bottom: 8px; border-bottom: 2px solid #f1f5f9;">
                    🏍️ Your Drivers
                </h3>
                
                <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(280px, 1fr)); gap: 16px; width: 100%;">
                    @forelse($drivers as $driver)
                        <div class="driver-card" style="background: #ffffff; border: 1px solid #e2e8f0; border-radius: 14px; padding: 16px; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.01); display: flex; flex-direction: column; justify-content: space-between; position: relative;">
                            
                            <div>
                                <div style="display: flex; align-items: center; gap: 12px; margin-bottom: 12px;">
                                    <div style="width: 42px; height: 42px; border-radius: 50%; background: #f8fafc; border: 1px solid #cbd5e1; display: flex; align-items: center; justify-content: center; font-weight: 700; color: #475569; font-size: 15px;">
                                        {{ strtoupper(substr($driver->user->name ?? 'D', 0, 1)) }}
                                    </div>
                                    <div style="text-align: left; flex: 1;">
                                        <strong style="font-size: 14.5px; color: #1e293b; display: block; line-height: 1.2;">{{ $driver->user->name }}</strong>
                                        <span style="font-size: 11.5px; color: #64748b; font-family: monospace; font-weight: 600;">ID: #DR-00{{ $driver->id }}</span>
                                    </div>
                                    
                                    <!-- REAL VECTOR SVG ICON STATUS PIN INDICATOR -->
                                    <svg xmlns="http://w3.org" viewBox="0 0 24 24" style="width: 10px; height: 10px; fill: {{ $driver->status === 'available' ? '#16a34a' : ($driver->status === 'on_delivery' ? '#ea580c' : '#dc2626') }}; flex-shrink: 0;">
                                        <circle cx="12" cy="12" r="12"/>
                                    </svg>
                                </div>

                                <!-- Middle Rows: Metadata Operational Grid Rows Layout -->
                                <div style="display: flex; flex-direction: column; gap: 6px; font-size: 13px; color: #334155; border-top: 1px dashed #f1f5f9; padding-top: 10px; margin-bottom: 14px;">
                                    
                                    <!-- NEW EXPLICIT DRIVER STATUS TEXT LINE -->
                                    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2px;">
                                        <span style="color: #64748b;">Driver Status:</span>
                                        <span style="font-weight: 700; font-size: 12.5px; display: inline-flex; align-items: center; gap: 6px;
                                                    color: {{ $driver->status === 'available' ? '#16a34a' : ($driver->status === 'on_delivery' ? '#ea580c' : '#dc2626') }};">
                                            <!-- Sharp nested SVG vector accent dot -->
                                            <svg xmlns="http://w3.org" viewBox="0 0 24 24" style="width: 7px; height: 7px; fill: currentColor; flex-shrink: 0;">
                                                <circle cx="12" cy="12" r="12"/>
                                            </svg>
                                            {{ $driver->status === 'available' ? 'Available' : ($driver->status === 'on_delivery' ? 'On Delivery' : 'Absent (Off-Duty)') }}
                                        </span>
                                    </div>

                                    <div style="display: flex; justify-content: space-between;">
                                        <span style="color: #64748b;">Phone:</span>
                                        <strong>{{ $driver->phone_number ?? 'None' }}</strong>
                                    </div>
                                    <div style="display: flex; justify-content: space-between;">
                                        <span style="color: #64748b;">Plate Number:</span>
                                        <strong style="text-transform: uppercase;">{{ $driver->plate_number }}</strong>
                                    </div>
                                    <div style="display: flex; justify-content: space-between;">
                                        <span style="color: #64748b;">Deliveries Today:</span>
                                        <strong style="color: #1e293b;">{{ $driver->daily_deliveries }}</strong>
                                    </div>
                                    <div style="display: flex; justify-content: space-between;">
                                        <span style="color: #64748b;">Total Delivery:</span>
                                        <strong style="color: #800000;">{{ $driver->total_deliveries }}</strong>
                                    </div>
                                    
                                    <!-- DYNAMIC ATTENDANCE STATUS DROPDOWN CONTROLLER TOGGLER INPUT -->
                                    <div style="display: flex; justify-content: space-between; align-items: center; margin-top: 4px; border-top: 1px solid #f8fafc; padding-top: 6px;">
                                        <span style="color: #475569; font-weight: 700; font-size: 12px;">Attendance Status:</span>
                                        
                                        <!-- Appended ?tab=drivers parameter directly to form route path -->
                                        <form method="POST" action="/admin/drivers/{{ $driver->id }}/toggle-status?tab=drivers" style="margin: 0; padding: 0;">
                                            @csrf
                                            <select name="status" onchange="this.form.submit()" style="font-size: 12px; font-weight: 700; padding: 4px 8px; border-radius: 6px; border: 1px solid #cbd5e1; background: #ffffff; cursor: pointer; outline: none;
                                                        color: {{ $driver->status === 'available' ? '#16a34a' : ($driver->status === 'on_delivery' ? '#ea580c' : '#dc2626') }};">
                                                <option value="available" {{ $driver->status === 'available' ? 'selected' : '' }}>Available</option>
                                                <option value="on_delivery" {{ $driver->status === 'on_delivery' ? 'selected' : '' }} disabled>On Delivery</option>
                                                <option value="inactive" {{ $driver->status === 'inactive' ? 'selected' : '' }}>Absent (Off-Duty)</option>
                                            </select>
                                        </form>
                                    </div>
                                </div>
                            </div>

                            <!-- Footer Rows: Balanced Action Management Edit and Delete Buttons Flex Row -->
                            <div style="display: flex; gap: 8px; border-top: 1px solid #f1f5f9; padding-top: 12px; margin-top: auto;">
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
                        <div style="grid-column: 1 / -1; background: #f8fafc; border: 2px dashed #cbd5e1; padding: 30px; border-radius: 12px; color: #64748b; font-weight: 500; font-size: 13.5px; text-align: center;">
                            No drivers registered yet.
                        </div>
                    @endforelse
                </div>
            </div>

        </div>
    </div>

    <!-- SETTINGS -->

    <!-- =========================================================================
        ⚙️ PREMIUM SIDE-BY-SIDE E-COMMERCE CONFIGURATION TERMINAL (Batch 1: Framework Styles)
        ========================================================================= -->
    <style>
        /* Modern E-Commerce Core Structure Layout Grid */
        .settings-console-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 24px; width: 100%; text-align: left; align-items: start; box-sizing: border-box; }
        .settings-panel-card { background: #ffffff; border: 1px solid #e2e8f0; border-radius: 14px; padding: 24px; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.01); display: flex; flex-direction: column; gap: 16px; margin-bottom: 24px; box-sizing: border-box; width: 100%; }
        .settings-panel-card:last-child { margin-bottom: 0; }
        
        /* Modern Structured Header Typography Elements */
        .settings-main-title { margin: 0 0 4px 0; font-size: 20px; color: #800000; font-weight: 800; border-bottom: 2px solid #f1f5f9; padding-bottom: 8px; text-transform: uppercase; letter-spacing: 0.5px; text-align: left; }
        .settings-card-header-line { margin: 0; font-size: 15px; font-weight: 800; color: #1e293b; border-bottom: 1px solid #f1f5f9; padding-bottom: 10px; display: flex; align-items: center; justify-content: space-between; width: 100%; box-sizing: border-box; }
        .settings-card-subtitle { margin: -10px 0 6px 0; font-size: 12px; color: #64748b; font-weight: 500; line-height: 1.4; text-align: left; }

        /* Unified Form Controls and Form Groups Grid Elements */
        .settings-input-wrapper { display: flex; flex-direction: column; gap: 6px; width: 100%; text-align: left; box-sizing: border-box; }
        .settings-field-label { font-size: 13px; font-weight: 700; color: #475569; margin: 0; }
        .settings-clean-field { padding: 11px 14px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 14px; width: 100%; box-sizing: border-box; color: #1e293b; font-weight: 600; outline: none; background: #ffffff; transition: border-color 0.15s ease; }
        .settings-clean-field:focus { border-color: #800000; }
        .settings-clean-field[readonly] { background: #f8fafc; color: #64748b; cursor: not-allowed; }
        textarea.settings-clean-field { resize: vertical; min-height: 80px; font-family: inherit; }

        /* Premium Actions Triggers Buttons Deck */
        .settings-action-submit-btn { background: #800000; color: #ffffff; border: none; padding: 12px; border-radius: 8px; font-size: 14px; font-weight: 700; cursor: pointer; transition: opacity 0.1s ease; width: 100%; text-align: center; box-shadow: 0 4px 6px -1px rgba(128,0,0,0.15); display: block; }
        .settings-action-submit-btn:hover { opacity: 0.9; }
        .settings-mini-action-btn { background: #800000; color: #ffffff; border: none; border-radius: 6px; padding: 6px 14px; font-size: 13px; font-weight: 600; cursor: pointer; transition: opacity 0.1s ease; display: inline-flex; align-items: center; justify-content: center; }
        .settings-mini-action-btn:hover { opacity: 0.9; }

        /* Premium Structured E-Commerce Log Data Tables System */
        .settings-premium-data-table { width: 100%; border-collapse: collapse; text-align: left; margin-top: 4px; }
        .settings-premium-data-table th { font-size: 11px; font-weight: 700; text-transform: uppercase; color: #64748b; background: #f8fafc; padding: 10px 12px; border-bottom: 1px solid #e2e8f0; letter-spacing: 0.3px; }
        .settings-premium-data-table td { font-size: 13px; color: #334155; padding: 12px; border-bottom: 1px solid #f1f5f9; font-weight: 600; vertical-align: middle; }
        .settings-premium-data-table tr:last-child td { border-bottom: none; }
        
        /* Modals Backdrops Overlays Framework Keyframes */
        .settings-modal-backdrop-layer { position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(15, 23, 42, 0.4); backdrop-filter: blur(4px); display: flex; align-items: center; justify-content: center; z-index: 9999; padding: 16px; box-sizing: border-box; }
        .settings-modal-content-card { background: #ffffff; padding: 28px 24px; border-radius: 16px; width: 100%; max-width: 420px; box-shadow: 0 20px 25px -5px rgba(0,0,0,0.1); position: relative; display: flex; flex-direction: column; gap: 16px; animation: settingsModalSlideIn 0.2s ease-out; box-sizing: border-box; }
        @keyframes settingsModalSlideIn { from { transform: translateY(10px); opacity: 0; } to { transform: translateY(0); opacity: 1; } }

        /* 📱 ADVANCED INTUITIVE SCREEN ADAPTABILITY MEDIA OVERRIDES */
        @media screen and (max-width: 900px) {
            .settings-console-grid { grid-template-columns: 1fr !important; gap: 16px !important; }
            .settings-panel-card { padding: 16px !important; border-radius: 12px !important; }
        }

                /* 🚀 ENFORCED LAYOUT EXCLUSIVITY ISOLATION OVERRIDE SYSTEM RULES */
        .settings-modal-backdrop-layer.settings-override-isolated {
            position: fixed !important;
            top: 0 !important;
            left: 0 !important;
            width: 100vw !important;
            height: 100vh !important;
            display: none; /* Controlled dynamically via your custom javascript onclick triggers */
            align-items: center !important;
            justify-content: center !important;
            background: rgba(15, 23, 42, 0.4) !important;
            backdrop-filter: blur(4px) !important;
            z-index: 99999 !important;
            padding: 16px !important;
            box-sizing: border-box !important;
        }
        
    </style>

    <div id="settings" class="dashboard-section" style="display:none; width: 100%; box-sizing: border-box;">
        <h2 class="settings-main-title">Business Console & Operational Settings</h2>
        
        <div class="settings-console-grid">

            <!-- =========================================================================
                ◀️ LEFT COLUMN PANELS CONTAINER: OPERATIONS & BUSINESS PROFILES
                ========================================================================= -->
            <div class="settings-column-lane">
                
                <!-- CARD A: CORE BUSINESS PROFILE & FREE EMAIL ALERTS TRACKER -->
                <div class="settings-panel-card">
                    <h3 class="settings-card-header-line">
                        🏢 Business Information
                    </h3>
                    
                    <form method="POST" action="/admin/settings/business" style="display: flex; flex-direction: column; gap: 14px; margin: 0; width: 100%;">
                        @csrf
                        <div class="settings-input-wrapper">
                            <label class="settings-field-label">Catering Business Name</label>
                            <input type="text" name="business_name" class="settings-clean-field" placeholder="Business Name" value="{{ $setting->business_name ?? '' }}" required>
                        </div>

                        <div class="settings-input-wrapper">
                            <label class="settings-field-label">Contact Number</label>
                            <input type="text" name="contact_number" class="settings-clean-field" placeholder="Contact Number" value="{{ $setting->contact_number ?? '' }}">
                        </div>

                        <!-- 📨 FREE EMAIL NOTIFICATION ALERTS TRACKER FIELD FIELD -->
                        <div class="settings-input-wrapper">
                            <label class="settings-field-label">Order Notification Recipient Email (Personal Gmail)</label>
                            <input type="email" name="notification_email" class="settings-clean-field" placeholder="e.g., manager.ilaanju@gmail.com" value="{{ $setting->notification_email ?? '' }}">
                            <span style="font-size: 11px; color: #64748b; font-weight: 500; margin-top: -2px;">* Website will loop free order alerts and receipt logs straight to this address inbox instantly.</span>
                        </div>

                        <div class="settings-input-wrapper">
                            <label class="settings-field-label">Business Physical Address</label>
                            <textarea name="business_address" class="settings-clean-field" placeholder="Complete Street, Barangay, Town Location">{{ $setting->business_address ?? '' }}</textarea>
                        </div>

                        <!-- 📝 LIVE EDITABLE FRONTEND POLICY NOTICE EDITOR TEXTAREA -->
                        <div class="settings-input-wrapper">
                            <label class="settings-field-label">Live Checkout Policies & Terms Notice Box Text</label>
                            <textarea name="checkout_policy_notice" class="settings-clean-field" style="min-height: 110px;" placeholder="Type your custom guidelines list text here... Checkouts view updates live!">{{ $setting->checkout_policy_notice ?? '' }}</textarea>
                        </div>

                        <button type="submit" class="settings-action-submit-btn" style="margin-top: 4px;">Save Business Info & Policies</button>
                    </form>
                </div>

                <!-- CARD B: MAXIMUM DAILY CATERING CAPACITY LIMIT COMPONENT -->
                <div class="settings-panel-card">
                    <div class="settings-card-header-line">
                        <span>📊 Kitchen Capacity Cap</span>
                        <button type="button" class="settings-mini-action-btn" onclick="openCapacityModal()">Edit Limit</button>
                    </div>
                    <p class="settings-card-subtitle">Limits maximum booking intakes per day. Triggers warnings on customer checkout fields.</p>
                    
                    <div class="settings-input-wrapper">
                        <input type="number" class="settings-clean-field" value="{{ optional($setting)->max_orders_per_day ?? 5 }}" readonly>
                    </div>

                    <!-- CAPACITY MODIFICATION POP-UP MODAL OVERLAY -->
                    <div id="capacitySettingsModal" class="settings-modal-backdrop-layer" style="display: none;" onclick="closeCapacityModal()">
                        <div class="settings-modal-content-card" onclick="event.stopPropagation();">
                            <button type="button" style="position: absolute; top: 16px; right: 16px; background: none; border: none; font-size: 16px; font-weight: bold; color: #94a3b8; cursor: pointer;" onclick="closeCapacityModal()">✕</button>

                            <form method="POST" action="/admin/settings/capacity/update" style="margin: 0; display: flex; flex-direction: column; gap: 14px; width: 100%;">
                                @csrf
                                <h3 style="margin: 0; font-size: 16px; color: #800000; font-weight: 800; text-transform: uppercase;">Update Daily Capacity</h3>
                                <p style="margin: 0; font-size: 12px; color: #64748b; line-height: 1.4; font-weight: 500;">Set the ceiling where your kitchen reaches peak capacity volume allocation.</p>

                                <div class="settings-input-wrapper">
                                    <label class="settings-field-label">Max Orders Per Day Limit</label>
                                    <input type="number" name="max_orders_per_day" class="settings-clean-field" value="{{ optional($setting)->max_orders_per_day ?? 5 }}" min="1" required>
                                </div>

                                <button type="submit" class="settings-action-submit-btn" style="margin-top: 6px;">Save Capacity Settings</button>
                            </form>
                        </div>
                    </div>
                </div>

            </div> <!-- Closes Left Column Lane -->

            <!-- =========================================================================
                ▶️ RIGHT COLUMN PANELS CONTAINER: GCASH FINANCIALS, BLACKOUTS & LOGISTICS
                ========================================================================= -->
            <div class="settings-column-lane">
                
                <!-- CARD A: SECURE GCASH MANAGEMENT PROFILE HUB -->
                <div class="settings-panel-card">
                    <h3 class="settings-card-header-line">💳 GCash Mobile Payments</h3>
                    
                    <form method="POST" action="/admin/settings/gcash" enctype="multipart/form-data" style="display: flex; flex-direction: column; gap: 14px; margin: 0; width: 100%;">
                        @csrf
                        <div class="settings-input-wrapper">
                            <label class="settings-field-label">Registered Account Name</label>
                            <input type="text" name="gcash_name" class="settings-clean-field" placeholder="GCash Name" value="{{ $setting->gcash_name ?? '' }}">
                        </div>

                        <div class="settings-input-wrapper">
                            <label class="settings-field-label">Mobile Wallet Number</label>
                            <input type="text" name="gcash_number" class="settings-clean-field" placeholder="GCash Number" value="{{ $setting->gcash_number ?? '' }}">
                        </div>

                        <div class="settings-input-wrapper">
                            <label class="settings-field-label">Upload Fresh QR Code Image</label>
                            <input type="file" name="gcash_qr_image" class="settings-clean-field" style="padding: 8px 12px;">
                        </div>

                        @if(isset($setting) && $setting->gcash_qr_image)
                            <div style="width: 100%; text-align: center; border: 1px dashed #cbd5e1; border-radius: 8px; padding: 10px; background: #f8fafc;">
                                <img src="{{ asset('storage/'.$setting->gcash_qr_image) }}" style="max-width: 130px; height: auto; border-radius: 6px; box-shadow: 0 2px 4px rgba(0,0,0,0.05);">
                            </div>
                        @endif

                        <button type="submit" class="settings-action-submit-btn">Save GCash Profiles</button>
                    </form>
                </div>

                <!-- CARD B: 🛑 BRAND NEW CALENDAR BLACKOUT DATES MANAGEMENT CONSOLE -->
                <div class="settings-panel-card">
                    <div class="settings-card-header-line">
                        <span>🛑 Calendar Blackouts</span>
                        <button type="button" class="settings-mini-action-btn" onclick="document.getElementById('addBlackoutModal').style.display='flex'">+ Block Date</button>
                    </div>
                    <p class="settings-card-subtitle">Hard-locks specific holiday dates, completely preventing customer bookings with a transparency reason alert notice.</p>

                    <div class="table-responsive-wrapper" style="border: 1px solid #e2e8f0; border-radius: 8px;">
                        <table class="settings-premium-data-table">
                            <thead>
                                <tr>
                                    <th>Blocked Date</th>
                                    <th>Transparency Alert Message</th>
                                    <th style="text-align: right;">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($blackoutDates as $bd)
                                    <tr>
                                        <td style="color: #800000; font-weight: 700;">{{ \Carbon\Carbon::parse($bd->blockout_date)->format('M d, Y') }}</td>
                                        <td style="font-size: 12px; color: #475569;">{{ $bd->transparency_reason }}</td>
                                        <td style="text-align: right;">
                                            <form method="POST" action="/admin/settings/blackout/{{ $bd->id }}/delete" style="margin: 0; display: inline;">
                                                @csrf
                                                <button type="submit" style="background: none; border: none; color: #ef4444; font-weight: 700; cursor: pointer; font-size: 12.5px;">Unlock</button>
                                            </form>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="3" style="text-align: center; color: #94a3b8; padding: 16px; font-size: 12px;">No calendar blockout limitations currently enforced.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- CARD C: HIGH-END DELIVERY AREAS E-COMMERCE TABLE MATRIX -->
                <div class="settings-panel-card">
                    <div class="settings-card-header-line">
                        <span>🗺️ Delivery Areas & Logistics</span>
                        <button type="button" class="settings-mini-action-btn" onclick="openAddAreaModal()">+ Add Area</button>
                    </div>
                    <p class="settings-card-subtitle">Manages the list of specific locations you cater to, along with their fixed delivery courier fees.</p>

                    <div class="table-responsive-wrapper" style="border: 1px solid #e2e8f0; border-radius: 8px;">
                        <table class="settings-premium-data-table">
                            <thead>
                                <tr>
                                    <th>Barangay / Zone Name</th>
                                    <th>Courier Fee</th>
                                    <th style="text-align: right;">Actions Matrix</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($deliveryAreas as $area)
                                    <tr>
                                        <td style="font-weight: 700; color: #1e293b;">{{ $area->area_name }}</td>
                                        <td style="font-weight: 700; color: #16a34a;">
                                            @if($area->delivery_fee == 0)
                                                No Fee (Free)
                                            @else
                                                ₱{{ number_format($area->delivery_fee, 2) }}
                                            @endif
                                        </td>
                                        <td style="text-align: right; display: flex; justify-content: flex-end; gap: 12px; align-items: center;">
                                            <button type="button" style="background: none; border: none; color: #2563eb; font-weight: 700; cursor: pointer; font-size: 12.5px; padding: 0;" onclick="openAreaModal({{ $area->id }})">Edit</button>
                                            
                                            <form method="POST" action="/admin/delivery-areas/{{ $area->id }}/delete" style="margin: 0; display: inline;">
                                                @csrf
                                                <button type="submit" style="background: none; border: none; color: #ef4444; font-weight: 700; cursor: pointer; font-size: 12.5px; padding: 0;">Delete</button>
                                            </form>
                                        </td>
                                    </tr>

                                    <!-- =========================================================================
                                        🔄 UPGRADED INTEGRATED EDIT DELIVERY AREA POPUP MODAL
                                        ========================================================================= -->
                                    <div id="areaModal{{ $area->id }}" class="settings-modal-backdrop-layer" style="display: none;" onclick="closeAreaModal({{ $area->id }})">
                                        <div class="settings-modal-content-card" onclick="event.stopPropagation();">
                                            <button type="button" style="position: absolute; top: 16px; right: 16px; background: none; border: none; font-size: 16px; font-weight: bold; color: #94a3b8; cursor: pointer;" onclick="closeAreaModal({{ $area->id }})">✕</button>

                                            <form method="POST" action="/admin/delivery-areas/{{ $area->id }}/update" style="margin: 0; display: flex; flex-direction: column; gap: 14px; width: 100%;">
                                                @csrf
                                                <h3 style="margin: 0; font-size: 16px; color: #800000; font-weight: 800; text-transform: uppercase;">Edit Delivery Area</h3>
                                                
                                                <div class="settings-input-wrapper">
                                                    <label class="settings-field-label">Area / Barangay Name</label>
                                                    <input type="text" name="area_name" class="settings-clean-field" value="{{ $area->area_name }}" required>
                                                </div>

                                                <div class="settings-input-wrapper">
                                                    <label class="settings-field-label">Delivery Courier Fee (₱)</label>
                                                    <input type="number" step="0.01" name="delivery_fee" class="settings-clean-field" value="{{ $area->delivery_fee }}" required>
                                                </div>

                                                <button type="submit" class="settings-action-submit-btn" style="margin-top: 6px;">Update Area Parameters</button>
                                            </form>
                                        </div>
                                    </div>
                                @empty
                                    <tr>
                                        <td colspan="3" style="text-align: center; color: #94a3b8; padding: 16px; font-size: 12px;">No specific delivery service locations added yet.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

            </div> <!-- Closes Right Column Lane Container -->
        </div> <!-- Closes .settings-console-grid -->
    </div> <!-- Closes #settings Master Section block -->

    <!-- =========================================================================
        ➕ POPUP MODAL CONTROL SYSTEM A: ADD NEW BLACKOUT DATE TRIGGER (ISOLATED)
        ========================================================================= -->
    <div id="addBlackoutModal" class="settings-modal-backdrop-layer settings-override-isolated" style="display: none;" onclick="document.getElementById('addBlackoutModal').style.display='none'">
        <div class="settings-modal-content-card" onclick="event.stopPropagation();">
            <button type="button" style="position: absolute; top: 16px; right: 16px; background: none; border: none; font-size: 16px; font-weight: bold; color: #94a3b8; cursor: pointer; line-height: 1;" onclick="document.getElementById('addBlackoutModal').style.display='none'">✕</button>

            <form method="POST" action="/admin/settings/blackout" style="margin: 0; display: flex; flex-direction: column; gap: 14px; width: 100%;">
                @csrf
                <h3 style="margin: 0; font-size: 16px; color: #800000; font-weight: 800; text-transform: uppercase;">Block Calendar Date</h3>
                <p style="margin: 0; font-size: 12px; color: #64748b; line-height: 1.4; font-weight: 500;">Hard-locks the calendar date completely on checkout screens to protect your kitchen schedule.</p>

                <div class="settings-input-wrapper">
                    <label class="settings-field-label">Select Closed Calendar Date</label>
                    <input type="date" name="blockout_date" class="settings-clean-field" required>
                </div>

                <div class="settings-input-wrapper">
                    <label class="settings-field-label">Transparency Reason Alert Message</label>
                    <input type="text" name="transparency_reason" class="settings-clean-field" placeholder="e.g., 🎉 Closed for Christmas Day" required>
                </div>

                <button type="submit" class="settings-action-submit-btn" style="margin-top: 6px;">Enforce Calendar Lockout</button>
            </form>
        </div>
    </div>

    <!-- =========================================================================
        ➕ POPUP MODAL CONTROL SYSTEM B: ADD NEW DELIVERY AREA TRIGGER (ISOLATED)
        ========================================================================= -->
    <div id="addAreaModal" class="settings-modal-backdrop-layer settings-override-isolated" style="display: none;" onclick="closeAddAreaModal()">
        <div class="settings-modal-content-card" onclick="event.stopPropagation();">
            <button type="button" style="position: absolute; top: 16px; right: 16px; background: none; border: none; font-size: 16px; font-weight: bold; color: #94a3b8; cursor: pointer; line-height: 1;" onclick="closeAddAreaModal()">✕</button>

            <form method="POST" action="/admin/delivery-areas" style="margin: 0; display: flex; flex-direction: column; gap: 14px; width: 100%;">
                @csrf
                <h3 style="margin: 0; font-size: 16px; color: #800000; font-weight: 800; text-transform: uppercase;">Add New Delivery Area</h3>

                <div class="settings-input-wrapper">
                    <label class="settings-field-label">Area / Barangay Name</label>
                    <input type="text" name="area_name" class="settings-clean-field" placeholder="e.g., Barangay Zone V" required>
                </div>

                <div class="settings-input-wrapper">
                    <label class="settings-field-label">Delivery Courier Fee (₱)</label>
                    <input type="number" step="0.01" name="delivery_fee" class="settings-clean-field" placeholder="0.00" required>
                </div>

                <button type="submit" class="settings-action-submit-btn" style="margin-top: 6px;">Save New Delivery Area</button>
            </form>
        </div>
    </div>  

    <!-- ANALYTICS -->
    <!-- =========================================================================
    📈 NATIVE PURE CSS REAL-TIME BUSINESS REPORTING MATRIX (Batch 1A: Styles)
    ========================================================================= -->
    <style>
        /* Global Analytics Panel Typography & Structural Framework Grid Matrix */
        .analytics-main-layout { display: flex; flex-direction: column; gap: 20px; width: 100%; text-align: left; box-sizing: border-box; }
        .analytics-heading-title { margin: 0; font-size: 20px; color: #800000; font-weight: 800; border-bottom: 2px solid #f1f5f9; padding-bottom: 8px; text-transform: uppercase; letter-spacing: 0.5px; }
        
        /* Premium Interactive Year/Month Selection Filter Control Deck Bar */
        .analytics-control-bar { display: flex; justify-content: space-between; align-items: center; background: #ffffff; border: 1px solid #e2e8f0; padding: 14px; border-radius: 12px; gap: 12px; flex-wrap: wrap; width: 100%; box-sizing: border-box; }
        .filter-form-group { display: flex; align-items: center; gap: 8px; flex-wrap: wrap; }
        .analytics-dropdown-select { padding: 8px 12px; border: 1px solid #cbd5e1; border-radius: 6px; font-size: 13px; font-weight: 700; color: #1e293b; background: #ffffff; cursor: pointer; outline: none; }
        .analytics-dropdown-select:focus { border-color: #800000; }
        .analytics-filter-submit-btn { background: #800000; color: #ffffff; border: none; padding: 8px 16px; border-radius: 6px; font-size: 13px; font-weight: 700; cursor: pointer; transition: opacity 0.1s ease; }
        .analytics-filter-submit-btn:hover { opacity: 0.9; }
        .analytics-export-excel-btn { background: #ffffff; border: 1px solid #16a34a; color: #16a34a; padding: 8px 16px; border-radius: 6px; font-size: 13px; font-weight: 700; cursor: pointer; display: inline-flex; align-items: center; gap: 6px; text-decoration: none; transition: background 0.1s ease; }
        .analytics-export-excel-btn:hover { background: #f0fdf4; }

        /* High-Density Top Horizontal Summary Counters Deck Row */
        .metrics-counters-deck { display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 16px; width: 100%; }
        .premium-metric-card-shell { background: #ffffff; border: 1px solid #e2e8f0; border-radius: 12px; padding: 20px; display: flex; align-items: center; gap: 16px; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.01); transition: transform 0.1s ease; position: relative; box-sizing: border-box; width: 100%; }
        .premium-metric-card-shell:hover { transform: translateY(-1px); }
        
        .metric-vector-avatar-icon { width: 46px; height: 46px; border-radius: 10px; display: flex; align-items: center; justify-content: center; flex-shrink: 0; }
        .metric-value-data-block { display: flex; flex-direction: column; gap: 2px; text-align: left; }
        .metric-label-caption { font-size: 11px; font-weight: 700; text-transform: uppercase; color: #64748b; letter-spacing: 0.5px; }
        .metric-giant-number { font-size: 18px; font-weight: 800; color: #1e293b; line-height: 1.1; }

        /* Split Layout Rows Framework */
        .analytics-split-charts-container { display: grid; grid-template-columns: 2fr 1fr; gap: 20px; width: 100%; }
        .premium-data-panel-card { background: #ffffff; border: 1px solid #e2e8f0; border-radius: 14px; padding: 20px; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.01); box-sizing: border-box; width: 100%; display: flex; flex-direction: column; }
        .panel-inner-title-header { margin: 0 0 16px 0; font-size: 14px; font-weight: 800; color: #475569; text-transform: uppercase; letter-spacing: 0.3px; display: flex; align-items: center; gap: 6px; border-bottom: 1px solid #f1f5f9; padding-bottom: 10px; }
        
        /* 📊 CSS VERTICAL REVENUE BARS GRAPH CORE SYSTEM */
        .css-vertical-bars-graph-frame { display: flex; align-items: flex-end; justify-content: space-between; height: 220px; width: 100%; padding-top: 20px; border-bottom: 2px solid #cbd5e1; box-sizing: border-box; position: relative; }
        .css-single-column-bar-pill { flex: 1; margin: 0 10px; display: flex; flex-direction: column; align-items: center; justify-content: flex-end; height: 100%; position: relative; }
        .css-growing-color-core { width: 100%; max-width: 32px; background: linear-gradient(180deg, #a51d24, #800000); border-radius: 6px 6px 0 0; position: relative; min-height: 4px; transition: height 0.5s ease; box-shadow: 0 4px 6px -1px rgba(128,0,0,0.15); }
        .bar-popup-floating-value { position: absolute; top: -22px; font-size: 11px; font-weight: 800; color: #1e293b; white-space: nowrap; }
        .bar-bottom-axis-caption { position: absolute; bottom: -24px; font-size: 11px; font-weight: 700; color: #64748b; white-space: nowrap; }

        /* 🍩 CSS HORIZONTAL PROGRESS METERS SYSTEM */
        .css-horizontal-progress-wrapper { display: flex; flex-direction: column; gap: 14px; width: 100%; padding-top: 4px; }
        .progress-meter-row-item { display: flex; flex-direction: column; gap: 6px; text-align: left; }
        .progress-meta-label-line { display: flex; justify-content: space-between; align-items: center; font-size: 12.5px; font-weight: 700; color: #334155; }
        .progress-outer-track-bar { width: 100%; height: 10px; background: #e2e8f0; border-radius: 20px; overflow: hidden; position: relative; }
        .progress-inner-fill-core { height: 100%; border-radius: 20px; transition: width 0.5s ease; }

        /* Tables & Responsive Scrolling Boxes */
        .table-responsive-wrapper { width: 100%; overflow-x: auto; -webkit-overflow-scrolling: touch; }
        .analytics-premium-table-deck { width: 100%; border-collapse: collapse; margin-top: 4px; text-align: left; }
        .analytics-premium-table-deck th { font-size: 11px; font-weight: 700; text-transform: uppercase; color: #64748b; background: #f8fafc; padding: 10px 12px; border-bottom: 1px solid #e2e8f0; letter-spacing: 0.3px; }
        .analytics-premium-table-deck td { font-size: 13px; color: #334155; padding: 12px; border-bottom: 1px solid #f1f5f9; font-weight: 600; }
        .analytics-premium-table-deck tr:last-child td { border-bottom: none; }

        /* 📱 ADVANCED MOBILE RESPONSIVENESS AND DISPLAY STACKING RULES */
        @media screen and (max-width: 768px) {
            .analytics-control-bar { flex-direction: column !important; align-items: stretch !important; gap: 10px !important; }
            .filter-form-group { width: 100% !important; justify-content: space-between !important; }
            .analytics-dropdown-select { flex: 1 !important; }
            .analytics-export-excel-btn { justify-content: center !important; width: 100% !important; }
            .metrics-counters-deck { grid-template-columns: repeat(2, 1fr) !important; gap: 10px !important; }
            .premium-metric-card-shell { padding: 12px 10px !important; gap: 8px !important; border-radius: 10px !important; }
            .metric-giant-number { font-size: 13.5px !important; }
            .analytics-split-charts-container { grid-template-columns: 1fr !important; gap: 16px !important; }
            .css-single-column-bar-pill { margin: 0 4px !important; }
            .css-growing-color-core { max-width: 20px !important; }
            .bar-popup-floating-value { font-size: 9.5px !important; top: -20px !important; }
            .bar-bottom-axis-caption { font-size: 9.5px !important; bottom: -22px !important; }
        }
    </style>

    <div id="analytics" class="dashboard-section" style="display:none;">
        <div class="analytics-main-layout">
            
            <h2 class="analytics-heading-title">Business Analytics & Revenue Dashboard</h2>

            <!-- TOP RUNTIME INTERACTIVE DATE FILTER DECK BAR (Batch 1B: Filter Actions) -->
            <div class="analytics-control-bar">
                <form method="GET" action="{{ url()->current() }}" class="filter-form-group">
                    <!-- Ensure active master single-page tab stays locked in parameters -->
                    <input type="hidden" name="tab" value="analytics">

                    <select name="filter_month" class="analytics-dropdown-select">
                        <option value="all" {{ $filterMonth == 'all' ? 'selected' : '' }}>All Months</option>
                        @for($m = 1; $m <= 12; $m++)
                            <option value="{{ $m }}" {{ $filterMonth == $m ? 'selected' : '' }}>
                                {{ date('F', mktime(0, 0, 0, $m, 1)) }}
                            </option>
                        @endfor
                    </select>

                    <select name="filter_year" class="analytics-dropdown-select">
                        @for($y = date('Y'); $y >= date('Y') - 3; $y--)
                            <option value="{{ $y }}" {{ $filterYear == $y ? 'selected' : '' }}>{{ $y }}</option>
                        @endfor
                    </select>

                    <button type="submit" class="analytics-filter-submit-btn">Apply Filter</button>
                </form>

                <!-- EXCEL SPREADSHEET BOOKKEEPING DOCUMENT DOWNLOAD BUTTON -->
                <a href="?tab=analytics&filter_month={{ $filterMonth }}&filter_year={{ $filterYear }}&download_csv=true" class="analytics-export-excel-btn">
                    <svg xmlns="http://w3.org" viewBox="0 0 512 512" style="width: 14px; height: 14px; fill: #16a34a;"><path d="M288 32c0-17.7-14.3-32-32-32s-32 14.3-32 32V274.7l-73.4-73.4c-12.5-12.5-32.8-12.5-45.3 0s-12.5 32.8 0 45.3l128 128c12.5 12.5 32.8 12.5 45.3 0l128-128c12.5-12.5 12.5-32.8 0-45.3s-32.8-12.5-45.3 0L288 274.7V32zM64 352c-17.7 0-32 14.3-32 32v64c0 35.3 28.7 64 64 64H448c35.3 0 64-28.7 64-64V384c0-17.7-14.3-32-32-32s-32 14.3-32 32v64c0 17.7-14.3 32-32 32H96c-17.7 0-32-14.3-32-32V384c0-17.7-14.3-32-32-32z"/></svg>
                    Export Spreadsheet Report
                </a>
            </div>

            <!-- TOP HORIZONTAL COMPACT SUMMARY METRICS COUNTERS DECK ROW (Batch 2: Cards Grid) -->
            <div class="metrics-counters-deck" style="margin-top: 20px;">
                
                <!-- CARD A: GROSS FOOD SALES (Subtracted Delivery Fees - Upgraded with Toggle Action Hook) -->
                <div class="premium-metric-card-shell" id="btnGrossSalesCard" style="cursor: pointer; transition: transform 0.2s, box-shadow 0.2s; box-sizing: border-box;" onmouseover="this.style.transform='scale(1.015)'; this.style.boxShadow='0 4px 12px rgba(128,0,0,0.1)';" onmouseout="this.style.transform='scale(1)'; this.style.boxShadow='none';">
                    <div class="metric-vector-avatar-icon" style="background: #f0fdf4; border: 1px solid #bbf7d0;">
                        <svg xmlns="http://w3.org" viewBox="0 0 512 512" style="width: 18px; height: 18px; fill: #16a34a;"><path d="M512 80c0 17.7-14.3 32-32 32H32c-17.7 0-32-14.3-32-32s14.3-32 32-32H480c17.7 0 32 14.3 32 32zM0 176c0-17.7 14.3-32 32-32H480c17.7 0 32 14.3 32 32v48c0 17.7-14.3 32-32 32H32c-17.7 0-32-14.3-32-32V176zm0 144c0-17.7 14.3-32 32-32H480c17.7 0 32 14.3 32 32v48c0 17.7-14.3 32-32 32H32c-17.7 0-32-14.3-32-32V320zm0 144c0-17.7 14.3-32 32-32H480c17.7 0 32 14.3 32 32c0 17.7-14.3 32-32 32H32c-17.7 0-32-14.3-32-32V464z"/></svg>
                    </div>
                    <div class="metric-value-data-block">
                        <span class="metric-label-caption">Gross Sales (Food)</span>
                        <strong class="metric-giant-number">₱{{ number_format($analyticsGrossSales, 2) }}</strong>
                    </div>
                </div>

                <!-- CARD B: COMPLETED ORDERS VOLUME TALLY -->
                <div class="premium-metric-card-shell">
                    <div class="metric-vector-avatar-icon" style="background: #eff6ff; border: 1px solid #bfdbfe;">
                        <svg xmlns="http://w3.org" viewBox="0 0 512 512" style="width: 18px; height: 18px; fill: #2563eb;"><path d="M256 512A256 256 0 1 0 256 0a256 256 0 1 0 0 512zM369 209L241 337c-9.4 9.4-24.6 9.4-33.9 0l-64-64c-9.4-9.4-9.4-24.6 0-33.9s24.6-9.4 33.9 0l47 47L335 175c9.4-9.4 24.6-9.4 33.9 0s9.4 24.6 0 33.9z"/></svg>
                    </div>
                    <div class="metric-value-data-block">
                        <span class="metric-label-caption">Total Completed</span>
                        <strong class="metric-giant-number">{{ $analyticsTicketCount }} Orders</strong>
                    </div>
                </div>

                <!-- CARD C: 🗺️ TOP DELIVERY AREA LOCATION HOTSPOT (Brand New Setup) -->
                <div class="premium-metric-card-shell">
                    <div class="metric-vector-avatar-icon" style="background: #fff7ed; border: 1px solid #ffedd5;">
                        <svg xmlns="http://w3.org" viewBox="0 0 384 512" style="width: 16px; height: 16px; fill: #ea580c;"><path d="M172.26 501.67C26.97 291.03 0 269.41 0 192 0 85.96 85.96 0 192 0s192 85.96 192 192c0 77.41-26.97 99.03-172.26 310.42-13.31 19.3-42.17 19.3-55.48 0zM192 272c44.18 0 80-35.82 80-80s-35.82-80-80-80-80 35.82-80 80 35.82 80 80 80z"/></svg>
                    </div>
                    <div class="metric-value-data-block">
                        <span class="metric-label-caption">Top Delivery Area</span>
                        <strong class="metric-giant-number" style="font-size: 14.5px;">
                            {{ $analyticsTopAreaLabel }} 
                            @if($analyticsTopAreaRuns > 0)
                                <span style="color: #64748b; font-weight: 600; font-size: 11.5px;">({{ $analyticsTopAreaRuns }})</span>
                            @endif
                        </strong>
                    </div>
                </div>

                <!-- CARD D: 👥 NEW CUSTOMERS ACCOUNT TALLY GAINED GROWTH -->
                <div class="premium-metric-card-shell">
                    <div class="metric-vector-avatar-icon" style="background: #faf5ff; border: 1px solid #f3e8ff;">
                        <svg xmlns="http://w3.org" viewBox="0 0 640 512" style="width: 18px; height: 18px; fill: #9333ea;"><path d="M144 160c-44.2 0-80-35.8-80-80s35.8-80 80-80s80 35.8 80 80s-35.8 80-80 80zm368 144c-35.3 0-64-28.7-64-64s28.7-64 64-64s64 28.7 64 64s-28.7 64-64 64zm-368 48c-61.9 0-112-50.1-112-112s50.1-112 112-112s112 50.1 112 112s-50.1 112-112 112zm224-48c0-44.2 35.8-80 80-80s80 35.8 80 80s-35.8 80-80 80s-80-35.8-80-80zm144 48c-44.2 0-80-35.8-80-80s35.8-80 80-80s80 35.8 80 80s-35.8 80-80 80z"/></svg>
                    </div>
                    <div class="metric-value-data-block">
                        <span class="metric-label-caption">New Customers</span>
                        <strong class="metric-giant-number">+{{ $analyticsNewCustomersCount }}</strong>
                    </div>
                </div>

            </div> <!-- Closes .metrics-counters-deck -->

            <!-- 📊 REVENUE SALES BREAKDOWN DATA TAB LEDGER PANEL -->
            <div id="revenueBreakdownSection" style="display: none; background: #ffffff; border: 1px solid #e2e8f0; border-radius: 12px; padding: 20px; box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05); margin-top: 24px; box-sizing: border-box; width: 100%; text-align: left;">
                <div style="display: flex; justify-content: space-between; align-items: center; border-bottom: 2px solid #f1f5f9; padding-bottom: 10px; margin-bottom: 14px;">
                    <h3 style="color: #800000; margin: 0; font-size: 15px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.5px; display: flex; align-items: center; gap: 8px;">
                        <svg style="width: 16px; height: 16px; fill: #800000;" viewBox="0 0 576 512"><path d="M64 64C28.7 64 0 92.7 0 128V384c0 35.3 28.7 64 64 64H512c35.3 0 64-28.7 64-64V128c0-35.3-28.7-64-64-64H64zm64 320H64V324H128v60zm0-96H64V228H128v60zm0-96H64V132H128v60zm288 192H192V324H416v60zm0-96H192V228H416v60zm0-96H192V132H416v60z"/></svg>
                        List of Monthly Sales
                    </h3>
                    <span style="font-size: 11.5px; color: #64748b; font-weight: 600; background: #f1f5f9; padding: 4px 10px; border-radius: 20px;">Live Sales Stream</span>
                </div>

                <!-- Responsive Scroll Table Layer Wrapper -->
                <div style="width: 100%; overflow-x: auto; -webkit-overflow-scrolling: touch;">
                    <table style="width: 100%; border-collapse: collapse; font-size: 12.5px; text-align: left; min-width: 800px;">
                        <thead>
                            <tr style="background: #f8fafc; color: #475569; font-weight: bold; border-bottom: 2px solid #cbd5e1;">
                                <th style="padding: 10px;">Tracking ID</th>
                                <th style="padding: 10px;">Customer Name</th>
                                <th style="padding: 10px;">Ordered Menu Dishes</th>
                                <th style="padding: 10px; text-align: center;">Style</th>
                                <th style="padding: 10px; text-align: right;">Food Sales</th>
                                <th style="padding: 10px; text-align: right;">Rider Fee</th>
                                <th style="padding: 10px; text-align: right;">Grand Total</th>
                            </tr>
                        </thead>
                        <tbody>
                            @php $ledgerTotalCount = 0; @endphp
                            @forelse($orders ?? [] as $salesOrder)
                                @if($salesOrder->payment_status === 'verified' || $salesOrder->order_status === 'completed')
                                    @php $ledgerTotalCount++; @endphp
                                    <tr style="border-bottom: 1px solid #f1f5f9; transition: background 0.2s;" onmouseover="this.style.backgroundColor='#f8fafc'" onmouseout="this.style.backgroundColor='transparent'">
                                        <td style="padding: 10px; font-family: monospace; font-weight: bold; color: #800000;">#{{ $salesOrder->tracking_number }}</td>
                                        <td style="padding: 10px; color: #1e293b; font-weight: 600;">
                                            {{ str_starts_with($salesOrder->tracking_number, 'CALL-') ? $salesOrder->recipient_name : ($salesOrder->customer->name ?? $salesOrder->recipient_name) }}
                                        </td>
                                        <td style="padding: 10px; color: #475569; max-width: 250px; line-height: 1.4;">
                                            @foreach($salesOrder->items as $salesItem)
                                                <div style="margin-bottom: 2px;">• {{ $salesItem->item_name }} <span style="font-weight: bold; color: #1e293b;">(x{{ $salesItem->quantity }})</span></div>
                                            @endforeach
                                        </td>
                                        <td style="padding: 10px; text-align: center;">
                                            <span style="font-size: 11px; padding: 2px 6px; border-radius: 4px; font-weight: bold; background: {{ $salesOrder->delivery_type === 'pickup' ? '#eff6ff' : '#f0fdf4' }}; color: {{ $salesOrder->delivery_type === 'pickup' ? '#1d4ed8' : '#15803d' }};">
                                                {{ $salesOrder->delivery_type === 'pickup' ? 'Pickup' : 'Delivery' }}
                                            </span>
                                        </td>

                                        <!-- 💰 ACCOUNTING SPLIT COLUMNS (FOOD SALES VS RIDER DELIVERIES) -->
                                        <td style="padding: 10px; text-align: right; font-weight: 600; color: #0f172a;">₱{{ number_format($salesOrder->total_amount - ($salesOrder->delivery_fee ?? 0), 2) }}</td>
                                        <td style="padding: 10px; text-align: right; color: #64748b;">₱{{ number_format($salesOrder->delivery_fee ?? 0, 2) }}</td>
                                        <td style="padding: 10px; text-align: right; font-weight: 700; color: #800000;">₱{{ number_format($salesOrder->total_amount, 2) }}</td>
                                    </tr>
                                @endif
                            @empty
                            @endforelse
                            
                            @if($ledgerTotalCount === 0)
                                <tr>
                                    <td colspan="7" style="padding: 25px; color: #94a3b8; text-align: center; font-style: italic;">No completed revenue entries found for this month filter parameter.</td>
                                </tr>
                            @endif
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- SPLIT GRID MIDDLE ROW: MONTHLY TRENDS VS FULFILLMENT PROPORTIONS (Batch 3: Charts & Closings) -->
            <div class="analytics-split-charts-container" style="margin-top: 24px;">
                
                <!-- 📊 PURE CSS VERTICAL REVENUE BARS GRAPH MONITOR -->
                <div class="premium-data-panel-card">
                    <h4 class="panel-inner-title-header">📈 6-Month Sales Trend (Food Sales Only)</h4>
                    
                    @php
                        // Dynamically calculate the highest value in your monthly array to scale the bars perfectly
                        $maxMonthValue = max($sixMonthsRevenueData) > 0 ? max($sixMonthsRevenueData) : 1;
                    @endphp
                    
                    <div class="css-vertical-bars-graph-frame" style="margin-bottom: 24px;">
                        @foreach($sixMonthsRevenueData as $index => $amt)
                            @php
                                // Convert amount into a precise mathematical percentage height
                                $heightPercentage = ($amt / $maxMonthValue) * 100;
                            @endphp
                            <div class="css-single-column-bar-pill">
                                <span class="bar-popup-floating-value">₱{{ number_format($amt, 0) }}</span>
                                <div class="css-growing-color-core" style="height: {{ max($heightPercentage, 5) }}%;"></div>
                                <span class="bar-bottom-axis-caption">{{ $sixMonthsLabels[$index] }}</span>
                            </div>
                        @endforeach
                    </div>
                </div>

                <!-- 🍩 PURE CSS HORIZONTAL PROGRESS METERS FOR FULFILLMENT STYLE RATIOS -->
                <div class="premium-data-panel-card">
                    <h4 class="panel-inner-title-header">🛵 Fulfillment Style</h4>
                    
                    @php
                        $totalFulfillment = ($analyticsDeliveryCount + $analyticsPickupCount) > 0 ? ($analyticsDeliveryCount + $analyticsPickupCount) : 1;
                        $deliveryPct = ($analyticsDeliveryCount / $totalFulfillment) * 100;
                        $pickupPct = ($analyticsPickupCount / $totalFulfillment) * 100;
                    @endphp

                    <div class="css-horizontal-progress-wrapper">
                        <div class="progress-meter-row-item">
                            <div class="progress-meta-label-line">
                                <span>Home Delivery</span>
                                <span style="color: #2563eb;">{{ round($deliveryPct) }}% ({{ $analyticsDeliveryCount }})</span>
                            </div>
                            <div class="progress-outer-track-bar">
                                <div class="progress-inner-fill-core" style="width: {{ $deliveryPct }}%; background: #2563eb;"></div>
                            </div>
                        </div>

                        <div class="progress-meter-row-item">
                            <div class="progress-meta-label-line">
                                <span>Store Pickup</span>
                                <span style="color: #16a34a;">{{ round($pickupPct) }}% ({{ $analyticsPickupCount }})</span>
                            </div>
                            <div class="progress-outer-track-bar">
                                <div class="progress-inner-fill-core" style="width: {{ $pickupPct }}%; background: #16a34a;"></div>
                            </div>
                        </div>
                    </div>
                </div>

            </div> <!-- Closes split grid middle row container -->

            <!-- SPLIT GRID BOTTOM ROW: LEADERBOARD & BOOKING TYPES METER -->
            <div class="analytics-split-charts-container" style="margin-top: 24px;">
                
                <!-- TOP 5 COOKED DISHES LEADERBOARD TABLE -->
                <div class="premium-data-panel-card">
                    <h4 class="panel-inner-title-header">👑 Top Best-Selling Menu Items</h4>
                    <div class="table-responsive-wrapper">
                        <table class="analytics-premium-table-deck">
                            <thead>
                                <tr>
                                    <th>Rank</th>
                                    <th>Menu Item Dish Name</th>
                                    <th style="text-align: right;">Total Trays Cooked</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($topSellingItems as $index => $item)
                                    <tr>
                                        <td style="color: #800000; font-weight: 800; width: 60px;">#{{ $index + 1 }}</td>
                                        <td>{{ $item->item_name }}</td>
                                        <td style="text-align: right; color: #16a34a; font-weight: 700;">{{ $item->total_qty }}x</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="3" style="text-align: center; color: #94a3b8; padding: 20px;">No finalized logs.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- PURE CSS HORIZONTAL PROGRESS METERS FOR BOOKING TYPES RATIOS -->
                <div class="premium-data-panel-card">
                    <h4 class="panel-inner-title-header">📅 Booking Types</h4>
                    
                    @php
                        $totalBookings = ($analyticsReserveCount + $analyticsRegularCount) > 0 ? ($analyticsReserveCount + $analyticsRegularCount) : 1;
                        $reservePct = ($analyticsReserveCount / $totalBookings) * 100;
                        $regularPct = ($analyticsRegularCount / $totalBookings) * 100;
                    @endphp

                    <div class="css-horizontal-progress-wrapper">
                        <div class="progress-meter-row-item">
                            <div class="progress-meta-label-line">
                                <span>Advanced Reservation</span>
                                <span style="color: #9333ea;">{{ round($reservePct) }}% ({{ $analyticsReserveCount }})</span>
                            </div>
                            <div class="progress-outer-track-bar">
                                <div class="progress-inner-fill-core" style="width: {{ $reservePct }}%; background: #9333ea;"></div>
                            </div>
                        </div>

                        <div class="progress-meter-row-item">
                            <div class="progress-meta-label-line">
                                <span>Instant Order</span>
                                <span style="color: #ea580c;">{{ round($regularPct) }}% ({{ $analyticsRegularCount }})</span>
                            </div>
                            <div class="progress-outer-track-bar">
                                <div class="progress-inner-fill-core" style="width: {{ $regularPct }}%; background: #ea580c;"></div>
                            </div>
                        </div>
                    </div>
                </div>

            </div> <!-- Closes split grid bottom row container -->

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

        if (grossSalesCardButton && revenueTableSection) {
            grossSalesCardButton.addEventListener('click', function() {
                // Check if the table section is currently closed
                if (revenueTableSection.style.display === 'none' || revenueTableSection.style.display === '') {
                    // Reveal the table ledger panel smoothly
                    revenueTableSection.style.display = 'block';
                    
                    // Automatically scroll down to focus on the raw sales list
                    revenueTableSection.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
                } else {
                    // Collapse the table section shut
                    revenueTableSection.style.display = 'none';
                }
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

    function filterMenu(category)
    {
        document
            .querySelectorAll('.menu-filter')
            .forEach(btn=>{
                btn.classList.remove('active');
            });

        event.target.classList.add('active');

        // FIXED: Grabs your new card layout class elements safely
        const cards =
            document.querySelectorAll('.premium-menu-card');

        cards.forEach(card=>{

            if(category==='all')
            {
                // FIXED: Renders the card as a grid-ready flex layout row
                card.style.display='flex';
                return;
            }

            // FIXED: Matches the exact category token slug string
            card.style.display =
                card.dataset.category===category
                ? 'flex'
                : 'none';
        });
    }

    function searchMenu()
    {   
        let input =
            document
            .getElementById('menuSearch')
            .value
            .toLowerCase();

        // FIXED: Grabs your new card layout class elements safely
        document
            .querySelectorAll('.premium-menu-card')
            .forEach(card=>{

                let title =
                    card
                    .querySelector('h3')
                    .innerText
                    .toLowerCase();

                // FIXED: Renders the matching cards using our grid-ready flex styling rules
                card.style.display =
                    title.includes(input)
                    ? 'flex'
                    : 'none';

            });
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