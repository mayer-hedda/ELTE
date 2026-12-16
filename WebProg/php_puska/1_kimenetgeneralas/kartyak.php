<?php
/* =====================================================================
 *  MINTA: KÁRTYÁK GENERÁLÁSA TÖMBBŐL  (2024-25 "Döntő", "Videók adatai")
 * =====================================================================
 *  Tipikus részfeladatok (mind benne van lent):
 *   a) annyi .card elem, ahány rekord            → foreach
 *   b) mezők kiírása (cím, év...)                 → <?= e($v['title']) ?>
 *   c) érték "lefordítása" (big5 → Big5)          → asszociatív "szótár" tömb
 *   d) stílusosztály a rekord alapján             → class="card <?= ... ?>"
 *   e) darabszám / feltétel összesítés            → count_by / count_where
 *   f) "mindenki jelen van?" igen/nem szöveg      → ternary ?:
 *   g) ABC / szám szerinti rendezés               → usort + strcmp / <=>
 *   h) link új lapon, kép az id alapján           → target="_blank", img/ID.jpg
 * ===================================================================== */
require_once __DIR__ . '/../lib/array_helpers.php';

// --- ADATOK (a ZH-ban ez adott: index.php tetején vagy require-olt fájlban) ---
$videos = [
    ['id' => 'a1b2c3', 'yt' => 'dQw4w9WgXcQ', 'title' => 'Loreen - Tattoo',      'year' => 2023, 'views' => 120.5, 'method' => 'qualified'],
    ['id' => 'd4e5f6', 'yt' => 'xyz123',      'title' => 'ABBA - Waterloo',      'year' => 1974, 'views' => 45,    'method' => 'host'],
    ['id' => '0a0b0c', 'yt' => 'abc999',      'title' => 'Nemo - The Code',      'year' => 2024, 'views' => 8.2,   'method' => 'big5'],
    ['id' => 'ff00aa', 'yt' => 'qqq111',      'title' => 'Käärijä - Cha Cha Cha','year' => 2023, 'views' => 99.9,  'method' => 'big5'],
];

// --- FELDOLGOZÁS (logika a HTML ELŐTT – így a HTML rész tiszta marad) ---

// g) rendezés cím szerint ABC-ben.  strcmp: szövegre;  <=>: bármire
usort($videos, fn($a, $b) => strcmp($a['title'], $b['title']));
// csökkenő nézettség:  usort($videos, fn($a, $b) => $b['views'] <=> $a['views']);

// c) "szótár": belső érték → kiírt szöveg
$methodNames = ['big5' => 'Big5', 'qualified' => 'Bejutott', 'host' => 'Rendező'];

// e) összesítések
$counts      = count_by($videos, 'method');                  // ['qualified'=>1,'host'=>1,'big5'=>2]
$qualified   = $counts['qualified'] ?? 0;                    // ?? 0 → ha egy sincs, ne legyen hiba
$big5Count   = $counts['big5'] ?? 0;
$hasHost     = ($counts['host'] ?? 0) >= 1;
$popular     = count_where($videos, fn($v) => $v['views'] >= 100);
$avg2023     = avg_by(filter_by($videos, 'year', 2023), 'views');
?>
<!DOCTYPE html>
<html lang="hu">
<head>
    <meta charset="UTF-8">
    <title>Kártyák</title>
    <style>
        .card { border: 1px solid #999; margin: 6px; padding: 6px; display: inline-block; width: 220px; vertical-align: top; }
        .very-popular h2::before { content: "⭐ "; }
        .slightly-popular { background: #eef; }
        .partially-popular { background: #eee; }
    </style>
</head>
<body>
<div id="information">
    <div id="qualified">Bejutott: <?= $qualified ?></div>
    <!-- f) igen/nem szöveg feltételtől függően -->
    <div id="big5"><?= $big5Count == 5 ? 'Minden Big5 jelen van.' : 'Hiányos Big5!' ?></div>
    <div id="host"><?= $hasHost ? 'A rendező is fellép.' : 'A rendező nem indít versenyzőt!' ?></div>
    <div>100M+ nézettségű: <?= $popular ?> db, 2023-as átlag: <?= round($avg2023, 2) ?></div>
</div>

<div id="main">
    <?php foreach ($videos as $v): ?>
        <?php
            // d) stílusosztály küszöbök alapján (CSÖKKENŐ sorrendben!)
            $popClass = class_by_threshold($v['views'],
                [100 => 'very-popular', 10 => 'slightly-popular'], 'partially-popular');
        ?>
        <!-- több osztály: szóközzel elválasztva -->
        <div class="card <?= e($v['method']) ?> <?= $popClass ?>">
            <!-- h) kép: a fájlnév az id -->
            <img src="img/<?= e($v['id']) ?>.jpg" alt="" width="200">
            <!-- h) link, ÚJ LAPON: target="_blank" -->
            <a href="https://www.youtube.com/watch?v=<?= urlencode($v['yt']) ?>" target="_blank">
                <h2><?= e($v['title']) ?></h2>
            </a>
            <span class="year"><?= $v['year'] ?></span>
            <span class="views"><?= $v['views'] ?> millió</span>
            <span class="method"><?= $methodNames[$v['method']] ?? $v['method'] ?></span>
        </div>
    <?php endforeach ?>
</div>
</body>
</html>
