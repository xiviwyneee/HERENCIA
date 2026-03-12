const LOT_MAX_JS   = 2;
const NICHE_MAX_JS = 5;

function loadCustomerProperties(prefix, customerId) {
    filterDropdownsByCustomer(prefix, customerId);
}

function openAddModal() {
    toggleAddLocation('');
    document.querySelector('#addModal [name="burial_type"]').value = '';
    document.querySelector('#addModal [name="customer_id"]').value = '';
    filterDropdownsByCustomer('add', '');
    document.getElementById('addModal').classList.add('open');
}

function openEditModal(id, firstName, lastName, middleName, dob, dod, doi, burialType, lotId, nicheId, customerId, notes) {
    document.getElementById('edit_deceased_id').value       = id;
    document.getElementById('edit_first_name').value        = firstName;
    document.getElementById('edit_last_name').value         = lastName;
    document.getElementById('edit_middle_name').value       = middleName;
    document.getElementById('edit_date_of_birth').value     = dob;
    document.getElementById('edit_date_of_death').value     = dod;
    document.getElementById('edit_date_of_interment').value = doi;
    document.getElementById('edit_notes').value             = notes;
    document.getElementById('edit_burial_type').value       = burialType;
    document.getElementById('edit_customer_id').value       = customerId || '';

    toggleEditLocation(burialType);
    filterDropdownsByCustomer('edit', customerId, lotId, nicheId);

    document.getElementById('editModal').classList.add('open');
}

function filterDropdownsByCustomer(prefix, customerId, selectedLotId, selectedNicheId) {
    var lotSelId   = (prefix === 'add') ? 'add_lot_select'  : 'edit_lot_id';
    var nicheSelId = (prefix === 'add') ? 'add_niche_select' : 'edit_niche_id';
    var lotSel     = document.getElementById(lotSelId);
    var nicheSel   = document.getElementById(nicheSelId);

    var allLots    = window.ALL_LOTS    || [];
    var allNiches  = window.ALL_NICHES  || [];
    var custLots   = window.CUSTOMER_LOTS   || {};
    var custNiches = window.CUSTOMER_NICHES || {};

    customerId = customerId ? String(customerId) : '';

    var ownedLotIds   = (customerId && custLots[customerId])   ? custLots[customerId]   : [];
    var ownedNicheIds = (customerId && custNiches[customerId]) ? custNiches[customerId] : [];

    lotSel.innerHTML = '<option value="">— No Lot —</option>';

    if (!customerId) {
        var opt = document.createElement('option');
        opt.value    = '';
        opt.disabled = true;
        opt.textContent = '— Select a customer first —';
        lotSel.appendChild(opt);
    } else if (ownedLotIds.length === 0) {
        var opt = document.createElement('option');
        opt.value    = '';
        opt.disabled = true;
        opt.textContent = '— This customer has no reserved/purchased lots —';
        lotSel.appendChild(opt);
    } else {
        allLots
            .filter(function(l) { return ownedLotIds.indexOf(parseInt(l.lot_id)) !== -1; })
            .forEach(function(l) { lotSel.appendChild(makeLotOpt(l, selectedLotId)); });
    }

    nicheSel.innerHTML = '<option value="">— No Niche —</option>';

    if (!customerId) {
        var opt2 = document.createElement('option');
        opt2.value    = '';
        opt2.disabled = true;
        opt2.textContent = '— Select a customer first —';
        nicheSel.appendChild(opt2);
    } else if (ownedNicheIds.length === 0) {
        var opt2 = document.createElement('option');
        opt2.value    = '';
        opt2.disabled = true;
        opt2.textContent = '— This customer has no reserved/purchased niches —';
        nicheSel.appendChild(opt2);
    } else {
        allNiches
            .filter(function(n) { return ownedNicheIds.indexOf(parseInt(n.niche_id)) !== -1; })
            .forEach(function(n) { nicheSel.appendChild(makeNicheOpt(n, selectedNicheId)); });
    }
}

function makeLotOpt(lot, selectedId) {
    var used  = parseInt(lot.used) || 0;
    var slots = LOT_MAX_JS - used;
    var full  = slots <= 0;
    var opt   = document.createElement('option');
    opt.value       = lot.lot_id;
    opt.disabled    = full;
    opt.style.color = full ? '#aaa' : '';
    opt.textContent = lot.lot_code + ' (Sec ' + lot.section + ' Blk ' + lot.block + ') — ' +
                      (full ? 'FULL' : slots + ' slot' + (slots !== 1 ? 's' : '') + ' left');
    if (selectedId && String(lot.lot_id) === String(selectedId)) {
        opt.disabled = false;
        opt.selected = true;
    }
    return opt;
}

function makeNicheOpt(n, selectedId) {
    var used  = parseInt(n.used) || 0;
    var slots = NICHE_MAX_JS - used;
    var full  = slots <= 0;
    var opt   = document.createElement('option');
    opt.value       = n.niche_id;
    opt.disabled    = full;
    opt.style.color = full ? '#aaa' : '';
    opt.textContent = n.niche_code + ' (' + n.building + ' Lvl ' + n.level + ') — ' +
                      (full ? 'FULL' : slots + ' slot' + (slots !== 1 ? 's' : '') + ' left');
    if (selectedId && String(n.niche_id) === String(selectedId)) {
        opt.disabled = false;
        opt.selected = true;
    }
    return opt;
}

function toggleAddLocation(type) {
    document.getElementById('add_lot_wrap').style.display   = (type === 'land')        ? 'block' : 'none';
    document.getElementById('add_niche_wrap').style.display = (type === 'columbarium') ? 'block' : 'none';
}

function toggleEditLocation(type) {
    document.getElementById('edit_lot_wrap').style.display   = (type === 'land')        ? 'block' : 'none';
    document.getElementById('edit_niche_wrap').style.display = (type === 'columbarium') ? 'block' : 'none';
}

function confirmDelete(id, name) {
    document.getElementById('delete_name').textContent  = name;
    document.getElementById('delete_confirm_link').href = 'deceased.php?delete=' + id;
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

document.addEventListener('DOMContentLoaded', function () {
    var addCust = document.querySelector('#addModal [name="customer_id"]');
    if (addCust) {
        addCust.addEventListener('change', function () {
            var burialType = document.getElementById('add_burial_type').value;
            filterDropdownsByCustomer('add', this.value);
            toggleAddLocation(burialType);
        });
    }
    var editCust = document.getElementById('edit_customer_id');
    if (editCust) {
        editCust.addEventListener('change', function () {
            var burialType = document.getElementById('edit_burial_type').value;
            filterDropdownsByCustomer('edit', this.value);
            toggleEditLocation(burialType);
        });
    }
});