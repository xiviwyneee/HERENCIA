function togglePortalNav() {
    var m = document.getElementById('portalMobileNav');
    if (m) m.classList.toggle('open');
}

document.addEventListener('click', function (e) {
    var nav = document.getElementById('portalMobileNav');
    var btn = document.getElementById('portalHamburger');
    if (!nav || !btn) return;
    if (nav.classList.contains('open') &&
        !nav.contains(e.target) &&
        !btn.contains(e.target)) {
        nav.classList.remove('open');
    }
});

document.addEventListener('DOMContentLoaded', function () {
    var mobileNav = document.getElementById('portalMobileNav');
    if (mobileNav) {
        mobileNav.querySelectorAll('a').forEach(function (a) {
            a.addEventListener('click', function () {
                mobileNav.classList.remove('open');
            });
        });
    }
});

(function () {
    function animateCount(el, target) {
        var start = 0;
        var step  = target / (1000 / 16);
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
            animateCount(el, target);
        });
    });
})();

function switchPlanTab(tab) {
    var gridLots   = document.getElementById('planGridLots');
    var gridNiches = document.getElementById('planGridNiches');
    var btnLots    = document.getElementById('planTabLots');
    var btnNiches  = document.getElementById('planTabNiches');
    if (!gridLots) return;

    if (tab === 'lots') {
        gridLots.style.display   = '';
        gridNiches.style.display = 'none';
        if (btnLots)   btnLots.classList.add('active');
        if (btnNiches) btnNiches.classList.remove('active');
    } else {
        gridLots.style.display   = 'none';
        gridNiches.style.display = '';
        if (btnLots)   btnLots.classList.remove('active');
        if (btnNiches) btnNiches.classList.add('active');
    }
    clearPlanSelection();
}

var _selectedPlan = null;

function selectPlan(card, data) {
    document.querySelectorAll('.plan-card').forEach(function (c) {
        c.classList.remove('selected');
        var check = c.querySelector('.plan-check');
        if (check) check.style.display = 'none';
    });
    card.classList.add('selected');
    var check = card.querySelector('.plan-check');
    if (check) check.style.display = 'flex';
    _selectedPlan = data;
    var bar = document.getElementById('planSubmitBar');
    if (bar) {
        bar.style.display = 'flex';
        var label = document.getElementById('barSelectedLabel');
        if (label) label.textContent = data.code + ' — &#8369;' + Number(data.price).toLocaleString('en-PH');
    }
}

function clearPlanSelection() {
    _selectedPlan = null;
    document.querySelectorAll('.plan-card').forEach(function (c) {
        c.classList.remove('selected');
        var check = c.querySelector('.plan-check');
        if (check) check.style.display = 'none';
    });
    var bar = document.getElementById('planSubmitBar');
    if (bar) bar.style.display = 'none';
}

function openPortalInquiry(data) {
    _selectedPlan = data;

    var icon = document.getElementById('portalMIcon');
    var code = document.getElementById('portalMCode');
    var meta = document.getElementById('portalMMeta');
    var price= document.getElementById('portalMPrice');
    if (icon)  icon.innerHTML  = data.type === 'lot' ? '<i class="fa fa-map"></i>' : '<i class="fa fa-building-columns"></i>';
    if (code)  code.textContent  = data.code;
    if (meta)  meta.textContent  = data.loc;
    if (price) price.textContent = '&#8369;' + Number(data.price).toLocaleString('en-PH', { minimumFractionDigits: 0 });

    var formEl    = document.getElementById('portalModalForm');
    var successEl = document.getElementById('portalModalSuccess');
    if (formEl)    formEl.style.display    = '';
    if (successEl) successEl.style.display = 'none';

    var btn = document.getElementById('portalBtnSubmit');
    if (btn) { btn.disabled = false; btn.innerHTML = '<i class="fa fa-paper-plane"></i> Send Inquiry'; }

    var overlay = document.getElementById('portalInquiryModal');
    if (overlay) overlay.classList.add('open');
    document.body.style.overflow = 'hidden';
}

function closePortalModal() {
    var overlay = document.getElementById('portalInquiryModal');
    if (overlay) overlay.classList.remove('open');
    document.body.style.overflow = '';
    clearPlanSelection();
}

document.addEventListener('DOMContentLoaded', function () {
    var overlay = document.getElementById('portalInquiryModal');
    if (overlay) {
        overlay.addEventListener('click', function (e) {
            if (e.target === overlay) closePortalModal();
        });
    }
});
document.addEventListener('keydown', function (e) {
    if (e.key === 'Escape') closePortalModal();
});

function submitPortalInquiry() {
    var nameEl    = document.getElementById('portalMName');
    var phoneEl   = document.getElementById('portalMPhone');
    var contactEl = document.getElementById('portalMContact');
    var msgEl     = document.getElementById('portalMMessage');

    var name    = nameEl    ? nameEl.value.trim()    : '';
    var phone   = phoneEl   ? phoneEl.value.trim()   : '';
    var contact = contactEl ? contactEl.value        : 'phone';
    var msg     = msgEl     ? msgEl.value.trim()     : '';

    if (!name || !phone) { alert('Please enter your name and phone number.'); return; }

    var btn = document.getElementById('portalBtnSubmit');
    if (btn) { btn.disabled = true; btn.innerHTML = '<i class="fa fa-spinner fa-spin"></i> Sending…'; }

    var fd = new FormData();
    fd.append('action',            'inquire_public');
    fd.append('prop_type',         _selectedPlan.type);
    fd.append('prop_id',           _selectedPlan.id);
    fd.append('full_name',         name);
    fd.append('phone',             phone);
    fd.append('preferred_contact', contact);
    fd.append('message',           msg);

    fetch('../inquiry-handler.php', { method: 'POST', body: fd })
        .then(function (r) { return r.json(); })
        .then(function (d) {
            if (d.status === 'success') {
                if (document.getElementById('portalModalForm'))    document.getElementById('portalModalForm').style.display    = 'none';
                if (document.getElementById('portalModalSuccess')) document.getElementById('portalModalSuccess').style.display = '';
                var msg2 = document.getElementById('portalSuccessMsg');
                if (msg2) msg2.textContent = 'Inquiry for ' + _selectedPlan.code + ' received. Our team will contact you shortly.';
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



