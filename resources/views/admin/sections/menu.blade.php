<div id="menu" class="dashboard-section" style="display:none;">
    <div class="menu-wrapper">
        <div class="menu-section-heading">
            <div class="menu-section-title-group">
                <span class="menu-section-icon" aria-hidden="true">
                    <svg viewBox="0 0 24 24"><path d="M4 3v7a3 3 0 0 0 6 0V3M7 3v18M17 3v18M17 3a4 4 0 0 0-4 4v4h4"/></svg>
                </span>
                <div class="menu-section-title-copy">
                    <h2 class="menu-main-title">Menu Management</h2>
                    <p class="menu-section-caption">Organize your offerings, availability, and pricing.</p>
                </div>
            </div>
            <span class="menu-item-count">{{ $menuItems->count() }} {{ \Illuminate\Support\Str::plural('item', $menuItems->count()) }}</span>
        </div>

        <div class="menu-control-panel">
            <div class="category-filter-heading">
                <span>Browse categories</span>
                <span>Choose a category to filter items</span>
            </div>
            <div class="category-scroll-row" role="group" aria-label="Filter menu by category">
                <button type="button" class="menu-filter filter-pill-btn active" aria-pressed="true" onclick="filterMenu('all', this)">
                    <span>All categories</span>
                    <span class="filter-pill-count">{{ $menuItems->count() }}</span>
                </button>

                @foreach ($categories as $cat)
                    <button type="button" class="menu-filter filter-pill-btn" aria-pressed="false" onclick="filterMenu('{{ strtolower(trim($cat->slug)) }}', this)">
                        <span>{{ $cat->name }}</span>
                        <span class="filter-pill-count">{{ $menuItems->where('category_id', $cat->id)->count() }}</span>
                    </button>
                @endforeach
            </div>
            <p id="menuFilterSummary" class="menu-filter-summary" aria-live="polite">
                Showing <strong>{{ $menuItems->count() }}</strong> {{ \Illuminate\Support\Str::plural('item', $menuItems->count()) }}
            </p>

            <div class="menu-utility-bar">
                <input type="search" id="menuSearch" class="search-input-field" placeholder="Search menu item by name..." oninput="searchMenu()" aria-label="Search menu items">

                <div class="menu-utility-actions">
                    <button type="button" class="add-product-action-btn menu-add-category-btn" onclick="openAddCategoryModal()">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 448 512" style="width: 13px; height: 13px; fill: currentColor; margin-right: 2px;" aria-hidden="true"><path d="M256 80c0-17.7-14.3-32-32-32s-32 14.3-32 32V224H48c-17.7 0-32 14.3-32 32s14.3 32 32 32H192V432c0 17.7 14.3 32 32 32s32-14.3 32-32V288H400c17.7 0 32-14.3 32-32s-14.3-32-32-32H256V80z"/></svg>
                        Add Category
                    </button>

                    <button type="button" class="add-product-action-btn" onclick="openAddModal()">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 448 512" style="width: 13px; height: 13px; fill: #ffffff;" aria-hidden="true"><path d="M256 80c0-17.7-14.3-32-32-32s-32 14.3-32 32V224H48c-17.7 0-32 14.3-32 32s14.3 32 32 32H192V432c0 17.7 14.3 32 32 32s32-14.3 32-32V288H400c17.7 0 32-14.3 32-32s-14.3-32-32-32H256V80z"/></svg>
                        Add Menu Item
                    </button>
                </div>
            </div>
        </div>

        <div class="menu-cards-grid-matrix">
            @forelse ($menuItems as $item)
                @php
                    $menuPayload = [
                        'id' => $item->id,
                        'category_id' => $item->category_id,
                        'name' => $item->name,
                        'description' => $item->description,
                        'capacity' => $item->capacity,
                        'price' => number_format((float) $item->price, 2, '.', ''),
                    ];
                @endphp

                <div class="premium-menu-card" data-category="{{ strtolower(trim($item->category?->slug ?? '')) }}">
                    <div class="menu-card-hero-frame">
                        <img
                            src="{{ $item->image_path ? asset('storage/' . $item->image_path) : asset('images/placeholder.svg') }}"
                            alt="{{ $item->name }}"
                            width="400"
                            height="260"
                            loading="lazy"
                            onerror="this.onerror=null;this.src='{{ asset('images/placeholder.svg') }}';"
                        >
                    </div>

                    <div class="menu-card-inner-body">
                        <div class="menu-meta-badge-row">
                            <span class="menu-category-tag">{{ $item->category?->name ?? 'Uncategorized' }}</span>

                            <form method="POST" action="/admin/menu/{{ $item->id }}/toggle" style="margin:0; padding:0;">
                                @csrf
                                <div class="menu-availability {{ $item->status ? 'is-available' : 'is-unavailable' }}">
                                    <span>{{ $item->status ? 'Available' : 'Hidden' }}</span>
                                    <label class="ios-switch" title="{{ $item->status ? 'Hide item' : 'Make item available' }}">
                                        <input type="checkbox" aria-label="{{ $item->status ? 'Hide' : 'Make available' }} {{ $item->name }}" onchange="this.form.submit()" {{ $item->status ? 'checked' : '' }}>
                                        <span class="ios-slider"></span>
                                    </label>
                                </div>
                            </form>
                        </div>

                        <h3 class="menu-item-h3-title">{{ $item->name }}</h3>

                        <ul class="premium-inclusions-list">
                            @foreach (explode("\n", (string) $item->description) as $line)
                                @if (trim($line) !== '')
                                    <li>{{ trim($line) }}</li>
                                @endif
                            @endforeach
                        </ul>

                        <div class="menu-serving-pax-line">
                            <svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="9" cy="8" r="3"/><path d="M3 20v-1a6 6 0 0 1 12 0v1M16 5.5a3 3 0 0 1 0 5.8M18 14a5 5 0 0 1 3 4.6V20"/></svg>
                            Capacity: {{ $item->capacity }}
                        </div>
                        <div class="menu-bold-price-tag">&#8369;{{ number_format($item->price, 2) }}</div>

                        <div class="menu-action-footer-row">
                            <button type="button" class="menu-solid-edit-trigger menu-edit-btn" data-menu-item='@json($menuPayload)'>
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512" style="width: 12px; height: 12px; fill: currentColor;" aria-hidden="true"><path d="M471.6 21.7c-21.9-21.9-57.3-21.9-79.2 0L362.3 51.7l97.9 97.9 30.1-30.1c21.9-21.9 21.9-57.3 0-79.2L471.6 21.7zm-299.2 220c-6.1 6.1-10.8 13.6-13.5 21.9l-29.6 88.8c-2.9 8.6-.6 18.1 5.8 24.6s15.9 8.7 24.6 5.8l88.8-29.6c8.2-2.8 15.7-7.4 21.9-13.5L437.7 172.3 339.8 74.4 172.4 241.7zM96 64C43 64 0 107 0 160V416c0 53 43 96 96 96H352c53 0 96-43 96-96V320c0-17.7-14.3-32-32-32s-32 14.3-32 32v96c0 17.7-14.3 32-32 32H96c-17.7 0-32-14.3-32-32V160c0-17.7 14.3-32 32-32h96c17.7 0 32-14.3 32-32s-14.3-32-32-32H96z"/></svg>
                                Edit Item
                            </button>
                        </div>
                    </div>
                </div>
            @empty
                <div class="menu-empty-state" role="status">
                    <strong style="display: block; margin-bottom: 5px; color: #1C1917;">No menu items yet</strong>
                    Add a menu item to start building your offerings.
                </div>
            @endforelse

            <div id="menuFilterEmpty" class="menu-filter-empty" role="status">
                No menu items match this category and search.
            </div>
        </div>
    </div>
</div>
