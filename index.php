<?php
session_start();
require_once 'db.php';

$lots = [];
$r = mysqli_query($conn, "SELECT l.lot_id, l.lot_code, bs.building AS section, l.block, l.lot_number, bs.price, (SELECT COUNT(*) FROM deceased d WHERE d.space_id = bs.space_id AND d.burial_type='lot') AS used FROM lots l JOIN burial_spaces bs ON l.space_id = bs.space_id WHERE bs.space_type='lot' AND bs.status='available' ORDER BY bs.building, l.block, l.lot_number LIMIT 12");
while ($row = mysqli_fetch_assoc($r)) $lots[] = $row;

$niches = [];
$r2 = mysqli_query($conn, "SELECT n.niche_id, n.niche_code, bs.building, n.level, n.niche_number, bs.price, (SELECT COUNT(*) FROM deceased d WHERE d.space_id = bs.space_id AND d.burial_type='niche') AS used FROM niches n JOIN burial_spaces bs ON n.space_id = bs.space_id WHERE bs.space_type='niche' AND bs.status='available' ORDER BY bs.building, n.level, n.niche_number LIMIT 12");
while ($row = mysqli_fetch_assoc($r2)) $niches[] = $row;

$total_lots   = mysqli_fetch_row(mysqli_query($conn, "SELECT COUNT(*) FROM burial_spaces WHERE space_type='lot' AND status='available'"))[0];
$total_niches = mysqli_fetch_row(mysqli_query($conn, "SELECT COUNT(*) FROM burial_spaces WHERE space_type='niche' AND status='available'"))[0];


?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Herencia Memorial Park — A Place of Honor & Memory</title>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,400;0,500;0,600;1,400;1,500&family=Jost:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link rel="stylesheet" href="assets/css/landing.css">
    </head>
<body>

<nav class="nav" id="mainNav">
    <a href="index.php" class="nav-logo">
        <img src="assets/images/logo-horizontal.png" alt="Herencia">
    </a>
    <div class="nav-center">
        <a href="#plans"   class="nav-link">Available Plans</a>
        <a href="#finder"  class="nav-link">Lot Finder</a>
        <a href="#how"     class="nav-link">How It Works</a>
        <a href="#about"   class="nav-link">About</a>
        <a href="#contact" class="nav-link">Contact</a>
    </div>
    <div class="nav-right">
        <?php if (isset($_SESSION['user_id'])): ?>
            <a href="<?= $_SESSION['role']==='customer'?'customer/dashboard.php':'admin/dashboard.php' ?>" class="btn-getstarted">
                <i class="fa fa-gauge-high"></i> <?= $_SESSION['role']==='customer'?'My Account':'Dashboard' ?>
            </a>
        <?php else: ?>
            <a href="auth/login.php"  class="btn-signin">Sign In</a>
            <a href="auth/signup.php" class="btn-getstarted">Get Started</a>
        <?php endif; ?>
    </div>
    <button class="nav-hamburger" id="hamburger" onclick="toggleNav()"><i class="fa fa-bars"></i></button>
</nav>
<div class="nav-mobile" id="mobileNav">
    <a href="#plans">Available Plans</a>
    <a href="#how">How It Works</a>
    <a href="#about">About</a>
    <a href="#contact">Contact</a>
    <?php if (isset($_SESSION['user_id'])): ?>
        <a href="customer/dashboard.php" class="nav-m-primary">My Account</a>
    <?php else: ?>
        <a href="auth/login.php">Sign In</a>
        <a href="auth/signup.php" class="nav-m-primary">Get Started Free</a>
    <?php endif; ?>
</div>

