<div id="driverModal" class="modal" style="display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.4); z-index: 99999; align-items: center; justify-content: center; padding: 16px; box-sizing: border-box;" role="dialog" aria-modal="true" aria-labelledby="driverModalTitle">
    <div class="driver-modal-content" style="background: #ffffff; width: 100%; max-width: 380px; border-radius: 14px; padding: 22px; box-shadow: 0 20px 25px -5px rgba(0,0,0,0.1); text-align: left; position: relative; font-family: inherit; overflow: visible !important;">
        <button type="button" class="close-modal-btn" aria-label="Close driver assignment" onclick="closeDriverModal()" style="position: absolute; right: 14px; top: 14px; background: none; border: none; font-size: 18px; color: #94a3b8; cursor: pointer;">&times;</button>

        <h3 id="driverModalTitle" style="margin-top: 0; margin-bottom: 16px; font-size: 16px; color: #800000; font-weight: 700; border-bottom: 1px solid #f1f5f9; padding-bottom: 8px;">Assign Driver</h3>

        <form method="POST" id="assignDriverForm" style="margin: 0; display: flex; flex-direction: column; gap: 14px;" data-prevent-double-submit>
            @csrf

            <div style="display: flex; flex-direction: column; gap: 6px;">
                <label for="assign_driver_select" style="font-size: 12.5px; font-weight: 700; color: #475569;">Choose Available Courier</label>

                <select id="assign_driver_select" name="driver_id" style="width: 100%; padding: 10px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 14px; font-weight: 600; color: #1e293b; background: #ffffff; cursor: pointer; outline: none;" required>
                    <option value="">-- Select a Driver --</option>

                    @foreach ($drivers->where('status', 'available') as $driver)
                        <option value="{{ $driver->id }}">
                            [Available] &mdash; {{ $driver->user?->name ?? 'Driver' }} (Plate: {{ strtoupper((string) $driver->plate_number) }})
                        </option>
                    @endforeach

                    @foreach ($drivers->where('status', 'on_delivery') as $driver)
                        @php $currentDeliveryCount = (int) ($driver->active_deliveries_count ?? 0); @endphp
                        <option value="{{ $driver->id }}" style="color: #ea580c;">
                            [Busy] &mdash; {{ $driver->user?->name ?? 'Driver' }} (Delivering {{ $currentDeliveryCount }} {{ \Illuminate\Support\Str::plural('order', $currentDeliveryCount) }})
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="assign-action-wrapper" style="margin-top: 4px;">
                <button type="submit" class="modal-assign-btn" style="width: 100%; background: #2563eb; color: white; border: none; padding: 12px; border-radius: 8px; font-size: 14px; font-weight: 700; cursor: pointer;">
                    Confirm Rider
                </button>
            </div>
        </form>
    </div>
</div>
