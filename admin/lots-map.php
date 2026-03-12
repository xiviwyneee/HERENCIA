<div class="section-card" id="view-map" style="display:none;">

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

    <?php
    $lot_deceased_map = [];
    $tbl = mysqli_query($conn, "SHOW TABLES LIKE 'deceased'");
    if ($tbl && mysqli_num_rows($tbl) > 0) {
        $dr = mysqli_query($conn, "
            SELECT d.deceased_id,
                   CONCAT(d.first_name,' ',d.last_name) AS full_name,
                   l.lot_id
            FROM deceased d
            JOIN lots l ON d.space_id = l.space_id
            WHERE d.burial_type = 'lot'
            ORDER BY l.lot_id, d.created_at ASC
        ");
        while ($drow = mysqli_fetch_assoc($dr)) {
            $lid = $drow['lot_id'];
            if (!isset($lot_deceased_map[$lid])) $lot_deceased_map[$lid] = [];
            $lot_deceased_map[$lid][] = [
                'id'   => $drow['deceased_id'],
                'name' => $drow['full_name']
            ];
        }
    }
    $deceased_js = [];
    foreach ($lot_deceased_map as $lid => $people) {
        foreach ($people as $p) {
            $deceased_js[] = ['name' => $p['name'], 'lot_id' => $lid];
        }
    }
    ?>
    <script>
        const deceasedData     = <?= json_encode($deceased_js) ?>;
        const lotDeceasedMap   = <?= json_encode($lot_deceased_map) ?>;
        const LOT_MAX_DECEASED = 2;
    </script>

    <div class="map-container">
    <?php
    $grouped = [];
    $mr = mysqli_query($conn, "
        SELECT l.lot_id, l.lot_code, l.block, l.lot_number,
               bs.building AS section, bs.status, bs.price, bs.notes
        FROM lots l
        JOIN burial_spaces bs ON l.space_id = bs.space_id
        ORDER BY bs.building, l.block+0, l.lot_number+0 ASC
    ");
    while ($mrow = mysqli_fetch_assoc($mr)) {
        $grouped[$mrow['section']][$mrow['block']][] = $mrow;
    }

    if (empty($grouped)): ?>
        <div class="map-empty">
            <i class="fa fa-map"></i>
            <p>No lots to display. Add some lots first!</p>
        </div>
    <?php else: ?>
        <?php foreach ($grouped as $section => $blocks): ?>
        <?php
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
                                <?php foreach ($bl as $lot): ?>
                                <?php
                                    $lid    = $lot['lot_id'];
                                    $people = $lot_deceased_map[$lid] ?? [];
                                    $count  = count($people);
                                    $max    = 2;
                                    $full   = ($count >= $max);

                                    $lc_e = htmlspecialchars($lot['lot_code'],   ENT_QUOTES);
                                    $se_e = htmlspecialchars($lot['section'],    ENT_QUOTES);
                                    $bl_e = htmlspecialchars($lot['block'],      ENT_QUOTES);
                                    $ln_e = htmlspecialchars($lot['lot_number'], ENT_QUOTES);
                                    $no_e = htmlspecialchars($lot['notes'] ?? '', ENT_QUOTES);
                                    $pf   = number_format($lot['price'], 2);
                                    $st   = $lot['status'];

                                    $tip  = htmlspecialchars($lot['lot_code']) . ' - PHP ' . $pf . ' - ' . ucfirst($st);
                                    if ($count > 0) {
                                        $names = array_map(fn($p) => $p['name'], $people);
                                        $tip  .= ' - ' . implode(', ', $names);
                                    }

                                    if ($st === 'available')    { $bg='#c6e8d0'; $br='#38a169'; $co='#1a5c35'; }
                                    elseif ($st === 'reserved') { $bg='#fde9a2'; $br='#c9a84c'; $co='#7a5c10'; }
                                    else                        { $bg='#ffc5c5'; $br='#e05555'; $co='#8a1a1a'; }

                                    if ($full) $br = '#888';
                                ?>
                                <div data-lot-id="<?= $lid ?>"
                                     class="map-lot"
                                     style="background:<?= $bg ?>;border:1.5px solid <?= $br ?>;color:<?= $co ?>;position:relative;width:68px;height:68px;"
                                     onclick="openEditModal('<?= $lid ?>','<?= $lc_e ?>','<?= $se_e ?>','<?= $bl_e ?>','<?= $ln_e ?>','<?= $lot['price'] ?>','<?= $st ?>','<?= $no_e ?>')"
                                     title="<?= $tip ?>">

                                    <span class="lot-num" style="font-size:0.9rem;"> <?= htmlspecialchars($lot['lot_number']) ?></span>

                                    <?php foreach ($people as $p): ?>
                                    <span style="font-size:0.42rem;line-height:1.1;text-align:center;max-width:64px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;opacity:0.85;">
                                        <?= htmlspecialchars($p['name']) ?>
                                    </span>
                                    <?php endforeach; ?>

                                    <span style="position:absolute;top:2px;right:3px;font-size:0.42rem;font-weight:700;background:<?= $full ? '#e05555' : 'rgba(0,0,0,0.18)' ?>;color:white;border-radius:4px;padding:1px 3px;line-height:1.4;">
                                        <?= $count ?>/<?= $max ?>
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
                                <?php foreach ($bl as $lot): ?>
                                <?php
                                    $lid    = $lot['lot_id'];
                                    $people = $lot_deceased_map[$lid] ?? [];
                                    $count  = count($people);
                                    $max    = 2;
                                    $full   = ($count >= $max);

                                    $lc_e = htmlspecialchars($lot['lot_code'],   ENT_QUOTES);
                                    $se_e = htmlspecialchars($lot['section'],    ENT_QUOTES);
                                    $bl_e = htmlspecialchars($lot['block'],      ENT_QUOTES);
                                    $ln_e = htmlspecialchars($lot['lot_number'], ENT_QUOTES);
                                    $no_e = htmlspecialchars($lot['notes'] ?? '', ENT_QUOTES);
                                    $pf   = number_format($lot['price'], 2);
                                    $st   = $lot['status'];

                                    $tip = htmlspecialchars($lot['lot_code']) . ' - PHP ' . $pf . ' - ' . ucfirst($st);
                                    if ($count > 0) {
                                        $names = array_map(fn($p) => $p['name'], $people);
                                        $tip  .= ' - ' . implode(', ', $names);
                                    }

                                    if ($st === 'available')    { $bg='#c6e8d0'; $br='#38a169'; $co='#1a5c35'; }
                                    elseif ($st === 'reserved') { $bg='#fde9a2'; $br='#c9a84c'; $co='#7a5c10'; }
                                    else                        { $bg='#ffc5c5'; $br='#e05555'; $co='#8a1a1a'; }
                                    if ($full) $br = '#888';
                                ?>
                                <div data-lot-id="<?= $lid ?>"
                                     class="map-lot"
                                     style="background:<?= $bg ?>;border:1.5px solid <?= $br ?>;color:<?= $co ?>;position:relative;width:68px;height:68px;"
                                     onclick="openEditModal('<?= $lid ?>','<?= $lc_e ?>','<?= $se_e ?>','<?= $bl_e ?>','<?= $ln_e ?>','<?= $lot['price'] ?>','<?= $st ?>','<?= $no_e ?>')"
                                     title="<?= $tip ?>">
                                    <span class="lot-num" style="font-size:0.9rem;"> <?= htmlspecialchars($lot['lot_number']) ?></span>
                                    <?php foreach ($people as $p): ?>
                                    <span style="font-size:0.42rem;line-height:1.1;text-align:center;max-width:64px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;opacity:0.85;">
                                        <?= htmlspecialchars($p['name']) ?>
                                    </span>
                                    <?php endforeach; ?>
                                    <span style="position:absolute;top:2px;right:3px;font-size:0.42rem;font-weight:700;background:<?= $full ? '#e05555' : 'rgba(0,0,0,0.18)' ?>;color:white;border-radius:4px;padding:1px 3px;line-height:1.4;">
                                        <?= $count ?>/<?= $max ?>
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