<section class="hero" id="home">
    <div class="hero-inner">
        <div>
            <div class="hero-tag">
                <div class="hero-tag-dot"></div>
                <span>Herencia Memorial Park</span>
            </div>
            <h1 class="hero-title">A Serene Place<br>of <em>Honor</em> &<br>Eternal Memory</h1>
            <p class="hero-desc">Providing families with dignified resting places and compassionate services. Browse available lots and niches — then manage everything from your personal account.</p>
            <div class="hero-btns">
                <a href="#plans" class="btn-primary"><i class="fa fa-map"></i> Browse Available Plans</a>
                <?php if (isset($_SESSION['user_id'])): ?>
                    <a href="customer/dashboard.php" class="btn-outline"><i class="fa fa-gauge-high"></i> My Dashboard</a>
                <?php else: ?>
                    <a href="auth/signup.php" class="btn-outline"><i class="fa fa-user-plus"></i> Create Account</a>
                <?php endif; ?>
            </div>
        </div>
        <div class="hero-stats">
            <div class="hero-stat"><div class="hero-stat-ico"><i class="fa fa-map"></i></div><div><strong data-count="<?= (int)$total_lots ?>">0</strong><span>Land Lots Available</span></div></div>
            <div class="hero-stat"><div class="hero-stat-ico"><i class="fa fa-building-columns"></i></div><div><strong data-count="<?= (int)$total_niches ?>">0</strong><span>Columbarium Niches</span></div></div>
            <div class="hero-stat"><div class="hero-stat-ico"><i class="fa fa-heart"></i></div><div><strong data-count="1200">0</strong><span>Families Served</span></div></div>
            <div class="hero-stat"><div class="hero-stat-ico"><i class="fa fa-star"></i></div><div><strong>25+</strong><span>Years of Service</span></div></div>
        </div>
    </div>
    <div class="hero-scroll"><i class="fa fa-chevron-down"></i><span>Scroll</span></div>
</section>

