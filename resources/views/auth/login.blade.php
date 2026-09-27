<x-guest-layout>
    <!-- Session Status -->
    <x-auth-session-status
        class="mb-4"
        :status="session('status')" />

    <form method="POST" action="{{ route('login') }}">
        @csrf

        <div>
            <x-input-label
                for="email"
                value="Email Address" />

            <x-text-input
                id="email"
                class="block mt-1 w-full"
                type="email"
                name="email"
                :value="old('email')"
                required
                autofocus />
        </div>

        <!-- PASSWORD FIELD WITH INTEGRATED SVG LINE EYE TOGGLE -->
        <div class="mt-4">
            <x-input-label for="password" value="Password" />

            <div style="position: relative; display: flex; align-items: center; width: 100%;">
                <x-text-input
                    id="password"
                    class="block mt-1 w-full"
                    type="password"
                    name="password"
                    style="padding-right: 44px;"
                    required />
                
                <button type="button" onclick="toggleLoginPasswordVisibility('password', this)" style="position: absolute; right: 12px; bottom: 10px; background: none; border: none; cursor: pointer; padding: 0; margin: 0; display: flex; align-items: center; justify-content: center; height: auto;" title="Show password letters">
                    <!-- Eye With Slash Vector (Visible on Load) -->
                    <svg class="slash-icon" xmlns="http://w3.org" viewBox="0 0 24 24" style="width: 18px; height: 18px; fill: none; stroke: #64748b; stroke-width: 2; stroke-linecap: round; stroke-linejoin: round; display: block;">
                        <path d="M9.88 9.88a3 3 0 1 0 4.24 4.24"></path>
                        <path d="M10.73 5.08A10.43 10.43 0 0 1 12 5c7 0 10 7 10 7a13.16 13.16 0 0 1-1.67 2.68"></path>
                        <path d="M6.61 6.61A13.52 13.52 0 0 0 2 12s3 7 10 7a9.74 9.74 0 0 0 5.39-1.61"></path>
                        <line x1="2" y1="2" x2="22" y2="22"></line>
                    </svg>
                    <!-- Eye Open Vector (Hidden on Load) -->
                    <svg class="open-icon" xmlns="http://w3.org" viewBox="0 0 24 24" style="width: 18px; height: 18px; fill: none; stroke: #64748b; stroke-width: 2; stroke-linecap: round; stroke-linejoin: round; display: none;">
                        <path d="M1 12s3-7 10-7 10 7 10 7-3 7-10 7-10-7-10-7z"></path>
                        <circle cx="12" cy="12" r="3"></circle>
                    </svg>
                </button>
            </div>
        </div>

        <!-- Flat Inline Remember Me Layout -->
        <div
            style="
                margin-top: 25px;
                display: flex;
                align-items: center;
                justify-content: center;
                gap: 10px;
                width: 100%;
            ">

            <input
                type="checkbox"
                id="remember_me"
                name="remember"
                style="
                    margin: 0;
                    cursor: pointer;
                    width: 16px;
                    height: 16px;
                ">

            <label 
                for="remember_me" 
                style="
                    font-size: 14px; 
                    color: #333; 
                    cursor: pointer;
                    user-select: none;
                    white-space: nowrap !important;
                    display: inline-block;
                ">
                Remember Me
            </label>

        </div>

        @if (Route::has('password.request'))

            <div
                style="
                    text-align:center;
                    margin-top:15px;
                ">

                <a
                    href="{{ route('password.request') }}"
                    style="
                        color:#800000;
                        font-weight:600;
                        text-decoration:none;
                    ">

                    Forgot Password?

                </a>

            </div>

        @endif

        <div
            style="
                margin-top:20px;
                text-align:center;
            ">

            <button
                type="submit"
                class="btn-maroon"
                style="width:100%;">

                Login

            </button>

        </div>

        <div
            class="auth-link"
            style="
                margin-top:15px;
            ">

            <a href="{{ route('register') }}">

                Create New Account

            </a>

        </div>

    </form>

    <!-- JavaScript Visibility Switcher Engine -->
    <script>
        /**
         * Toggles the login password field attribute between text and hidden password dots.
         * Toggles the line-stroke SVG path indicators instantly to manage visibility states.
         */
        function toggleLoginPasswordVisibility(inputId, buttonElement) {
            const loginInputField = document.getElementById(inputId);
            if (!loginInputField) return;

            const slashIcon = buttonElement.querySelector('.slash-icon');
            const openIcon  = buttonElement.querySelector('.open-icon');

            if (loginInputField.type === "password") {
                loginInputField.type = "text";
                if (slashIcon) slashIcon.style.display = 'none';
                if (openIcon)  openIcon.style.display = 'block';
            } else {
                loginInputField.type = "password";
                if (slashIcon) slashIcon.style.display = 'block';
                if (openIcon)  openIcon.style.display = 'none';
            }
        }
    </script>

</x-guest-layout>
