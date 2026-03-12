function openAddModal() {
    document.getElementById('addModal').classList.add('open');
}

function openEditModal(id, txn_code, customer_id, type, total_amount, lot_id, niche_id) {
    document.getElementById('edit_transc_id').value    = id;
    document.getElementById('edit_txn_code').value     = txn_code;
    document.getElementById('edit_total_amount').value = total_amount;

    setSelect('edit_customer_id', customer_id);
    setSelect('edit_type',        type);
    setSelect('edit_lot_id',      lot_id);
    setSelect('edit_niche_id',    niche_id);

    document.getElementById('editModal').classList.add('open');
}

function setSelect(id, value) {
    const sel = document.getElementById(id);
    if (!sel) return;
    for (let i = 0; i < sel.options.length; i++) {
        if (sel.options[i].value == value) {
            sel.selectedIndex = i;
            return;
        }
    }
    sel.selectedIndex = 0;
}

function confirmDelete(id, code) {
    document.getElementById('delete_code').textContent  = code;
    document.getElementById('delete_confirm_link').href = 'transactions.php?delete=' + id;
    document.getElementById('deleteModal').classList.add('open');
}

function closeModal(id) {
    document.getElementById(id).classList.remove('open');
}

document.querySelectorAll('.modal-overlay').forEach(function(overlay) {
    overlay.addEventListener('click', function(e) {
        if (e.target === overlay) overlay.classList.remove('open');
    });
});
