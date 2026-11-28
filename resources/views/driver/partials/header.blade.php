<header class="app-header">
    <div class="driver-header-brand">
        <img src="{{ asset('images/ilaanju.jpg') }}" alt="Ila Anju Foods" class="driver-header-logo">
        <div class="driver-header-copy">
            <h1>ILA ANJU FOODS</h1>
            <p>Dispatch Panel</p>
        </div>
    </div>

    <button
        type="button"
        class="driver-header-avatar"
        aria-label="Toggle driver profile"
        onclick="toggleDriverProfileTab()"
    >
        {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
    </button>
</header>
