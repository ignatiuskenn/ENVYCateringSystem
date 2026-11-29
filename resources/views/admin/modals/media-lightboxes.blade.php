<div id="receiptModal" class="modal" style="display: none;" onclick="if (event.target === this) closeReceiptModal();" role="dialog" aria-modal="true" aria-label="GCash payment receipt">
    <div class="modal-content receipt-modal-content">
        <button type="button" class="close-modal-btn" aria-label="Close receipt preview" onclick="closeReceiptModal()">&times;</button>
        <h3>GCash Payment Receipt</h3>
        <div class="receipt-image-box">
            <img id="modalImage" src="" alt="GCash payment receipt">
        </div>
    </div>
</div>

<div id="deliveryProofModal" class="modal" style="display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(28,25,23,0.65); z-index: 999999; align-items: center; justify-content: center; padding: 16px; box-sizing: border-box;" onclick="if (event.target === this) closeDeliveryProofModal();" role="dialog" aria-modal="true" aria-label="Delivery confirmation proof">
    <div style="background: #ffffff; width: 100%; max-width: 420px; border-radius: 14px; padding: 18px; box-shadow: 0 25px 50px -12px rgba(0,0,0,0.25); text-align: center; position: relative; font-family: inherit;">
        <button type="button" class="close-modal-btn" aria-label="Close delivery proof" onclick="closeDeliveryProofModal()">&times;</button>

        <h3 style="margin-top: 4px; margin-bottom: 14px; font-size: 14px; color: #800000; font-weight: 700; text-align: left; border-bottom: 1px solid #f1f5f9; padding-bottom: 8px; padding-right: 44px;">
            Delivery Confirmation: <span id="proofTrackingLabel" style="color: #4A4440; font-family: monospace;">#ILA</span>
        </h3>

        <div style="background: #F6F2EC; border-radius: 8px; border: 1px solid #DDD5CC; overflow: hidden; display: flex; align-items: center; justify-content: center; width: 100%; min-height: 250px; max-height: 450px;">
            <img id="proofImageTarget" src="" alt="Rider delivery proof" style="width: 100%; height: auto; object-fit: contain; display: block;">
        </div>
    </div>
</div>
