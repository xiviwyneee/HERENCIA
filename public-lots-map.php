<?php
require_once 'db.php';

$count_total     = 0;
$count_available = 0;
$count_reserved  = 0;
$count_occupied  = 0;
$r = mysqli_query($conn, "SELECT status, COUNT(*) AS total FROM burial_spaces WHERE space_type='lot' GROUP BY status");
while ($row = mysqli_fetch_assoc($r)) {
    $count_total += $row['total'];
    if ($row['status'] === 'available') $count_available = $row['total'];
    if ($row['status'] === 'reserved')  $count_reserved  = $row['total'];
    if ($row['status'] === 'occupied')  $count_occupied  = $row['total'];
}

$lot_deceased_map = [];
$tbl = mysqli_query($conn, "SHOW TABLES LIKE 'deceased'");
if ($tbl && mysqli_num_rows($tbl) > 0) {
    $dr = mysqli_query($conn, "
        SELECT d.deceased_id, CONCAT(d.first_name,' ',d.last_name) AS full_name, l.lot_id FROM deceased d JOIN lots l ON d.space_id = l.space_id WHERE d.burial_type='lot' ORDER BY l.lot_id, d.created_at ASC
    ");
    while ($drow = mysqli_fetch_assoc($dr)) {
        $lid = $drow['lot_id'];
        if (!isset($lot_deceased_map[$lid])) $lot_deceased_map[$lid] = [];
        $lot_deceased_map[$lid][] = ['id' => $drow['deceased_id'], 'name' => $drow['full_name']];
    }
}
$deceased_js = [];
foreach ($lot_deceased_map as $lid => $people) {
    foreach ($people as $p) $deceased_js[] = ['name' => $p['name'], 'lot_id' => $lid];
}
$grouped = [];
$mr = mysqli_query($conn, "SELECT l.lot_id, l.lot_code, l.block, l.lot_number, bs.building AS section, bs.status, bs.price, bs.notes FROM lots l JOIN burial_spaces bs ON l.space_id = bs.space_id ORDER BY bs.building, l.block+0, l.lot_number+0 ASC");
while ($mrow = mysqli_fetch_assoc($mr)) {
    $grouped[$mrow['section']][$mrow['block']][] = $mrow;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lot Map — Herencia Memorial Park</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,400;0,500;0,600;1,400;1,500&family=Jost:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link rel="stylesheet" href="assets/css/dashboard.css">
    <link rel="stylesheet" href="assets/css/lots.css">
    <style>
        body { background: #f0f4f1; }
        .pub-wrapper { min-height: 100vh; display: flex; flex-direction: column; }
        .pub-topbar {
            height: var(--topbar-height);
            background: white;
            border-bottom: 1px solid var(--border);
            display: flex;
            align-items: center;
            gap: 16px;
            padding: 0 32px;
            position: sticky;
            top: 0;
            z-index: 100;
            box-shadow: 0 1px 8px rgba(0,0,0,0.06);
        }
        .pub-topbar-logo { height: 36px; }
        .pub-topbar-divider { width: 1px; height: 28px; background: var(--border); }
        .pub-topbar-title h1 {
            font-family: 'Cormorant Garamond', serif;
            font-size: 1.2rem; font-weight: 600;
            color: var(--green-deep); margin: 0; line-height: 1.2;
        }
        .pub-topbar-title p {
            font-size: 0.75rem; color: var(--text-light);
            margin: 0; font-weight: 400;
        }
        .pub-topbar-right { margin-left: auto; display: flex; align-items: center; gap: 10px; }
        .btn-back {
            display: flex; align-items: center; gap: 7px;
            padding: 8px 18px;
            border: 1.5px solid var(--border);
            border-radius: 8px;
            background: white;
            color: var(--text-mid);
            font-family: 'Jost', sans-serif;
            font-size: 0.85rem; font-weight: 600;
            text-decoration: none;
            transition: border-color 0.2s, color 0.2s;
        }
        .btn-back:hover { border-color: var(--green-mid); color: var(--green-mid); }
        .btn-niches {
            display: flex; align-items: center; gap: 7px;
            padding: 8px 18px;
            background: var(--green-dark);
            color: white;
            border: none;
            border-radius: 8px;
            font-family: 'Jost', sans-serif;
            font-size: 0.85rem; font-weight: 600;
            text-decoration: none;
            transition: background 0.2s;
        }
        .btn-niches:hover { background: var(--green-deep); color: white; }
        .pub-main { flex: 1; padding-bottom: 48px; }

        .topbar {
            background: white;
            border-bottom: 1px solid var(--border);
            padding: 20px 32px;
            display: flex;
            align-items: center;
            gap: 16px;
        }
        .topbar-title h1 {
            font-family: 'Cormorant Garamond', serif;
            font-size: 1.5rem; font-weight: 600;
            color: var(--green-deep); margin: 0;
        }
        .topbar-title p { font-size: 0.8rem; color: var(--text-light); margin: 0; }
    </style>
</head>
<body>
<div class="pub-wrapper">

    <header class="pub-topbar">
        <img src="assets/images/logo-horizontal.png" alt="Herencia" class="pub-topbar-logo">
        <div class="pub-topbar-divider"></div>
        <div class="pub-topbar-title">
            <h1>Land Lot Map</h1>
            <p>Herencia Memorial Park</p>
        </div>
        <div class="pub-topbar-right">
            <a href="public-niches-map.php" class="btn-niches">
                <i class="fa fa-building-columns"></i> View Niches
            </a>
            <a href="index.php#finder" class="btn-back">
                <i class="fa fa-arrow-left"></i> Back
            </a>
        </div>
    </header>

    <main class="pub-main">

        <div class="mini-stats">
            <div class="mini-stat">
                <span class="mini-stat-number"><?= $count_total ?></span>
                <span class="mini-stat-label">Total Lots</span>
            </div>
            <div class="mini-stat mini-stat--green">
                <span class="mini-stat-number"><?= $count_available ?></span>
                <span class="mini-stat-label">Available</span>
            </div>
            <div class="mini-stat mini-stat--gold">
                <span class="mini-stat-number"><?= $count_reserved ?></span>
                <span class="mini-stat-label">Reserved</span>
            </div>
            <div class="mini-stat mini-stat--red">
                <span class="mini-stat-number"><?= $count_occupied ?></span>
                <span class="mini-stat-label">Occupied</span>
            </div>
        </div>

        <div class="section-card">

            <div class="map-legend">
                <span class="legend-item"><span class="legend-dot legend-available"></span> Available</span>
                <span class="legend-item"><span class="legend-dot legend-reserved"></span> Reserved</span>
                <span class="legend-item"><span class="legend-dot legend-occupied"></span> Occupied</span>
                <span class="legend-item"><span class="legend-dot" style="background:#fff3a0;border:1.5px solid #e6c200;"></span> Search Result</span>
                <div class="map-search-wrap">
                    <i class="fa fa-search"></i>
                    <input type="text" id="deceased-search"
                           placeholder="Search deceased name..."
                           oninput="searchDeceased(this.value)">
                    <button onclick="clearDeceasedSearch()" id="map-search-clear" style="display:none;">
                        <i class="fa fa-times"></i>
                    </button>
                </div>
            </div>

            <div id="map-search-result" style="display:none; padding:10px 24px; background:#fffbea; border-bottom:1px solid #e6c200; font-size:0.85rem; color:#7a6000;">
                <i class="fa fa-magnifying-glass"></i> <span id="map-search-text"></span>
            </div>

            <script>
                const deceasedData     = <?= json_encode($deceased_js) ?>;
                const lotDeceasedMap   = <?= json_encode($lot_deceased_map) ?>;
                const LOT_MAX_DECEASED = 2;
            </script>

            <div class="map-container">
            <?php if (empty($grouped)): ?>
                <div class="map-empty">
                    <i class="fa fa-map"></i>
                    <p>No lots to display yet.</p>
                </div>
            <?php else: ?>
                <?php foreach ($grouped as $section => $blocks):
                    $left = []; $right = []; $ci = 0;
                    foreach ($blocks as $bn => $bl) {
                        if ($ci % 2 === 0) $left[$bn] = $bl; else $right[$bn] = $bl;
                        $ci++;
                    }
                ?>
                <div class="map-section">
                    <div class="map-section-label">
                        <i class="fa fa-layer-group"></i> Section <?= htmlspecialchars($section) ?>
                    </div>
                    <table style="width:100%;border-collapse:collapse;">
                        <tr>
                            <td style="width:46%;vertical-align:top;padding:0 10px 0 0;">
                                <?php foreach ($left as $bn => $bl): ?>
                                <div class="map-block">
                                    <div class="map-block-label">Block <?= htmlspecialchars($bn) ?></div>
                                    <div class="map-lots-row">
                                        <?php foreach ($bl as $lot):
                                            $lid    = $lot['lot_id'];
                                            $people = $lot_deceased_map[$lid] ?? [];
                                            $count  = count($people);
                                            $max    = 2; $full = ($count >= $max);
                                            $st     = $lot['status'];
                                            $pf     = number_format($lot['price'], 2);
                                            $tip    = htmlspecialchars($lot['lot_code']).' · &#8369;'.$pf.' · '.ucfirst($st);
                                            if ($count > 0) $tip .= ' · '.implode(', ', array_column($people,'name'));
                                            if ($st==='available')   { $bg='#c6e8d0'; $br='#38a169'; $co='#1a5c35'; }
                                            elseif($st==='reserved') { $bg='#fde9a2'; $br='#c9a84c'; $co='#7a5c10'; }
                                            else                     { $bg='#ffc5c5'; $br='#e05555'; $co='#8a1a1a'; }
                                            if ($full) $br = '#888';
                                            $data = htmlspecialchars(json_encode([
                                                'id'=>$lid,'code'=>$lot['lot_code'],'section'=>$lot['section'],
                                                'block'=>$lot['block'],'number'=>$lot['lot_number'],
                                                'status'=>$st,'price'=>$lot['price'],
                                                'names'=>array_column($people,'name'),'count'=>$count,'cap'=>$max,
                                            ]), ENT_QUOTES);
                                            $stxt = strtolower($lot['lot_code'].' '.$lot['section'].' '.$lot['block'].' '.$lot['lot_number'].' '.implode(' ',array_column($people,'name')));
                                        ?>
                                        <div data-lot-id="<?= $lid ?>"
                                             data-search="<?= htmlspecialchars($stxt) ?>"
                                             class="map-lot"
                                             style="background:<?=$bg?>;border:1.5px solid <?=$br?>;color:<?=$co?>;position:relative;width:68px;height:68px;"
                                             onclick="openLotDetail(<?= $data ?>)"
                                             title="<?= htmlspecialchars($tip) ?>">
                                            <span class="lot-num" style="font-size:0.9rem;"><?= htmlspecialchars($lot['lot_number']) ?></span>
                                            <?php foreach ($people as $p): ?>
                                            <span style="font-size:0.42rem;line-height:1.1;text-align:center;max-width:64px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;opacity:0.85;">
                                                <?= htmlspecialchars($p['name']) ?>
                                            </span>
                                            <?php endforeach; ?>
                                            <span style="position:absolute;top:2px;right:3px;font-size:0.42rem;font-weight:700;background:<?= $full?'#e05555':'rgba(0,0,0,0.18)' ?>;color:white;border-radius:4px;padding:1px 3px;line-height:1.4;">
                                                <?=$count?>/<?=$max?>
                                            </span>
                                        </div>
                                        <?php endforeach; ?>
                                    </div>
                                </div>
                                <?php endforeach; ?>
                            </td>

                            <td class="col-path" style="width:8%;vertical-align:middle;text-align:center;">
                                <span class="path-label">PATH</span>
                            </td>

                            <td style="width:46%;vertical-align:top;padding:0 0 0 10px;">
                                <?php foreach ($right as $bn => $bl): ?>
                                <div class="map-block">
                                    <div class="map-block-label">Block <?= htmlspecialchars($bn) ?></div>
                                    <div class="map-lots-row">
                                        <?php foreach ($bl as $lot):
                                            $lid    = $lot['lot_id'];
                                            $people = $lot_deceased_map[$lid] ?? [];
                                            $count  = count($people);
                                            $max    = 2; $full = ($count >= $max);
                                            $st     = $lot['status'];
                                            $pf     = number_format($lot['price'], 2);
                                            $tip    = htmlspecialchars($lot['lot_code']).' · &#8369;'.$pf.' · '.ucfirst($st);
                                            if ($count > 0) $tip .= ' · '.implode(', ', array_column($people,'name'));
                                            if ($st==='available')   { $bg='#c6e8d0'; $br='#38a169'; $co='#1a5c35'; }
                                            elseif($st==='reserved') { $bg='#fde9a2'; $br='#c9a84c'; $co='#7a5c10'; }
                                            else                     { $bg='#ffc5c5'; $br='#e05555'; $co='#8a1a1a'; }
                                            if ($full) $br = '#888';
                                            $data = htmlspecialchars(json_encode([
                                                'id'=>$lid,'code'=>$lot['lot_code'],'section'=>$lot['section'],
                                                'block'=>$lot['block'],'number'=>$lot['lot_number'],
                                                'status'=>$st,'price'=>$lot['price'],
                                                'names'=>array_column($people,'name'),'count'=>$count,'cap'=>$max,
                                            ]), ENT_QUOTES);
                                            $stxt = strtolower($lot['lot_code'].' '.$lot['section'].' '.$lot['block'].' '.$lot['lot_number'].' '.implode(' ',array_column($people,'name')));
                                        ?>
                                        <div data-lot-id="<?= $lid ?>"
                                             data-search="<?= htmlspecialchars($stxt) ?>"
                                             class="map-lot"
                                             style="background:<?=$bg?>;border:1.5px solid <?=$br?>;color:<?=$co?>;position:relative;width:68px;height:68px;"
                                             onclick="openLotDetail(<?= $data ?>)"
                                             title="<?= htmlspecialchars($tip) ?>">
                                            <span class="lot-num" style="font-size:0.9rem;"><?= htmlspecialchars($lot['lot_number']) ?></span>
                                            <?php foreach ($people as $p): ?>
                                            <span style="font-size:0.42rem;line-height:1.1;text-align:center;max-width:64px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;opacity:0.85;">
                                                <?= htmlspecialchars($p['name']) ?>
                                            </span>
                                            <?php endforeach; ?>
                                            <span style="position:absolute;top:2px;right:3px;font-size:0.42rem;font-weight:700;background:<?= $full?'#e05555':'rgba(0,0,0,0.18)' ?>;color:white;border-radius:4px;padding:1px 3px;line-height:1.4;">
                                                <?=$count?>/<?=$max?>
                                            </span>
                                        </div>
                                        <?php endforeach; ?>
                                    </div>
                                </div>
                                <?php endforeach; ?>
                            </td>
                        </tr>
                    </table>
                </div>
                <?php endforeach; ?>
            <?php endif; ?>
            </div>

        </div>
    </main>
</div>

<div class="modal-overlay" id="lotDetailModal">
    <div class="modal-box">
        <div class="modal-header">
            <h2 class="modal-title" id="mdTitle">Lot Details</h2>
            <button class="modal-close" onclick="closeLotDetail()"><i class="fa fa-xmark"></i></button>
        </div>
        <div class="modal-form">
            <div id="mdStatusBadge" style="margin-bottom:18px;"></div>
            <div style="display:grid;grid-template-columns:1fr 1fr;gap:14px;margin-bottom:18px;">
                <div>
                    <div style="font-size:0.72rem;font-weight:700;text-transform:uppercase;letter-spacing:.5px;color:var(--text-light);margin-bottom:4px;">Lot Code</div>
                    <div id="mdCode" style="font-family:monospace;font-size:0.95rem;font-weight:600;color:var(--green-dark);"></div>
                </div>
                <div>
                    <div style="font-size:0.72rem;font-weight:700;text-transform:uppercase;letter-spacing:.5px;color:var(--text-light);margin-bottom:4px;">Price</div>
                    <div id="mdPrice" style="font-size:0.95rem;font-weight:600;color:var(--green-deep);"></div>
                </div>
                <div>
                    <div style="font-size:0.72rem;font-weight:700;text-transform:uppercase;letter-spacing:.5px;color:var(--text-light);margin-bottom:4px;">Section</div>
                    <div id="mdSection" style="font-size:0.9rem;color:var(--text-dark);"></div>
                </div>
                <div>
                    <div style="font-size:0.72rem;font-weight:700;text-transform:uppercase;letter-spacing:.5px;color:var(--text-light);margin-bottom:4px;">Block / Lot No.</div>
                    <div id="mdBlock" style="font-size:0.9rem;color:var(--text-dark);"></div>
                </div>
                <div>
                    <div style="font-size:0.72rem;font-weight:700;text-transform:uppercase;letter-spacing:.5px;color:var(--text-light);margin-bottom:4px;">Capacity</div>
                    <div id="mdCapacity" style="font-size:0.9rem;color:var(--text-dark);"></div>
                </div>
            </div>
            <div id="mdNamesWrap" style="display:none;">
                <div style="font-size:0.72rem;font-weight:700;text-transform:uppercase;letter-spacing:.5px;color:var(--text-light);margin-bottom:8px;display:flex;align-items:center;gap:6px;"><i class="fa fa-cross"></i> Interred</div>
                <div id="mdNames"></div>
            </div>
        </div>
        <div class="modal-footer">
            <button class="btn-cancel" onclick="closeLotDetail()">Close</button>
            <div id="mdAction"></div>
        </div>
    </div>
</div>

<script src="assets/js/dashboard.js"></script>
<script>

function searchDeceased(q) {
    q = (q || '').trim().toLowerCase();
    document.getElementById('map-search-clear').style.display = q ? '' : 'none';
    var result = document.getElementById('map-search-result');
    var text   = document.getElementById('map-search-text');
    if (!q) { clearDeceasedSearch(); return; }

    var lots  = document.querySelectorAll('.map-lot');
    var found = 0, first = null;
    lots.forEach(function(el) {
        var match = (el.getAttribute('data-search') || '').indexOf(q) !== -1;
        if (match) {
            el.style.background = '#fff3a0';
            el.style.border     = '1.5px solid #e6c200';
            el.style.color      = '#5a4500';
            el.style.opacity    = '1';
            found++; if (!first) first = el;
        } else {
            el.style.background = '';
            el.style.border     = '';
            el.style.color      = '';
            el.style.opacity    = '0.25';
        }
    });
    result.style.display = '';
    text.textContent = found + ' result' + (found !== 1 ? 's' : '') + ' for "' + q + '"';
    if (first) setTimeout(function() { first.scrollIntoView({ behavior: 'smooth', block: 'center' }); }, 100);
}

function clearDeceasedSearch() {
    var inp = document.getElementById('deceased-search');
    if (inp) inp.value = '';
    document.getElementById('map-search-clear').style.display = 'none';
    document.getElementById('map-search-result').style.display = 'none';
    document.querySelectorAll('.map-lot').forEach(function(el) {
        el.style.background = el.style.border = el.style.color = el.style.opacity = '';
    });
}

function openLotDetail(d) {
    var statusColors = {
        available: { bg:'#e8f5ed', color:'#2d6e3e', label:'Available' },
        reserved:  { bg:'#fdf5e0', color:'#8a6820', label:'Reserved' },
        occupied:  { bg:'#fff0f0', color:'#c03030', label:'Occupied' }
    };
    var sc = statusColors[d.status] || { bg:'#f0f4f1', color:'#4a6355', label: d.status };

    document.getElementById('mdTitle').textContent   = 'Lot ' + d.code;
    document.getElementById('mdCode').textContent    = d.code;
    document.getElementById('mdPrice').textContent   = '&#8369;' + parseFloat(d.price).toLocaleString('en-PH', {minimumFractionDigits:2});
    document.getElementById('mdSection').textContent = 'Section ' + d.section;
    document.getElementById('mdBlock').textContent   = 'Block ' + d.block + ' · No. ' + d.number;
    document.getElementById('mdCapacity').textContent = d.count + ' / ' + d.cap + ' interred';

    document.getElementById('mdStatusBadge').innerHTML =
        '<span style="display:inline-flex;align-items:center;gap:6px;padding:6px 14px;border-radius:20px;font-size:0.8rem;font-weight:700;background:'+sc.bg+';color:'+sc.color+';">' +
        '<i class="fa fa-circle" style="font-size:0.5rem;"></i>' + sc.label + '</span>';

    var namesWrap = document.getElementById('mdNamesWrap');
    var namesDiv  = document.getElementById('mdNames');
    if (d.names && d.names.length > 0) {
        namesDiv.innerHTML = d.names.map(function(n) {
            return '<div style="padding:8px 12px;background:#f9f4f4;border:1px solid #ede0e0;border-radius:8px;font-size:0.83rem;color:#5a2a2a;margin-bottom:6px;display:flex;align-items:center;gap:8px;"><i class="fa fa-cross" style="font-size:0.6rem;color:#c07070;"></i>' + n + '</div>';
        }).join('');
        namesWrap.style.display = '';
    } else {
        namesWrap.style.display = 'none';
    }

    var action = document.getElementById('mdAction');
    if (d.status === 'available') {
        action.innerHTML = '<a href="index.php#plans" style="display:flex;align-items:center;gap:7px;padding:9px 22px;background:var(--green-dark);color:white;border-radius:8px;font-family:\'Jost\',sans-serif;font-size:0.85rem;font-weight:600;text-decoration:none;"><i class="fa fa-file-contract"></i> Inquire / Reserve</a>';
    } else {
        action.innerHTML = '';
    }

    document.getElementById('lotDetailModal').classList.add('open');
    document.body.style.overflow = 'hidden';
}

function closeLotDetail() {
    document.getElementById('lotDetailModal').classList.remove('open');
    document.body.style.overflow = '';
}

document.getElementById('lotDetailModal').addEventListener('click', function(e) {
    if (e.target === this) closeLotDetail();
});
</script>
</body>
</html>