<section class="section plans-bg" id="plans">
    <div class="section-inner">
        <div class="plans-header">
            <div>
                <div class="section-label">Available Properties</div>
                <h2 class="section-title">Choose Your <em>Memorial Plan</em></h2>
                <p class="section-desc">Browse all available lots and niches. Click <strong>Inquire</strong> on any property — our team will contact you to arrange the purchase.</p>
                <div class="tab-row">
                    <button class="tab-btn active" id="tabLots"   onclick="switchTab('lots')"  ><i class="fa fa-map"></i> Land Lots <span class="tab-count">(<?= count($lots) ?>)</span></button>
                    <button class="tab-btn"         id="tabNiches" onclick="switchTab('niches')"><i class="fa fa-building-columns"></i> Niches <span class="tab-count">(<?= count($niches) ?>)</span></button>
                </div>
            </div>
            <?php if (!isset($_SESSION['user_id'])): ?>
                <a href="auth/login.php" class="plans-more-link">Sign in to inquire <i class="fa fa-arrow-right"></i></a>
            <?php else: ?>
                <a href="customer/browse-plans.php" class="plans-more-link">Full catalog <i class="fa fa-arrow-right"></i></a>
            <?php endif; ?>
        </div>

        <div id="gridLots">
            <?php if (empty($lots)): ?>
                <div class="plans-empty"><i class="fa fa-map"></i><p>No lots available at this time.</p></div>
            <?php else: ?>
            <div class="plans-grid">
                <?php foreach ($lots as $l):
                    $cap=2;$used=(int)$l['used'];$slots=$cap-$used;$pct=min(100,round($used/$cap*100));
                    $data=htmlspecialchars(json_encode(['id'=>$l['lot_id'],'type'=>'lot','code'=>$l['lot_code'],'loc'=>'Section '.$l['section'].', Block '.$l['block'],'price'=>$l['price']]),ENT_QUOTES);
                ?>
                <div class="plan-card">
                    <div class="plan-card-top">
                        <div class="plan-pill"><i class="fa fa-map"></i> Land Lot</div>
                        <span class="plan-code"><?= htmlspecialchars($l['lot_code']) ?></span>
                        <div class="plan-loc">Section <?= htmlspecialchars($l['section']) ?>, Block <?= htmlspecialchars($l['block']) ?></div>
                    </div>
                    <div class="plan-body">
                        <div class="plan-row"><span class="plan-key">Lot No.</span><span class="plan-val"><?= htmlspecialchars($l['lot_number']) ?></span></div>
                        <div class="plan-row"><span class="plan-key">Open Slots</span><span class="plan-val"><?= $slots ?> / <?= $cap ?></span></div>
                        <div class="plan-cap-bar"><div class="plan-cap-labels"><span>Capacity used</span><span><?= $used ?>/<?= $cap ?></span></div><div class="plan-cap-track"><div class="plan-cap-fill" style="width:<?= $pct ?>%"></div></div></div>
                    </div>
                    <div class="plan-foot">
                        <div class="plan-price">&#8369;<?= number_format($l['price'],0) ?><sub> total</sub></div>
                        <button class="btn-inquire" onclick="openInquiry(<?= $data ?>)"><i class="fa fa-paper-plane"></i> Inquire</button>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
            <?php endif; ?>
        </div>

        <div id="gridNiches" style="display:none;">
            <?php if (empty($niches)): ?>
                <div class="plans-empty"><i class="fa fa-building-columns"></i><p>No niches available at this time.</p></div>
            <?php else: ?>
            <div class="plans-grid">
                <?php foreach ($niches as $n):
                    $cap=5;$used=(int)$n['used'];$slots=$cap-$used;$pct=min(100,round($used/$cap*100));
                    $data=htmlspecialchars(json_encode(['id'=>$n['niche_id'],'type'=>'niche','code'=>$n['niche_code'],'loc'=>'Building '.$n['building'].', Level '.$n['level'],'price'=>$n['price']]),ENT_QUOTES);
                ?>
                <div class="plan-card">
                    <div class="plan-card-top gold">
                        <div class="plan-pill gold-pill"><i class="fa fa-building-columns"></i> Niche</div>
                        <span class="plan-code"><?= htmlspecialchars($n['niche_code']) ?></span>
                        <div class="plan-loc">Building <?= htmlspecialchars($n['building']) ?>, Level <?= htmlspecialchars($n['level']) ?></div>
                    </div>
                    <div class="plan-body">
                        <div class="plan-row"><span class="plan-key">Niche No.</span><span class="plan-val"><?= htmlspecialchars($n['niche_number']) ?></span></div>
                        <div class="plan-row"><span class="plan-key">Open Slots</span><span class="plan-val"><?= $slots ?> / <?= $cap ?></span></div>
                        <div class="plan-cap-bar"><div class="plan-cap-labels"><span>Capacity used</span><span><?= $used ?>/<?= $cap ?></span></div><div class="plan-cap-track"><div class="plan-cap-fill gold-fill" style="width:<?= $pct ?>%"></div></div></div>
                    </div>
                    <div class="plan-foot">
                        <div class="plan-price gold-price">&#8369;<?= number_format($n['price'],0) ?><sub> total</sub></div>
                        <button class="btn-inquire gold-btn" onclick="openInquiry(<?= $data ?>)"><i class="fa fa-paper-plane"></i> Inquire</button>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
            <?php endif; ?>
        </div>
    </div>
</section>

<section class="section finder-section" id="finder">
    <div class="section-inner">

        <div class="finder-head">
            <div>
                <div class="section-label">Plot Locator</div>
                <h2 class="section-title">Graveyard <em>Finder</em></h2>
                <p class="section-desc">Browse our interactive maps to find available plots or search for a loved one.</p>
            </div>
        </div>

        <div class="finder-split">

            <a href="public-lots-map.php" class="finder-panel finder-panel--lots">
                <div class="finder-panel__overlay"></div>
                <div class="finder-panel__content">
                    <div class="finder-panel__icon"><i class="fa fa-map"></i></div>
                    <h3 class="finder-panel__title">Land Lots</h3>
                    <p class="finder-panel__desc">Browse burial lots by section and block</p>
                    <span class="finder-panel__btn">View Map <i class="fa fa-arrow-right"></i></span>
                </div>
            </a>

            <a href="public-niches-map.php" class="finder-panel finder-panel--niches">
                <div class="finder-panel__overlay"></div>
                <div class="finder-panel__content">
                    <div class="finder-panel__icon"><i class="fa fa-building-columns"></i></div>
                    <h3 class="finder-panel__title">Niches</h3>
                    <p class="finder-panel__desc">Explore columbarium niches by building and level</p>
                    <span class="finder-panel__btn">View Map <i class="fa fa-arrow-right"></i></span>
                </div>
            </a>

        </div>


    </div>
