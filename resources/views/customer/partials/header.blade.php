<header class="customer-header">
    <div class="customer-header-inner">
        <div class="brand-area">
            <span class="brand-logo-ring">
                <img src="{{ asset('images/ilaanju.jpg') }}" alt="Ila Anju Foods logo" width="44" height="44">
            </span>

            <span class="brand-copy">
                <span class="brand-title-text">ILA ANJU FOODS</span>
                <span class="brand-tagline">Catering &amp; Food House</span>
            </span>
        </div>

        <button type="button" class="profile-btn profile-avatar" onclick="showCustomerTab('profile', this)" aria-label="Open customer profile">
            <span aria-hidden="true">{{ strtoupper(substr(auth()->user()->name, 0, 1)) }}</span>
        </button>
    </div>
</header>
