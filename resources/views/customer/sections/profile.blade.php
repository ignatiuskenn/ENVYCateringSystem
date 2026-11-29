<div id="profileScreen" class="customer-tab-panel customer-profile-panel" style="display: none;">
    <div class="customer-profile-back-row">
        <button type="button" onclick="showCustomerTab('menu')" class="customer-back-btn">
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" aria-hidden="true">
                <line x1="19" y1="12" x2="5" y2="12"></line>
                <polyline points="12 19 5 12 12 5"></polyline>
            </svg>
            <span>Back to Menu</span>
        </button>
    </div>

    <div class="customer-profile-banner">
        <span class="customer-profile-eyebrow">Account Profile</span>
        <h2>{{ auth()->user()->name }}</h2>
        <span class="customer-profile-username">Username: {{ auth()->user()->email }}</span>
    </div>

    <div class="customer-profile-card">
        <h3>Profile Details</h3>
        <p>Update your name, mobile number, and default delivery address here.</p>

        <form method="POST" action="/customer/profile/update-identity" class="customer-profile-form" data-prevent-double-submit>
            @csrf
            <div class="customer-profile-field">
                <label for="customer_profile_name">Your Name</label>
                <input type="text" id="customer_profile_name" name="name" value="{{ auth()->user()->name }}" required autocomplete="off">
            </div>

            <div class="customer-profile-field">
                <label for="customer_profile_email">Email Address</label>
                <input type="email" id="customer_profile_email" name="email" value="{{ auth()->user()->email }}" required autocomplete="off">
            </div>

            <div class="customer-profile-field">
                <label for="customer_profile_phone">Contact Phone Number</label>
                <input type="text" id="customer_profile_phone" name="phone" class="is-mono" value="{{ auth()->user()->phone ?? '' }}" placeholder="09XX XXX XXXX" required autocomplete="off">
            </div>

            <div class="customer-profile-field">
                <label for="customer_profile_address">Default Delivery Address</label>
                <input type="text" id="customer_profile_address" name="address" value="{{ auth()->user()->address ?? '' }}" placeholder="Street, Barangay, Municipality, Province" autocomplete="off">
            </div>

            <div class="customer-profile-field">
                <label for="customer_profile_landmark">Saved Nearby Landmark</label>
                <input type="text" id="customer_profile_landmark" name="landmark" value="{{ auth()->user()->landmark ?? '' }}" placeholder="Nearest landmark or house color" autocomplete="off">
            </div>

            <button type="submit" class="customer-profile-submit-btn">
                Save Profile Info
            </button>
        </form>
    </div>

    <div class="customer-profile-card">
        <h3>Change Password</h3>
        <p>Change your password here to keep your account safe.</p>

        <form method="POST" action="/customer/profile/update-password" class="customer-profile-form" data-prevent-double-submit>
            @csrf

            <x-password-field
                id="customer_current_password"
                name="current_password"
                label="Current Password"
                placeholder="Enter current password"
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

            <button type="submit" class="customer-profile-submit-btn">
                Update Password
            </button>
        </form>
    </div>

    <form method="POST" action="/logout" class="customer-logout-form" onsubmit="return confirm('Are you sure you want to log out?')">
        @csrf
        <button type="submit" class="customer-logout-btn">
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512" aria-hidden="true">
                <path d="M377.9 105.9L500.7 228.7c7.2 7.2 11.3 17.1 11.3 27.3s-4.1 20.1-11.3 27.3L377.9 406.1c-6.4 6.4-15 9.9-24 9.9c-18.7 0-33.9-15.2-33.9-33.9l0-62.1-128 0c-17.7 0-32-14.3-32-32l0-64c0-17.7 14.3-32 32-32l128 0 0-62.1c0-18.7 15.2-33.9 33.9-33.9c9 0 17.6 3.6 24 9.9zM160 96L96 96c-17.7 0-32 14.3-32 32l0 256c0 17.7 14.3 32 32 32l64 0c17.7 0 32 14.3 32 32s-14.3 32-32 32l-64 0c-53 0-96-43-96-96L0 128C0 75 43 32 96 32l64 0c17.7 0 32 14.3 32 32s-14.3 32-32 32z"/>
            </svg>
            <span>Sign Out</span>
        </button>
    </form>
</div>
