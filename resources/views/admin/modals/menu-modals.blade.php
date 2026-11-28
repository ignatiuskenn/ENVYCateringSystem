<div id="editMenuModal" class="modal" style="display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.5); z-index: 999999; align-items: center; justify-content: center; padding: 16px; box-sizing: border-box;" role="dialog" aria-modal="true" aria-labelledby="editMenuModalTitle">
    <div class="modal-content" style="background: #ffffff; width: 100%; max-width: 440px; border-radius: 14px; padding: 24px; box-shadow: 0 25px 50px -12px rgba(0,0,0,0.25); text-align: left; position: relative; font-family: inherit;">
        <button type="button" onclick="closeEditMenuModal()" aria-label="Close edit menu item" style="position: absolute; right: 20px; top: 22px; background: #f1f5f9; border: none; border-radius: 50%; width: 30px; height: 30px; color: #475569; cursor: pointer; display: flex; align-items: center; justify-content: center; z-index: 10;">
            &times;
        </button>

        <form id="editMenuForm" method="POST" enctype="multipart/form-data" style="margin: 0; display: flex; flex-direction: column; gap: 14px;" data-prevent-double-submit>
            @csrf
            <h3 id="editMenuModalTitle" style="margin: 0 0 4px 0; font-size: 16px; color: #800000; font-weight: 800; text-transform: uppercase; letter-spacing: 0.5px;">Edit Menu Item</h3>

            <div style="display: flex; flex-direction: column; gap: 4px;">
                <label for="editMenuCategory" style="font-size: 12px; font-weight: 700; color: #475569;">Menu Category</label>
                <select id="editMenuCategory" name="category_id" style="width: 100%; padding: 10px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 13.5px; font-weight: 600; color: #1e293b; background: #ffffff; cursor: pointer;" required>
                    @foreach ($categories as $category)
                        <option value="{{ $category->id }}">{{ $category->name }}</option>
                    @endforeach
                </select>
            </div>

            <div style="display: flex; flex-direction: column; gap: 4px;">
                <label for="editMenuName" style="font-size: 12px; font-weight: 700; color: #475569;">Menu Product Name</label>
                <input type="text" id="editMenuName" name="name" style="width: 100%; padding: 10px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 13.5px; font-weight: 600; color: #1e293b; box-sizing: border-box;" required>
            </div>

            <div style="display: flex; flex-direction: column; gap: 4px;">
                <label for="editMenuDescription" style="font-size: 12px; font-weight: 700; color: #475569;">Inclusions (One item per line)</label>
                <textarea id="editMenuDescription" name="description" style="width: 100%; min-height: 90px; padding: 10px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 13.5px; font-weight: 600; color: #1e293b; font-family: inherit; resize: vertical;" required></textarea>
            </div>

            <div style="display: flex; flex-direction: column; gap: 4px;">
                <label for="editMenuCapacity" style="font-size: 12px; font-weight: 700; color: #475569;">Serving Capacity Pax</label>
                <input type="text" id="editMenuCapacity" name="capacity" style="width: 100%; padding: 10px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 13.5px; font-weight: 600; color: #1e293b; box-sizing: border-box;" required>
            </div>

            <div style="display: flex; flex-direction: column; gap: 4px;">
                <label for="editMenuPrice" style="font-size: 12px; font-weight: 700; color: #475569;">Pricing Cost (&#8369; PHP)</label>
                <input type="number" step="0.01" min="0" id="editMenuPrice" name="price" style="width: 100%; padding: 10px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 13.5px; font-weight: 700; color: #1e293b; box-sizing: border-box;" required>
            </div>

            <div style="display: flex; flex-direction: column; gap: 4px;">
                <label for="editMenuImage" style="font-size: 12px; font-weight: 700; color: #475569;">Update Product Display Image (Optional)</label>
                <input type="file" id="editMenuImage" name="image" accept="image/jpeg,image/png,image/webp" style="font-size: 12.5px; color: #475569; font-weight: 600; cursor: pointer;">
            </div>

            <button type="submit" style="width: 100%; background: #800000; color: #ffffff; border: none; padding: 12px; border-radius: 8px; font-size: 14px; font-weight: 700; cursor: pointer; margin-top: 4px;">
                Save Menu Changes
            </button>
        </form>

        <form id="deleteMenuForm" method="POST" style="margin-top: 8px;" onsubmit="return confirm('Delete this menu item permanently?')">
            @csrf
            <button type="submit" style="width: 100%; background: #fff5f5; color: #dc2626; border: 1px solid #fecaca; padding: 10px; border-radius: 8px; font-size: 13px; font-weight: 700; cursor: pointer;">
                Delete Item
            </button>
        </form>
    </div>
</div>

<div id="addMenuModal" class="modal" style="display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.5); z-index: 999999; align-items: center; justify-content: center; padding: 16px; box-sizing: border-box;" role="dialog" aria-modal="true" aria-labelledby="addMenuModalTitle">
    <div class="modal-content" style="background: #ffffff; width: 100%; max-width: 440px; border-radius: 14px; padding: 24px; box-shadow: 0 25px 50px -12px rgba(0,0,0,0.25); text-align: left; position: relative; font-family: inherit;">
        <button type="button" onclick="closeAddModal()" aria-label="Close add menu item" style="position: absolute; right: 20px; top: 22px; background: #f1f5f9; border: none; border-radius: 50%; width: 30px; height: 30px; color: #475569; cursor: pointer; display: flex; align-items: center; justify-content: center; z-index: 10;">
            &times;
        </button>

        <form method="POST" action="/admin/menu" enctype="multipart/form-data" class="menu-form" style="margin: 0; display: flex; flex-direction: column; gap: 14px;" data-prevent-double-submit>
            @csrf
            <h3 id="addMenuModalTitle" style="margin: 0 0 4px 0; font-size: 16px; color: #800000; font-weight: 800; text-transform: uppercase; letter-spacing: 0.5px;">Add New Menu Item</h3>

            <div style="display: flex; flex-direction: column; gap: 4px;">
                <label for="add_menu_category_id" style="font-size: 12px; font-weight: 700; color: #475569;">Menu Category</label>
                <select id="add_menu_category_id" name="category_id" style="width: 100%; padding: 10px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 13.5px; font-weight: 600; color: #1e293b; background: #ffffff; cursor: pointer;" required>
                    <option value="">-- Choose Category --</option>
                    @foreach ($categories as $category)
                        <option value="{{ $category->id }}">{{ $category->name }}</option>
                    @endforeach
                </select>
            </div>

            <div style="display: flex; flex-direction: column; gap: 4px;">
                <label for="add_menu_name" style="font-size: 12px; font-weight: 700; color: #475569;">Menu Name</label>
                <input type="text" id="add_menu_name" name="name" placeholder="e.g., Special Lechon Belly XL" style="width: 100%; padding: 10px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 13.5px; font-weight: 600; color: #1e293b; box-sizing: border-box;" required>
            </div>

            <div style="display: flex; flex-direction: column; gap: 4px;">
                <label for="add_menu_description" style="font-size: 12px; font-weight: 700; color: #475569;">Inclusions List</label>
                <textarea id="add_menu_description" name="description" placeholder="List package inclusions..." style="width: 100%; min-height: 90px; padding: 10px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 13.5px; font-weight: 600; color: #1e293b; font-family: inherit; resize: vertical;" required></textarea>
            </div>

            <div style="display: flex; flex-direction: column; gap: 4px;">
                <label for="add_menu_capacity" style="font-size: 12px; font-weight: 700; color: #475569;">Serving Capacity Description</label>
                <input type="text" id="add_menu_capacity" name="capacity" placeholder="e.g., 15-20 pax" style="width: 100%; padding: 10px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 13.5px; font-weight: 600; color: #1e293b; box-sizing: border-box;" required>
            </div>

            <div style="display: flex; flex-direction: column; gap: 4px;">
                <label for="add_menu_price" style="font-size: 12px; font-weight: 700; color: #475569;">Price (&#8369; PHP)</label>
                <input type="number" step="0.01" min="0" id="add_menu_price" name="price" placeholder="0.00" style="width: 100%; padding: 10px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 13.5px; font-weight: 700; color: #1e293b; box-sizing: border-box;" required>
            </div>

            <div style="display: flex; flex-direction: column; gap: 4px;">
                <label for="add_menu_image" style="font-size: 12px; font-weight: 700; color: #475569;">Upload Product Display Image</label>
                <input type="file" id="add_menu_image" name="image" accept="image/jpeg,image/png,image/webp" style="font-size: 12.5px; color: #475569; font-weight: 600; cursor: pointer;" required>
            </div>

            <button type="submit" style="width: 100%; background: #800000; color: #ffffff; border: none; padding: 12px; border-radius: 8px; font-size: 14px; font-weight: 700; cursor: pointer; margin-top: 4px;">
                Save New Item
            </button>
        </form>
    </div>
</div>

<div id="addCategoryModal" class="modal" style="display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.5); z-index: 999999; align-items: center; justify-content: center; padding: 16px; box-sizing: border-box;" role="dialog" aria-modal="true" aria-labelledby="addCategoryModalTitle">
    <div class="modal-content" style="background: #ffffff; width: 100%; max-width: 400px; border-radius: 14px; padding: 24px; box-shadow: 0 25px 50px -12px rgba(0,0,0,0.25); text-align: left; position: relative; font-family: inherit;">
        <button type="button" onclick="closeAddCategoryModal()" aria-label="Close add category" style="position: absolute; right: 20px; top: 22px; background: #f1f5f9; border: none; border-radius: 50%; width: 28px; height: 28px; font-size: 16px; color: #475569; cursor: pointer; display: flex; align-items: center; justify-content: center; font-weight: 700; z-index: 10;">&times;</button>

        <form method="POST" action="/admin/categories" class="menu-form" style="margin: 0; display: flex; flex-direction: column; gap: 14px;" data-prevent-double-submit>
            @csrf
            <h3 id="addCategoryModalTitle" style="margin: 0 0 4px 0; font-size: 16px; color: #800000; font-weight: 800; text-transform: uppercase; letter-spacing: 0.5px;">Add New Category</h3>

            <div style="display: flex; flex-direction: column; gap: 4px;">
                <label for="add_category_name" style="font-size: 12px; font-weight: 700; color: #475569;">Category Title Name</label>
                <input type="text" id="add_category_name" name="name" placeholder="e.g., Lechon" style="width: 100%; padding: 10px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 13.5px; font-weight: 600; color: #1e293b; box-sizing: border-box;" required>
            </div>

            <button type="submit" style="width: 100%; background: #800000; color: #ffffff; border: none; padding: 12px; border-radius: 8px; font-size: 14px; font-weight: 700; cursor: pointer; margin-top: 4px;">
                Save Category
            </button>
        </form>
    </div>
</div>
