<div class="customer-header">
    <div class="customer-header-inner">
        <div class="brand-area">
            <span class="brand-logo-ring">
                <img src="{{ asset('images/ilaanju.jpg') }}" alt="Ila Anju Foods logo">
            </span>

            <span class="brand-copy">
                <h2>ILA ANJU FOODS</h2>
                <span class="brand-tagline">Catering &amp; Food House</span>
            </span>
        </div>

        <button type="button" class="profile-btn profile-avatar" onclick="showCustomerTab('profile', this)" aria-label="Open profile">
            <span aria-hidden="true">{{ strtoupper(substr(auth()->user()->name, 0, 1)) }}</span>
        </button>
    </div>
</div>
