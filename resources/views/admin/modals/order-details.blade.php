<div id="orderDetailsModal" class="modal" style="display: none;" onclick="if (event.target === this) closeOrderDetailsModal();" role="dialog" aria-modal="true" aria-labelledby="modalOrderTracking">
    <div class="modal-content order-full-details-card" style="position: relative;">
        <div class="details-modal-header" style="display: flex; justify-content: space-between; align-items: flex-start; border-bottom: 1px solid #EAE2D8; padding-bottom: 12px; margin-bottom: 16px;">
            <div class="header-left-meta" style="display: flex; flex-direction: column; gap: 4px; text-align: left;">
                <h3 id="modalOrderTracking" style="margin: 0; font-size: 18px; color: #800000; font-weight: 700;"></h3>
                <small id="modalOrderDate" style="font-size: 12px; color: #5C544E;"></small>
            </div>
            <button type="button" class="close-modal-btn modal-text-close-btn" aria-label="Close order details" onclick="closeOrderDetailsModal()">&times;</button>
        </div>

        <div class="details-vertical-stack" style="display: flex; flex-direction: column; gap: 20px;">
            <div class="details-block">
                <h4 style="margin-top: 0; margin-bottom: 12px; font-size: 13px; font-weight: 700; color: #1C1917; text-align: left; text-transform: uppercase; letter-spacing: 0.5px; border-bottom: 2px solid #F6F2EC; padding-bottom: 4px;">Customer Information</h4>
                <div class="data-grid-rows" style="display: flex; flex-direction: column; gap: 10px;">
                    <div class="grid-row" style="display: flex; justify-content: space-between; font-size: 13.5px;"><span style="color: #5C544E;">Name:</span><strong id="modalCustomerName" style="color: #1C1917; text-align: right;"></strong></div>
                    <div class="grid-row" style="display: flex; justify-content: space-between; font-size: 13.5px;"><span style="color: #5C544E;">Phone:</span><strong id="modalCustomerPhone" style="color: #1C1917; text-align: right;"></strong></div>
                    <div class="grid-row" style="display: flex; justify-content: space-between; font-size: 13.5px;"><span style="color: #5C544E;">Address:</span><strong id="modalCustomerAddress" style="color: #1C1917; text-align: right; max-width: 65%; word-wrap: break-word;"></strong></div>
                    <div class="grid-row" style="display: flex; justify-content: space-between; font-size: 13.5px;"><span style="color: #5C544E;">Landmark:</span><strong id="modalCustomerLandmark" style="color: #1C1917; text-align: right;"></strong></div>
                    <div class="grid-row" style="display: flex; justify-content: space-between; font-size: 13.5px;"><span style="color: #5C544E;">Event Date:</span><strong id="modalCustomerDate" style="color: #1C1917; text-align: right;"></strong></div>
                    <div class="grid-row" style="display: flex; justify-content: space-between; font-size: 13.5px;"><span style="color: #5C544E;">Event Time:</span><strong id="modalCustomerTime" style="color: #1C1917; text-align: right;"></strong></div>
                </div>
            </div>

            <div class="details-block">
                <h4 style="margin-top: 0; margin-bottom: 12px; font-size: 13px; font-weight: 700; color: #1C1917; text-align: left; text-transform: uppercase; letter-spacing: 0.5px; border-bottom: 2px solid #F6F2EC; padding-bottom: 4px;">Order Items</h4>
                <div id="modalItemsList" class="items-list-stack" style="display: flex; flex-direction: column; gap: 12px; max-height: 200px; overflow-y: auto;"></div>
            </div>

            <div class="details-block summary-block" style="display: flex; flex-direction: column; gap: 8px;">
                <div class="summary-row-item" style="display: flex; justify-content: space-between; font-size: 14px; color: #4A4440;">
                    <span>Food Subtotal</span>
                    <span id="modalSubtotal"></span>
                </div>
                <div class="summary-row-item" style="display: flex; justify-content: space-between; font-size: 14px; color: #4A4440;">
                    <span>Delivery Fee</span>
                    <span id="modalDeliveryFee"></span>
                </div>
                <div class="total-summary-row" style="display: flex; justify-content: space-between; align-items: center; margin-top: 6px; padding-top: 10px; border-top: 1px solid #DDD5CC; font-size: 16px; font-weight: 700; color: #800000;">
                    <span>Total</span>
                    <span id="modalGrandTotal"></span>
                </div>
            </div>

            <div id="modalDynamicFooter" class="modal-split-footer" style="display: none; gap: 12px; width: 100%; margin-top: 15px; flex-direction: column; box-sizing: border-box;">
                <div id="newOrderActions" style="display: none; width: 100%; flex-direction: column; gap: 12px;">
                    <div style="display: flex; gap: 12px; width: 100%;">
                        <form method="POST" id="modalAcceptForm" style="flex: 1; margin: 0; padding: 0; display: flex;" data-prevent-double-submit>
                            @csrf
                            <button type="submit" class="modal-accept-btn" style="width: 100%; min-height: 44px; border: none; border-radius: 8px; padding: 0 12px; font-size: 13px; font-weight: 700; background: #15803D; color: #ffffff; cursor: pointer; display: inline-flex; align-items: center; justify-content: center; gap: 6px; white-space: nowrap;">
                                Accept
                            </button>
                        </form>
                        <button type="button" class="modal-reject-btn" onclick="toggleRejectionFields()" style="flex: 1; min-height: 44px; border: none; border-radius: 8px; padding: 0 12px; font-size: 13px; font-weight: 700; background: #B91C1C; color: #ffffff; cursor: pointer; display: inline-flex; align-items: center; justify-content: center; gap: 6px; white-space: nowrap;">
                            Reject
                        </button>
                    </div>

                    <form method="POST" id="modalRejectForm" enctype="multipart/form-data" style="display: none; flex-direction: column; gap: 12px; background: #F6F2EC; padding: 14px; border-radius: 8px; border: 1px solid #DDD5CC; margin-top: 5px;" data-prevent-double-submit>
                        @csrf
                        <h4 style="margin: 0; font-size: 13px; color: #1C1917; text-align: left;">Select Rejection Reason:</h4>

                        <div style="display: flex; flex-direction: column; gap: 8px; text-align: left;">
                            <label style="display: flex; align-items: center; gap: 8px; min-height: 36px; font-size: 13px; cursor: pointer; color: #1C1917; font-weight: 600;">
                                <input type="radio" name="rejection_type" value="fake" checked onclick="handleRejectionTypeChange('fake')">
                                Fake / Unverified Receipt
                            </label>
                            <label style="display: flex; align-items: center; gap: 8px; min-height: 36px; font-size: 13px; cursor: pointer; color: #1C1917; font-weight: 600;">
                                <input type="radio" name="rejection_type" value="full" onclick="handleRejectionTypeChange('full')">
                                Event Date Fully Booked (Issue Refund)
                            </label>
                        </div>

                        <div id="simultaneousRefundFields" style="display: none; flex-direction: column; gap: 10px; border-top: 1px dashed #7D7168; padding-top: 10px; margin-top: 5px;">
                            <div style="display: flex; flex-direction: column; gap: 4px; text-align: left;">
                                <label for="refundRefInput" style="font-size: 12px; font-weight: 700; color: #4A4440;">Refund GCash Ref Number</label>
                                <input type="text" name="refund_reference_number" id="refundRefInput" placeholder="13-digit GCash reference" style="min-height: 44px; padding: 8px 12px; border: 1px solid #7D7168; border-radius: 6px; font-size: 13px; width: 100%; box-sizing: border-box;">
                            </div>
                            <div style="display: flex; flex-direction: column; gap: 4px; text-align: left;">
                                <label for="refundImgInput" style="font-size: 12px; font-weight: 700; color: #4A4440;">Upload Refund Screenshot</label>
                                <input type="file" name="refund_receipt_image" id="refundImgInput" accept="image/jpeg,image/png,image/webp" style="font-size: 12px; color: #4A4440;">
                            </div>
                        </div>

                        <button type="submit" style="width: 100%; min-height: 44px; border: none; border-radius: 6px; padding: 11px; font-size: 13px; font-weight: 700; background: #B91C1C; color: #ffffff; cursor: pointer; margin-top: 5px;">
                            Confirm Rejection &amp; Process
                        </button>
                    </form>
                </div>

                <div id="preparingOrderActions" style="display: none; width: 100%; gap: 12px; align-items: stretch;">
                    <form method="POST" id="modalReadyForm" style="flex: 1; margin: 0; padding: 0; display: flex;" data-prevent-double-submit>
                        @csrf
                        <button type="submit" class="modal-ready-btn" style="width: 100%; min-height: 44px; border: none; border-radius: 8px; padding: 0 12px; font-size: 13px; font-weight: 700; background: #15803D; color: #ffffff; cursor: pointer; display: inline-flex; align-items: center; justify-content: center; gap: 6px; white-space: nowrap;">
                            Mark As Ready
                        </button>
                    </form>
                </div>

                <div id="readyOrderActions" style="display: none; width: 100%; gap: 12px; align-items: stretch;">
                    <button type="button" id="modalReadyAssignBtn" class="modal-assign-btn" style="flex: 1; min-height: 44px; border: none; border-radius: 8px; padding: 0 12px; font-size: 13px; font-weight: 700; background: #1D4ED8; color: #ffffff; cursor: pointer; display: inline-flex; align-items: center; justify-content: center; gap: 6px; white-space: nowrap;">
                        Assign Driver
                    </button>

                    <form method="POST" id="modalDeliveryForm" style="flex: 1; margin: 0; padding: 0; display: flex;" data-prevent-double-submit>
                        @csrf
                        <button type="submit" id="modalStartDeliveryBtn" class="modal-delivery-btn" style="width: 100%; min-height: 44px; border: none; border-radius: 8px; padding: 0 12px; font-size: 13px; font-weight: 700; background: #1D4ED8; color: #ffffff; cursor: pointer; display: inline-flex; align-items: center; justify-content: center; gap: 6px; white-space: nowrap;">
                            Start Delivery
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
