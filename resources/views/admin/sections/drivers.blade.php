<div id="drivers" class="dashboard-section" style="display:none;">
    <div class="drivers-workspace">
        <div class="driver-registration-card">
            <div class="drivers-card-heading">
                <span class="drivers-heading-icon" aria-hidden="true">
                    <svg viewBox="0 0 24 24"><path d="M12 5v14M5 12h14"/></svg>
                </span>
                <div class="drivers-heading-copy">
                    <h3>Register New Driver</h3>
                    <p>Create a driver account and add them to your fleet.</p>
                </div>
            </div>

            <form method="POST" action="/admin/drivers" class="driver-registration-form" data-prevent-double-submit>
                @csrf

                <div>
                    <label for="driver_reg_name">Rider Full Name</label>
                    <input type="text" id="driver_reg_name" name="name" placeholder="Driver full name" required>
                </div>

                <div>
                    <label for="driver_reg_email">Email Address (Login ID)</label>
                    <input type="email" id="driver_reg_email" name="email" placeholder="driver@example.com" required>
                </div>

                <div style="display: flex; flex-direction: column; gap: 4px; position: relative; width: 100%;">
                    <label for="registrationDriverPassword">Account Password</label>
                    <div style="position: relative; display: flex; align-items: center; width: 100%;">
                        <input type="password" name="password" id="registrationDriverPassword" placeholder="Minimum 6 characters" style="padding-right: 48px; width: 100%; box-sizing: border-box;" required>
                        <button type="button" onclick="toggleDriverPasswordVisibility()" id="passwordToggleBtn" aria-label="Toggle password visibility" aria-pressed="false" style="position: absolute; right: 2px; background: none; border: none; cursor: pointer; padding: 0; margin: 0; display: flex; align-items: center; justify-content: center; width: 44px; height: 42px;">
                            <svg id="eyeWithSlashIcon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" style="width: 18px; height: 18px; fill: none; stroke: #5C544E; stroke-width: 2; stroke-linecap: round; stroke-linejoin: round;" aria-hidden="true">
                                <path d="M9.88 9.88a3 3 0 1 0 4.24 4.24"></path>
                                <path d="M10.73 5.08A10.43 10.43 0 0 1 12 5c7 0 10 7 10 7a13.16 13.16 0 0 1-1.67 2.68"></path>
                                <path d="M6.61 6.61A13.52 13.52 0 0 0 2 12s3 7 10 7a9.74 9.74 0 0 0 5.39-1.61"></path>
                                <line x1="2" y1="2" x2="22" y2="22"></line>
                            </svg>
                            <svg id="eyeOpenIcon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" style="width: 18px; height: 18px; fill: none; stroke: #5C544E; stroke-width: 2; stroke-linecap: round; stroke-linejoin: round; display: none;" aria-hidden="true">
                                <path d="M1 12s3-7 10-7 10 7 10 7-3 7-10 7-10-7-10-7z"></path>
                                <circle cx="12" cy="12" r="3"></circle>
                            </svg>
                        </button>
                    </div>
                </div>

                <div>
                    <label for="driver_reg_phone">Contact Mobile Number</label>
                    <input type="tel" id="driver_reg_phone" name="phone_number" placeholder="09XX XXX XXXX" required>
                </div>

                <div>
                    <label for="driver_reg_plate">Motorcycle Plate Number</label>
                    <input type="text" id="driver_reg_plate" name="plate_number" placeholder="Plate or MV file number" required>
                </div>

                <button type="submit" class="driver-submit-btn">
                    <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 5v14M5 12h14"/></svg>
                    Register Driver Account
                </button>
            </form>
        </div>

        <div class="drivers-fleet-panel">
            <div class="drivers-fleet-heading">
                <div class="drivers-card-heading" style="margin: 0; padding: 0; border: 0;">
                    <span class="drivers-heading-icon" aria-hidden="true">
                        <svg viewBox="0 0 24 24"><circle cx="5.5" cy="16.5" r="3.5"/><circle cx="18.5" cy="16.5" r="3.5"/><path d="m8.5 16.5 3-7h4l3 7M9.5 13.5h7M13 9.5l-2-3H8"/></svg>
                    </span>
                    <div class="drivers-heading-copy">
                        <h3>Your Drivers</h3>
                        <p>Manage availability and delivery activity.</p>
                    </div>
                </div>
                <span class="drivers-count-badge">{{ $drivers->count() }} {{ \Illuminate\Support\Str::plural('driver', $drivers->count()) }}</span>
            </div>

            <div class="drivers-grid">
                @forelse ($drivers as $driver)
                    @php
                        $driverPayload = [
                            'id' => $driver->id,
                            'name' => $driver->user?->name ?? '',
                            'phone' => $driver->phone_number ?? '',
                            'plate' => $driver->plate_number ?? '',
                        ];
                    @endphp

                    <div class="driver-card">
                        <div>
                            <div class="driver-card-header">
                                <div class="driver-avatar" style="display: flex; align-items: center; justify-content: center;">
                                    {{ strtoupper(substr($driver->user?->name ?? 'D', 0, 1)) }}
                                </div>
                                <div class="driver-identity">
                                    <strong class="driver-name">{{ $driver->user?->name ?? 'Unassigned User' }}</strong>
                                    <span class="driver-id">ID: #DR-00{{ $driver->id }}</span>
                                </div>

                                <span class="driver-status-badge" style="color: {{ $driver->status === 'available' ? '#065F46' : ($driver->status === 'on_delivery' ? '#92400E' : '#991B1B') }}; background: {{ $driver->status === 'available' ? '#ECFDF5' : ($driver->status === 'on_delivery' ? '#FEF3C7' : '#FEF2F2') }};">
                                    <svg viewBox="0 0 8 8" aria-hidden="true"><circle cx="4" cy="4" r="4"/></svg>
                                    {{ $driver->status === 'available' ? 'Available' : ($driver->status === 'on_delivery' ? 'On Delivery' : 'Off Duty') }}
                                </span>
                            </div>

                            <div class="driver-details-grid">
                                <div class="driver-detail-item">
                                    <span class="driver-detail-label">Phone</span>
                                    <strong class="driver-detail-value">{{ $driver->phone_number ?? 'None' }}</strong>
                                </div>
                                <div class="driver-detail-item">
                                    <span class="driver-detail-label">Plate number</span>
                                    <strong class="driver-detail-value" style="text-transform: uppercase;">{{ $driver->plate_number }}</strong>
                                </div>
                                <div class="driver-detail-item">
                                    <span class="driver-detail-label">Deliveries today</span>
                                    <strong class="driver-detail-value">{{ $driver->completed_today_count ?? $driver->daily_deliveries }}</strong>
                                </div>
                                <div class="driver-detail-item">
                                    <span class="driver-detail-label">Total deliveries</span>
                                    <strong class="driver-detail-value driver-total-value">{{ $driver->total_deliveries }}</strong>
                                </div>
                            </div>

                            <div class="driver-attendance-control">
                                <span>Attendance status</span>
                                <form method="POST" action="/admin/drivers/{{ $driver->id }}/toggle-status?tab=drivers" style="margin: 0; padding: 0;">
                                    @csrf
                                    <select name="status" aria-label="Attendance status for {{ $driver->user?->name ?? 'driver' }}" onchange="this.form.submit()" style="color: {{ $driver->status === 'available' ? '#065F46' : ($driver->status === 'on_delivery' ? '#92400E' : '#991B1B') }};">
                                        <option value="available" @selected($driver->status === 'available')>Available</option>
                                        <option value="on_delivery" @selected($driver->status === 'on_delivery') disabled>On Delivery</option>
                                        <option value="inactive" @selected($driver->status === 'inactive')>Absent (Off-Duty)</option>
                                    </select>
                                </form>
                            </div>
                        </div>

                        <div class="driver-card-actions">
                            <button type="button" class="driver-edit-btn" data-driver='@json($driverPayload)' style="flex: 1; min-height: 44px; border: 1px solid #7D7168; background: #ffffff; border-radius: 8px; padding: 8px; font-size: 12.5px; font-weight: 700; color: #1C1917; cursor: pointer; display: inline-flex; align-items: center; justify-content: center; gap: 6px;">
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512" style="width: 13px; height: 13px; fill: currentColor;" aria-hidden="true"><path d="M471.6 21.7c-21.9-21.9-57.3-21.9-79.2 0L362.3 51.7l97.9 97.9 30.1-30.1c21.9-21.9 21.9-57.3 0-79.2L471.6 21.7zm-299.2 220c-6.1 6.1-10.8 13.6-13.5 21.9l-29.6 88.8c-2.9 8.6-.6 18.1 5.8 24.6s15.9 8.7 24.6 5.8l88.8-29.6c8.2-2.8 15.7-7.4 21.9-13.5L437.7 172.3 339.8 74.4 172.4 241.7zM96 64C43 64 0 107 0 160V416c0 53 43 96 96 96H352c53 0 96-43 96-96V320c0-17.7-14.3-32-32-32s-32 14.3-32 32v96c0 17.7-14.3 32-32 32H96c-17.7 0-32-14.3-32-32V160c0-17.7 14.3-32 32-32h96c17.7 0 32-14.3 32-32s-14.3-32-32-32H96z"/></svg>
                                Edit
                            </button>

                            <form method="POST" action="/admin/drivers/{{ $driver->id }}/delete?tab=drivers" onsubmit="return confirm('Are you sure you want to remove this driver account permanently?')" style="flex: 1; margin: 0; padding: 0; display: flex;">
                                @csrf
                                <button type="submit" style="width: 100%; min-height: 44px; border: 1px solid #FECACA; background: #FEF2F2; border-radius: 8px; padding: 8px; font-size: 12.5px; font-weight: 700; color: #991B1B; cursor: pointer; display: inline-flex; align-items: center; justify-content: center; gap: 6px;">
                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 448 512" style="width: 12px; height: 12px; fill: currentColor;" aria-hidden="true"><path d="M135.2 17.7L128 32H32C14.3 32 0 46.3 0 64S14.3 96 32 96H416c17.7 0 32-14.3 32-32s-14.3-32-32-32H320l-7.2-14.3C307.4 6.8 296.3 0 284.2 0H163.8c-12.1 0-23.2 6.8-28.6 17.7zM416 128H32L53.2 467c1.6 25.3 22.6 45 47.9 45H346.9c25.3 0 46.3-19.7 47.9-45L416 128z"/></svg>
                                    Delete
                                </button>
                            </form>
                        </div>
                    </div>
                @empty
                    <div class="drivers-empty-state" role="status">
                        <strong style="display: block; margin-bottom: 5px; color: #1C1917;">No drivers yet</strong>
                        Register your first driver using the form to get your fleet started.
                    </div>
                @endforelse
            </div>
        </div>
    </div>
</div>
