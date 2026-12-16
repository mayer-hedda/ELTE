<?php
/* =====================================================================
 *  MINTA: CSOPORTOSÍTÁS + STATISZTIKA  (2021-22 "Fehér karácsony", "Kerékpárok")
 *  + SVG alakzatok tömbből (csoport ZH, 2019-20)
 * =====================================================================
 *  Részfeladatok:
 *   - napi min / max / átlag            → csoportosítás, majd min/max/array_sum
 *   - leggyakoribb érték (utolsó szó)   → most_common()
 *   - hány elem végződik X-re           → str_ends_with + count_where
 *   - különböző id-k száma csoportonként→ count(array_unique(...))
 *   - "join" két tömb között idegen kulccsal (station_id → $stations[id])
 *   - feltételes <script> beágyazás
 * ===================================================================== */
require_once __DIR__ . '/../lib/array_helpers.php';

$weather = [
    ['day' => 24, 'hour' => 0, 'temp' => -2, 'description' => 'light snow'],
    ['day' => 24, 'hour' => 1, 'temp' => -3, 'description' => 'heavy snow'],
    ['day' => 24, 'hour' => 2, 'temp' =>  1, 'description' => 'cloudy'],
    ['day' => 25, 'hour' => 0, 'temp' => -5, 'description' => 'snow'],
    ['day' => 25, 'hour' => 1, 'temp' => -6, 'description' => 'snow'],
];

$byDay = group_by($weather, 'day');          // 24 => [...], 25 => [...]

$rows = [];
foreach ($byDay as $day => $hours) {
    $temps = array_column($hours, 'temp');
    // leírások UTOLSÓ szava: "light snow" → "snow"
    $lastWords = array_map(fn($h) => last_word_of($h['description']), $hours);
    $snowy = count_where($hours, fn($h) => str_ends_with($h['description'], 'snow'));
    $avg = array_sum($temps) / count($temps);
    $rows[] = [
        'day'    => $day,
        'min'    => min($temps),
        'max'    => max($temps),
        'avg'    => $avg,
        'common' => most_common($lastWords),
        'snowy'  => $snowy,
        'white'  => $snowy >= 2 && $avg < 0,      // összetett feltétel
    ];
}
function last_word_of(string $s): string { $p = explode(' ', trim($s)); return end($p); }

// 25-e fehér? → feltételes script
$xmas = find_by($rows, 'day', 25);
$isWhiteXmas = $xmas && $xmas['white'];

/* ---- JOIN idegen kulccsal + különböző értékek száma ----
 * $locations: [['station_id'=>3, 'district'=>1], ...]   $stations: [3 => ['year'=>2014, 'docks'=>20], ...]
 *   $inDistrict = filter_by($locations, 'district', 1);
 *   $ids   = array_unique(array_column($inDistrict, 'station_id'));    // különböző állomások
 *   $count = count($ids);
 *   $years = array_map(fn($id) => $stations[$id]['year'], $ids);       // join
 *   $first = $years ? min($years) : '-';
 */

// ---- SVG alakzatok tömbből ----
$shapes = [
    ['type' => 'rect',   'params' => ['x' => 0, 'y' => 0, 'width' => 50, 'height' => 50, 'rx' => 10]],
    ['type' => 'circle', 'params' => ['cx' => 120, 'cy' => 60, 'r' => 20]],
    ['type' => 'line',   'params' => ['x1' => 60, 'y1' => 100, 'x2' => 150, 'y2' => 50, 'stroke' => 'red']],
];
$poly = [['x' => 5, 'y' => 60], ['x' => 120, 'y' => 60], ['x' => 120, 'y' => 70]];
// polyline points="x1,y1 x2,y2 ..."
$polyPoints = implode(' ', array_map(fn($p) => $p['x'] . ',' . $p['y'], $poly));
?>
<!DOCTYPE html>
<html lang="hu">
<head>
    <meta charset="UTF-8">
    <title>Statisztika</title>
    <style> td, th { border: 1px solid #aaa; padding: 4px; } .white { background: #def; } </style>
</head>
<body>
<table>
    <tr><th>Nap</th><th>Min</th><th>Max</th><th>Átlag</th><th>Jellemző</th><th>Havas órák</th></tr>
    <?php foreach ($rows as $r): ?>
        <tr class="<?= $r['white'] ? 'white' : '' ?>">
            <td>12.<?= $r['day'] ?>.</td>
            <td><?= $r['min'] ?></td>
            <td><?= $r['max'] ?></td>
            <td><?= round($r['avg'], 1) ?></td>
            <td><?= e($r['common']) ?></td>
            <td><?= $r['snowy'] ?></td>
        </tr>
    <?php endforeach ?>
</table>

<svg width="200" height="130" xmlns="http://www.w3.org/2000/svg" style="border:1px solid #ccc">
    <?php foreach ($shapes as $s): ?>
        <<?= $s['type'] ?> <?= attrs($s['params']) ?> />
    <?php endforeach ?>
    <?php if (count($poly) >= 3): /* pl. "csak ha legalább N pontból áll" */ ?>
        <polyline points="<?= $polyPoints ?>" fill="none" stroke="black" />
    <?php endif ?>
</svg>

<?php if ($isWhiteXmas): ?>
    <script src="snow.js"></script>
<?php endif ?>
</body>
</html>
