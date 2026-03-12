function openAddModal() {
    document.getElementById('addModal').classList.add('open');
}

function openEditModal(id, code, building, level, number, price, status, notes) {

    document.getElementById('edit_niche_id').value     = id;
    document.getElementById('edit_niche_code').value   = code;
    document.getElementById('edit_building').value     = building;
    document.getElementById('edit_level').value        = level;
    document.getElementById('edit_niche_number').value = number;
    document.getElementById('edit_price').value        = price;
    document.getElementById('edit_notes').value        = notes;

    const statusSelect = document.getElementById('edit_status');
    for (let i = 0; i < statusSelect.options.length; i++) {
        if (statusSelect.options[i].value === status) {
            statusSelect.selectedIndex = i;
            break;
        }
    }

    document.getElementById('editModal').classList.add('open');
}

function confirmDelete(id, code) {
    document.getElementById('delete_niche_name').textContent = code;
    document.getElementById('delete_confirm_link').href = 'niches.php?delete=' + id;
    document.getElementById('deleteModal').classList.add('open');
}

function closeModal(id) {
    document.getElementById(id).classList.remove('open');
}

document.querySelectorAll('.modal-overlay').forEach(function(overlay) {
    overlay.addEventListener('click', function(e) {
        if (e.target === overlay) {
            overlay.classList.remove('open');
        }
    });
});

function switchNicheTab(tab) {
    const tableView = document.getElementById('view-table');
    const mapView   = document.getElementById('view-map');
    const tabTable  = document.getElementById('tab-table');
    const tabMap    = document.getElementById('tab-map');

    if (tab === 'table') {
        tableView.style.display = 'block';
        mapView.style.display   = 'none';
        tabTable.classList.add('active');
        tabMap.classList.remove('active');
        localStorage.setItem('nichesTab', 'table');
    } else {
        tableView.style.display = 'none';
        mapView.style.display   = 'block';
        tabMap.classList.add('active');
        tabTable.classList.remove('active');
        localStorage.setItem('nichesTab', 'map');
    }
}

window.addEventListener('DOMContentLoaded', function() {
    if (localStorage.getItem('nichesTab') === 'map') {
        switchNicheTab('map');
    }
});

function searchNicheDeceased(query) {
    const clearBtn   = document.getElementById('niche-search-clear');
    const resultBar  = document.getElementById('niche-search-result');
    const resultText = document.getElementById('niche-search-text');

    clearNicheHighlights();

    if (!query.trim()) {
        clearBtn.style.display  = 'none';
        resultBar.style.display = 'none';
        return;
    }

    clearBtn.style.display = 'inline-flex';

    const q       = query.toLowerCase();
    const matches = nicheDeceasedData.filter(d => d.name.toLowerCase().includes(q));

    if (matches.length === 0) {
        resultBar.style.display = 'block';
        resultText.innerHTML    = `No deceased found matching "<strong>${escHtml(query)}</strong>"`;
        return;
    }

    let foundCount = 0;
    let firstNiche = null;

    matches.forEach(d => {
        const el = document.querySelector(`[data-niche-id="${d.niche_id}"]`);
        if (el) {
            el.style.outline    = '3px solid #e6c200';
            el.style.background = '#fff3a0';
            el.style.color      = '#7a6000';
            el.style.transform  = 'scale(1.15)';
            el.style.boxShadow  = '0 0 14px rgba(230,194,0,0.7)';
            el.style.zIndex     = '10';
            el.style.position   = 'relative';
            foundCount++;
            if (!firstNiche) firstNiche = el;
        }
    });

    resultBar.style.display = 'block';
    if (foundCount > 0) {
        const names = matches.map(d => `<strong>${escHtml(d.name)}</strong>`).join(', ');
        resultText.innerHTML = `Found: ${names}`;
        if (firstNiche) firstNiche.scrollIntoView({ behavior: 'smooth', block: 'center' });
    } else {
        resultText.innerHTML = `Deceased found but niche not on map.`;
    }
}

function clearNicheSearch() {
    document.getElementById('niche-deceased-search').value = '';
    document.getElementById('niche-search-clear').style.display  = 'none';
    document.getElementById('niche-search-result').style.display = 'none';
    clearNicheHighlights();
}

function clearNicheHighlights() {
    document.querySelectorAll('[data-niche-id]').forEach(el => {
        el.style.outline   = '';
        el.style.transform = '';
        el.style.boxShadow = '';
        el.style.zIndex    = '';
        el.style.position  = '';
        const title = el.getAttribute('title') || '';
        if (title.includes('Available'))     { el.style.background = '#c6e8d0'; el.style.color = '#1a5c35'; }
        else if (title.includes('Reserved')) { el.style.background = '#fde9a2'; el.style.color = '#7a5c10'; }
        else if (title.includes('Occupied')) { el.style.background = '#ffc5c5'; el.style.color = '#8a1a1a'; }
    });
}

function escHtml(str) {
    return str.replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;').replace(/"/g,'&quot;');
}