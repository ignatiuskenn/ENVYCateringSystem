<div id="editDriverModal" class="modal" style="display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(28,25,23,0.55); z-index: 99999; align-items: center; justify-content: center; padding: 16px; box-sizing: border-box;" onclick="if (event.target === this) closeEditDriverModal();" role="dialog" aria-modal="true" aria-labelledby="editDriverModalTitle">
    <div style="background: #ffffff; width: 100%; max-width: 380px; border-radius: 14px; padding: 22px; box-shadow: 0 20px 25px -5px rgba(0,0,0,0.18); text-align: left; position: relative; font-family: inherit;">
        <button type="button" class="close-modal-btn" aria-label="Close edit rider profile" onclick="closeEditDriverModal()">&times;</button>
        <h3 id="editDriverModalTitle" style="margin-top: 0; margin-bottom: 14px; font-size: 15px; color: #800000; font-weight: 700; border-bottom: 1px solid #f1f5f9; padding-bottom: 8px; padding-right: 44px;">Edit Rider Profile</h3>

        <form id="editDriverForm" method="POST" style="margin: 0; display: flex; flex-direction: column; gap: 12px;" data-prevent-double-submit>
            @csrf

            <div style="display: flex; flex-direction: column; gap: 4px;">
                <label for="editDriverName" style="font-size: 12px; font-weight: 700; color: #4A4440;">Rider Full Name</label>
                <input type="text" id="editDriverName" name="name" style="min-height: 44px; padding: 9px 12px; border: 1px solid #7D7168; border-radius: 8px; font-size: 13.5px;" required>
            </div>

            <div style="display: flex; flex-direction: column; gap: 4px;">
                <label for="editDriverPhone" style="font-size: 12px; font-weight: 700; color: #4A4440;">Contact Mobile Number</label>
                <input type="text" id="editDriverPhone" name="phone_number" style="min-height: 44px; padding: 9px 12px; border: 1px solid #7D7168; border-radius: 8px; font-size: 13.5px;" required>
            </div>

            <div style="display: flex; flex-direction: column; gap: 4px;">
                <label for="editDriverPlate" style="font-size: 12px; font-weight: 700; color: #4A4440;">Motorcycle Plate Number</label>
                <input type="text" id="editDriverPlate" name="plate_number" style="min-height: 44px; padding: 9px 12px; border: 1px solid #7D7168; border-radius: 8px; font-size: 13.5px;" required>
            </div>

            <div style="display: flex; gap: 10px; margin-top: 8px;">
                <button type="button" onclick="closeEditDriverModal()" style="flex: 1; min-height: 44px; background: #F6F2EC; color: #1C1917; border: 1px solid #7D7168; padding: 10px; border-radius: 8px; font-size: 13px; font-weight: 700; cursor: pointer;">
                    Cancel
                </button>
                <button type="submit" style="flex: 1; min-height: 44px; background: #15803D; color: #ffffff; border: none; padding: 10px; border-radius: 8px; font-size: 13px; font-weight: 700; cursor: pointer;">
                    Save Updates
                </button>
            </div>
        </form>
    </div>
</div>
