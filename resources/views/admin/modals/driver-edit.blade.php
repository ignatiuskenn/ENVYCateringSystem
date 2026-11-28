<div id="editDriverModal" style="display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.4); z-index: 9999; align-items: center; justify-content: center; padding: 16px; box-sizing: border-box;" role="dialog" aria-modal="true" aria-labelledby="editDriverModalTitle">
    <div style="background: #ffffff; width: 100%; max-width: 360px; border-radius: 14px; padding: 20px; box-shadow: 0 20px 25px -5px rgba(0,0,0,0.1); text-align: left; position: relative; font-family: inherit;">
        <h3 id="editDriverModalTitle" style="margin-top: 0; margin-bottom: 14px; font-size: 15px; color: #800000; font-weight: 700; border-bottom: 1px solid #f1f5f9; padding-bottom: 6px;">Edit Rider Profile</h3>

        <form id="editDriverForm" method="POST" style="margin: 0; display: flex; flex-direction: column; gap: 12px;" data-prevent-double-submit>
            @csrf

            <div style="display: flex; flex-direction: column; gap: 4px;">
                <label for="editDriverName" style="font-size: 12px; font-weight: 700; color: #475569;">Rider Full Name</label>
                <input type="text" id="editDriverName" name="name" style="padding: 9px; border: 1px solid #cbd5e1; border-radius: 7px; font-size: 13.5px;" required>
            </div>

            <div style="display: flex; flex-direction: column; gap: 4px;">
                <label for="editDriverPhone" style="font-size: 12px; font-weight: 700; color: #475569;">Contact Mobile Number</label>
                <input type="text" id="editDriverPhone" name="phone_number" style="padding: 9px; border: 1px solid #cbd5e1; border-radius: 7px; font-size: 13.5px;" required>
            </div>

            <div style="display: flex; flex-direction: column; gap: 4px;">
                <label for="editDriverPlate" style="font-size: 12px; font-weight: 700; color: #475569;">Motorcycle Plate Number</label>
                <input type="text" id="editDriverPlate" name="plate_number" style="padding: 9px; border: 1px solid #cbd5e1; border-radius: 7px; font-size: 13.5px;" required>
            </div>

            <div style="display: flex; gap: 10px; margin-top: 8px;">
                <button type="button" onclick="closeEditDriverModal()" style="flex: 1; background: #f1f5f9; color: #334155; border: 1px solid #cbd5e1; padding: 10px; border-radius: 7px; font-size: 13px; font-weight: 700; cursor: pointer;">
                    Cancel
                </button>
                <button type="submit" style="flex: 1; background: #16a34a; color: white; border: none; padding: 10px; border-radius: 7px; font-size: 13px; font-weight: 700; cursor: pointer;">
                    Save Updates
                </button>
            </div>
        </form>
    </div>
</div>
