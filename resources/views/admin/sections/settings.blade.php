<div id="settings" class="dashboard-section" style="display:none; width: 100%; box-sizing: border-box;">
    <div class="settings-console-layout">
        <div class="settings-header-banner">
            <div class="settings-title-group">
                <h2 class="settings-heading-title">
                    <span class="settings-title-icon-badge">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="3"></circle><path d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 0 1 0 2.83 2 2 0 0 1-2.83 0l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 0 1-2 2 2 2 0 0 1-2-2v-.09A1.65 1.65 0 0 0 9 19.4a1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 0 1-2.83 0 2 2 0 0 1 0-2.83l.06-.06a1.65 1.65 0 0 0 .33-1.82 1.65 1.65 0 0 0-1.51-1H3a2 2 0 0 1-2-2 2 2 0 0 1 2-2h.09A1.65 1.65 0 0 0 4.6 9a1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 0 1 0-2.83 2 2 0 0 1 2.83 0l.06.06a1.65 1.65 0 0 0 1.82.33H9a1.65 1.65 0 0 0 1-1.51V3a2 2 0 0 1 2-2 2 2 0 0 1 2 2v.09a1.65 1.65 0 0 0 1 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 0 1 2.83 0 2 2 0 0 1 0 2.83l-.06.06a1.65 1.65 0 0 0-.33 1.82V9a1.65 1.65 0 0 0 1.51 1H21a2 2 0 0 1 2 2 2 2 0 0 1-2 2h-.09a1.65 1.65 0 0 0-1.51 1z"></path></svg>
                    </span>
                    Operational Console &amp; Store Settings
                </h2>
                <p class="settings-subheading-caption">Configure store details, payment gateways, kitchen daily capacity, and delivery courier zones</p>
            </div>
        </div>

        <div class="settings-two-col-grid">
            <div class="settings-surface-card">
                <div class="settings-card-header">
                    <div class="settings-card-identity">
                        <div class="settings-icon-avatar" style="background: #fdf2f2; border: 1px solid #fecaca;">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#800000" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"></path><polyline points="9 22 9 12 15 12 15 22"></polyline></svg>
                        </div>
                        <div class="settings-card-title-box">
                            <h3 class="settings-card-title">Store Identity &amp; Policies</h3>
                            <p class="settings-card-desc">Business details, order alert dispatch, and checkout policies</p>
                        </div>
                    </div>
                </div>

                <form method="POST" action="/admin/settings/business" class="settings-form-stack" data-prevent-double-submit>
                    @csrf

                    <div class="settings-input-group">
                        <label for="setting_business_name" class="settings-label">Catering Business Name</label>
                        <input type="text" id="setting_business_name" name="business_name" class="settings-input-field" placeholder="e.g., ILA ANJU FOODS" value="{{ $setting->business_name ?? '' }}" required>
                    </div>

                    <div class="settings-input-group">
                        <label for="setting_contact_number" class="settings-label">Contact Hotline Number</label>
                        <input type="text" id="setting_contact_number" name="contact_number" class="settings-input-field" placeholder="e.g., 0917-662-5430" value="{{ $setting->contact_number ?? '' }}">
                    </div>

                    <div class="settings-input-group">
                        <label for="setting_notification_email" class="settings-label">
                            Notification Dispatch Email
                            <span class="settings-label-helper">(Alert recipient)</span>
                        </label>
                        <input type="email" id="setting_notification_email" name="notification_email" class="settings-input-field" placeholder="e.g., manager@ilaanju.local" value="{{ $setting->notification_email ?? '' }}">
                        <span style="font-size: 11.5px; color: #64748b; font-weight: 500;">Order receipts and instant notification summaries are routed to this address.</span>
                    </div>

                    <div class="settings-input-group">
                        <label for="setting_business_address" class="settings-label">Physical Store Address</label>
                        <textarea id="setting_business_address" name="business_address" class="settings-input-field" placeholder="Complete Street, Barangay, Municipality location">{{ $setting->business_address ?? '' }}</textarea>
                    </div>

                    <div class="settings-input-group">
                        <label for="setting_checkout_policy" class="settings-label">
                            Live Checkout Policy Notice
                            <span class="settings-label-helper">(Visible to customers before checkout)</span>
                        </label>
                        <textarea id="setting_checkout_policy" name="checkout_policy_notice" class="settings-input-field" style="min-height: 95px;" placeholder="Specify catering cutoffs, advance deposit policies, or cancellation terms...">{{ $setting->checkout_policy_notice ?? '' }}</textarea>
                    </div>

                    <button type="submit" class="settings-primary-btn" style="margin-top: 4px;">
                        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" aria-hidden="true"><polyline points="20 6 9 17 4 12"></polyline></svg>
                        Save Store Information &amp; Policies
                    </button>
                </form>
            </div>

            <div class="settings-column-stack">
                <div class="settings-surface-card">
                    <div class="settings-card-header">
                        <div class="settings-card-identity">
                            <div class="settings-icon-avatar" style="background: #eff6ff; border: 1px solid #bfdbfe;">
                                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#2563eb" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="1" y="4" width="22" height="16" rx="2" ry="2"></rect><line x1="1" y1="10" x2="23" y2="10"></line></svg>
                            </div>
                            <div class="settings-card-title-box">
                                <h3 class="settings-card-title">GCash Payment Gateway</h3>
                                <p class="settings-card-desc">Mobile wallet details &amp; customer QR code payment</p>
                            </div>
                        </div>
                    </div>

                    <form method="POST" action="/admin/settings/gcash" enctype="multipart/form-data" class="settings-form-stack" data-prevent-double-submit>
                        @csrf

                        <div class="settings-input-group">
                            <label for="setting_gcash_name" class="settings-label">Registered GCash Account Name</label>
                            <input type="text" id="setting_gcash_name" name="gcash_name" class="settings-input-field" placeholder="e.g., JUAN D." value="{{ $setting->gcash_name ?? '' }}">
                        </div>

                        <div class="settings-input-group">
                            <label for="setting_gcash_number" class="settings-label">GCash Mobile Wallet Number</label>
                            <input type="text" id="setting_gcash_number" name="gcash_number" class="settings-input-field" placeholder="e.g., 0917 123 4567" value="{{ $setting->gcash_number ?? '' }}">
                        </div>

                        <div class="settings-input-group">
                            <label for="setting_gcash_qr" class="settings-label">Upload / Replace QR Code Image</label>
                            <input type="file" id="setting_gcash_qr" name="gcash_qr_image" accept="image/jpeg,image/png,image/webp" class="settings-input-field" style="padding: 7px 10px; font-size: 12.5px;">
                        </div>

                        @if ($setting && $setting->gcash_qr_image)
                            <div class="qr-display-box">
                                <img src="{{ asset('storage/' . $setting->gcash_qr_image) }}" alt="GCash QR Code" class="qr-thumbnail-img">
                                <div class="qr-status-info">
                                    <span style="font-size: 11px; font-weight: 700; color: #059669; background: #ecfdf5; border: 1px solid #a7f3d0; padding: 2px 8px; border-radius: 20px; display: inline-block; width: fit-content;">Active QR Code</span>
                                    <span style="font-size: 12px; font-weight: 600; color: #334155;">Customer Checkout Display</span>
                                    <span style="font-size: 11px; color: #64748b;">Scan-to-pay is active on customer checkout orders.</span>
                                </div>
                            </div>
                        @endif

                        <button type="submit" class="settings-primary-btn">
                            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" aria-hidden="true"><polyline points="20 6 9 17 4 12"></polyline></svg>
                            Update GCash Payment Profile
                        </button>
                    </form>
                </div>

                <div class="settings-surface-card">
                    <div class="settings-card-header">
                        <div class="settings-card-identity">
                            <div class="settings-icon-avatar" style="background: #fffbeb; border: 1px solid #fde68a;">
                                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#d97706" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="10"></circle><polyline points="12 6 12 12 16 14"></polyline></svg>
                            </div>
                            <div class="settings-card-title-box">
                                <h3 class="settings-card-title">Daily Kitchen Capacity</h3>
                                <p class="settings-card-desc">Safety ceiling for maximum orders processed per day</p>
                            </div>
                        </div>
                        <button type="button" class="settings-header-action-btn" onclick="openCapacityModal()">
                            Adjust Limit
                        </button>
                    </div>

                    <div class="capacity-stat-widget">
                        <div>
                            <span style="font-size: 11.5px; font-weight: 700; color: #64748b; text-transform: uppercase; letter-spacing: 0.5px;">Max Booking Cap</span>
                            <div class="capacity-number-badge">
                                {{ $setting?->dailyCapacity() ?? config('ilaanju.default_max_orders_per_day', 5) }}
                                <span>orders / day</span>
                            </div>
                        </div>
                        <div style="font-size: 12px; color: #475569; max-width: 240px; line-height: 1.4;">
                            Warns customers when daily kitchen capacity is reached.
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="settings-two-col-grid">
            <div class="settings-surface-card">
                <div class="settings-card-header">
                    <div class="settings-card-identity">
                        <div class="settings-icon-avatar" style="background: #ecfdf5; border: 1px solid #a7f3d0;">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#059669" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polygon points="1 6 1 22 8 18 16 22 23 18 23 2 16 6 8 2 1 6"></polygon><line x1="8" y1="2" x2="8" y2="18"></line><line x1="16" y1="6" x2="16" y2="22"></line></svg>
                        </div>
                        <div class="settings-card-title-box">
                            <h3 class="settings-card-title">Delivery Areas &amp; Logistics</h3>
                            <p class="settings-card-desc">Supported catering zones &amp; fixed courier delivery rates</p>
                        </div>
                    </div>
                    <button type="button" class="settings-header-action-btn" onclick="openAddAreaModal()">
                        Add Delivery Zone
                    </button>
                </div>

                <div class="settings-table-container">
                    <table class="settings-clean-table">
                        <thead>
                            <tr>
                                <th>Barangay / Zone Name</th>
                                <th>Courier Fee</th>
                                <th style="text-align: right;">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($deliveryAreas as $area)
                                @php
                                    $areaPayload = [
                                        'id' => $area->id,
                                        'area_name' => $area->area_name,
                                        'delivery_fee' => number_format((float) $area->delivery_fee, 2, '.', ''),
                                    ];
                                @endphp
                                <tr>
                                    <td style="color: #0f172a; font-weight: 700;">{{ $area->area_name }}</td>
                                    <td>
                                        @if ((float) $area->delivery_fee === 0.0)
                                            <span style="font-size: 11px; font-weight: 700; color: #059669; background: #ecfdf5; border: 1px solid #a7f3d0; padding: 3px 8px; border-radius: 6px;">
                                                Free Delivery
                                            </span>
                                        @else
                                            <span style="font-weight: 700; color: #1e293b; font-variant-numeric: tabular-nums;">
                                                &#8369;{{ number_format($area->delivery_fee, 2) }}
                                            </span>
                                        @endif
                                    </td>
                                    <td style="text-align: right;">
                                        <div style="display: inline-flex; align-items: center; gap: 6px;">
                                            <button type="button" class="settings-chip-btn settings-chip-edit area-edit-btn" data-area='@json($areaPayload)'>
                                                Edit
                                            </button>

                                            <form method="POST" action="/admin/delivery-areas/{{ $area->id }}/delete" style="margin: 0; display: inline;" onsubmit="return confirm('Remove {{ $area->area_name }} from delivery areas?');">
                                                @csrf
                                                <button type="submit" class="settings-chip-btn settings-chip-delete">
                                                    Delete
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="3" style="text-align: center; color: #94a3b8; padding: 28px; font-style: italic;">
                                        No delivery locations added yet. Click &ldquo;Add Delivery Zone&rdquo; above.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="settings-surface-card">
                <div class="settings-card-header">
                    <div class="settings-card-identity">
                        <div class="settings-icon-avatar" style="background: #fef2f2; border: 1px solid #fecaca;">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#dc2626" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect><line x1="16" y1="2" x2="16" y2="6"></line><line x1="8" y1="2" x2="8" y2="6"></line><line x1="3" y1="10" x2="21" y2="10"></line><line x1="10" y1="14" x2="14" y2="18"></line><line x1="14" y1="14" x2="10" y2="18"></line></svg>
                        </div>
                        <div class="settings-card-title-box">
                            <h3 class="settings-card-title">Calendar Blackouts</h3>
                            <p class="settings-card-desc">Lock dates to prevent customers from scheduling orders</p>
                        </div>
                    </div>
                    <button type="button" class="settings-header-action-btn" onclick="openBlackoutModal()">
                        Block Date
                    </button>
                </div>

                <div class="settings-table-container">
                    <table class="settings-clean-table">
                        <thead>
                            <tr>
                                <th>Locked Date</th>
                                <th>Transparency Reason Notice</th>
                                <th style="text-align: right;">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($blackoutDates as $bd)
                                <tr>
                                    <td>
                                        <span style="font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace; font-size: 11.5px; font-weight: 700; color: #800000; background: #fdf2f2; border: 1px solid #fecaca; padding: 3px 8px; border-radius: 6px;">
                                            {{ \Carbon\Carbon::parse($bd->blockout_date)->format('M d, Y') }}
                                        </span>
                                    </td>
                                    <td style="font-size: 12px; color: #475569; font-weight: 500;">
                                        {{ $bd->transparency_reason }}
                                    </td>
                                    <td style="text-align: right;">
                                        <form method="POST" action="/admin/settings/blackout/{{ $bd->id }}/delete" style="margin: 0; display: inline;">
                                            @csrf
                                            <button type="submit" class="settings-chip-btn settings-chip-unlock" title="Unlock date to allow bookings again">
                                                Unlock
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="3" style="text-align: center; color: #94a3b8; padding: 28px; font-style: italic;">
                                        No holiday dates blocked. Click &ldquo;Block Date&rdquo; above to enforce schedule lockouts.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