</section>

<section class="section how-bg" id="how">
    <div class="section-inner">
        <div class="how-head">
            <div class="section-label">Simple Process</div>
            <h2 class="section-title">How It <em>Works</em></h2>
            <p class="section-desc">From browsing to ownership — clear, simple, and fully transparent.</p>
        </div>
        <div class="steps-wrap">
            <div class="steps">
                <div class="step"><div class="step-num">1</div><h4>Browse Plans</h4><p>Explore available lots and columbarium niches right here — no account needed.</p></div>
                <div class="step"><div class="step-num">2</div><h4>Submit Inquiry</h4><p>Click Inquire on your chosen property and fill in your contact details.</p></div>
                <div class="step"><div class="step-num">3</div><h4>We Contact You</h4><p>Our team confirms availability and arranges the purchase at our office.</p></div>
                <div class="step"><div class="step-num">4</div><h4>Manage Online</h4><p>Track payments, view records, and manage properties from your personal account.</p></div>
            </div>
        </div>
    </div>
</section>

<section class="section features-bg" id="about">
    <div class="section-inner">
        <div class="features-grid">
            <div class="features-text">
                <div class="section-label">Why Choose Us</div>
                <h2 class="section-title">Built on <em>Trust & Compassion</em></h2>
                <p class="section-desc">For over 25 years, Herencia Memorial Park has served families with dignity. Our online portal brings full transparency to your memorial arrangements.</p>
            </div>
            <div class="features-list">
                <div class="feature-item"><div class="feature-ico"><i class="fa fa-shield-halved"></i></div><div><h4>Secure Account Portal</h4><p>All records, transactions, and payment history are secured and accessible 24/7.</p></div></div>
                <div class="feature-item"><div class="feature-ico"><i class="fa fa-receipt"></i></div><div><h4>Full Payment Transparency</h4><p>Track every payment, view outstanding balances, and stay updated on your installment plan.</p></div></div>
                <div class="feature-item"><div class="feature-ico"><i class="fa fa-credit-card"></i></div><div><h4>Flexible Payment Options</h4><p>Cash or GCash, with installment plans available to fit every family's needs.</p></div></div>
                <div class="feature-item"><div class="feature-ico"><i class="fa fa-headset"></i></div><div><h4>Dedicated Support</h4><p>Our compassionate team is with you every step — from selection through interment and beyond.</p></div></div>
            </div>
        </div>
    </div>
</section>

<section class="section cta-bg" id="contact">
    <div class="section-inner">
        <div class="cta-box">
            <h2>Ready to Get <em>Started?</em></h2>
            <p>Create a free account to manage your memorial properties, track payments, and keep all records in one place.</p>
            <div class="cta-btns">
                <a href="auth/signup.php" class="btn-cta-primary"><i class="fa fa-user-plus"></i> Create Free Account</a>
                <a href="auth/login.php"  class="btn-cta-outline"><i class="fa fa-right-to-bracket"></i> Sign In</a>
            </div>
        </div>
    </div>
</section>

<footer class="footer">
    <div class="footer-inner">
        <div class="footer-top">
            <div class="footer-brand">
                <img src="assets/images/logo-horizontal.png" alt="Herencia">
                <p>A trusted memorial park providing dignified resting places and compassionate services for over 25 years.</p>
            </div>
            <div class="footer-col">
                <h5>Quick Links</h5>
                <a href="#plans">Available Plans</a>
                <a href="#how">How It Works</a>
                <a href="#about">About Us</a>
                <a href="auth/login.php">Sign In</a>
                <a href="auth/signup.php">Sign Up</a>
            </div>
            <div class="footer-col">
                <h5>Customer Portal</h5>
                <a href="customer/dashboard.php">Dashboard</a>
                <a href="customer/profile.php?tab=properties">My Properties</a>
                <a href="customer/profile.php?tab=transactions">Transactions</a>
                <a href="customer/profile.php?tab=payments">Payments</a>
                <a href="customer/profile.php?tab=records">Loved Ones</a>
            </div>
        </div>
        <div class="footer-bottom">
            <span class="footer-copy">&copy; <?= date('Y') ?> Herencia Memorial Park. All rights reserved.</span>
        </div>
    </div>
