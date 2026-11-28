<div class="admin-header">
    <div class="admin-brand">
        <img src="{{ asset('images/ilaanju.jpg') }}" alt="ILA ANJU">
        <div>
            <h1>ILA ANJU FOODS</h1>
            <p>Administration Panel</p>
        </div>
    </div>

    <button
        type="button"
        class="profile-avatar"
        aria-label="Open admin profile"
        onclick="showSection('profile')">
        {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
    </button>
</div>
