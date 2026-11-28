<div id="profileScreen" class="customer-tab-panel" style="display: none; flex-direction: column; gap: 16px; width: 100%; max-width: 480px; margin: 0 auto; padding: 15px; box-sizing: border-box; text-align: left;">
    <div style="width: 100%; display: flex; justify-content: flex-start; margin-bottom: 4px;">
        <button type="button" onclick="showCustomerTab('menu')" aria-label="Back to menu" style="background: none; border: none; cursor: pointer; display: flex; align-items: center; justify-content: center; padding: 6px; border-radius: 8px; color: #64748b; transition: all 0.2s ease;">
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" style="width: 22px; height: 22px; fill: none; stroke: currentColor; stroke-width: 2.5; stroke-linecap: round; stroke-linejoin: round;" aria-hidden="true">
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

    <div style="background: #ffffff; border: 1px solid #e2e8f0; border-radius: 14px; padding: 20px; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.01); box-sizing: border-box; width: 100%; display: flex; flex-direction: column;">
        <h3 style="margin-top: 0; margin-bottom: 4px; font-size: 14.5px; color: #800000; font-weight: 800; text-transform: uppercase; letter-spacing: 0.5px;">Profile Details</h3>
        <p style="margin: 0 0 16px 0; font-size: 12px; color: #64748b; line-height: 1.4; font-weight: 500;">Update your name, mobile number, and default delivery address here.</p>

        <form method="POST" action="/customer/profile/update-identity" style="margin: 0; display: flex; flex-direction: column; gap: 12px; height: 100%;" data-prevent-double-submit>
            @csrf
            <div style="display: flex; flex-direction: column; gap: 4px;">
                <label for="customer_profile_name" style="font-size: 12px; font-weight: 700; color: #475569;">Your Name</label>
                <input type="text" id="customer_profile_name" name="name" style="width:100%; padding:10px; border:1px solid #cbd5e1; border-radius:8px; font-size:13.5px; font-weight:600; box-sizing:border-box;" value="{{ auth()->user()->name }}" required autocomplete="off">
            </div>

            <div style="display: flex; flex-direction: column; gap: 4px;">
                <label for="customer_profile_email" style="font-size: 12px; font-weight: 700; color: #475569;">Email Address</label>
                <input type="email" id="customer_profile_email" name="email" style="width:100%; padding:10px; border:1px solid #cbd5e1; border-radius:8px; font-size:13.5px; font-weight:600; box-sizing:border-box;" value="{{ auth()->user()->email }}" required autocomplete="off">
            </div>

            <div style="display: flex; flex-direction: column; gap: 4px;">
                <label for="customer_profile_phone" style="font-size: 12px; font-weight: 700; color: #475569;">Contact Phone Number</label>
                <input type="text" id="customer_profile_phone" name="phone" style="width:100%; padding:10px; border:1px solid #cbd5e1; border-radius:8px; font-size:13.5px; font-weight:600; font-family:monospace; box-sizing:border-box;" value="{{ auth()->user()->phone ?? '' }}" placeholder="09123456789" required autocomplete="off">
            </div>

            <div style="display: flex; flex-direction: column; gap: 4px;">
                <label for="customer_profile_address" style="font-size: 12px; font-weight: 700; color: #475569;">Default Delivery Address</label>
                <input type="text" id="customer_profile_address" name="address" style="width:100%; padding:10px; border:1px solid #cbd5e1; border-radius:8px; font-size:13.5px; font-weight:600; box-sizing:border-box;" value="{{ auth()->user()->address ?? '' }}" placeholder="Street, Barangay, Municipality, Province" autocomplete="off">
            </div>

            <div style="display: flex; flex-direction: column; gap: 4px;">
                <label for="customer_profile_landmark" style="font-size: 12px; font-weight: 700; color: #475569;">Saved Nearby Landmark</label>
                <input type="text" id="customer_profile_landmark" name="landmark" style="width:100%; padding:10px; border:1px solid #cbd5e1; border-radius:8px; font-size:13.5px; font-weight:600; box-sizing:border-box;" value="{{ auth()->user()->landmark ?? '' }}" placeholder="e.g. Near Barangay Hall / Across School Gym" autocomplete="off">
            </div>

            <button type="submit" style="background: #800000; color: #ffffff; font-weight: 700; border: none; padding: 11px; border-radius: 8px; cursor: pointer; margin-top: 6px; font-size: 13px; transition: background 0.15s ease; width: 100%;">
                Save Profile Info
            </button>
        </form>
    </div>

    <div style="background: #ffffff; border: 1px solid #e2e8f0; border-radius: 14px; padding: 20px; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.01); box-sizing: border-box; width: 100%;">
        <h3 style="margin-top: 0; margin-bottom: 4px; font-size: 14.5px; color: #800000; font-weight: 800; text-transform: uppercase; letter-spacing: 0.5px;">Change Password</h3>
        <p style="margin: 0 0 16px 0; font-size: 12px; color: #64748b; line-height: 1.4; font-weight: 500;">Change your password here to keep your account safe.</p>

        <form method="POST" action="/customer/profile/update-password" style="margin: 0; display: flex; flex-direction: column; gap: 12px;" data-prevent-double-submit>
            @csrf

            <x-password-field
                id="customer_current_password"
                name="current_password"
                label="Current Password"
                placeholder="••••••••"
                autocomplete="current-password"
                required
            />

            <x-password-field
                id="customer_new_password"
                name="new_password"
                label="New Password"
                placeholder="Minimum 8 characters"
                autocomplete="new-password"
                required
            />

            <x-password-field
                id="customer_confirm_password"
                name="new_password_confirmation"
                label="Confirm New Password"
                placeholder="Re-type new password"
                autocomplete="new-password"
                required
            />

            <button type="submit" style="background: #800000; color: #ffffff; font-weight: 700; border: none; padding: 11px; border-radius: 8px; cursor: pointer; margin-top: 6px; font-size: 13px; transition: background 0.15s ease; width: 100%;">
                Update Password
            </button>
        </form>
    </div>

    <div style="margin-top: 4px; margin-bottom: 80px; width: 100%; box-sizing: border-box;">
        <form method="POST" action="/logout" style="margin: 0; width: 100%;" onsubmit="return confirm('Are you sure you want to log out?')">
            @csrf
            <button type="submit" style="width: 100%; border: 1.5px solid #fca5a5; background: #fff5f5; color: #b91c1c; font-weight: 800; padding: 12px; border-radius: 10px; font-size: 13px; cursor: pointer; display: flex; align-items: center; justify-content: center; gap: 8px; box-sizing: border-box; transition: background 0.15s ease;">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512" style="width: 14px; height: 14px; fill: #b91c1c;" aria-hidden="true">
                    <path d="M377.9 105.9L500.7 228.7c7.2 7.2 11.3 17.1 11.3 27.3s-4.1 20.1-11.3 27.3L377.9 406.1c-6.4 6.4-15 9.9-24 9.9c-18.7 0-33.9-15.2-33.9-33.9l0-62.1-128 0c-17.7 0-32-14.3-32-32l0-64c0-17.7 14.3-32 32-32l128 0 0-62.1c0-18.7 15.2-33.9 33.9-33.9c9 0 17.6 3.6 24 9.9zM160 96L96 96c-17.7 0-32 14.3-32 32l0 256c0 17.7 14.3 32 32 32l64 0c17.7 0 32 14.3 32 32s-14.3 32-32 32l-64 0c-53 0-96-43-96-96L0 128C0 75 43 32 96 32l64 0c17.7 0 32 14.3 32 32s-14.3 32-32 32z"/>
                </svg>
                Logout
            </button>
        </form>
    </div>
</div>
