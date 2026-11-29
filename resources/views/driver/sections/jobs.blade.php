<div class="driver-container" id="driverJobsSection">
    @php
        $statusLabel = match ($driver->status) {
            'available' => 'Available',
            'on_delivery' => 'On Delivery',
            default => 'Off Duty',
        };
        $statusClass = match ($driver->status) {
            'available' => 'is-available',
            'on_delivery' => 'is-on-delivery',
            default => 'is-inactive',
        };
    @endphp

    <div class="duty-status-card">
        <div class="duty-driver-meta">
            <div class="driver-avatar">{{ strtoupper(substr($driver->user?->name ?? 'D', 0, 1)) }}</div>
            <div>
                <strong class="duty-driver-name">{{ $driver->user?->name ?? 'Driver' }}</strong>
                <span class="duty-driver-plate">Plate: <span>{{ $driver->plate_number }}</span></span>
            </div>
        </div>

        <span class="status-pill {{ $statusClass }}">
            <span class="status-dot" aria-hidden="true"></span>
            {{ $statusLabel }}
        </span>
    </div>

    <div class="stats-row">
        <div class="stat-box">
            <span class="stat-label">Deliveries Today</span>
            <strong class="stat-value">{{ $deliveriesTodayCount }}</strong>
        </div>
        <div class="stat-box">
            <span class="stat-label">Overall Deliveries</span>
            <strong class="stat-value stat-value-brand">{{ $driver->total_deliveries }}</strong>
        </div>
    </div>

    @forelse ($activeJobs as $job)
        <div class="active-job-card">
            <div class="job-header">
                <span class="job-badge-active">Active Delivery</span>
                <span class="job-tracking-chip">#{{ $job->tracking_number }}</span>
            </div>

            <div class="job-details-stack">
                <div class="job-info-card">
                    <span class="info-label">Customer Name</span>
                    <strong class="info-value-lg">{{ $job->customerDisplayName() }}</strong>
                </div>

                <div class="job-info-card job-info-phone">
                    <span class="info-label">Contact Phone</span>
                    <a href="tel:{{ $job->customerDisplayPhone() }}" class="job-phone-link">
                        {{ $job->customerDisplayPhone() }}
                    </a>
                </div>

                <div class="job-info-card job-info-address">
                    <span class="info-label">Delivery Street Address</span>
                    <p class="job-address-text">{{ $job->address }}</p>
                </div>

                @if ($job->landmark)
                    <div class="job-info-card job-info-landmark">
                        <span class="info-label">Landmark Reference</span>
                        <p class="job-landmark-text">{{ $job->landmark }}</p>
                    </div>
                @endif

                <div class="items-checklist-tray">
                    <span class="section-title">Menu Order Summary</span>
                    @foreach ($job->items as $item)
                        <div class="checklist-item">
                            <span>{{ $item->item_name }}</span>
                            <strong>x{{ $item->quantity }}</strong>
                        </div>
                    @endforeach
                </div>

                <div class="job-fee-banner">
                    <span>Collect Delivery Fee (Cash):</span>
                    <strong>&#8369;{{ number_format($job->delivery_fee, 2) }}</strong>
                </div>

                <div class="job-proof-section">
                    <span class="section-title">Required Proof of Delivery</span>

                    <form method="POST" action="/driver/orders/{{ $job->id }}/complete" id="mobileFulfillmentForm_{{ $job->id }}" data-prevent-double-submit>
                        @csrf
                        <input type="hidden" name="compressed_photo" id="compressedPhotoDataValue_{{ $job->id }}">
                        <input type="file" accept="image/*" capture="environment" id="deviceCameraShutterInput_{{ $job->id }}" class="sr-only" aria-label="Capture delivery proof photo" onchange="processAndCompressRiderPhoto(this, {{ $job->id }})">

                        <button type="button" class="camera-trigger-btn" id="shutterTriggerBtn_{{ $job->id }}" onclick="document.getElementById('deviceCameraShutterInput_{{ $job->id }}').click()">
                            Take Delivery Proof Photo
                        </button>

                        <div id="proofPhotoPreviewCard_{{ $job->id }}" class="proof-preview-card" style="display: none;">
                            <img id="previewImageImageFrame_{{ $job->id }}" src="" alt="Delivery proof preview" width="400" height="240">
                            <div id="compressionStatsLabel_{{ $job->id }}" class="compression-stats-label">Image ready for upload</div>
                        </div>

                        <button type="submit" class="submit-delivery-btn" id="finalFulfillmentSubmitBtn_{{ $job->id }}" disabled>
                            Confirm Order Delivered
                        </button>
                    </form>
                </div>
            </div>
        </div>
    @empty
        <div class="waiting-jobs-card" role="status">
            <strong>No Active Dispatch Assigned</strong>
            <p>You are caught up. New delivery jobs assigned by the kitchen admin will appear here automatically.</p>
        </div>
    @endforelse

    <div class="completed-today-section">
        <span class="section-title">Your Completed Deliveries Today</span>
        <div class="completed-today-list">
            @forelse ($completedToday as $pastJob)
                <div class="completed-job-row">
                    <div>
                        <strong>{{ $pastJob->customerDisplayName() }}</strong>
                        <span>#{{ $pastJob->tracking_number }} &bull; {{ $pastJob->updated_at->format('h:i A') }}</span>
                    </div>
                    <span class="completed-fee-badge">&#8369;{{ number_format($pastJob->delivery_fee, 2) }} Cash</span>
                </div>
            @empty
                <div class="completed-empty-row">No completed deliveries recorded yet for today.</div>
            @endforelse
        </div>
    </div>
</div>
