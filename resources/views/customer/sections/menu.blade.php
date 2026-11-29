<div id="menuScreen">
    <section class="storefront-intro" aria-labelledby="storefrontTitle">
        <div class="storefront-intro-copy">
            <p class="storefront-eyebrow">Fresh from our kitchen</p>
            <h1 id="storefrontTitle">Good food, made for sharing.</h1>
            <p>Browse available trays, check serving sizes, and add items to your booking basket.</p>
        </div>
        <div class="storefront-item-count" aria-label="{{ $menuItems->count() }} menu items available">
            <strong>{{ $menuItems->count() }}</strong>
            <span>{{ \Illuminate\Support\Str::plural('dish', $menuItems->count()) }} to explore</span>
        </div>
    </section>

    <div class="customer-menu-tools">
        <div class="customer-search">
            <svg class="customer-search-icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" aria-hidden="true">
                <circle cx="11" cy="11" r="7"></circle>
                <path d="m20 20-4-4"></path>
            </svg>
            <input type="search" id="menuSearch" placeholder="Search dishes by name..." oninput="searchCustomerMenu()" aria-label="Search menu">
        </div>
        <div class="customer-menu-result-count" id="customerMenuResultCount" aria-live="polite">
            Showing {{ $menuItems->count() }} {{ \Illuminate\Support\Str::plural('dish', $menuItems->count()) }}
        </div>
    </div>

    <div class="category-tabs" role="group" aria-label="Filter menu by category">
        <button type="button" class="category-btn active" data-category="all" aria-pressed="true" onclick="filterCustomerMenu('all', this)">
            All
        </button>
        @foreach ($categories as $category)
            <button type="button" class="category-btn" data-category="{{ $category->slug }}" aria-pressed="false" onclick="filterCustomerMenu('{{ $category->slug }}', this)">
                {{ $category->name }}
            </button>
        @endforeach
    </div>

    <div class="customer-menu-list">
        @foreach ($menuItems as $item)
            <article
                class="customer-menu-card {{ !$item->status ? 'not-available' : '' }}"
                tabindex="0"
                role="button"
                aria-label="View details for {{ $item->name }}"
                data-category="{{ $item->category->slug ?? '' }}"
                data-name="{{ strtolower($item->name) }}"
                data-id="{{ $item->id }}"
                data-image="{{ $item->image_path ? asset('storage/' . $item->image_path) : asset('images/placeholder.svg') }}"
                data-title="{{ $item->name }}"
                data-capacity="{{ $item->capacity }}"
                data-description="{{ $item->description }}"
                data-price="{{ number_format((float) $item->price, 2, '.', '') }}"
                data-status="{{ $item->status ? '1' : '0' }}"
                onclick="openMenuDetailFromElement(this)"
                onkeydown="if(event.key==='Enter'||event.key===' '){event.preventDefault();openMenuDetailFromElement(this);}"
            >
                <div class="menu-card-img-container">
                    @if (!$item->status)
                        <div class="not-available-badge">NOT AVAILABLE</div>
                    @endif
                    <img
                        src="{{ $item->image_path ? asset('storage/' . $item->image_path) : asset('images/placeholder.svg') }}"
                        alt="{{ $item->name }}"
                        class="food-display-photo"
                        width="400"
                        height="300"
                        loading="lazy"
                        onerror="this.onerror=null;this.src='{{ asset('images/placeholder.svg') }}';"
                    >
                </div>

                <div class="customer-card-body">
                    <div class="card-meta-top">
                        <h2>{{ $item->name }}</h2>
                        <span class="customer-capacity">{{ $item->capacity }}</span>
                    </div>

                    <p class="menu-card-brief-desc">
                        {{ \Illuminate\Support\Str::limit($item->description, 52, '...') }}
                    </p>

                    <div class="card-meta-price-row">
                        <div class="customer-price">&#8369;{{ number_format($item->price, 2) }}</div>

                        @if ($item->status)
                            <form method="POST" action="/cart/add/{{ $item->id }}" class="card-add-form" data-prevent-double-submit>
                                @csrf
                                <button
                                    type="submit"
                                    class="add-cart-btn"
                                    aria-label="Add {{ $item->name }} to cart"
                                    onclick="event.stopPropagation();"
                                    onkeydown="event.stopPropagation();"
                                >
                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" aria-hidden="true">
                                        <path d="M12 5v14M5 12h14"></path>
                                    </svg>
                                    <span>Add</span>
                                </button>
                            </form>
                        @else
                            <span class="sold-out-gray-text">Not Available</span>
                        @endif
                    </div>
                </div>
            </article>
        @endforeach
    </div>

    <div class="customer-menu-empty" id="customerMenuEmpty" role="status" style="display: none;">
        <span class="customer-empty-icon" aria-hidden="true">
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24">
                <circle cx="11" cy="11" r="7"></circle>
                <path d="m20 20-4-4"></path>
            </svg>
        </span>
        <h2>No matching dishes</h2>
        <p>No dishes match your search or category filter. Clear your search or pick another category.</p>
    </div>
</div>
