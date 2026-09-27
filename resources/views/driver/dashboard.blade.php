<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>Ila Anju Foods — Driver Panel</title>
    <style>
        /* Mobile-First App Environment Layout Configuration */
        body { font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Helvetica, Arial, sans-serif; background: #f8fafc; color: #1e293b; margin: 0; padding: 0; box-sizing: border-box; -webkit-tap-highlight-color: transparent; }
        .app-header { background: #800000; color: #ffffff; padding: 16px; position: sticky; top: 0; z-index: 100; box-shadow: 0 2px 4px rgba(255, 255, 255, 0.1); display: flex; justify-content: space-between; align-items: center; }
        .app-header h1 { margin: 0; font-size: 16px; font-weight: 800; letter-spacing: 0.5px; }
        .container { padding: 14px; max-width: 500px; margin: 0 auto; box-sizing: border-box; display: flex; flex-direction: column; gap: 14px; }
        
        /* Duty Card Metrics Box Styles */
        .duty-status-card { background: #ffffff; border: 1px solid #e2e8f0; border-radius: 12px; padding: 14px; display: flex; align-items: center; justify-content: space-between; box-shadow: 0 2px 4px rgba(0,0,0,0.02); }
        .driver-avatar { width: 44px; height: 44px; border-radius: 50%; background: #f1f5f9; border: 1px solid #cbd5e1; display: flex; align-items: center; justify-content: center; font-weight: 700; color: #475569; font-size: 16px; }
        .status-pill { font-size: 11px; font-weight: 800; text-transform: uppercase; padding: 4px 8px; border-radius: 20px; display: inline-flex; align-items: center; gap: 4px; }
        
        /* Stats Split Box Row */
        .stats-row { display: flex; gap: 10px; width: 100%; }
        .stat-box { flex: 1; background: #ffffff; border: 1px solid #e2e8f0; padding: 12px; border-radius: 10px; text-align: center; box-shadow: 0 2px 4px rgba(0,0,0,0.01); }
        
        /* Active Job Dispatch Ticket Layout */
        .active-job-card { background: #ffffff; border: 2px solid #800000; border-radius: 14px; padding: 16px; box-shadow: 0 10px 15px -3px rgba(0,0,0,0.04); display: flex; flex-direction: column; gap: 12px; text-align: left; position: relative; overflow: hidden; }
        .job-header { display: flex; justify-content: space-between; align-items: center; border-bottom: 1px dashed #e2e8f0; padding-bottom: 8px; margin-bottom: 4px; }
        .section-title { font-size: 11px; font-weight: 700; text-transform: uppercase; color: #64748b; letter-spacing: 0.5px; margin: 0; }
        .info-block { display: flex; flex-direction: column; gap: 2px; }
        .info-label { font-size: 11px; color: #64748b; font-weight: 600; }
        .info-value { font-size: 14px; font-weight: 700; color: #1e293b; }
        
        /* Inventory Checklist Tray */
        .items-checklist-tray { background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 8px; padding: 10px; display: flex; flex-direction: column; gap: 6px; }
        .checklist-item { display: flex; justify-content: space-between; align-items: center; font-size: 13px; color: #475569; }
        
        /* Shutter Input Trigger Button Elements */
        .camera-trigger-btn { width: 100%; height: 48px; background: #2563eb; color: #ffffff; border: none; border-radius: 8px; font-size: 14px; font-weight: 700; cursor: pointer; display: flex; align-items: center; justify-content: center; gap: 8px; transition: background 0.1s ease; box-sizing: border-box; }
        .submit-delivery-btn { width: 100%; height: 48px; background: #16a34a; color: #ffffff; border: none; border-radius: 8px; font-size: 14px; font-weight: 700; cursor: pointer; display: flex; align-items: center; justify-content: center; gap: 8px; transition: background 0.1s ease; margin-top: 6px; box-sizing: border-box; }
        .hidden-file-input { display: none; }
        
        /* Flash Response Alert Strip */
        .alert-banner { background: #d1fae5; border: 1px solid #a7f3d0; color: #065f46; border-radius: 8px; padding: 12px; font-size: 13px; font-weight: 600; text-align: center; }
    </style>
</head>
<body>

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

    <!-- STICKY APP HEAD-NAVBAR CONTAINER -->
    <div class="app-header" style="background: #800000; padding: 12px 16px; display: flex; justify-content: space-between; align-items: center; box-shadow: 0 4px 6px rgba(255, 255, 255, 0.05); position: sticky; top: 0; z-index: 9999; box-sizing: border-box; width: 100%;">
        
        <!-- Brand Group: Aligns logo image and titles side-by-side -->
        <div style="display: flex; align-items: center; gap: 12px;">
            <img src="{{ asset('images/ilaanju.jpg') }}" alt="ILA ANJU" style="width: 55px; height: 55px; border-radius: 50%; object-fit: cover; border: 1.5px solid #ffffff;">
            
            <div style="text-align: left;">
                <h1 style="margin: 0; color: #ffffff; font-family: 'Playfair Display', serif; font-size: 1.2rem; font-weight: 900; letter-spacing: 0.5px; text-transform: uppercase; line-height: 1.2;">ILA ANJU FOODS</h1>
                <p style="margin: 2px 0 0 0; color: rgba(255, 255, 255, 0.8); font-size: 11px; font-weight: 700; letter-spacing: 0.3px; text-transform: uppercase;">Dispatch Panel</p>
            </div>
        </div>
        
        <!-- 👤 DYNAMIC INITIAL AVATAR TRIGGER LINK BUTTON -->
        <button type="button" onclick="toggleDriverProfileTab()" style="cursor: pointer; display: flex; align-items: center; justify-content: center; width: 45px; height: 45px; border-radius: 50%; background: #FFBF00; color: #800000; font-weight: bold; font-size: 18px; padding: 0; border: none; box-shadow: 0 2px 4px rgba(0,0,0,0.1); box-sizing: border-box; transition: transform 0.1s ease;" onmouseover="this.style.transform='scale(1.05)'" onmouseout="this.style.transform='scale(1)'">
            {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
        </button>
    </div>

    <!-- =========================================================================
    👤 SECTION: STANDALONE DRIVER PROFILE MANAGEMENT TERMINAL
    ========================================================================= -->
    <div id="driverProfileSectionTab" style="display: none; flex-direction: column; gap: 16px; width: 100%; padding: 16px; box-sizing: border-box; text-align: left;">
        
        <!-- ⬅️ PREMIUM BACK ARROW BUTTON NAVIGATION ACTION -->
        <div style="width: 100%; display: flex; justify-content: flex-start; margin-bottom: 4px;">
            <button type="button" onclick="toggleDriverProfileTab()" style="background: none; border: none; cursor: pointer; display: flex; align-items: center; justify-content: center; padding: 6px; border-radius: 8px; color: #64748b; transition: all 0.2s ease;" onmouseover="this.style.color='#800000'; this.style.background='#f1f5f9';" onmouseout="this.style.color='#64748b'; this.style.background='none';">
                <svg xmlns="http://w3.org" viewBox="0 0 24 24" style="width: 22px; height: 22px; fill: none; stroke: currentColor; stroke-width: 2.5; stroke-linecap: round; stroke-linejoin: round;">
                    <line x1="19" y1="12" x2="5" y2="12"></line>
                    <polyline points="12 19 5 12 12 5"></polyline>
                </svg>
            </button>
        </div>

        <!-- Top Status Bar Banner Ribbon Card -->
        <div style="background: #ffffff; border: 1px solid #e2e8f0; border-left: 6px solid #800000; padding: 16px; border-radius: 12px; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.01); display: flex; flex-direction: column; gap: 4px; box-sizing: border-box; width: 100%;">
            <span style="font-size: 11px; font-weight: 900; color: #800000; text-transform: uppercase; letter-spacing: 0.5px;">Active Courier Profile</span>
            <h2 style="margin: 0; font-size: 18px; font-weight: 900; color: #0f172a;">{{ auth()->user()->name }}</h2>
            <span style="font-size: 12.5px; color: #64748b; font-family: monospace;">Rider Username: {{ auth()->user()->email }}</span>
        </div>

        <!-- CARD A: RIDER IDENTITY DETAILS CONTROL BOX -->
        <div style="background: #ffffff; border: 1px solid #e2e8f0; border-radius: 14px; padding: 20px; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.01); box-sizing: border-box; width: 100%; display: flex; flex-direction: column; justify-content: space-between; min-height: 280px;">
            <div style="display: flex; flex-direction: column; height: 100%; flex-grow: 1;">
                <h3 style="margin-top: 0; margin-bottom: 4px; font-size: 14.5px; color: #800000; font-weight: 800; text-transform: uppercase; letter-spacing: 0.5px;">Your Information Details</h3>
                <p style="margin: 0 0 16px 0; font-size: 12.5px; color: #64748b; line-height: 1.4; font-weight: 500;">Update your name, login email, and your cellphone contact number here.</p>
                
                <form method="POST" action="/driver/profile/update-identity" style="margin: 0; display: flex; flex-direction: column; gap: 14px; flex-grow: 1; justify-content: space-between; height: 100%;">
                    @csrf
                    <div>
                        <div style="display: flex; flex-direction: column; gap: 5px; margin-bottom: 14px;">
                            <label style="font-size: 12px; font-weight: 700; color: #475569;">Your Name</label>
                            <input type="text" name="name" style="width:100%; padding:11px; border:1px solid #cbd5e1; border-radius:8px; font-size:14px; font-weight:600; box-sizing:border-box;" value="{{ auth()->user()->name }}" required autocomplete="off">
                        </div>

                        <div style="display: flex; flex-direction: column; gap: 5px; margin-bottom: 14px;">
                            <label style="font-size: 12px; font-weight: 700; color: #475569;">Email Address</label>
                            <input type="email" name="email" style="width:100%; padding:11px; border:1px solid #cbd5e1; border-radius:8px; font-size:14px; font-weight:600; box-sizing:border-box;" value="{{ auth()->user()->email }}" required autocomplete="off">
                        </div>

                        <div style="display: flex; flex-direction: column; gap: 5px;">
                            <label style="font-size: 12px; font-weight: 700; color: #475569;">Active Contact Phone Number</label>
                            <input type="text" name="phone" style="width:100%; padding:11px; border:1px solid #cbd5e1; border-radius:8px; font-size:14px; font-weight:600; font-family:monospace; box-sizing:border-box;" value="{{ auth()->user()->driver->phone_number ?? '' }}" placeholder="09123456789" required autocomplete="off">
                        </div>
                    </div>

                    <button type="submit" style="background: #800000; color: #ffffff; font-weight: 700; border: none; padding: 12px; border-radius: 8px; cursor: pointer; margin-top: auto; font-size: 13.5px; transition: background 0.15s ease; width: 100%;">
                        Save Profile Info
                    </button>
                </form>
            </div>
        </div>

        <!-- CARD B: ACCOUNT SECURITY & PASSWORD UPDATES -->
        <div style="background: #ffffff; border: 1px solid #e2e8f0; border-radius: 14px; padding: 20px; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.01); box-sizing: border-box; width: 100%;">
            <h3 style="margin-top: 0; margin-bottom: 4px; font-size: 14.5px; color: #800000; font-weight: 800; text-transform: uppercase; letter-spacing: 0.5px;">Change Password</h3>
            <p style="margin: 0 0 16px 0; font-size: 12px; color: #64748b; line-height: 1.4; font-weight: 500;">Change your secret login password here to keep your account safe.</p>
                
            <form method="POST" action="/driver/profile/update-password" style="margin: 0; display: flex; flex-direction: column; gap: 14px;">
                @csrf
                
                <!-- 1. CURRENT PASSWORD FIELD -->
                <div style="display: flex; flex-direction: column; gap: 5px; position: relative;">
                    <label style="font-size: 12px; font-weight: 700; color: #475569;">Current Password</label>
                    <div style="position: relative; display: flex; align-items: center; width: 100%;">
                        <input type="password" id="driver_current_password" name="current_password" style="width:100%; padding:11px 44px 11px 11px; border:1px solid #cbd5e1; border-radius:8px; font-size:14px; box-sizing:border-box;" placeholder="••••••••" required>
                        <button type="button" onclick="toggleDriverProfilePasswordVisibility('driver_current_password', this)" style="position: absolute; right: 12px; background: none; border: none; cursor: pointer; padding: 0; margin: 0; display: flex; align-items: center; justify-content: center; height: 100%;">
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

                <!-- 2. NEW PASSWORD FIELD -->
                <div style="display: flex; flex-direction: column; gap: 5px; position: relative;">
                    <label style="font-size: 12px; font-weight: 700; color: #475569;">New Password</label>
                    <div style="position: relative; display: flex; align-items: center; width: 100%;">
                        <input type="password" id="driver_new_password" name="new_password" style="width:100%; padding:11px 44px 11px 11px; border:1px solid #cbd5e1; border-radius:8px; font-size:14px; box-sizing:border-box;" placeholder="Minimum 8 characters" required>
                        <button type="button" onclick="toggleDriverProfilePasswordVisibility('driver_new_password', this)" style="position: absolute; right: 12px; background: none; border: none; cursor: pointer; padding: 0; margin: 0; display: flex; align-items: center; justify-content: center; height: 100%;">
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
                        <input type="password" id="driver_confirm_password" name="new_password_confirmation" style="width:100%; padding:11px 44px 11px 11px; border:1px solid #cbd5e1; border-radius:8px; font-size:14px; box-sizing:border-box;" placeholder="Re-type new password" required>
                        <button type="button" onclick="toggleDriverProfilePasswordVisibility('driver_confirm_password', this)" style="position: absolute; right: 12px; background: none; border: none; cursor: pointer; padding: 0; margin: 0; display: flex; align-items: center; justify-content: center; height: 100%;">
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

                <button type="submit" style="background: #800000; color: #ffffff; font-weight: 700; border: none; padding: 12px; border-radius: 8px; cursor: pointer; margin-top: 6px; font-size: 13.5px; transition: background 0.15s ease; width: 100%;">
                    Update Password
                </button>
            </form>
        </div>

        <!-- STANDALONE COMPACT LOGOUT LANE BLOCK -->
        <div style="margin-top: 4px; margin-bottom: 40px; width: 100%; box-sizing: border-box;">
            <form method="POST" action="/logout" style="margin: 0; width: 100%;" onsubmit="return confirm('Are you sure you want to log out?')">
                @csrf
                <button type="submit" style="width: 100%; border: 1.5px solid #fca5a5; background: #fff5f5; color: #b91c1c; font-weight: 800; padding: 12px; border-radius: 10px; font-size: 13px; cursor: pointer; display: flex; align-items: center; justify-content: center; gap: 8px; box-sizing: border-box; transition: background 0.15s ease;">
                    <svg xmlns="http://w3.org" viewBox="0 0 512 512" style="width: 14px; height: 14px; fill: #b91c1c;">
                        <path d="M377.9 105.9L500.7 228.7c7.2 7.2 11.3 17.1 11.3 27.3s-4.1 20.1-11.3 27.3L377.9 406.1c-6.4 6.4-15 9.9-24 9.9c-18.7 0-33.9-15.2-33.9-33.9l0-62.1-128 0c-17.7 0-32-14.3-32-32l0-64c0-17.7 14.3-32 32-32l128 0 0-62.1c0-18.7 15.2-33.9 33.9-33.9c9 0 17.6 3.6 24 9.9zM160 96L96 96c-17.7 0-32 14.3-32 32l0 256c0 17.7 14.3 32 32 32l64 0c17.7 0 32 14.3 32 32s-14.3 32-32 32l-64 0c-53 0-96-43-96-96L0 128C0 75 43 32 96 32l64 0c17.7 0 32 14.3 32 32s-14.3 32-32 32l-64 0c-53 0-96-43-96-96L0 128C0 75 43 32 96 32l64 0c17.7 0 32 14.3 32 32s-14.3 32-32 32l-64 0c-53 0-96-43-96-96L0 128C0 75 43 32 96 32l64 0c17.7 0 32 14.3 32 32s-14.3 32-32 32l-64 0c-53 0-96-43-96-96L0 128C0 75 43 32 96 32l64 0c17.7 0 32 14.3 32 32s-14.3 32-32 32l-64 0c-53 0-96-43-96-96L0 128C0 75 43 32 96 32l64 0c17.7 0 32 14.3 32 32s-14.3 32-32 32l-64 0c-53 0-96-43-96-96L0 128C0 75 43 32 96 32l64 0c17.7 0 32 14.3 32 32s-14.3 32-32 32l-64 0c-53 0-96-43-96-96L0 128C0 75 43 32 96 32l64 0c17.7 0 32 14.3 32 32s-14.3 32-32 32l-64 0c-53 0-96-43-96-96L0 128C0 75 43 32 96 32l64 0c17.7 0 32 14.3 32 32s-14.3 32-32 32l-64 0c-53 0-96-43-96-96L0 128C0 75 43 32 96 32l64 0c17.7 0 32 14.3 32 32s-14.3 32-32 32l-64 0c-53 0-96-43-96-96L0 128C0 75 43 32 96 32l64 0c17.7 0 32 14.3 32 32s-14.3 32-32 32l-64 0A96 96 0 0 1 160 96z"/>
                    </svg>
                    Logout
                </button>
            </form>
        </div>
    </div>

    <div class="container">

        <!-- Flash Message Banner Notifications System Tray -->
        @if(session('success'))
            <div class="alert-banner">
                {{ session('success') }}
            </div>
        @endif

        <!-- PROFILE AND ATTENDANCE LIVE STATUS CARD -->
        <div class="duty-status-card">
            <div style="display: flex; align-items: center; gap: 12px; text-align: left;">
                <div class="driver-avatar">
                    {{ strtoupper(substr($driver->user->name ?? 'D', 0, 1)) }}
                </div>
                <div>
                    <strong style="font-size: 15px; color: #1e293b; display: block; line-height: 1.2;">{{ $driver->user->name }}</strong>
                    <span style="font-size: 12px; color: #64748b; font-weight: 600;">Plate: <span style="text-transform: uppercase;">{{ $driver->plate_number }}</span></span>
                </div>
            </div>
            
            <span class="status-pill" style="background: {{ $driver->status === 'available' ? '#d1fae5' : '#ffedd5' }}; color: {{ $driver->status === 'available' ? '#065f46' : '#9a3412' }};">
                <svg xmlns="http://w3.org" viewBox="0 0 24 24" style="width: 6px; height: 6px; fill: currentColor;"><circle cx="12" cy="12" r="12"/></svg>
                {{ $driver->status === 'available' ? 'Available' : 'On Delivery' }}
            </span>
        </div>

        <!-- SPLIT RUNNING PERFORMANCE PERFORMANCE MONITOR COUNTERS BOXES -->
        <div class="stats-row">
            <div class="stat-box">
                <span style="font-size: 11px; font-weight: 700; color: #64748b; text-transform: uppercase; display: block; margin-bottom: 2px;">Deliveries Today</span>
                <strong style="font-size: 20px; color: #1e293b;">{{ $driver->daily_deliveries }}</strong>
            </div>
            <div class="stat-box">
                <span style="font-size: 11px; font-weight: 700; color: #64748b; text-transform: uppercase; display: block; margin-bottom: 2px;">Overall Deliveries</span>
                <strong style="font-size: 20px; color: #800000;">{{ $driver->total_deliveries }}</strong>
            </div>
        </div>

        
        <!-- UPGRADED DISPATCH TRACKING SYSTEM: MULTI-ORDER LOOP STACK -->
        @if($activeJob)
            <!-- Loop through every active delivery order assigned to this driver's phone -->
            @foreach(Auth::user()->driver->orders->where('order_status', 'delivery') as $job)
                
                <!-- =========================================================================
                    🛵 SUNLIGHT-PROOF HIGH-CONTRAST DRIVER ACTIVE DELIVERY MATRIX CARD
                    ========================================================================= -->
                <div class="active-job-card" style="border: 2.5px solid #800000; border-radius: 16px; background: #ffffff; padding: 20px; box-shadow: 0 8px 16px rgba(0,0,0,0.06); width: 100%; box-sizing: border-box; text-align: left; margin-bottom: 16px;">
                    
                    <!-- Top Ribbon Line with Bold Tracking Tag -->
                    <div style="display: flex; justify-content: space-between; align-items: center; border-bottom: 2px dashed #cbd5e1; padding-bottom: 10px; margin-bottom: 16px;">
                        <span style="font-size: 14px; font-weight: 900; color: #dc2626; display: flex; align-items: center; gap: 4px; text-transform: uppercase; letter-spacing: 0.5px;">
                            🚨 Active Delivery
                        </span>
                        <span style="font-size: 13px; font-family: monospace; font-weight: 900; background: #0f172a; color: #ffffff; padding: 4px 10px; border-radius: 6px; letter-spacing: 0.5px;">
                            #{{ $job->tracking_number }}
                        </span>
                    </div>

                    <!-- HIGH-CONTRAST CUSTOMER PARAMETER BOX -->
                    <div style="display: flex; flex-direction: column; gap: 14px;">
                        
                        <div style="background: #f8fafc; border-left: 5px solid #475569; padding: 12px 14px; border-radius: 4px 8px 8px 4px;">
                            <span style="font-size: 12px; font-weight: 800; color: #64748b; text-transform: uppercase; letter-spacing: 0.5px; display: block; margin-bottom: 2px;">Customer Name</span>
                            <strong style="font-size: 18px; color: #0f172a; font-weight: 900; display: block; letter-spacing: -0.3px;">
                                {{ $job->recipient_name ?? $job->customer->name }}
                            </strong>
                        </div>

                        <!-- 📞 CONTACT NUMBER WITH EXTRA CONTRAST CHUNK FOR OUTDOOR CLICK-TO-DIAL -->
                        <div style="background: #eff6ff; border-left: 5px solid #2563eb; padding: 12px 14px; border-radius: 4px 8px 8px 4px;">
                            <span style="font-size: 12px; font-weight: 800; color: #1e40af; text-transform: uppercase; letter-spacing: 0.5px; display: block; margin-bottom: 2px;">Contact Phone</span>
                            <a href="tel:{{ $job->recipient_contact ?? $job->customer->phone }}" style="font-size: 22px; color: #1d4ed8; font-weight: 900; text-decoration: none; display: flex; align-items: center; gap: 6px; font-family: monospace;">
                                📞 {{ $job->recipient_contact ?? $job->customer->phone ?? 'No Phone' }}
                            </a>
                        </div>

                        <!-- 📍 SHIPPING ADDRESS WITH MAXIMUM CONTRAST COMPOSITION -->
                        <div style="background: #f8fafc; border-left: 5px solid #0f172a; padding: 12px 14px; border-radius: 4px 8px 8px 4px;">
                            <span style="font-size: 12px; font-weight: 800; color: #64748b; text-transform: uppercase; letter-spacing: 0.5px; display: block; margin-bottom: 4px;">Delivery Street Address</span>
                            <p style="margin: 0; font-size: 16px; color: #0f172a; font-weight: 800; line-height: 1.5; letter-spacing: -0.2px;">
                                {{ $job->address }}
                            </p>
                        </div>

                        <!-- 📌 LANDMARK HIGHLIGHTED FLASH WINDOW -->
                        @if($job->landmark)
                            <div style="background: #fffbeb; border: 2px solid #fde68a; border-left: 5px solid #d97706; padding: 12px 14px; border-radius: 4px 8px 8px 4px;">
                                <span style="font-size: 12px; font-weight: 800; color: #b45309; text-transform: uppercase; letter-spacing: 0.5px; display: block; margin-bottom: 2px;">Landmark Reference Hints</span>
                                <p style="margin: 0; font-size: 15px; color: #78350f; font-weight: 800; line-height: 1.4; display: flex; align-items: flex-start; gap: 4px;">
                                    📍 <span>{{ $job->landmark }}</span>
                                </p>
                            </div>
                        @endif

                        <!-- 🍱 MENU ITEMS CHECKLIST SUMMARY -->
                        <div style="border: 2px solid #e2e8f0; border-radius: 10px; padding: 14px; background: #ffffff;">
                            <span style="font-size: 12px; font-weight: 800; color: #64748b; text-transform: uppercase; letter-spacing: 0.5px; display: block; margin-bottom: 8px;">Menu Order Summary</span>
                            <div style="display: flex; flex-direction: column; gap: 6px;">
                                @foreach($job->items as $itm)
                                    <div style="display: flex; justify-content: space-between; font-size: 14px; color: #1e293b; font-weight: 800; border-bottom: 1px solid #f1f5f9; padding-bottom: 4px;">
                                        <span>🍽️ {{ $itm->item_name }}</span>
                                        <span style="color: #0f172a; font-weight: 900;">x{{ $itm->quantity }}</span>
                                    </div>
                                @endforeach
                            </div>
                        </div>

                        <!-- 💰 CASH COLLECTION FEE ALERT BOX -->
                        <div style="background: #f0fdf4; border: 2px solid #bbf7d0; border-left: 5px solid #16a34a; padding: 16px 14px; border-radius: 8px; display: flex; justify-content: space-between; align-items: center; margin-top: 4px; box-sizing: border-box; width: 100%;">
                            <span style="font-size: 14px; font-weight: 900; color: #14532d; text-transform: uppercase; letter-spacing: 0.5px;">Collect Delivery Fee (Cash):</span>
                            <strong style="font-size: 22px; color: #16a34a; font-weight: 900; font-family: monospace;">
                                ₱{{ number_format($job->delivery_fee, 2) }}
                            </strong>
                        </div>

                        <!-- CAMERA AND SUBMIT CONTROLS PIPELINE -->
                        <div style="border-top: 2px dashed #e2e8f0; padding-top: 14px; margin-top: 6px; width: 100%;">
                            <span style="font-size: 12px; font-weight: 800; color: #64748b; text-transform: uppercase; letter-spacing: 0.5px; display: block; margin-bottom: 8px;">Required Proof Delivery</span>
                            
                            <form method="POST" action="/driver/orders/{{ $job->id }}/complete" id="mobileFulfillmentForm_{{ $job->id }}" style="margin: 0; width: 100%;">
                                @csrf
                                <input type="hidden" name="compressed_photo" id="compressedPhotoDataValue_{{ $job->id }}">
                                
                                <input type="file" accept="image/*" capture="environment" id="deviceCameraShutterInput_{{ $job->id }}" style="display: none;" onchange="processAndCompressRiderPhoto(this, {{ $job->id }})">
                                
                                <button type="button" class="camera-trigger-btn" id="shutterTriggerBtn_{{ $job->id }}" style="width: 100%; display: flex; align-items: center; justify-content: center; gap: 8px; font-weight: 800;" onclick="document.getElementById('deviceCameraShutterInput_{{ $job->id }}').click()">
                                    <svg xmlns="http://w3.org" viewBox="0 0 512 512" style="width: 16px; height: 16px; fill: #ffffff;"><path d="M149.1 64.8L138.7 96H64C28.7 96 0 124.7 0 160V416c0 35.3 28.7 64 64 64H448c35.3 0 64-28.7 64-64V160c0-35.3-28.7-64-64-64H373.3L362.9 64.8C356.4 45.2 338.1 32 317.4 32H194.6c-20.7 0-39 13.2-45.5 32.8zM256 384c-53 0-96-43-96-96s43-96 96-96s96 43 96 96s-43 96-96 96z"/></svg>
                                    Take Delivery Proof Photo
                                </button>

                                <div id="proofPhotoPreviewCard_{{ $job->id }}" style="display: none; margin-top: 10px; border-radius: 8px; border: 1px solid #cbd5e1; overflow: hidden; background: #f8fafc; text-align: center; width: 100%;">
                                    <img id="previewImageImageFrame_{{ $job->id }}" src="" style="width: 100%; height: auto; display: block; max-height: 250px; object-fit: contain;">
                                    <div id="compressionStatsLabel_{{ $job->id }}" style="font-size: 11px; color: #166534; background: #e8f5e9; padding: 4px; font-weight: 700; border-top: 1px solid #cbd5e1;">Image Optimized Successfully</div>
                                </div>

                                <button type="submit" class="submit-delivery-btn" id="finalFulfillmentSubmitBtn_{{ $job->id }}" style="opacity: 0.5; cursor: not-allowed; width: 100%; margin-top: 10px; font-weight: 800;" disabled>
                                    Confirm Order Delivered
                                </button>
                            </form>
                        </div>

                    </div>
                </div>
            @endforeach
        @else
            <!-- CORE PATHWAY B: DISPLAYS IF RIDER HAS ZERO ACTIVE DEPLOYMENTS -->
            <div style="background: #ffffff; border: 2px dashed #cbd5e1; padding: 36px 16px; border-radius: 12px; text-align: center; color: #64748b;">
                <div style="font-size: 32px; margin-bottom: 8px;">⏳</div>
                <strong style="font-size: 15px; color: #334155; display: block; margin-bottom: 2px;">Waiting for Orders</strong>
                <p style="margin: 0; font-size: 12.5px; color: #64748b; line-height: 1.4;">Stand by. The admin will allocate your next delivery order shortly.</p>
            </div>
        @endif

        <!-- RECENT DELIVERIES HISTORY ACTIVITY RUN LOGS MODULE -->
        <div style="text-align: left; margin-top: 4px;">
            <span class="section-title" style="display: block; margin-bottom: 8px;">Your Completed Deliveries Today</span>
            <div style="display: flex; flex-direction: column; gap: 8px;">
                @forelse($completedToday as $pastJob)
                    <div style="background: #ffffff; border: 1px solid #e2e8f0; border-radius: 10px; padding: 12px; display: flex; justify-content: space-between; align-items: center; box-shadow: 0 2px 4px rgba(0,0,0,0.01);">
                        <div>
                            <strong style="font-size: 13.5px; color: #1e293b; display: block;">{{ $pastJob->recipient_name ?? $pastJob->customer->name }}</strong>
                            <span style="font-size: 11px; color: #64748b; font-family: monospace; font-weight: 600;">#{{ $pastJob->tracking_number }} • {{ $pastJob->updated_at->format('h:i A') }}</span>
                        </div>
                        <span style="font-size: 11px; font-weight: 700; color: #15803d; padding: 3px 8px; border-radius: 20px; background: #d1fae5;">₱{{ number_format($pastJob->delivery_fee, 0) }} Cash</span>
                    </div>
                @empty
                    <div style="background: #f8fafc; border: 1px solid #e2e8f0; padding: 16px; border-radius: 10px; text-align: center; font-size: 12px; color: #94a3b8; font-weight: 600;">
                        No completed deliveries recorded yet for today.
                    </div>
                @endforelse
            </div>
        </div>

    </div>

    <!-- =========================================================================
    UPGRADED MULTI-TARGET HIGH-PERFORMANCE JAVASCRIPT IMAGE COMPRESSION ENGINE
    ========================================================================= -->
    <script>

            /**
         * Toggles the visibility of the main Driver loop vs the Profile panel.
         */
        function toggleDriverProfileTab() {
            const profilePanel = document.getElementById('driverProfileSectionTab');
            
            // Find your existing main container envelope holding the active delivery loops
            const mainDeliveryContainer = document.querySelector('.container') || document.querySelector('.main-content') || document.body.firstElementChild.nextElementSibling;

            if (profilePanel.style.display === 'none' || profilePanel.style.display === '') {
                profilePanel.style.display = 'flex';
                if (mainDeliveryContainer && mainDeliveryContainer !== profilePanel) {
                    mainDeliveryContainer.style.setProperty('display', 'none', 'important');
                }
                window.history.pushState({}, '', '?tab=profile');
            } else {
                profilePanel.style.display = 'none';
                if (mainDeliveryContainer) {
                    mainDeliveryContainer.style.display = 'block';
                }
                window.history.pushState({}, '', window.location.pathname);
            }
        }

        /**
         * Toggles visibility for driver password input fields matching feather stroke-styles.
         */
        function toggleDriverProfilePasswordVisibility(inputId, buttonElement) {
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

        // 🌐 SUNLIGHT-PROOF INITIALIZATION PERSISTENCE FOR DRIVER REFRESHES
        window.addEventListener('DOMContentLoaded', function() {
            const urlParams = new URLSearchParams(window.location.search);
            if (urlParams.get('tab') === 'profile') {
                const profilePanel = document.getElementById('driverProfileSectionTab');
                const mainDeliveryContainer = document.querySelector('.container') || document.querySelector('.main-content') || document.body.firstElementChild.nextElementSibling;
                
                if (profilePanel) profilePanel.style.display = 'flex';
                if (mainDeliveryContainer && mainDeliveryContainer !== profilePanel) {
                    mainDeliveryContainer.style.setProperty('display', 'none', 'important');
                }
            }
        });

        /**
         * Intercepts the raw camera photo file, targets the specific card job ID elements natively,
         * runs background canvas downscaling, and unlocks the matching green checkout button.
         */
        function processAndCompressRiderPhoto(fileInput, jobId) {
            const files = fileInput.files;
            if (!files || files.length === 0) return;
            const file = files[0];

            // Target the unique button variables elements for the specific card being processed
            const shutterBtn = document.getElementById('shutterTriggerBtn_' + jobId);
            const submitBtn = document.getElementById('finalFulfillmentSubmitBtn_' + jobId);
            const previewCard = document.getElementById('proofPhotoPreviewCard_' + jobId);
            const previewImg = document.getElementById('previewImageImageFrame_' + jobId);
            const statsLabel = document.getElementById('compressionStatsLabel_' + jobId);

            shutterBtn.innerHTML = "⏳ Processing Photo...";
            shutterBtn.style.opacity = "0.7";

            const fileReader = new FileReader();
            fileReader.readAsDataURL(file);
            
            fileReader.onload = function(event) {
                const imgElement = new Image();
                imgElement.src = event.target.result;
                
                imgElement.onload = function() {
                    const targetWidthMax = 1000; // Mobile-optimized resolution limit baseline
                    let calculatedWidth = imgElement.width;
                    let calculatedHeight = imgElement.height;

                    if (calculatedWidth > targetWidthMax) {
                        calculatedHeight = Math.round((calculatedHeight * targetWidthMax) / calculatedWidth);
                        calculatedWidth = targetWidthMax;
                    }

                    const drawingCanvas = document.createElement('canvas');
                    drawingCanvas.width = calculatedWidth;
                    drawingCanvas.height = calculatedHeight;
                    
                    const canvasContext = drawingCanvas.getContext('2d');
                    canvasContext.drawImage(imgElement, 0, 0, calculatedWidth, calculatedHeight);

                    // Downscales quality factor precisely to 70% JPEG compression factor limits
                    const compressedBase64String = drawingCanvas.toDataURL('image/jpeg', 0.70);

                    const initialSizeKB = Math.round(file.size / 1024);
                    const finalSizeKB = Math.round((compressedBase64String.length * 3 / 4) / 1024);

                    // Bind the base64 output directly onto the unique hidden form string container input
                    document.getElementById('compressedPhotoDataValue_' + jobId).value = compressedBase64String;

                    previewImg.src = compressedBase64String;
                    previewCard.style.display = 'block';
                    statsLabel.innerText = `⚡ Compressed: ${initialSizeKB}KB ➔ ${finalSizeKB}KB`;

                    shutterBtn.innerHTML = "📸 Retake Photo Proof";
                    shutterBtn.style.opacity = "1";
                    shutterBtn.style.background = "#475569"; 
                    
                    submitBtn.removeAttribute('disabled');
                    submitBtn.style.opacity = "1";
                    submitBtn.style.cursor = "pointer";
                };
            };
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

    </script>
</body>
</html>





