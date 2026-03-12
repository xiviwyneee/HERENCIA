<div class="section-card" id="view-map" style="display:none;">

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

    <?php
    $niche_deceased_map = [];
    $tbl = mysqli_query($conn, "SHOW TABLES LIKE 'deceased'");
    if ($tbl && mysqli_num_rows($tbl) > 0) {
        $dr = mysqli_query($conn, "
            SELECT d.deceased_id,
                   CONCAT(d.first_name,' ',d.last_name) AS full_name,
                   n.niche_id
            FROM deceased d
            JOIN niches n ON d.space_id = n.space_id
            WHERE d.burial_type = 'niche'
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
        foreach ($people as $p) {
            $niche_deceased_js[] = ['name' => $p['name'], 'niche_id' => $nid];
        }
    }
    ?>
    <script>
        const nicheDeceasedData  = <?= json_encode($niche_deceased_js) ?>;
        const nicheDeceasedMap   = <?= json_encode($niche_deceased_map) ?>;
        const NICHE_MAX_DECEASED = 5;
    </script>

    <?php
    $niche_grouped = [];
    $nm = mysqli_query($conn, "
        SELECT n.niche_id, n.niche_code, n.level, n.niche_number,
               bs.building, bs.status, bs.price, bs.notes
        FROM niches n
        JOIN burial_spaces bs ON n.space_id = bs.space_id
        ORDER BY bs.building, n.level+0, n.niche_number+0 ASC
    ");
    while ($nr = mysqli_fetch_assoc($nm)) {
        $niche_grouped[$nr['building']][$nr['level']][] = $nr;
    }
    ?>

    <?php if (empty($niche_grouped)): ?>
    <div style="text-align:center;padding:48px 24px;color:var(--text-light);">
        <i class="fa fa-building-columns" style="font-size:2.5rem;display:block;margin-bottom:12px;opacity:0.3;"></i>
        <p>No niches to display. Add some niches first!</p>
    </div>

    <?php else: ?>

    <div style="display:flex; flex-direction:row; gap:28px; padding:24px; overflow-x:auto; align-items:flex-start;">

        <?php foreach ($niche_grouped as $building => $levels): ?>

        <div style="
            flex-shrink:0;
            background:#f8faff;
            border:1.5px solid #c8d0e8;
            border-radius:14px;
            padding:18px 20px;
            min-width:max-content;">

            <div style="
                display:flex; align-items:center; gap:8px;
                font-family:'Cormorant Garamond',serif;
                font-size:1.05rem; font-weight:600;
                color:var(--green-deep);
                margin-bottom:16px;
                padding-bottom:10px;
                border-bottom:1.5px solid #c8d0e8;">
                <i class="fa fa-building-columns" style="color:var(--green-mid);font-size:0.9rem;"></i>
                <?= htmlspecialchars($building) ?>
            </div>

            <div style="display:flex; flex-direction:column; gap:10px;">

                <?php foreach ($levels as $level_name => $level_niches): ?>

                <div style="display:flex; flex-direction:row; align-items:center; gap:10px;">

                    <div style="
                        width:54px; flex-shrink:0;
                        font-size:0.65rem; font-weight:700;
                        text-transform:uppercase; letter-spacing:0.8px;
                        color:#5568a0; text-align:right;
                        padding-right:6px;
                        border-right:2px solid #c0caee;">
                        Level<br><?= htmlspecialchars($level_name) ?>
                    </div>

                    <div style="display:flex; flex-direction:row; gap:6px;">

                        <?php foreach ($level_niches as $niche):
                            $nid    = $niche['niche_id'];
                            $people = $niche_deceased_map[$nid] ?? [];
                            $count  = count($people);
                            $max    = 5;
                            $full   = ($count >= $max);

                            $nc_e = htmlspecialchars($niche['niche_code'],   ENT_QUOTES);
                            $bl_e = htmlspecialchars($niche['building'],     ENT_QUOTES);
                            $lv_e = htmlspecialchars($niche['level'],        ENT_QUOTES);
                            $nn_e = htmlspecialchars($niche['niche_number'], ENT_QUOTES);
                            $no_e = htmlspecialchars($niche['notes'] ?? '',  ENT_QUOTES);
                            $pf   = number_format($niche['price'], 2);
                            $st   = $niche['status'];

                            $tip = htmlspecialchars($niche['niche_code']) . ' - PHP ' . $pf . ' - ' . ucfirst($st);
                            if ($count > 0) {
                                $names = array_map(fn($p) => $p['name'], $people);
                                $tip  .= ' - ' . implode(', ', $names);
                            }

                            if ($st === 'available')    { $bg='#c6e8d0'; $br='#38a169'; $co='#1a5c35'; }
                            elseif ($st === 'reserved') { $bg='#fde9a2'; $br='#c9a84c'; $co='#7a5c10'; }
                            else                        { $bg='#ffc5c5'; $br='#e05555'; $co='#8a1a1a'; }
                            if ($full) $br = '#aaa';
                        ?>

                        <div data-niche-id="<?= $nid ?>"
                             style="
                                width:70px; height:70px;
                                border-radius:8px;
                                background:<?= $bg ?>;
                                border:1.5px solid <?= $br ?>;
                                color:<?= $co ?>;
                                display:flex; flex-direction:column;
                                align-items:center; justify-content:center;
                                gap:2px; cursor:pointer; position:relative;
                                transition:transform 0.15s, box-shadow 0.15s;"
                             onmouseover="this.style.transform='scale(1.08)';this.style.boxShadow='0 6px 16px rgba(0,0,0,0.15)'"
                             onmouseout="this.style.transform='scale(1)';this.style.boxShadow='none'"
                             onclick="openEditModal('<?= $nid ?>','<?= $nc_e ?>','<?= $bl_e ?>','<?= $lv_e ?>','<?= $nn_e ?>','<?= $niche['price'] ?>','<?= $st ?>','<?= $no_e ?>')"
                             title="<?= $tip ?>">

                            <span style="font-size:1rem;font-weight:700;line-height:1;">
                                <?= htmlspecialchars($niche['niche_number']) ?>
                            </span>

                            <?php foreach ($people as $p): ?>
                            <span style="font-size:0.38rem;line-height:1.15;text-align:center;max-width:66px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;opacity:0.85;">
                                <?= htmlspecialchars($p['name']) ?>
                            </span>
                            <?php endforeach; ?>

                            <span style="
                                position:absolute; top:3px; right:4px;
                                font-size:0.42rem; font-weight:700;
                                background:<?= $full ? '#e05555' : 'rgba(0,0,0,0.18)' ?>;
                                color:white; border-radius:4px;
                                padding:1px 3px; line-height:1.4;">
                                <?= $count ?>/<?= $max ?>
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
