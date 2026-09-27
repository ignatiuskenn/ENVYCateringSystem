<x-guest-layout>
    <form method="POST" action="{{ route('register') }}" style="max-width: 420px; margin: 0 auto; padding: 0 5px;">
        @csrf

        <!-- 🚀 ROW 1: Tight Side-by-Side Name & Phone -->
        <div style="display: flex; flex-wrap: wrap; gap: 10px; margin-bottom: 8px;">
            <div style="flex: 1; min-width: 180px;">
                <x-input-label for="name" value="Full Name" style="font-size: 12px; margin: 0;" />
                <input
                    id="name"
                    type="text"
                    name="name"
                    placeholder="e.g., Juan Dela Cruz"
                    value="{{ old('name') }}"
                    required
                    autofocus
                    style="width: 100%; height: 36px; padding: 6px 10px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 13px; margin-top: 2px; box-sizing: border-box;"
                />
            </div>

            <div style="flex: 1; min-width: 180px;">
                <x-input-label for="phone" value="Phone Number" style="font-size: 12px; margin: 0;" />
                <input
                    id="phone"
                    type="text"
                    name="phone"
                    placeholder="e.g., 0912 345 6789"
                    value="{{ old('phone') }}"
                    required
                    style="width: 100%; height: 36px; padding: 6px 10px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 13px; margin-top: 2px; box-sizing: border-box;"
                />
            </div>
        </div>

        <!-- ROW 2: Shortened Address Textarea -->
        <div style="margin-bottom: 8px;">
            <x-input-label for="address" value="Address" style="font-size: 12px; margin: 0;" />
            <textarea
                name="address"
                rows="2"
                placeholder="e.g., Street Name, Barangay, City, Province"
                style="width: 100%; height: 50px; padding: 8px 10px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 13px; margin-top: 2px; box-sizing: border-box; resize: none;"
                required
            >{{ old('address') }}</textarea>
        </div>

        <!-- ROW 3: Compact Email Field -->
        <div style="margin-bottom: 8px;">
            <x-input-label for="email" value="Email Address" style="font-size: 12px; margin: 0;" />
            <input
                id="email"
                type="email"
                name="email"
                placeholder="e.g., johndoe@gmail.com"
                value="{{ old('email') }}"
                required
                style="width: 100%; height: 36px; padding: 6px 10px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 13px; margin-top: 2px; box-sizing: border-box;"
            />
        </div>

        <!-- 🚀 ROW 4: Side-by-Side Secure Passwords with Eye Toggles -->
        <div style="display: flex; flex-wrap: wrap; gap: 10px; margin-bottom: 14px;">
            <div style="flex: 1; min-width: 180px;">
                <x-input-label for="password" value="Password" style="font-size: 12px; margin: 0;" />
                <div style="position: relative; display: flex; align-items: center; width: 100%;">
                    <input
                        id="password"
                        type="password"
                        name="password"
                        placeholder="Minimum 8 Characters"
                        required 
                        style="width: 100%; height: 36px; padding: 6px 36px 6px 10px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 13px; margin-top: 2px; box-sizing: border-box;"
                    />
                    <button type="button" onclick="toggleRegisterPasswordVisibility('password', this)" style="position: absolute; right: 10px; top: 11px; background: none; border: none; cursor: pointer; padding: 0; display: flex; align-items: center; justify-content: center;" title="Show password">
                        <svg class="slash-icon" xmlns="http://w3.org" viewBox="0 0 24 24" style="width: 16px; height: 16px; fill: none; stroke: #64748b; stroke-width: 2; stroke-linecap: round; stroke-linejoin: round; display: block;">
                            <path d="M9.88 9.88a3 3 0 1 0 4.24 4.24"></path>
                            <path d="M10.73 5.08A10.43 10.43 0 0 1 12 5c7 0 10 7 10 7a13.16 13.16 0 0 1-1.67 2.68"></path>
                            <path d="M6.61 6.61A13.52 13.52 0 0 0 2 12s3 7 10 7a9.74 9.74 0 0 0 5.39-1.61"></path>
                            <line x1="2" y1="2" x2="22" y2="22"></line>
                        </svg>
                        <svg class="open-icon" xmlns="http://w3.org" viewBox="0 0 24 24" style="width: 16px; height: 16px; fill: none; stroke: #64748b; stroke-width: 2; stroke-linecap: round; stroke-linejoin: round; display: none;">
                            <path d="M1 12s3-7 10-7 10 7 10 7-3 7-10 7-10-7-10-7z"></path>
                            <circle cx="12" cy="12" r="3"></circle>
                        </svg>
                    </button>
                </div>
            </div>

            <div style="flex: 1; min-width: 180px;">
                <x-input-label for="password_confirmation" value="Confirm Password" style="font-size: 12px; margin: 0;" />
                <div style="position: relative; display: flex; align-items: center; width: 100%;">
                    <input
                        id="password_confirmation"
                        type="password"
                        name="password_confirmation"
                        placeholder="Re-enter your Password"
                        required 
                        style="width: 100%; height: 36px; padding: 6px 36px 6px 10px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 13px; margin-top: 2px; box-sizing: border-box;"
                    />
                    <button type="button" onclick="toggleRegisterPasswordVisibility('password_confirmation', this)" style="position: absolute; right: 10px; top: 11px; background: none; border: none; cursor: pointer; padding: 0; display: flex; align-items: center; justify-content: center;" title="Show password">
                        <svg class="slash-icon" xmlns="http://w3.org" viewBox="0 0 24 24" style="width: 16px; height: 16px; fill: none; stroke: #64748b; stroke-width: 2; stroke-linecap: round; stroke-linejoin: round; display: block;">
                            <path d="M9.88 9.88a3 3 0 1 0 4.24 4.24"></path>
                            <path d="M10.73 5.08A10.43 10.43 0 0 1 12 5c7 0 10 7 10 7a13.16 13.16 0 0 1-1.67 2.68"></path>
                            <path d="M6.61 6.61A13.52 13.52 0 0 0 2 12s3 7 10 7a9.74 9.74 0 0 0 5.39-1.61"></path>
                            <line x1="2" y1="2" x2="22" y2="22"></line>
                        </svg>
                        <svg class="open-icon" xmlns="http://w3.org" viewBox="0 0 24 24" style="width: 16px; height: 16px; fill: none; stroke: #64748b; stroke-width: 2; stroke-linecap: round; stroke-linejoin: round; display: none;">
                            <path d="M1 12s3-7 10-7 10 7 10 7-3 7-10 7-10-7-10-7z"></path>
                            <circle cx="12" cy="12" r="3"></circle>
                        </svg>
                    </button>
                </div>
            </div>
        </div>

        <!-- Action Submission Section -->
        <div style="text-align: center;">
            <button type="submit" class="btn-maroon" style="width: 100%; height: 38px; font-weight: 700; font-size: 13.5px; border-radius: 8px;">
                Register Account
            </button>

            <div class="auth-link" style="margin-top: 10px; font-size: 13px;">
                <a href="{{ route('login') }}" style="color: #800000; text-decoration: none; font-weight: 600;">
                    Already Registered? Login Here
                </a>
            </div>
        </div>
    </form>

    <!-- JavaScript Visibility Switcher Engine -->
    <script>
        /**
         * Toggles the target registration password field types independently.
         * Toggles the corresponding eye state SVGs on click to prevent customer typos.
         */
        function toggleRegisterPasswordVisibility(inputId, buttonElement) {
            const registerInputField = document.getElementById(inputId);
            if (!registerInputField) return;

            const slashIcon = buttonElement.querySelector('.slash-icon');
            const openIcon  = buttonElement.querySelector('.open-icon');

            if (registerInputField.type === "password") {
                registerInputField.type = "text";
                if (slashIcon) slashIcon.style.display = 'none';
                if (openIcon)  openIcon.style.display = 'block';
            } else {
                registerInputField.type = "password";
                if (slashIcon) slashIcon.style.display = 'block';
                if (openIcon)  openIcon.style.display = 'none';
            }
        }
    </script>

</x-guest-layout>
