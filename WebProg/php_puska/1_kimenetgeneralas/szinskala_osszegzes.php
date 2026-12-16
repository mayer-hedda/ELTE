<?php
/* =====================================================================
 *  MINTA: SZÁMOLT OSZLOPOK + SZÍNSKÁLA + ÖSSZEGZŐ SOR
 *  2022-23 javító "Kéktúra", 2021-22 "Fehér karácsony", "Kerékpárok",
 *  2020-21 "Oltakozók" (halmozott összeg, mérföldkő, SVG grafikon)
 * =====================================================================
 *  Részfeladatok:
 *   - számolt oszlop (perc → óra, táv/idő, szint/táv)
 *   - háttérszín HSL-lel: max-hoz viszonyított % → hue 120..0
 *   - min..max közé normálva, fordított skála (kicsi = piros)
 *   - utolsó sor: oszlopösszegek
 *   - halmozott (kumulált) összeg, "először lépi át a határt" sor kiemelése
 *   - SVG vonalgrafikon: érték → y koordináta (map_range)
 * ===================================================================== */
require_once __DIR__ . '/../lib/array_helpers.php';

$tracks = [
    ['id' => 1, 'from' => 'Írottkő', 'to' => 'Sárvár',   'distance' => 72.0, 'elevation' => 650,  'time' => 1080],
    ['id' => 2, 'from' => 'Sárvár',  'to' => 'Sümeg',    'distance' => 50.3, 'elevation' => 300,  'time' => 780],
    ['id' => 3, 'from' => 'Sümeg',   'to' => 'Keszthely','distance' => 36.0, 'elevation' => 1100, 'time' => 660],
];

// 1) számolt mezők hozzáadása MINDEN rekordhoz (& = referencia, helyben módosít!)
foreach ($tracks as &$t) {
    $t['hours']     = $t['time'] / 60;
    $t['steepness'] = $t['elevation'] / $t['distance'];
    $t['velocity']  = $t['distance'] / $t['hours'];
}
unset($t);   // referencia elengedése – ENÉLKÜL a következő foreach elronthatja az utolsó elemet!

// 2) szélsőértékek a színezéshez
$maxDist  = max_by($tracks, 'distance');
$maxElev  = max_by($tracks, 'elevation');
$maxSteep = max_by($tracks, 'steepness');
$minVel   = min_by($tracks, 'velocity');
$maxVel   = max_by($tracks, 'velocity');

// hsla stílus: 0% → zöld(120), 100% → piros(0)   (a % a maximumhoz képest)
function bg_by_max($value, $max): string {
    $h = hue($value, 0, $max);                 // = 120 - value/max*120
    return "background: hsla($h, 100%, 60%, 0.5)";
}

// 3) halmozott összeg + "első átlépés" (mérföldkő)
$cumulative = [];
$sum = 0;
$milestoneIndex = null;
foreach ($tracks as $i => $t) {
    $sum += $t['distance'];
    $cumulative[$i] = $sum;
    if ($milestoneIndex === null && $sum > 100) $milestoneIndex = $i;   // csak az ELSŐ
}

// 4) SVG grafikon pontjai: x egyenletesen, y = érték leképezve 200..0-ra (nagy érték = fent)
$minC = min($cumulative); $maxC = max($cumulative);
$points = [];
foreach (array_values($cumulative) as $i => $v) {
    $x = $i * 100;
    $y = map_range($v, $minC, $maxC, 200, 0);
    $points[] = "$x,$y";
}
?>
<!DOCTYPE html>
<html lang="hu">
<head>
    <meta charset="UTF-8">
    <title>Színskála</title>
    <style> td, th { border: 1px solid #aaa; padding: 4px; } .milestone { font-weight: bold; } </style>
</head>
<body>
<table>
    <tr><th>#</th><th>Szakasz</th><th>Táv</th><th>Szint</th><th>Idő (óra)</th><th>Meredekség</th><th>Sebesség</th><th>Halmozott</th></tr>
    <?php foreach ($tracks as $i => $t): ?>
        <tr class="<?= $i === $milestoneIndex ? 'milestone' : '' ?>">
            <td><?= $t['id'] ?></td>
            <td><?= e($t['from']) ?> – <?= e($t['to']) ?></td>
            <td style="<?= bg_by_max($t['distance'], $maxDist) ?>"><?= $t['distance'] ?></td>
            <td style="<?= bg_by_max($t['elevation'], $maxElev) ?>"><?= $t['elevation'] ?></td>
            <td><?= round($t['hours'], 2) ?></td>
            <td style="<?= bg_by_max($t['steepness'], $maxSteep) ?>"><?= round($t['steepness'], 1) ?></td>
            <!-- min..max skála, FORDÍTVA: leglassabb = piros(0), leggyorsabb = zöld(120) -->
            <td style="background: hsla(<?= hue($t['velocity'], $minVel, $maxVel, true) ?>, 100%, 60%, 0.5)">
                <?= round($t['velocity'], 2) ?>
            </td>
            <td><?= $cumulative[$i] ?></td>
        </tr>
    <?php endforeach ?>
    <!-- összegző sor -->
    <tr>
        <th colspan="2">Összesen</th>
        <td><?= sum_by($tracks, 'distance') ?></td>
        <td><?= sum_by($tracks, 'elevation') ?></td>
        <td><?= round(sum_by($tracks, 'hours'), 2) ?></td>
        <td colspan="3"></td>
    </tr>
</table>

<!-- SVG vonalgrafikon -->
<svg width="220" height="210" style="border:1px solid #ccc">
    <polyline points="<?= implode(' ', $points) ?>" fill="none" stroke="blue" stroke-width="2" />
</svg>
</body>
</html>
