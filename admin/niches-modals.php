<?php
?>
<div class="modal-overlay" id="addModal">
    <div class="modal-box">

        <div class="modal-header">
            <h3 class="modal-title">Add New Niche</h3>
            <button class="modal-close" onclick="closeModal('addModal')">
                <i class="fa fa-times"></i>
            </button>
        </div>

        <form method="POST" class="modal-form">
            <input type="hidden" name="action" value="add">

            <div class="form-row">
                <div class="form-field">
                    <label>Niche Code <span class="required">*</span></label>
                    <input type="text" name="niche_code" placeholder="e.g. N-A1-001" required>
                </div>
                <div class="form-field">
                    <label>Price <span class="required">*</span></label>
                    <input type="number" name="price" step="0.01" placeholder="e.g. 25000.00" required>
                </div>
            </div>

            <div class="form-row">
                <div class="form-field">
                    <label>Building <span class="required">*</span></label>
                    <input type="text" name="building" placeholder="e.g. Building A" required>
                </div>
                <div class="form-field">
                    <label>Level <span class="required">*</span></label>
                    <input type="text" name="level" placeholder="e.g. 1" required>
                </div>
                <div class="form-field">
                    <label>Niche Number <span class="required">*</span></label>
                    <input type="text" name="niche_number" placeholder="e.g. 001" required>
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
                <button type="submit" class="btn-save">
                    <i class="fa fa-plus"></i> Add Niche
                </button>
            </div>
        </form>

    </div>
</div>


<!-- =============================================
     EDIT NICHE MODAL
     ============================================= -->
<div class="modal-overlay" id="editModal">
    <div class="modal-box">

        <div class="modal-header">
            <h3 class="modal-title">Edit Niche</h3>
            <button class="modal-close" onclick="closeModal('editModal')">
                <i class="fa fa-times"></i>
            </button>
        </div>

        <form method="POST" class="modal-form">
            <input type="hidden" name="action"   value="edit">
            <input type="hidden" name="niche_id" id="edit_niche_id">

            <div class="form-row">
                <div class="form-field">
                    <label>Niche Code <span class="required">*</span></label>
                    <input type="text" name="niche_code" id="edit_niche_code" required>
                </div>
                <div class="form-field">
                    <label>Price <span class="required">*</span></label>
                    <input type="number" name="price" id="edit_price" step="0.01" required>
                </div>
            </div>

            <div class="form-row">
                <div class="form-field">
                    <label>Building <span class="required">*</span></label>
                    <input type="text" name="building" id="edit_building" required>
                </div>
                <div class="form-field">
                    <label>Level <span class="required">*</span></label>
                    <input type="text" name="level" id="edit_level" required>
                </div>
                <div class="form-field">
                    <label>Niche Number <span class="required">*</span></label>
                    <input type="text" name="niche_number" id="edit_niche_number" required>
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
                <button type="submit" class="btn-save">
                    <i class="fa fa-floppy-disk"></i> Save Changes
                </button>
            </div>
        </form>

    </div>
</div>


<!-- =============================================
     DELETE CONFIRMATION MODAL
     ============================================= -->
<div class="modal-overlay" id="deleteModal">
    <div class="modal-box modal-box--small">

        <div class="modal-header">
            <h3 class="modal-title modal-title--danger">Delete Niche</h3>
            <button class="modal-close" onclick="closeModal('deleteModal')">
                <i class="fa fa-times"></i>
            </button>
        </div>

        <div class="modal-body">
            <div class="delete-icon">
                <i class="fa fa-triangle-exclamation"></i>
            </div>
            <p class="delete-msg">Delete niche <strong id="delete_niche_name"></strong>?</p>
            <p class="delete-sub">This action cannot be undone.</p>
        </div>

        <div class="modal-footer">
            <button type="button" class="btn-cancel" onclick="closeModal('deleteModal')">Cancel</button>
            <a href="#" id="delete_confirm_link" class="btn-delete-confirm">
                <i class="fa fa-trash"></i> Delete
            </a>
        </div>

    </div>
</div>