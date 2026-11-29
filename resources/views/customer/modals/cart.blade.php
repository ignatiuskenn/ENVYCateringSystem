<div
    id="cartModal"
    class="cart-modal"
    role="dialog"
    aria-modal="true"
    aria-labelledby="cartModalTitle"
    onclick="if (event.target === this) closeCartModal();"
>
    <div class="cart-modal-content">
        <div class="cart-modal-header">
            <div>
                <span class="cart-modal-eyebrow">Your selection</span>
                <h3 id="cartModalTitle">Your cart</h3>
                <p>{{ $cartItems->sum('quantity') }} {{ \Illuminate\Support\Str::plural('item', $cartItems->sum('quantity')) }} in your cart</p>
            </div>

            <button type="button" class="close-modal-btn" aria-label="Close cart" onclick="closeCartModal()">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" aria-hidden="true">
                    <path d="m18 6-12 12M6 6l12 12"></path>
                </svg>
            </button>
        </div>

        @if ($cartItems->isNotEmpty())
            <div class="cart-modal-items">
                @foreach ($cartItems as $item)
                    @php
                        $unitPrice = (float) ($item->menuItem?->price ?? 0);
                        $lineSubtotal = \App\Support\Money::multiply($unitPrice, (int) $item->quantity);
                    @endphp
                    <div class="cart-item">
                        <img
                            class="cart-item-image"
                            src="{{ $item->menuItem?->image_path ? asset('storage/' . $item->menuItem->image_path) : asset('images/placeholder.svg') }}"
                            alt="{{ $item->menuItem?->name ?? 'Menu item' }}"
                            width="82"
                            height="82"
                            loading="lazy"
                            onerror="this.onerror=null;this.src='{{ asset('images/placeholder.svg') }}';"
                        >

                        <div class="cart-item-details">
                            <div class="cart-item-name">{{ $item->menuItem?->name ?? 'Unavailable Item' }}</div>
                            <div class="cart-item-price">&#8369;{{ number_format($unitPrice, 2) }} each</div>
                            <div class="cart-item-subtotal">Subtotal: &#8369;{{ number_format((float) $lineSubtotal, 2) }}</div>

                            <div class="cart-controls">
                                <form method="POST" action="/cart/decrease/{{ $item->id }}">
                                    @csrf
                                    <button type="submit" class="qty-btn" aria-label="Decrease quantity of {{ $item->menuItem?->name ?? 'item' }}">&minus;</button>
                                </form>

                                <span class="qty-number">{{ $item->quantity }}</span>

                                <form method="POST" action="/cart/increase/{{ $item->id }}">
                                    @csrf
                                    <button type="submit" class="qty-btn" aria-label="Increase quantity of {{ $item->menuItem?->name ?? 'item' }}">+</button>
                                </form>

                                <form method="POST" action="/cart/remove/{{ $item->id }}">
                                    @csrf
                                    <button type="submit" class="remove-btn" aria-label="Remove {{ $item->menuItem?->name ?? 'item' }} from cart">
                                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" class="trash-icon" aria-hidden="true">
                                            <path d="M3 6h18M8 6V4h8v2m3 0-.9 14H5.9L5 6m5 4v6m4-6v6" />
                                        </svg>
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="cart-modal-footer">
                <div class="cart-modal-total">
                    <span>Subtotal</span>
                    <strong>&#8369;{{ number_format($cartTotal, 2) }}</strong>
                </div>
                <p class="cart-modal-note">Delivery fees, if applicable, are calculated at checkout.</p>

                <button type="button" class="proceed-checkout-btn" onclick="closeCartModal(); showCustomerTab('checkout');">
                    Continue to checkout
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" aria-hidden="true">
                        <path d="m9 18 6-6-6-6"></path>
                    </svg>
                </button>
            </div>
        @else
            <div class="cart-empty-state">
                <span class="cart-empty-icon" aria-hidden="true">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24">
                        <path d="M3 3h2l2.1 10.1a2 2 0 0 0 2 1.6h8.8a2 2 0 0 0 1.9-1.4L22 7H6"></path>
                        <circle cx="10" cy="20" r="1"></circle>
                        <circle cx="18" cy="20" r="1"></circle>
                    </svg>
                </span>
                <h4>Your cart is empty</h4>
                <p>Add a dish from the menu and it will show up here.</p>
                <button type="button" class="proceed-checkout-btn" onclick="closeCartModal()">Explore the menu</button>
            </div>
        @endif
    </div>
</div>
