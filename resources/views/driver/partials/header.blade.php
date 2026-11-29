<header class="app-header">
    <div class="driver-header-brand">
        <img src="{{ asset('images/ilaanju.jpg') }}" alt="Ila Anju Foods logo" width="48" height="48" class="driver-header-logo">
        <div class="driver-header-copy">
            <h1>Ila Anju Foods</h1>
            <p>Courier Dispatch</p>
        </div>
    </div>

    <button
        type="button"
        class="driver-header-avatar"
        aria-label="Toggle driver profile"
        onclick="toggleDriverProfileTab()"
    >
        <span aria-hidden="true">{{ strtoupper(substr(auth()->user()->name, 0, 1)) }}</span>
    </button>
</header>
