<?php
require_once 'db.php';

$count_total     = 0;
$count_available = 0;
$count_reserved  = 0;
$count_occupied  = 0;
$r = mysqli_query($conn, "SELECT status, COUNT(*) AS total FROM burial_spaces WHERE space_type='niche' GROUP BY status");
while ($row = mysqli_fetch_assoc($r)) {
    $count_total += $row['total'];
    if ($row['status'] === 'available') $count_available = $row['total'];
    if ($row['status'] === 'reserved')  $count_reserved  = $row['total'];
    if ($row['status'] === 'occupied')  $count_occupied  = $row['total'];
}

$niche_deceased_map = [];
$tbl = mysqli_query($conn, "SHOW TABLES LIKE 'deceased'");
if ($tbl && mysqli_num_rows($tbl) > 0) {
    $dr = mysqli_query($conn, "
            SELECT d.deceased_id, CONCAT(d.first_name,' ',d.last_name) AS full_name, n.niche_id
            FROM deceased d
            JOIN niches n ON d.space_id = n.space_id
            WHERE d.burial_type='niche'
            ORDER BY n.niche_id, d.created_at ASC
        ");
        while ($drow = mysqli_fetch_assoc($dr)) {
            $nid = $drow['niche_id'];
            if (!isset($niche_deceased_map[$nid])) $niche_deceased_map[$nid] = [];
            $niche_deceased_map[$nid][] = ['id' => $drow['deceased_id'], 'name' => $drow['full_name']];
        }
}
$niche_deceased_js = [];
foreach ($niche_deceased_map as $nid => $people) {
    foreach ($people as $p) $niche_deceased_js[] = ['name' => $p['name'], 'niche_id' => $nid];
}

$niche_grouped = [];
$nm = mysqli_query($conn, "SELECT n.niche_id, n.niche_code, n.level, n.niche_number, bs.building, bs.status, bs.price, bs.notes FROM niches n JOIN burial_spaces bs ON n.space_id = bs.space_id ORDER BY bs.building, n.level+0, n.niche_number+0 ASC");
while ($nr = mysqli_fetch_assoc($nm)) {
    $niche_grouped[$nr['building']][$nr['level']][] = $nr;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Niche Map — Herencia Memorial Park</title>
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
        .btn-lots {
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
        .btn-lots:hover { background: var(--green-deep); color: white; }
        .pub-main { flex: 1; padding-bottom: 48px; }
    </style>
</head>
<body>
<div class="pub-wrapper">

    <header class="pub-topbar">
        <img src="assets/images/logo-horizontal.png" alt="Herencia" class="pub-topbar-logo">
        <div class="pub-topbar-divider"></div>
        <div class="pub-topbar-title">
            <h1>Niche / Columbarium Map</h1>
            <p>Herencia Memorial Park</p>
        </div>
        <div class="pub-topbar-right">
            <a href="public-lots-map.php" class="btn-lots">
                <i class="fa fa-map"></i> View Lots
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
                <span class="mini-stat-label">Total Niches</span>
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
                    <input type="text" id="niche-deceased-search"
                           placeholder="Search deceased name..."
                           oninput="searchNicheDeceased(this.value)">
                    <button onclick="clearNicheSearch()" id="niche-search-clear" style="display:none;">
                        <i class="fa fa-times"></i>
                    </button>
                </div>
            </div>

            <div id="niche-search-result" style="display:none; padding:10px 24px; background:#fffbea; border-bottom:1px solid #e6c200; font-size:0.85rem; color:#7a6000;">
                <i class="fa fa-magnifying-glass"></i> <span id="niche-search-text"></span>
            </div>

            <script>
                const nicheDeceasedData  = <?= json_encode($niche_deceased_js) ?>;
                const nicheDeceasedMap   = <?= json_encode($niche_deceased_map) ?>;
                const NICHE_MAX_DECEASED = 5;
            </script>

            <?php if (empty($niche_grouped)): ?>
            <div style="text-align:center;padding:48px 24px;color:var(--text-light);">
                <i class="fa fa-building-columns" style="font-size:2.5rem;display:block;margin-bottom:12px;opacity:0.3;"></i>
                <p>No niches to display yet.</p>
            </div>
            <?php else: ?>

            <div style="display:flex;flex-direction:row;gap:28px;padding:24px;overflow-x:auto;align-items:flex-start;">

                <?php foreach ($niche_grouped as $building => $levels): ?>
                <div style="flex-shrink:0;background:#f8faff;border:1.5px solid #c8d0e8;border-radius:14px;padding:18px 20px;min-width:max-content;">

                    <div style="display:flex;align-items:center;gap:8px;font-family:'Cormorant Garamond',serif;font-size:1.05rem;font-weight:600;color:var(--green-deep);margin-bottom:16px;padding-bottom:10px;border-bottom:1.5px solid #c8d0e8;">
                        <i class="fa fa-building-columns" style="color:var(--green-mid);font-size:0.9rem;"></i>
                        <?= htmlspecialchars($building) ?>
                    </div>

                    <div style="display:flex;flex-direction:column;gap:10px;">
                        <?php foreach ($levels as $level_name => $level_niches): ?>
                        <div style="display:flex;flex-direction:row;align-items:center;gap:10px;">

                            <div style="width:54px;flex-shrink:0;font-size:0.65rem;font-weight:700;text-transform:uppercase;letter-spacing:0.8px;color:#5568a0;text-align:right;padding-right:6px;border-right:2px solid #c0caee;">
                                Level<br><?= htmlspecialchars($level_name) ?>
                            </div>

                            <div style="display:flex;flex-direction:row;gap:6px;">
                                <?php foreach ($level_niches as $niche):
                                    $nid    = $niche['niche_id'];
                                    $people = $niche_deceased_map[$nid] ?? [];
                                    $count  = count($people);
                                    $max    = 5; $full = ($count >= $max);
                                    $st     = $niche['status'];
                                    $pf     = number_format($niche['price'], 2);
                                    $tip    = htmlspecialchars($niche['niche_code']).' · &#8369;'.$pf.' · '.ucfirst($st);
                                    if ($count > 0) $tip .= ' · '.implode(', ', array_column($people,'name'));
                                    if ($st==='available')   { $bg='#c6e8d0'; $br='#38a169'; $co='#1a5c35'; }
                                    elseif($st==='reserved') { $bg='#fde9a2'; $br='#c9a84c'; $co='#7a5c10'; }
                                    else                     { $bg='#ffc5c5'; $br='#e05555'; $co='#8a1a1a'; }
                                    if ($full) $br = '#aaa';
                                    $data = htmlspecialchars(json_encode([
                                        'id'=>$nid,'code'=>$niche['niche_code'],'building'=>$niche['building'],
                                        'level'=>$niche['level'],'number'=>$niche['niche_number'],
                                        'status'=>$st,'price'=>$niche['price'],
                                        'names'=>array_column($people,'name'),'count'=>$count,'cap'=>$max,
                                    ]), ENT_QUOTES);
                                    $stxt = strtolower($niche['niche_code'].' '.$niche['building'].' '.$niche['level'].' '.$niche['niche_number'].' '.implode(' ',array_column($people,'name')));
                                ?>
                                <div data-niche-id="<?= $nid ?>"
                                     data-search="<?= htmlspecialchars($stxt) ?>"
                                     style="width:70px;height:70px;border-radius:8px;background:<?=$bg?>;border:1.5px solid <?=$br?>;color:<?=$co?>;display:flex;flex-direction:column;align-items:center;justify-content:center;gap:2px;cursor:pointer;position:relative;transition:transform 0.15s,box-shadow 0.15s;"
                                     onmouseover="this.style.transform='scale(1.08)';this.style.boxShadow='0 6px 16px rgba(0,0,0,0.15)'"
                                     onmouseout="this.style.transform='scale(1)';this.style.boxShadow='none'"
                                     onclick="openNicheDetail(<?= $data ?>)"
                                     title="<?= htmlspecialchars($tip) ?>">
                                    <span style="font-size:1rem;font-weight:700;line-height:1;"><?= htmlspecialchars($niche['niche_number']) ?></span>
                                    <?php foreach ($people as $p): ?>
                                    <span style="font-size:0.38rem;line-height:1.15;text-align:center;max-width:66px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;opacity:0.85;">
                                        <?= htmlspecialchars($p['name']) ?>
                                    </span>
                                    <?php endforeach; ?>
                                    <span style="position:absolute;top:3px;right:4px;font-size:0.42rem;font-weight:700;background:<?= $full?'#e05555':'rgba(0,0,0,0.18)' ?>;color:white;border-radius:4px;padding:1px 3px;line-height:1.4;">
                                        <?=$count?>/<?=$max?>
                                    </span>
                                </div>
                                <?php endforeach; ?>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>

            <?php endif; ?>

        </div>
    </main>
</div>

<div class="modal-overlay" id="nicheDetailModal">
    <div class="modal-box">
        <div class="modal-header">
            <h2 class="modal-title" id="ndTitle">Niche Details</h2>
            <button class="modal-close" onclick="closeNicheDetail()"><i class="fa fa-xmark"></i></button>
        </div>
        <div class="modal-form">
            <div id="ndStatusBadge" style="margin-bottom:18px;"></div>
            <div style="display:grid;grid-template-columns:1fr 1fr;gap:14px;margin-bottom:18px;">
                <div>
                    <div style="font-size:0.72rem;font-weight:700;text-transform:uppercase;letter-spacing:.5px;color:var(--text-light);margin-bottom:4px;">Niche Code</div>
                    <div id="ndCode" style="font-family:monospace;font-size:0.95rem;font-weight:600;color:var(--green-dark);"></div>
                </div>
                <div>
                    <div style="font-size:0.72rem;font-weight:700;text-transform:uppercase;letter-spacing:.5px;color:var(--text-light);margin-bottom:4px;">Price</div>
                    <div id="ndPrice" style="font-size:0.95rem;font-weight:600;color:var(--green-deep);"></div>
                </div>
                <div>
                    <div style="font-size:0.72rem;font-weight:700;text-transform:uppercase;letter-spacing:.5px;color:var(--text-light);margin-bottom:4px;">Building</div>
                    <div id="ndBuilding" style="font-size:0.9rem;color:var(--text-dark);"></div>
                </div>
                <div>
                    <div style="font-size:0.72rem;font-weight:700;text-transform:uppercase;letter-spacing:.5px;color:var(--text-light);margin-bottom:4px;">Level / Niche No.</div>
                    <div id="ndLevel" style="font-size:0.9rem;color:var(--text-dark);"></div>
                </div>
                <div>
                    <div style="font-size:0.72rem;font-weight:700;text-transform:uppercase;letter-spacing:.5px;color:var(--text-light);margin-bottom:4px;">Capacity</div>
                    <div id="ndCapacity" style="font-size:0.9rem;color:var(--text-dark);"></div>
                </div>
            </div>
            <div id="ndNamesWrap" style="display:none;">
                <div style="font-size:0.72rem;font-weight:700;text-transform:uppercase;letter-spacing:.5px;color:var(--text-light);margin-bottom:8px;display:flex;align-items:center;gap:6px;"><i class="fa fa-cross"></i> Interred</div>
                <div id="ndNames"></div>
            </div>
        </div>
        <div class="modal-footer">
            <button class="btn-cancel" onclick="closeNicheDetail()">Close</button>
            <div id="ndAction"></div>
        </div>
    </div>
</div>

<script src="assets/js/dashboard.js"></script>
<script>
function searchNicheDeceased(q) {
    q = (q || '').trim().toLowerCase();
    document.getElementById('niche-search-clear').style.display = q ? '' : 'none';
    var result = document.getElementById('niche-search-result');
    var text   = document.getElementById('niche-search-text');
    if (!q) { clearNicheSearch(); return; }

    var cells = document.querySelectorAll('[data-niche-id]');
    var found = 0, first = null;
    cells.forEach(function(el) {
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

function clearNicheSearch() {
    var inp = document.getElementById('niche-deceased-search');
    if (inp) inp.value = '';
    document.getElementById('niche-search-clear').style.display = 'none';
    document.getElementById('niche-search-result').style.display = 'none';
    document.querySelectorAll('[data-niche-id]').forEach(function(el) {
        el.style.background = el.style.border = el.style.color = el.style.opacity = '';
    });
}

function openNicheDetail(d) {
    var statusColors = {
        available: { bg:'#e8f5ed', color:'#2d6e3e', label:'Available' },
        reserved:  { bg:'#fdf5e0', color:'#8a6820', label:'Reserved' },
        occupied:  { bg:'#fff0f0', color:'#c03030', label:'Occupied' }
    };
    var sc = statusColors[d.status] || { bg:'#f0f4f1', color:'#4a6355', label: d.status };

    document.getElementById('ndTitle').textContent    = 'Niche ' + d.code;
    document.getElementById('ndCode').textContent     = d.code;
    document.getElementById('ndPrice').textContent    = '&#8369;' + parseFloat(d.price).toLocaleString('en-PH', {minimumFractionDigits:2});
    document.getElementById('ndBuilding').textContent = 'Building ' + d.building;
    document.getElementById('ndLevel').textContent    = 'Level ' + d.level + ' · No. ' + d.number;
    document.getElementById('ndCapacity').textContent = d.count + ' / ' + d.cap + ' interred';

    document.getElementById('ndStatusBadge').innerHTML =
        '<span style="display:inline-flex;align-items:center;gap:6px;padding:6px 14px;border-radius:20px;font-size:0.8rem;font-weight:700;background:'+sc.bg+';color:'+sc.color+';">' +
        '<i class="fa fa-circle" style="font-size:0.5rem;"></i>' + sc.label + '</span>';

    var namesWrap = document.getElementById('ndNamesWrap');
    var namesDiv  = document.getElementById('ndNames');
    if (d.names && d.names.length > 0) {
        namesDiv.innerHTML = d.names.map(function(n) {
            return '<div style="padding:8px 12px;background:#f9f4f4;border:1px solid #ede0e0;border-radius:8px;font-size:0.83rem;color:#5a2a2a;margin-bottom:6px;display:flex;align-items:center;gap:8px;"><i class="fa fa-cross" style="font-size:0.6rem;color:#c07070;"></i>' + n + '</div>';
        }).join('');
        namesWrap.style.display = '';
    } else {
        namesWrap.style.display = 'none';
    }

    var action = document.getElementById('ndAction');
    if (d.status === 'available') {
        action.innerHTML = '<a href="index.php#plans" style="display:flex;align-items:center;gap:7px;padding:9px 22px;background:var(--green-dark);color:white;border-radius:8px;font-family:\'Jost\',sans-serif;font-size:0.85rem;font-weight:600;text-decoration:none;"><i class="fa fa-file-contract"></i> Inquire / Reserve</a>';
    } else {
        action.innerHTML = '';
    }

    document.getElementById('nicheDetailModal').classList.add('open');
    document.body.style.overflow = 'hidden';
}

function closeNicheDetail() {
    document.getElementById('nicheDetailModal').classList.remove('open');
    document.body.style.overflow = '';
}

document.getElementById('nicheDetailModal').addEventListener('click', function(e) {
    if (e.target === this) closeNicheDetail();
});
</script>
</body>
</html>

