<div class="modal-overlay" id="addModal">
    <div class="modal-box">
        <div class="modal-header">
            <h3 class="modal-title">Add New Lot</h3>
            <button class="modal-close" onclick="closeModal('addModal')"><i class="fa fa-times"></i></button>
        </div>
        <form method="POST" class="modal-form">
            <input type="hidden" name="action" value="add">
            <div class="form-row">
                <div class="form-field">
                    <label>Lot Code <span class="required">*</span></label>
                    <input type="text" name="lot_code" placeholder="e.g. A-1-001" required>
                </div>
                <div class="form-field">
                    <label>Price <span class="required">*</span></label>
                    <input type="number" name="price" step="0.01" placeholder="e.g. 50000.00" required>
                </div>
            </div>
            <div class="form-row">
                <div class="form-field">
                    <label>Section <span class="required">*</span></label>
                    <input type="text" name="section" placeholder="e.g. A" required>
                </div>
                <div class="form-field">
                    <label>Block <span class="required">*</span></label>
                    <input type="text" name="block" placeholder="e.g. 1" required>
                </div>
                <div class="form-field">
                    <label>Lot Number <span class="required">*</span></label>
                    <input type="text" name="lot_number" placeholder="e.g. 001" required>
                </div>
            </div>
            <div class="form-field">
                <label>Status</label>
                <select name="status">
                    <option value="available">Available</option>
                    <option value="reserved">Reserved</option>
                    <option value="occupied">Occupied</option>
                </select>
            </div>
            <div class="form-field">
                <label>Notes</label>
                <textarea name="notes" rows="2" placeholder="Optional notes..."></textarea>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn-cancel" onclick="closeModal('addModal')">Cancel</button>
                <button type="submit" class="btn-save"><i class="fa fa-plus"></i> Add Lot</button>
            </div>
        </form>
    </div>
</div>

<div class="modal-overlay" id="editModal">
    <div class="modal-box">
        <div class="modal-header">
            <h3 class="modal-title">Edit Lot</h3>
            <button class="modal-close" onclick="closeModal('editModal')"><i class="fa fa-times"></i></button>
        </div>
        <form method="POST" class="modal-form">
            <input type="hidden" name="action" value="edit">
            <input type="hidden" name="lot_id" id="edit_lot_id">
            <div class="form-row">
                <div class="form-field">
                    <label>Lot Code <span class="required">*</span></label>
                    <input type="text" name="lot_code" id="edit_lot_code" required>
                </div>
                <div class="form-field">
                    <label>Price <span class="required">*</span></label>
                    <input type="number" name="price" id="edit_price" step="0.01" required>
                </div>
            </div>
            <div class="form-row">
                <div class="form-field">
                    <label>Section <span class="required">*</span></label>
                    <input type="text" name="section" id="edit_section" required>
                </div>
                <div class="form-field">
                    <label>Block <span class="required">*</span></label>
                    <input type="text" name="block" id="edit_block" required>
                </div>
                <div class="form-field">
                    <label>Lot Number <span class="required">*</span></label>
                    <input type="text" name="lot_number" id="edit_lot_number" required>
                </div>
            </div>
            <div class="form-field">
                <label>Status</label>
                <select name="status" id="edit_status">
                    <option value="available">Available</option>
                    <option value="reserved">Reserved</option>
                    <option value="occupied">Occupied</option>
                </select>
            </div>
            <div class="form-field">
                <label>Notes</label>
                <textarea name="notes" id="edit_notes" rows="2"></textarea>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn-cancel" onclick="closeModal('editModal')">Cancel</button>
                <button type="submit" class="btn-save"><i class="fa fa-floppy-disk"></i> Save Changes</button>
            </div>
        </form>
    </div>
</div>

<div class="modal-overlay" id="deleteModal">
    <div class="modal-box modal-box--small">
        <div class="modal-header">
            <h3 class="modal-title modal-title--danger">Delete Lot</h3>
            <button class="modal-close" onclick="closeModal('deleteModal')"><i class="fa fa-times"></i></button>
        </div>
        <div class="modal-body">
            <div class="delete-icon"><i class="fa fa-triangle-exclamation"></i></div>
            <p class="delete-msg">Are you sure you want to delete <strong id="delete_lot_name"></strong>?</p>
            <p class="delete-sub">This action cannot be undone.</p>
        </div>
        <div class="modal-footer">
            <button type="button" class="btn-cancel" onclick="closeModal('deleteModal')">Cancel</button>
            <a href="#" id="delete_confirm_link" class="btn-delete-confirm"><i class="fa fa-trash"></i> Delete</a>
        </div>
    </div>
</div>