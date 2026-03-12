function openViewModal(name, username, email, phone, date) {
    document.getElementById('view_avatar').textContent   = name.charAt(0).toUpperCase();
    document.getElementById('view_name').textContent     = name;
    document.getElementById('view_username').textContent = '@' + username;
    document.getElementById('view_email').textContent    = email;
    document.getElementById('view_phone').textContent    = phone || '—';
    document.getElementById('view_date').textContent     = date;

    document.getElementById('viewModal').classList.add('open');
}

function confirmDelete(id, name) {
    document.getElementById('delete_name').textContent  = name;
    document.getElementById('delete_confirm_link').href = 'customers.php?delete=' + id;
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