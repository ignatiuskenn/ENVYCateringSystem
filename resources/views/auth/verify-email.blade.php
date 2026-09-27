<x-guest-layout>

    <!-- Central Explanatory Warning Message Text Container -->
    <div style="font-size: 13.5px; color: #475569; line-height: 1.5; text-align: justify; margin-bottom: 20px; font-weight: 500;">
        {{ __("Thanks for signing up! Before getting started, could you verify your email address by clicking on the link we just emailed to you? Kindly check in your spam folder if you can't find it. If you didn't receive the email, we will gladly send you another.") }}
    </div>

    <!-- Global System Notification Toast Banner Alert Layer -->
    @if (session('status') == 'verification-link-sent')
        <div style="background: #d1fae5; border: 1px solid #a7f3d0; color: #065f46; padding: 12px 14px; border-radius: 8px; font-size: 12.5px; font-weight: 700; margin-bottom: 20px; line-height: 1.4; text-align: left;">
            ✅ {{ __('A new verification link has been sent to the email address you provided during registration.') }}
        </div>
    @endif

    <!-- SYMMETRICAL FULL-WIDTH LAYOUT STACKS FOR BUTTON INTERACTIONS -->
    <div style="display: flex; flex-direction: column; gap: 12px; width: 100%; box-sizing: border-box;">
        
        <!-- 1. RESEND ACTION FORM BUTTON -->
        <form method="POST" action="{{ route('verification.send') }}" style="margin: 0; padding: 0; width: 100%;">
            @csrf
            <button type="submit" class="btn-maroon" style="width: 100%; font-weight: 700; padding: 12px; border-radius: 8px; font-size: 13.5px; cursor: pointer;">
                {{ __('Resend Verification Email') }}
            </button>
        </form>

        <!-- 2. SOFT RED SIGN-OUT BACKOUT BUTTON -->
        <form method="POST" action="{{ route('logout') }}" style="margin: 0; padding: 0; width: 100%;">
            @csrf
            <button type="submit" style="width: 100%; border: 1.5px solid #fca5a5; background: #fff5f5; color: #b91c1c; font-weight: 800; padding: 12px; border-radius: 8px; cursor: pointer; font-size: 13.5px; display: flex; align-items: center; justify-content: center; box-sizing: border-box; transition: background 0.15s ease;" onmouseover="this.style.background='#ffe4e4'" onmouseout="this.style.background='#fff5f5'">
                <svg xmlns="http://w3.org" viewBox="0 0 512 512" style="width: 13px; height: 13px; fill: #b91c1c; margin-right: 6px; display: inline-block; vertical-align: middle;">
                    <path d="M377.9 105.9L500.7 228.7c7.2 7.2 11.3 17.1 11.3 27.3s-4.1 20.1-11.3 27.3L377.9 406.1c-6.4 6.4-15 9.9-24 9.9c-18.7 0-33.9-15.2-33.9-33.9l0-62.1-128 0c-17.7 0-32-14.3-32-32l0-64c0-17.7 14.3-32 32-32l128 0 0-62.1c0-18.7 15.2-33.9 33.9-33.9c9 0 17.6 3.6 24 9.9zM160 96L96 96c-17.7 0-32 14.3-32 32l0 256c0 17.7 14.3 32 32 32l64 0c17.7 0 32 14.3 32 32s-14.3 32-32 32l-64 0c-53 0-96-43-96-96L0 128C0 75 43 32 96 32l64 0c17.7 0 32 14.3 32 32s-14.3 32-32 32z"/>
                </svg>
                {{ __('Log Out of Session') }}
            </button>
        </form>

    </div>
</x-guest-layout>
