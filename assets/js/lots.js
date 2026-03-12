function openAddModal() {
    document.getElementById('addModal').classList.add('open');
}

function openEditModal(id, code, section, block, lot_number, price, status, notes) {
    document.getElementById('edit_lot_id').value     = id;
    document.getElementById('edit_lot_code').value   = code;
    document.getElementById('edit_section').value    = section;
    document.getElementById('edit_block').value      = block;
    document.getElementById('edit_lot_number').value = lot_number;
    document.getElementById('edit_price').value      = price;
    document.getElementById('edit_status').value     = status;
    document.getElementById('edit_notes').value      = notes;

    document.getElementById('editModal').classList.add('open');
}

function confirmDelete(id, code) {
    document.getElementById('delete_lot_name').textContent    = code;
    document.getElementById('delete_confirm_link').href       = 'lots.php?delete=' + id;
    document.getElementById('deleteModal').classList.add('open');
}

function closeModal(modalId) {
    document.getElementById(modalId).classList.remove('open');
}

document.querySelectorAll('.modal-overlay').forEach(function(overlay) {
    overlay.addEventListener('click', function(e) {
        if (e.target === overlay) {
            overlay.classList.remove('open');
        }
    });
});

const urlParams = new URLSearchParams(window.location.search);
if (urlParams.get('edit')) {

}

function switchTab(tab) {
    const tableView = document.getElementById('view-table');
    const mapView   = document.getElementById('view-map');
    const tabTable  = document.getElementById('tab-table');
    const tabMap    = document.getElementById('tab-map');

    if (tab === 'table') {
        tableView.style.display = 'block';
        mapView.style.display   = 'none';
        tabTable.classList.add('active');
        tabMap.classList.remove('active');
        localStorage.setItem('lotsTab', 'table');
    } else {
        tableView.style.display = 'none';
        mapView.style.display   = 'block';
        tabMap.classList.add('active');
        tabTable.classList.remove('active');
        localStorage.setItem('lotsTab', 'map');
    }
}

window.addEventListener('DOMContentLoaded', function() {
    const saved = localStorage.getItem('lotsTab');
    if (saved === 'map') {
        switchTab('map');
    }
});

function searchDeceased(query) {
    const clearBtn = document.getElementById('map-search-clear');
    const resultBar = document.getElementById('map-search-result');
    const resultText = document.getElementById('map-search-text');

    clearHighlights();

    if (!query.trim()) {
        clearBtn.style.display = 'none';
        resultBar.style.display = 'none';
        return;
    }

    clearBtn.style.display = 'inline-flex';

    const q = query.toLowerCase();
    const matches = deceasedData.filter(d => d.name.toLowerCase().includes(q));

    if (matches.length === 0) {
        resultBar.style.display = 'block';
        resultText.innerHTML = `No deceased found matching "<strong>${escHtml(query)}</strong>"`;
        return;
    }

    let foundCount = 0;
    let firstLot = null;

    matches.forEach(d => {
        const lotEl = document.querySelector(`[data-lot-id="${d.lot_id}"]`);
        if (lotEl) {
            lotEl.style.outline = '3px solid #e6c200';
            lotEl.style.background = '#fff3a0';
            lotEl.style.color = '#7a6000';
            lotEl.style.zIndex = '10';
            lotEl.style.position = 'relative';
            lotEl.style.transform = 'scale(1.12)';
            lotEl.style.boxShadow = '0 0 14px rgba(230,194,0,0.7)';
            foundCount++;
            if (!firstLot) firstLot = lotEl;
        }
    });
    resultBar.style.display = 'block';
    if (foundCount > 0) {
        const names = matches.map(d => `<strong>${escHtml(d.name)}</strong>`).join(', ');
        resultText.innerHTML = `Found: ${names}`;
        if (firstLot) {
            firstLot.scrollIntoView({ behavior: 'smooth', block: 'center' });
        }
    } else {
        resultText.innerHTML = `Deceased found but lot not on map for "<strong>${escHtml(query)}</strong>"`;
    }
}

function clearDeceasedSearch() {
    document.getElementById('deceased-search').value = '';
    document.getElementById('map-search-clear').style.display = 'none';
    document.getElementById('map-search-result').style.display = 'none';
    clearHighlights();
}

function clearHighlights() {
    document.querySelectorAll('[data-lot-id]').forEach(el => {
        el.style.outline = '';
        el.style.zIndex = '';
        el.style.position = '';
        el.style.transform = '';
        el.style.boxShadow = '';
        const title = el.getAttribute('title') || '';
        if (title.includes('Available')) {
            el.style.background = '#c6e8d0';
            el.style.color = '#1a5c35';
        } else if (title.includes('Reserved')) {
            el.style.background = '#fde9a2';
            el.style.color = '#7a5c10';
        } else if (title.includes('Occupied')) {
            el.style.background = '#ffc5c5';
            el.style.color = '#8a1a1a';
        }
    });
}

function escHtml(str) {
    return str.replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;').replace(/"/g,'&quot;');
}