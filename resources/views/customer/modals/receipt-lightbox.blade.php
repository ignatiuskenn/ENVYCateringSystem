<div
    id="customerReceiptModal"
    class="customer-receipt-lightbox"
    style="display: none;"
    role="dialog"
    aria-modal="true"
    aria-label="Receipt preview"
    onclick="closeReceiptModalWindow()"
>
    <div class="lightbox-wrapper-content" onclick="event.stopPropagation();">
        <button type="button" class="lightbox-close-x" aria-label="Close receipt preview" onclick="closeReceiptModalWindow()">&times;</button>
        <img id="lightboxReceiptImage" src="" alt="Payment or refund receipt slip" class="lightbox-receipt-img">
    </div>
</div>
