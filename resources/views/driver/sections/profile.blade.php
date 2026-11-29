<div id="driverProfileSectionTab" class="driver-profile-panel" style="display: none;">
    <div class="driver-profile-back-row">
        <button type="button" onclick="toggleDriverProfileTab()" class="driver-back-btn">
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" aria-hidden="true">
                <line x1="19" y1="12" x2="5" y2="12"></line>
                <polyline points="12 19 5 12 12 5"></polyline>
            </svg>
            <span>Back to Jobs</span>
        </button>
    </div>

    <div class="driver-profile-banner">
        <span class="driver-profile-eyebrow">Active Courier Profile</span>
        <h2>{{ auth()->user()->name }}</h2>
        <span class="driver-profile-username">Rider Username: {{ auth()->user()->email }}</span>
    </div>

    <div class="driver-profile-card">
        <h3>Profile Details</h3>
        <p>Update your name, login email, and mobile contact number here.</p>

        <form method="POST" action="/driver/profile/update-identity" class="driver-form-stack" data-prevent-double-submit>
            @csrf
            <div class="driver-field">
                <label for="driver_profile_name">Your Name</label>
                <input type="text" id="driver_profile_name" name="name" value="{{ auth()->user()->name }}" required autocomplete="name">
            </div>

            <div class="driver-field">
                <label for="driver_profile_email">Email Address</label>
                <input type="email" id="driver_profile_email" name="email" value="{{ auth()->user()->email }}" required autocomplete="username">
            </div>

            <div class="driver-field">
                <label for="driver_profile_phone">Active Contact Phone Number</label>
                <input type="tel" id="driver_profile_phone" name="phone" value="{{ $driver->phone_number ?? '' }}" placeholder="09XX XXX XXXX" required autocomplete="tel">
            </div>

            <button type="submit" class="driver-primary-btn">Save Profile Info</button>
        </form>
    </div>

    <div class="driver-profile-card">
        <h3>Change Password</h3>
        <p>Update your login password here to keep your account safe.</p>

        <form method="POST" action="/driver/profile/update-password" class="driver-form-stack" data-prevent-double-submit>
            @csrf
            <x-password-field id="driver_current_password" name="current_password" label="Current Password" placeholder="Enter current password" autocomplete="current-password" required />
            <x-password-field id="driver_new_password" name="new_password" label="New Password" placeholder="Minimum 8 characters" autocomplete="new-password" required />
            <x-password-field id="driver_confirm_password" name="new_password_confirmation" label="Confirm New Password" placeholder="Re-type new password" autocomplete="new-password" required />

            <button type="submit" class="driver-primary-btn">Update Password</button>
        </form>
    </div>

    <form method="POST" action="/logout" class="driver-logout-form" onsubmit="return confirm('Are you sure you want to log out?')">
        @csrf
        <button type="submit" class="driver-logout-btn">Sign Out</button>
    </form>
</div>
