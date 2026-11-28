<div id="profile" class="dashboard-section" style="display: none; flex-direction: column; gap: 20px; width: 100%; box-sizing: border-box; text-align: left;">
    <div style="background: #ffffff; border: 1px solid #e2e8f0; border-left: 6px solid #800000; padding: 20px; border-radius: 12px; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.01); display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 12px; box-sizing: border-box; width: 100%;">
        <div>
            <span style="font-size: 11px; font-weight: 900; background: #800000; color: #ffffff; padding: 4px 10px; border-radius: 20px; text-transform: uppercase; letter-spacing: 0.5px;">Master Account Security</span>
            <h2 style="margin: 6px 0 2px 0; font-size: 22px; font-weight: 800; color: #0f172a;">{{ auth()->user()->name }}</h2>
            <span style="font-size: 13px; color: #64748b; font-weight: 500;">Admin Username: <strong style="font-family: monospace; color: #334155;">{{ auth()->user()->email }}</strong></span>
        </div>
        <div style="background: #f0fdf4; border: 1px solid #bbf7d0; padding: 10px 14px; border-radius: 8px; display: flex; align-items: center; gap: 6px;">
            <span style="display: inline-block; width: 8px; height: 8px; background: #16a34a; border-radius: 50%;"></span>
            <strong style="font-size: 13.5px; color: #16a34a; font-weight: 800; text-transform: uppercase; letter-spacing: 0.5px;">Admin Connected</strong>
        </div>
    </div>

    <div style="display: flex; gap: 20px; width: 100%; flex-wrap: wrap; box-sizing: border-box;">
        <div style="flex: 1; min-width: 300px; background: #ffffff; border: 1px solid #e2e8f0; border-radius: 14px; padding: 22px; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.01); box-sizing: border-box; display: flex; flex-direction: column; justify-content: space-between;">
            <div>
                <h3 style="margin-top: 0; margin-bottom: 4px; font-size: 15px; color: #800000; font-weight: 800; text-transform: uppercase; letter-spacing: 0.5px;">Admin Profile Information</h3>
                <p style="margin: 0 0 18px 0; font-size: 12.5px; color: #64748b; line-height: 1.4; font-weight: 500;">Update your name and your login email address here.</p>

                <form method="POST" action="/admin/profile/update-identity" style="margin: 0; display: flex; flex-direction: column; gap: 14px;" data-prevent-double-submit>
                    @csrf
                    <div style="display: flex; flex-direction: column; gap: 5px;">
                        <label for="admin_profile_name" style="font-size: 12px; font-weight: 700; color: #475569;">Admin Name</label>
                        <input type="text" id="admin_profile_name" name="name" style="width:100%; padding:11px; border:1px solid #cbd5e1; border-radius:8px; font-size:14px; font-weight:600; box-sizing:border-box;" value="{{ auth()->user()->name }}" required autocomplete="off">
                    </div>

                    <div style="display: flex; flex-direction: column; gap: 5px;">
                        <label for="admin_profile_email" style="font-size: 12px; font-weight: 700; color: #475569;">System Login Username (Email)</label>
                        <input type="email" id="admin_profile_email" name="email" style="width:100%; padding:11px; border:1px solid #cbd5e1; border-radius:8px; font-size:14px; font-weight:600; box-sizing:border-box;" value="{{ auth()->user()->email }}" required autocomplete="off">
                    </div>

                    <button type="submit" style="background: #800000; color: #ffffff; font-weight: 700; border: none; padding: 12px; border-radius: 8px; cursor: pointer; font-size: 13.5px; transition: background 0.15s ease; width: 100%; margin-top: 6px;">Save Profile Info</button>
                </form>
            </div>
        </div>

        <div style="flex: 1; min-width: 300px; background: #ffffff; border: 1px solid #e2e8f0; border-radius: 14px; padding: 22px; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.01); box-sizing: border-box;">
            <h3 style="margin-top: 0; margin-bottom: 4px; font-size: 15px; color: #800000; font-weight: 800; text-transform: uppercase; letter-spacing: 0.5px;">Change Password</h3>
            <p style="margin: 0 0 18px 0; font-size: 12.5px; color: #64748b; line-height: 1.4; font-weight: 500;">Change your secret login password here to keep your account safe.</p>

            <form method="POST" action="/admin/profile/update-password" style="margin: 0; display: flex; flex-direction: column; gap: 14px;" data-prevent-double-submit>
                @csrf
                <x-password-field id="current_password" name="current_password" label="Current Password" placeholder="••••••••" autocomplete="current-password" required />
                <x-password-field id="new_password" name="new_password" label="New Password" placeholder="Minimum 8 characters" autocomplete="new-password" required />
                <x-password-field id="new_password_confirmation" name="new_password_confirmation" label="Confirm New Password" placeholder="Re-type new password" autocomplete="new-password" required />

                <button type="submit" style="background: #800000; color: #ffffff; font-weight: 700; border: none; padding: 12px; border-radius: 8px; cursor: pointer; margin-top: 6px; font-size: 13.5px; transition: background 0.15s ease; width: 100%;">Update Password</button>
            </form>
        </div>
    </div>

    <div style="margin-top: 18px; padding-top: 14px; border-top: 1px dashed #cbd5e1; width: 100%;">
        <form action="{{ route('logout') }}" method="POST" style="margin: 0; width: 100%;">
            @csrf
            <button type="submit" style="width: 100%; border: 1.5px solid #fca5a5; background: #fff5f5; color: #b91c1c; font-weight: 800; padding: 11px; border-radius: 8px; cursor: pointer; font-size: 13px; display: flex; align-items: center; justify-content: center; gap: 8px; box-sizing: border-box; transition: background 0.15s ease;">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512" style="width: 14px; height: 14px; fill: #b91c1c;" aria-hidden="true">
                    <path d="M377.9 105.9L500.7 228.7c7.2 7.2 11.3 17.1 11.3 27.3s-4.1 20.1-11.3 27.3L377.9 406.1c-6.4 6.4-15 9.9-24 9.9c-18.7 0-33.9-15.2-33.9-33.9l0-62.1-128 0c-17.7 0-32-14.3-32-32l0-64c0-17.7 14.3-32 32-32l128 0 0-62.1c0-18.7 15.2-33.9 33.9-33.9c9 0 17.6 3.6 24 9.9zM160 96L96 96c-17.7 0-32 14.3-32 32l0 256c0 17.7 14.3 32 32 32l64 0c17.7 0 32 14.3 32 32s-14.3 32-32 32l-64 0c-53 0-96-43-96-96L0 128C0 75 43 32 96 32l64 0c17.7 0 32 14.3 32 32s-14.3 32-32 32z"/>
                </svg>
                Logout
            </button>
        </form>
    </div>
</div>
