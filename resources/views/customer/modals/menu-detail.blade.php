<div
    id="menuDetailModal"
    class="menu-detail-modal"
    role="dialog"
    aria-modal="true"
    aria-labelledby="detailName"
    onclick="if (event.target === this) closeMenuDetail();"
>
    <div class="menu-detail-content">
        <button type="button" class="close-detail-btn" aria-label="Close dish details" onclick="closeMenuDetail()">&times;</button>

        <div class="modal-image-wrapper">
            <div id="modalBadgetContainer" class="not-available-badge" style="display: none;">NOT AVAILABLE</div>
            <img id="detailImage" class="menu-detail-image" src="{{ asset('images/placeholder.svg') }}" alt="Dish preview" width="440" height="220">
        </div>

        <h2 id="detailName"></h2>
        <div id="detailCapacity" class="detail-capacity"></div>
        <div id="detailDescription" class="detail-description"></div>
        <div id="detailPrice" class="detail-price"></div>

        <form id="detailCartForm" method="POST" data-prevent-double-submit>
            @csrf
            <button type="submit" class="detail-cart-btn">Add To Cart</button>
        </form>
    </div>
</div>