</footer>

<div class="modal-overlay" id="inquiryModal">
    <div class="modal">
        <div id="modalForm">
            <div class="modal-head">
                <div><div class="modal-title">Property Inquiry</div><div class="modal-sub">Fill in your details and we'll get back to you shortly.</div></div>
                <button class="modal-close" onclick="closeModal()"><i class="fa fa-xmark"></i></button>
            </div>
            <div class="modal-body">
                <div class="prop-summary">
                    <div class="prop-icon" id="mIcon"><i class="fa fa-map"></i></div>
                    <div><div class="prop-code" id="mCode">—</div><div class="prop-meta" id="mMeta">—</div></div>
                    <div class="prop-price" id="mPrice">—</div>
                </div>
                <?php if (!isset($_SESSION['user_id'])): ?>
                <div class="modal-gate">
                    <div class="modal-gate-icon"><i class="fa fa-user-lock"></i></div>
                    <p>Please sign in or create a free account to submit an inquiry.</p>
                    <div class="modal-gate-btns">
                        <a href="auth/login.php"  class="btn-modal-submit" style="text-decoration:none;"><i class="fa fa-right-to-bracket"></i> Sign In</a>
                        <a href="auth/signup.php" style="padding:10px 20px;border:1.5px solid var(--border);border-radius:9px;font-size:.85rem;color:var(--tmid);">Create Account</a>
                    </div>
                </div>
                <?php else: ?>
                <div class="form-row">
                    <div class="form-field"><label>Your Name <span style="color:#c03030">*</span></label><input type="text" id="mName" value="<?= htmlspecialchars($_SESSION['user_name']??'') ?>" placeholder="Full name"></div>
                    <div class="form-field"><label>Phone <span style="color:#c03030">*</span></label><input type="tel" id="mPhone" placeholder="09171234567"></div>
                </div>
                <div class="form-field"><label>Preferred Contact</label><select id="mContact"><option value="phone">Phone Call</option><option value="sms">SMS / Text</option><option value="email">Email</option><option value="office">Visit Office</option></select></div>
                <div class="form-field"><label>Message <span style="font-weight:300;text-transform:none;letter-spacing:0;">(optional)</span></label><textarea id="mMessage" rows="2" placeholder="Any questions or notes…" style="resize:none;"></textarea></div>
                <div class="form-note"><i class="fa fa-circle-info"></i>Submitting an inquiry does <strong>not</strong> reserve the property. Our staff will confirm at the office.</div>
                <?php endif; ?>
            </div>
            <?php if (isset($_SESSION['user_id'])): ?>
            <div class="modal-foot">
                <button class="btn-cancel" onclick="closeModal()">Cancel</button>
                <button class="btn-modal-submit" id="btnSubmit" onclick="submitInquiry()"><i class="fa fa-paper-plane"></i> Send Inquiry</button>
            </div>
            <?php endif; ?>
        </div>
        <div id="modalSuccess" style="display:none;">
            <div class="modal-success">
                <div class="success-ico"><i class="fa fa-circle-check"></i></div>
                <h3>Inquiry Sent!</h3>
                <p id="successMsg">Your inquiry has been received. Our team will contact you shortly.</p>
                <button class="btn-modal-submit" onclick="closeModal()" style="margin:0 auto;"><i class="fa fa-check"></i> Done</button>
            </div>
        </div>
    </div>
</div>

<script src="assets/js/landing.js"></script>
</body>
</html>


