<header class="admin-header">
    <div class="admin-brand">
        <img src="{{ asset('images/ilaanju.jpg') }}" alt="Ila Anju Foods" width="50" height="50">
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
        <span aria-hidden="true">{{ strtoupper(substr(auth()->user()->name, 0, 1)) }}</span>
    </button>
</header>
