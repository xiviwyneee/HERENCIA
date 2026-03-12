function adminSelectMethod(prefix, method) {
    document.getElementById(prefix + '_method_hidden').value = method;

    ['cash', 'gcash'].forEach(function(m) {
        var tab = document.getElementById(prefix + '-tab-' + m);
        if (tab) tab.classList.toggle('active', m === method);
    });

    var gcashWrap = document.getElementById(prefix + '_gcash_ref_wrap');
    if (gcashWrap) gcashWrap.style.display = (method === 'gcash') ? '' : 'none';
}

function openAddModal() {
    adminSelectMethod('add', 'cash');
    var gcashRef = document.getElementById('add_gcash_ref');
    if (gcashRef) gcashRef.value = '';
    document.getElementById('addModal').classList.add('open');
}

function openEditModal(payment_id, transc_id, amount, payment_method, gcash_ref, payment_date) {
    document.getElementById('edit_payment_id').value   = payment_id;
    document.getElementById('edit_transc_id').value    = transc_id;
    document.getElementById('edit_amount').value       = amount;
    document.getElementById('edit_payment_date').value = payment_date;

    var gcashRef = document.getElementById('edit_gcash_ref');
    if (gcashRef) gcashRef.value = (payment_method === 'gcash') ? gcash_ref : '';

    adminSelectMethod('edit', payment_method);
    document.getElementById('editModal').classList.add('open');
}

function setSelect(id, value) {
    const sel = document.getElementById(id);
    if (!sel) return;
    for (let i = 0; i < sel.options.length; i++) {
        if (sel.options[i].value === value) {
            sel.selectedIndex = i;
            return;
        }
    }
    sel.selectedIndex = 0;
}

function toggleGcashRef(prefix) {
    adminSelectMethod(prefix, document.getElementById(prefix + '_method_hidden').value);
}

function confirmDelete(payment_id, txn_code, filter_transc) {
    document.getElementById('delete_txn').textContent = txn_code;
    let url = 'payments.php?delete=' + payment_id;
    if (filter_transc) url += '&transc_id=' + filter_transc;
    document.getElementById('delete_confirm_link').href = url;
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