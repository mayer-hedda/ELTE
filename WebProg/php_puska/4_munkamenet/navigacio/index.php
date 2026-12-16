<?php
/* =====================================================================
 *  MINTA: MOZGÁS A "GRÁFBAN" MUNKAMENETTEL
 *  2021-22 "Belépőkártya" (termek, napló, vissza link) +
 *  2022-23 jav. "Meglátogatott városok" (jelenlegi/elérhető/meglátogatott színek, gratuláció)
 * =====================================================================
 *   - első belépéskor kezdőhely (porta / Budapest)         → session_init
 *   - linkek CSAK a jelenlegi helyről elérhető helyekre    → $graph[$current]['next']
 *   - kattintásra (index.php?goto=X) hely változik          → ellenőrizzük, hogy tényleg elérhető!
 *   - napló: honnan, hová, mikor → táblázat                 → $_SESSION['log'][] = [...]
 *   - "Vissza az előző helyre" link                         → a napló utolsó bejegyzésének 'from'-ja
 *   - meglátogatott helyek halmaza                          → $_SESSION['visited']
 *   - színezés: jelenlegi = kék, elérhető = lila, volt már = zöld
 *   - gratuláció, ha mindenhol jártunk                      → count(visited) == count(graph)
 * ===================================================================== */
require_once __DIR__ . '/../../lib/session_helpers.php';

// hely => [koordináták a térképen (%), honnan hová lehet menni]
$graph = [
    'Budapest' => ['top' => 40, 'left' => 50, 'next' => ['Vác', 'Szentendre']],
    'Vác'      => ['top' => 25, 'left' => 52, 'next' => ['Budapest', 'Szob']],
    'Szentendre'=>['top' => 30, 'left' => 45, 'next' => ['Budapest', 'Szob']],
    'Szob'     => ['top' => 15, 'left' => 48, 'next' => ['Vác']],
];

// --- kezdőállapot, ha még nincs munkamenet ---
session_init('current', 'Budapest');
session_init('visited', ['Budapest']);
session_init('log', [['from' => 'külvilág', 'to' => 'Budapest', 'time' => date('H:i:s')]]);

// --- újrakezdés ---
if (isset($_GET['reset'])) { session_reset_all(); redirect('index.php'); }

// --- mozgás: index.php?goto=Vác ---
if (isset($_GET['goto'])) {
    $to   = $_GET['goto'];
    $from = $_SESSION['current'];
    // CSAK ha tényleg elérhető innen (a felhasználó URL-be bármit írhat!)
    if (in_array($to, $graph[$from]['next'], true)) {
        $_SESSION['current'] = $to;
        $_SESSION['log'][] = ['from' => $from, 'to' => $to, 'time' => date('H:i:s')];
        if (!in_array($to, $_SESSION['visited'])) $_SESSION['visited'][] = $to;
    }
    redirect('index.php');          // URL-ből tűnjön el a ?goto= (F5 ne lépjen újra)
}

$current   = $_SESSION['current'];
$reachable = $graph[$current]['next'];
$visited   = $_SESSION['visited'];
$log       = $_SESSION['log'];
$lastEntry = end($log);                         // napló utolsó eleme
$back      = $lastEntry['from'];                // ahonnan legutóbb jöttünk
$allDone   = count(array_diff(array_keys($graph), $visited)) === 0;

// egy hely színe / állapota
function place_class(string $place, string $current, array $reachable, array $visited): string {
    if ($place === $current)               return 'current';    // kék
    if (in_array($place, $reachable))      return 'reachable';  // lila, kattintható
    if (in_array($place, $visited))        return 'visited';    // zöld
    return '';
}
?>
<!DOCTYPE html>
<html lang="hu">
<head>
    <meta charset="UTF-8">
    <title>Navigáció</title>
    <style>
        #map { position: relative; width: 400px; height: 300px; background: #eee; }
        .place { position: absolute; transform: translate(-50%, -50%); padding: 2px 6px; background: gray; color: white; border-radius: 8px; }
        .current { background: blue; } .reachable { background: purple; } .visited { background: green; }
        td, th { border: 1px solid #aaa; padding: 2px 6px; }
    </style>
</head>
<body>
<p>Jelenleg itt vagy: <b><?= htmlspecialchars($current) ?></b></p>

<div id="map">
    <?php foreach ($graph as $name => $p): ?>
        <?php $cls = place_class($name, $current, $reachable, $visited); ?>
        <?php if ($cls === 'reachable'): ?>
            <a class="place <?= $cls ?>" style="top: <?= $p['top'] ?>%; left: <?= $p['left'] ?>%"
               href="index.php?goto=<?= urlencode($name) ?>"><?= htmlspecialchars($name) ?></a>
        <?php else: ?>
            <span class="place <?= $cls ?>" style="top: <?= $p['top'] ?>%; left: <?= $p['left'] ?>%"><?= htmlspecialchars($name) ?></span>
        <?php endif ?>
    <?php endforeach ?>
</div>

<h3>Innen elérhető</h3>
<ul>
    <?php foreach ($reachable as $r): ?>
        <li><a href="index.php?goto=<?= urlencode($r) ?>"><?= htmlspecialchars($r) ?></a></li>
    <?php endforeach ?>
    <?php if (in_array($back, $reachable)): ?>
        <li><a href="index.php?goto=<?= urlencode($back) ?>">Vissza az előző helyre (<?= htmlspecialchars($back) ?>)</a></li>
    <?php endif ?>
</ul>

<p>Útvonal: <?= htmlspecialchars(implode(' → ', array_column($log, 'to'))) ?></p>

<table>
    <tr><th>Honnan</th><th>Hová</th><th>Mikor</th></tr>
    <?php foreach ($log as $entry): ?>
        <tr><td><?= htmlspecialchars($entry['from']) ?></td><td><?= htmlspecialchars($entry['to']) ?></td><td><?= $entry['time'] ?></td></tr>
    <?php endforeach ?>
</table>

<?php if ($allDone): ?>
    <p id="congrats">Gratulálunk, minden helyen jártál! 🎉</p>
<?php endif ?>
<p><a href="?reset=1">Újrakezdés</a></p>
</body>
</html>
