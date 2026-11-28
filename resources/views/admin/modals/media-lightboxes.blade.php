<div id="receiptModal" class="modal" style="display: none;" onclick="if (event.target === this) closeReceiptModal();" role="dialog" aria-modal="true" aria-label="GCash payment receipt">
    <div class="modal-content receipt-modal-content">
        <button type="button" class="close-modal-btn" aria-label="Close receipt preview" onclick="closeReceiptModal()">&times;</button>
        <h3>GCash Payment Receipt</h3>
        <div class="receipt-image-box">
            <img id="modalImage" src="" alt="GCash Receipt">
        </div>
    </div>
</div>

<div id="deliveryProofModal" style="display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.6); z-index: 999999; align-items: center; justify-content: center; padding: 16px; box-sizing: border-box;" onclick="if (event.target === this) closeDeliveryProofModal();" role="dialog" aria-modal="true" aria-label="Delivery confirmation proof">
    <div style="background: #ffffff; width: 100%; max-width: 420px; border-radius: 14px; padding: 16px; box-shadow: 0 25px 50px -12px rgba(0,0,0,0.25); text-align: center; position: relative; font-family: inherit;">
        <button type="button" aria-label="Close delivery proof" onclick="closeDeliveryProofModal()" style="position: absolute; right: 14px; top: 14px; background: #f1f5f9; border: none; border-radius: 50%; width: 28px; height: 28px; font-size: 16px; color: #475569; cursor: pointer; display: flex; align-items: center; justify-content: center; font-weight: 700;">&times;</button>

        <h3 style="margin-top: 4px; margin-bottom: 14px; font-size: 14px; color: #800000; font-weight: 700; text-align: left; border-bottom: 1px solid #f1f5f9; padding-bottom: 8px;">
            Delivery Confirmation: <span id="proofTrackingLabel" style="color: #475569; font-family: monospace;">#ILA</span>
        </h3>

        <div style="background: #f8fafc; border-radius: 8px; border: 1px solid #e2e8f0; overflow: hidden; display: flex; align-items: center; justify-content: center; width: 100%; min-height: 250px; max-height: 450px;">
            <img id="proofImageTarget" src="" alt="Rider delivery proof" style="width: 100%; height: auto; object-fit: contain; display: block;">
        </div>
    </div>
</div>
