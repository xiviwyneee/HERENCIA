(function () {
    const nav = document.getElementById('mainNav');
    if (!nav) return;
    function update() {
        nav.classList.toggle('scrolled', window.scrollY > 40);
    }
    window.addEventListener('scroll', update, { passive: true });
    update();
})();

function toggleNav() {
    const m = document.getElementById('mobileNav');
    if (m) m.classList.toggle('open');
}

document.addEventListener('click', function (e) {
    const nav = document.getElementById('mobileNav');
    const btn = document.getElementById('hamburger');
    if (!nav || !btn) return;
    if (nav.classList.contains('open') && !nav.contains(e.target) && !btn.contains(e.target)) {
        nav.classList.remove('open');
    }
});

document.querySelectorAll('#mobileNav a').forEach(function (a) {
    a.addEventListener('click', function () {
        document.getElementById('mobileNav').classList.remove('open');
    });
});

(function () {
    function animateCount(el, target) {
        var start = 0;
        var step  = target / (1200 / 16);
        var timer = setInterval(function () {
            start += step;
            if (start >= target) {
                el.textContent = target.toLocaleString();
                clearInterval(timer);
            } else {
                el.textContent = Math.floor(start).toLocaleString();
            }
        }, 16);
    }

    window.addEventListener('DOMContentLoaded', function () {
        document.querySelectorAll('[data-count]').forEach(function (el) {
            var target = parseInt(el.getAttribute('data-count'), 10);
            setTimeout(function () { animateCount(el, target); }, 400);
        });
    });
})();

function switchTab(tab) {
    var gridLots   = document.getElementById('gridLots');
    var gridNiches = document.getElementById('gridNiches');
    var btnLots    = document.getElementById('tabLots');
    var btnNiches  = document.getElementById('tabNiches');
    if (!gridLots || !gridNiches) return;

    if (tab === 'lots') {
        gridLots.style.display   = '';
        gridNiches.style.display = 'none';
        btnLots.classList.add('active');
        btnNiches.classList.remove('active');
    } else {
        gridLots.style.display   = 'none';
        gridNiches.style.display = '';
        btnLots.classList.remove('active');
        btnNiches.classList.add('active');
    }
}

var _selectedProp = null;

function openInquiry(data) {
    _selectedProp = data;

    document.getElementById('mIcon').innerHTML = data.type === 'lot'
        ? '<i class="fa fa-map"></i>'
        : '<i class="fa fa-building-columns"></i>';
    document.getElementById('mCode').textContent  = data.code;
    document.getElementById('mMeta').textContent  = data.loc;
    document.getElementById('mPrice').textContent =
        '&#8369;' + Number(data.price).toLocaleString('en-PH', { minimumFractionDigits: 0 });

    var formEl    = document.getElementById('modalForm');
    var successEl = document.getElementById('modalSuccess');
    if (formEl)    formEl.style.display    = '';
    if (successEl) successEl.style.display = 'none';

    var btn = document.getElementById('btnSubmit');
    if (btn) { btn.disabled = false; btn.innerHTML = '<i class="fa fa-paper-plane"></i> Send Inquiry'; }

    document.getElementById('inquiryModal').classList.add('open');
    document.body.style.overflow = 'hidden';
}

function closeModal() {
    document.getElementById('inquiryModal').classList.remove('open');
    document.body.style.overflow = '';
}

document.addEventListener('DOMContentLoaded', function () {
    var overlay = document.getElementById('inquiryModal');
    if (overlay) {
        overlay.addEventListener('click', function (e) {
            if (e.target === overlay) closeModal();
        });
    }
});

document.addEventListener('keydown', function (e) {
    if (e.key === 'Escape') closeModal();
});

function submitInquiry() {
    var nameEl    = document.getElementById('mName');
    var phoneEl   = document.getElementById('mPhone');
    var contactEl = document.getElementById('mContact');
    var msgEl     = document.getElementById('mMessage');

    var name    = nameEl    ? nameEl.value.trim()    : '';
    var phone   = phoneEl   ? phoneEl.value.trim()   : '';
    var contact = contactEl ? contactEl.value        : 'phone';
    var msg     = msgEl     ? msgEl.value.trim()     : '';

    if (!name || !phone) {
        alert('Please enter your name and phone number.');
        return;
    }

    var btn = document.getElementById('btnSubmit');
    if (btn) { btn.disabled = true; btn.innerHTML = '<i class="fa fa-spinner fa-spin"></i> Sending…'; }

    var fd = new FormData();
    fd.append('action',            'inquire_public');
    fd.append('prop_type',         _selectedProp.type);
    fd.append('prop_id',           _selectedProp.id);
    fd.append('full_name',         name);
    fd.append('phone',             phone);
    fd.append('preferred_contact', contact);
    fd.append('message',           msg);

    fetch('inquiry-handler.php', { method: 'POST', body: fd })
        .then(function (r) { return r.json(); })
        .then(function (d) {
            if (d.status === 'success') {
                document.getElementById('modalForm').style.display    = 'none';
                document.getElementById('modalSuccess').style.display = '';
                document.getElementById('successMsg').textContent =
                    'Your inquiry for ' + _selectedProp.code + ' has been received. ' +
                    'Our team will reach out shortly via ' +
                    (contact === 'phone' ? 'phone call' : contact) + '.';
            } else {
                alert(d.message || 'Submission failed. Please try again.');
                if (btn) { btn.disabled = false; btn.innerHTML = '<i class="fa fa-paper-plane"></i> Send Inquiry'; }
            }
        })
        .catch(function () {
            alert('Could not connect. Please try again.');
            if (btn) { btn.disabled = false; btn.innerHTML = '<i class="fa fa-paper-plane"></i> Send Inquiry'; }
        });
}



