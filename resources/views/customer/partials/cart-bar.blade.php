@if ($cartItems->count())
    <div class="cart-floating-bar">
        <div class="cart-info">
            <span class="cart-floating-icon" aria-hidden="true">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24">
                    <path d="M3 3h2l2.1 10.1a2 2 0 0 0 2 1.6h8.8a2 2 0 0 0 1.9-1.4L22 7H6"></path>
                    <circle cx="10" cy="20" r="1"></circle>
                    <circle cx="18" cy="20" r="1"></circle>
                </svg>
            </span>
            <span class="cart-floating-copy">
                <strong>{{ $cartItems->sum('quantity') }} {{ \Illuminate\Support\Str::plural('item', $cartItems->sum('quantity')) }}</strong>
                <span>&#8369;{{ number_format($cartTotal, 2) }}</span>
            </span>
        </div>

        <button type="button" class="review-order-btn" onclick="openCartModal()">
            View cart
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" aria-hidden="true">
                <path d="m9 18 6-6-6-6"></path>
            </svg>
        </button>
    </div>
@endif
